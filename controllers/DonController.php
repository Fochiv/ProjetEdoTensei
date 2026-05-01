<?php
/**
 * Contrôleur Don
 * Gère le formulaire de don, l'appel API et la page de confirmation
 */

require_once __DIR__ . '/../models/Don.php';
require_once __DIR__ . '/../models/Verset.php';
require_once __DIR__ . '/../models/Parametre.php';

class DonController {

    private Don $donModel;
    private Verset $versetModel;
    private Parametre $parametreModel;

    public function __construct() {
        $this->donModel       = new Don();
        $this->versetModel    = new Verset();
        $this->parametreModel = new Parametre();
    }

    /**
     * Affiche le formulaire de don
     */
    public function formulaire(): void {
        $paysOperateurs = $this->getPaysOperateurs();
        $params = $this->parametreModel->tous();
        require __DIR__ . '/../views/don.php';
    }

    /**
     * Traite la soumission du formulaire de don
     */
    public function traiter(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $type          = in_array($_POST['type'] ?? '', ['anonyme', 'identifie']) ? $_POST['type'] : 'anonyme';
        $montant       = (float)filter_var($_POST['montant'] ?? 0, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $devise        = in_array($_POST['devise'] ?? '', ['XAF', 'EUR', 'USD']) ? $_POST['devise'] : 'XAF';
        $methode       = in_array($_POST['methode'] ?? '', ['api_mobile_money', 'virement_bancaire']) ? $_POST['methode'] : 'api_mobile_money';
        $nom           = htmlspecialchars(trim($_POST['nom'] ?? ''));
        $prenom        = htmlspecialchars(trim($_POST['prenom'] ?? ''));
        $pays          = htmlspecialchars(trim($_POST['pays'] ?? ''));
        $ville         = htmlspecialchars(trim($_POST['ville'] ?? ''));
        $telephone     = htmlspecialchars(trim($_POST['telephone'] ?? ''));
        $email         = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) ?: null;
        $operateur     = htmlspecialchars(trim($_POST['operateur'] ?? ''));
        $code_pays_tel = htmlspecialchars(trim($_POST['code_pays_tel'] ?? ''));
        $otp           = htmlspecialchars(trim($_POST['otp'] ?? ''));
        // Devise réelle du pays pour l'API (XAF, XOF, GNF, CDF…) — différente de la devise d'affichage
        $currency_api  = strtoupper(trim($_POST['currency_api'] ?? 'XAF'));
        if (!preg_match('/^[A-Z]{3}$/', $currency_api)) $currency_api = 'XAF';
        $notify_url    = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/index.php?page=webhook';

        if ($montant <= 0) {
            $_SESSION['erreur'] = 'Le montant doit être supérieur à 0.';
            header('Location: index.php?page=don');
            exit;
        }

        // Pour EUR/USD : forcer virement_bancaire
        if (in_array($devise, ['EUR', 'USD'])) {
            $methode = 'virement_bancaire';
        }

        $donId = $this->donModel->creer([
            'type'             => $type,
            'nom'              => $type === 'identifie' ? $nom : null,
            'prenom'           => $type === 'identifie' ? $prenom : null,
            'pays'             => $type === 'identifie' ? $pays : null,
            'ville'            => $type === 'identifie' ? $ville : null,
            'telephone'        => $telephone,
            'email'            => $email,
            'montant'          => $montant,
            'devise'           => $devise,
            'methode_paiement' => $methode,
            'operateur'        => $operateur,
            'code_pays_tel'    => $code_pays_tel,
            'statut'           => 'en_attente',
        ]);

        // ============================================================
        // PAIEMENT VIA API ASHTECH PAY (Mobile Money — tous pays supportés)
        // ============================================================
        if ($methode === 'api_mobile_money') {
            $resultat = $this->appelApiPaiement([
                'amount'       => $montant,
                'currency'     => $currency_api,
                'phone'        => $telephone,
                'operator'     => $operateur,
                'country_code' => $code_pays_tel,
                'reference'    => 'DON-' . $donId,
                'notify_url'   => $notify_url,
                'otp'          => $otp ?: null,
            ]);

            if ($resultat['http_code'] === 202) {
                $body = $resultat['body'];
                $reference = $body['transaction_id'] ?? null;
                $this->donModel->mettreAJourStatut($donId, 'en_attente', $reference);

                if (isset($body['flow']) && $body['flow'] === 'wave' && isset($body['wave_url'])) {
                    $_SESSION['don_id']   = $donId;
                    $_SESSION['wave_url'] = $body['wave_url'];
                    $_SESSION['montant']  = $montant;
                    header('Location: index.php?page=wave');
                    exit;
                }

                $_SESSION['don_id']  = $donId;
                $_SESSION['montant'] = $montant;
                $_SESSION['ref']     = $reference;
                header('Location: index.php?page=merci&don_id=' . $donId);
                exit;

            } elseif ($resultat['http_code'] === 400 && ($resultat['body']['error'] ?? '') === 'otp_required') {
                $_SESSION['otp_required']   = true;
                $_SESSION['ussd_code']      = $resultat['body']['ussd_code'] ?? null;
                $_SESSION['don_id_pending'] = $donId;
                $_SESSION['form_data']      = $_POST;
                header('Location: index.php?page=don&etape=otp&don_id=' . $donId);
                exit;

            } else {
                $this->donModel->mettreAJourStatut($donId, 'echec');
                $_SESSION['erreur'] = $resultat['body']['message'] ?? 'Erreur lors du paiement. Veuillez réessayer.';
                header('Location: index.php?page=don');
                exit;
            }
        }

        // ============================================================
        // VIREMENT BANCAIRE (EUR / USD / XAF manuel)
        // Attente confirmation admin
        // ============================================================
        $this->donModel->mettreAJourStatut($donId, 'en_attente', 'VIREMENT-' . date('YmdHis'));
        $_SESSION['don_id']  = $donId;
        $_SESSION['montant'] = $montant;
        $_SESSION['devise']  = $devise;
        header('Location: index.php?page=merci&don_id=' . $donId);
        exit;
    }

    /**
     * Page de remerciement
     */
    public function merci(): void {
        $donId  = (int)($_GET['don_id'] ?? $_SESSION['don_id'] ?? 0);
        $don    = $donId ? $this->donModel->trouverParId($donId) : null;
        $verset = $this->versetModel->aleatoire();
        require __DIR__ . '/../views/merci.php';
    }

    /**
     * Endpoint AJAX : retourne le statut actuel d'un don (JSON)
     */
    public function checkStatut(): void {
        header('Content-Type: application/json');
        $donId = (int)($_GET['don_id'] ?? 0);
        if ($donId <= 0) {
            echo json_encode(['statut' => 'inconnu']);
            exit;
        }
        $don = $this->donModel->trouverParId($donId);
        if (!$don) {
            echo json_encode(['statut' => 'inconnu']);
            exit;
        }

        if (in_array($don['statut'], ['succes', 'echec'], true)) {
            echo json_encode([
                'statut'    => $don['statut'],
                'reference' => $don['reference_transaction'] ?? '',
            ]);
            exit;
        }

        // Mobile Money : vérifier API Ashtech Pay
        if ($don['methode_paiement'] === 'api_mobile_money' && !empty($don['reference_transaction'])) {
            $statutApi = $this->verifierStatutApi(
                $don['reference_transaction'],
                'DON-' . $donId
            );
            if ($statutApi === 'succes' || $statutApi === 'echec') {
                $this->donModel->mettreAJourStatut($donId, $statutApi, $don['reference_transaction']);
                echo json_encode([
                    'statut'    => $statutApi,
                    'reference' => $don['reference_transaction'],
                ]);
                exit;
            }
        }

        // Virement bancaire EUR/USD : statut direct depuis BDD (admin confirme)
        echo json_encode([
            'statut'    => $don['statut'],
            'reference' => $don['reference_transaction'] ?? '',
        ]);
        exit;
    }

    /**
     * Marque un don en échec si toujours en attente (timeout JS)
     * Ne s'applique qu'au Mobile Money, pas aux virements EUR/USD (admin confirme)
     */
    public function marquerEchec(): void {
        header('Content-Type: application/json');
        $donId = (int)($_GET['don_id'] ?? 0);
        if ($donId > 0) {
            $don = $this->donModel->trouverParId($donId);
            if ($don && $don['statut'] === 'en_attente' && $don['methode_paiement'] === 'api_mobile_money') {
                $statutFinal = 'echec';
                if (!empty($don['reference_transaction'])) {
                    $statutApi = $this->verifierStatutApi(
                        $don['reference_transaction'],
                        'DON-' . $donId
                    );
                    if ($statutApi === 'succes') {
                        $statutFinal = 'succes';
                    }
                }
                $this->donModel->mettreAJourStatut($donId, $statutFinal, $don['reference_transaction']);
                echo json_encode(['ok' => true, 'statut' => $statutFinal]);
                exit;
            }
        }
        echo json_encode(['ok' => true]);
        exit;
    }

    /**
     * Page d'attente Wave
     */
    public function wave(): void {
        $waveUrl = $_SESSION['wave_url'] ?? '#';
        $montant = $_SESSION['montant'] ?? 0;
        $donId   = $_SESSION['don_id'] ?? 0;
        require __DIR__ . '/../views/wave.php';
    }

    /**
     * Webhook Ashtech Pay (POST)
     */
    public function webhook(): void {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['received' => true]);

        $payload = file_get_contents('php://input');
        $data    = json_decode($payload, true);

        @file_put_contents(
            __DIR__ . '/../webhook.log',
            '[' . date('Y-m-d H:i:s') . '] ' . $payload . PHP_EOL,
            FILE_APPEND
        );

        if (!$data) return;

        $reference = $data['reference']
            ?? $data['merchant_reference']
            ?? $data['data']['reference']
            ?? $data['transaction']['reference']
            ?? '';

        $transactionId = $data['transaction_id']
            ?? $data['id']
            ?? $data['data']['transaction_id']
            ?? $data['transaction']['id']
            ?? null;

        $statutRaw = strtolower(
            $data['event']
            ?? $data['status']
            ?? $data['state']
            ?? $data['data']['status']
            ?? $data['transaction']['status']
            ?? ''
        );

        $donId = (int)str_replace('DON-', '', $reference);
        if ($donId <= 0) return;

        $statutsSucces = [
            'payment.completed', 'payment.success', 'payment.successful',
            'transaction.success', 'transaction.completed',
            'success', 'successful', 'completed', 'paid', 'reussi', 'réussi'
        ];
        $statutsEchec = [
            'payment.failed', 'payment.cancelled', 'payment.canceled',
            'transaction.failed', 'transaction.cancelled',
            'failed', 'failure', 'cancelled', 'canceled', 'rejected', 'echec', 'échec'
        ];

        if (in_array($statutRaw, $statutsSucces, true)) {
            $this->donModel->mettreAJourStatut($donId, 'succes', $transactionId);
        } elseif (in_array($statutRaw, $statutsEchec, true)) {
            $this->donModel->mettreAJourStatut($donId, 'echec', $transactionId);
        }
    }

    /**
     * Interroge l'API Ashtech Pay pour récupérer le statut d'une transaction.
     */
    private function verifierStatutApi(string $transactionId, string $reference): string {
        $apiKey  = 'ak_83adbb920ef3efd424561f70d6b76e7bf0ed91cce302973a';
        $baseUrl = 'https://ashtechpay.top';

        $url = $baseUrl . '/v1/transaction/' . urlencode($transactionId);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $apiKey,
                'Accept: application/json',
            ],
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        curl_close($ch);

        @file_put_contents(
            __DIR__ . '/../webhook.log',
            '[' . date('Y-m-d H:i:s') . '] CHECK_STATUS tx=' . $transactionId
            . ' http=' . $httpCode . ' err=' . $error
            . ' body=' . substr((string)$response, 0, 500) . PHP_EOL,
            FILE_APPEND
        );

        if ($httpCode !== 200 || !$response) return 'en_attente';

        $data = json_decode($response, true);
        if (!is_array($data)) return 'en_attente';

        $status = strtolower(
            $data['status']
            ?? $data['state']
            ?? $data['payment_status']
            ?? $data['data']['status']
            ?? $data['transaction']['status']
            ?? ''
        );

        if (in_array($status, ['success', 'successful', 'completed', 'paid', 'reussi', 'réussi'], true)) {
            return 'succes';
        }
        if (in_array($status, ['failed', 'failure', 'cancelled', 'canceled', 'rejected', 'echec', 'échec', 'expired'], true)) {
            return 'echec';
        }

        return 'en_attente';
    }

    /**
     * Récupère les pays et opérateurs depuis l'API Ashtech Pay
     */
    private function getPaysOperateurs(): array {
        $apiKey  = 'ak_83adbb920ef3efd424561f70d6b76e7bf0ed91cce302973a';
        $baseUrl = 'https://ashtechpay.top';

        $ch = curl_init($baseUrl . '/v1/countries');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $apiKey],
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            return json_decode($response, true) ?: $this->paysFallback();
        }
        return $this->paysFallback();
    }

    private function paysFallback(): array {
        return [
            ['code' => 'CM', 'name' => 'Cameroun',      'currency' => 'XAF', 'operators' => ['MTN Mobile Money', 'Orange Money']],
            ['code' => 'SN', 'name' => 'Sénégal',       'currency' => 'XOF', 'operators' => ['Free Money', 'Orange Money', 'Wave']],
            ['code' => 'CI', 'name' => "Côte d'Ivoire", 'currency' => 'XOF', 'operators' => ['Moov Money', 'MTN Mobile Money', 'Orange Money', 'Wave']],
            ['code' => 'BJ', 'name' => 'Bénin',         'currency' => 'XOF', 'operators' => ['Moov Money', 'MTN Mobile Money']],
            ['code' => 'BF', 'name' => 'Burkina Faso',  'currency' => 'XOF', 'operators' => ['Moov Money', 'Orange Money']],
            ['code' => 'ML', 'name' => 'Mali',          'currency' => 'XOF', 'operators' => ['Moov Money', 'Orange Money']],
            ['code' => 'GN', 'name' => 'Guinée',        'currency' => 'GNF', 'operators' => ['MTN Mobile Money', 'Orange Money']],
            ['code' => 'CD', 'name' => 'RD Congo',      'currency' => 'CDF', 'operators' => ['Airtel Money', 'Orange Money', 'Vodacom M-Pesa']],
            ['code' => 'CG', 'name' => 'Congo',         'currency' => 'XAF', 'operators' => ['Airtel Money', 'MTN Mobile Money']],
            ['code' => 'TG', 'name' => 'Togo',          'currency' => 'XOF', 'operators' => ['Flooz (Moov)', 'T-Money']],
            ['code' => 'NE', 'name' => 'Niger',         'currency' => 'XOF', 'operators' => ['Airtel Money']],
            ['code' => 'TD', 'name' => 'Tchad',         'currency' => 'XAF', 'operators' => ['Airtel Money', 'Moov Money']],
            ['code' => 'GA', 'name' => 'Gabon',         'currency' => 'XAF', 'operators' => ['Airtel Money', 'Moov Money']],
        ];
    }

    private function appelApiPaiement(array $params): array {
        $apiKey   = 'ak_83adbb920ef3efd424561f70d6b76e7bf0ed91cce302973a';
        $endpoint = 'https://ashtechpay.top/v1/collect';

        $body = [
            'amount'       => $params['amount'],
            'currency'     => $params['currency'],
            'phone'        => $params['phone'],
            'operator'     => $params['operator'],
            'country_code' => $params['country_code'],
            'reference'    => $params['reference'],
            'notify_url'   => $params['notify_url'],
        ];
        if (!empty($params['otp'])) {
            $body['otp'] = $params['otp'];
        }

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($body),
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $apiKey,
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        curl_close($ch);

        // Journal de débogage complet
        @file_put_contents(
            __DIR__ . '/../webhook.log',
            '[' . date('Y-m-d H:i:s') . '] COLLECT_REQUEST body=' . json_encode($body)
            . ' http=' . $httpCode . ' curl_err=' . $error
            . ' response=' . substr((string)$response, 0, 1000) . PHP_EOL,
            FILE_APPEND
        );

        if ($error) {
            return ['http_code' => 500, 'body' => ['message' => 'Erreur réseau: ' . $error]];
        }

        return [
            'http_code' => $httpCode,
            'body'      => json_decode($response, true) ?? [],
        ];
    }
}

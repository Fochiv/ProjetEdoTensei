<?php
/**
 * Initialisation de la base SQLite (Replit uniquement)
 * Lance ce script une seule fois pour créer les tables
 */

require_once __DIR__ . '/database.php';

$pdo = Database::getInstance()->getPDO();

// ============================================================
// Création des tables SQLite
// ============================================================

$pdo->exec("CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    created_at DATETIME DEFAULT (datetime('now'))
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS dons (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    type TEXT DEFAULT 'anonyme',
    nom TEXT,
    prenom TEXT,
    pays TEXT,
    ville TEXT,
    telephone TEXT,
    email TEXT,
    montant REAL NOT NULL,
    devise TEXT DEFAULT 'XAF',
    methode_paiement TEXT DEFAULT 'api_mobile_money',
    operateur TEXT,
    code_pays_tel TEXT,
    reference_transaction TEXT,
    statut TEXT DEFAULT 'en_attente',
    created_at DATETIME DEFAULT (datetime('now'))
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS versets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reference_fr TEXT NOT NULL,
    texte_fr TEXT NOT NULL,
    reference_en TEXT NOT NULL,
    texte_en TEXT NOT NULL,
    actif INTEGER DEFAULT 1,
    created_at DATETIME DEFAULT (datetime('now'))
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS paiements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    don_id INTEGER,
    transaction_id TEXT,
    montant REAL,
    montant_credite REAL,
    frais REAL,
    statut TEXT,
    payload_response TEXT,
    created_at DATETIME DEFAULT (datetime('now'))
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS parametres_site (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    cle TEXT NOT NULL UNIQUE,
    valeur TEXT NOT NULL,
    updated_at DATETIME DEFAULT (datetime('now'))
)");

// ============================================================
// Données initiales
// ============================================================

// Admin par défaut : admin / Admin@2024
$stmt = $pdo->prepare("INSERT OR IGNORE INTO admins (username, password) VALUES (?, ?)");
$stmt->execute(['admin', password_hash('Admin@2024', PASSWORD_BCRYPT)]);

// Témoignages de solidarité LGBT
$versets = [
    ['Kwame O., Ghana', 'Perdre mon emploi, ma famille et mon logement en une seule journée parce que j\'ai été découvert... J\'avais 24 ans et je me suis retrouvé à la rue. Sans votre aide, je n\'aurais jamais pu reconstruire ma vie.', 'Kwame O., Ghana', 'Losing my job, my family and my home in one day because I was found out. I was 24 and suddenly homeless. Without your help, I could never have rebuilt my life.'],
    ['Aliou D., Sénégal', 'Après la nouvelle loi, je ne pouvais plus travailler ni sortir sans risquer d\'être arrêté. Vos dons ont financé mon billet pour quitter le pays et commencer une nouvelle vie en sécurité.', 'Aliou D., Senegal', 'After the new law, I could not work or go out without risking arrest. Your donations funded my ticket to leave the country and start a new life safely.'],
    ['Mariam K., Ouganda', 'Ma famille m\'a mise à la porte à 17 ans. Pendant deux ans, j\'ai vécu dans la peur et la misère. L\'aide que j\'ai reçue de cette organisation m\'a littéralement sauvé la vie.', 'Mariam K., Uganda', 'My family threw me out at 17. For two years I lived in fear and poverty. The help I received from this organization literally saved my life.'],
    ['Ibrahim S., Mauritanie', 'J\'ai passé 6 mois en prison pour comportement indécent. À ma sortie, je n\'avais plus rien. Les organisations comme la vôtre sont notre seule espérance dans ce monde qui nous rejette.', 'Ibrahim S., Mauritania', 'I spent 6 months in prison for indecent conduct. When I got out, I had nothing left. Organizations like yours are our only hope in a world that rejects us.'],
    ['Fatou B., Sénégal', 'On m\'a chassée de ma propre maison, de mon quartier. J\'ai tout perdu du jour au lendemain. Grâce à votre soutien, j\'ai pu trouver un refuge et recommencer ma vie.', 'Fatou B., Senegal', 'I was driven out of my own home and neighborhood. I lost everything overnight. Thanks to your support, I found shelter and was able to restart my life.'],
    ['Martin L., Cameroun', 'La peur de sortir, de parler, d\'exister librement. Chaque jour est une survie. Vos dons m\'ont permis d\'accéder à un soutien psychologique dont j\'avais désespérément besoin.', 'Martin L., Cameroon', 'The fear of going out, of speaking, of existing freely. Every day is a survival. Your donations gave me access to psychological support I desperately needed.'],
    ['Aïssatou N., Guinée', 'Rejeté par tous ceux que j\'aimais, je ne voyais plus d\'issue. Une organisation financée par des dons comme le vôtre m\'a tendu la main. Je suis toujours en vie grâce à ça.', 'Aïssatou N., Guinea', 'Rejected by everyone I loved, I could see no way out. An organization funded by donations like yours reached out. I am still alive because of that.'],
];

$stmt = $pdo->prepare("INSERT OR IGNORE INTO versets (reference_fr, texte_fr, reference_en, texte_en, actif) VALUES (?,?,?,?,1)");
foreach ($versets as $v) {
    $stmt->execute($v);
}

// Paramètres
$params = [
    ['objectif_financier', '1000000'],
    ['message_accueil_fr', 'Au Sénégal, les lois contre les personnes LGBT se durcissent. Des personnes perdent leur emploi, leur famille, leur liberté. Ensemble, agissons maintenant.'],
    ['message_accueil_en', 'In Senegal, laws against LGBT people are tightening. People are losing their jobs, their families, their freedom. Together, let\'s act now.'],
    ['presentation_orphelinat_fr', 'Aide LGBT Sénégal est une initiative de solidarité internationale visant à apporter un soutien concret — financier, juridique et psychologique — aux personnes LGBT au Sénégal qui font face à des persécutions croissantes. Chaque don permet d\'offrir un refuge, une aide alimentaire, un soutien légal ou un billet de sortie vers un pays sûr.'],
    ['presentation_orphelinat_en', 'LGBT Aid Senegal is an international solidarity initiative providing concrete financial, legal and psychological support to LGBT people in Senegal facing growing persecution. Every donation helps provide shelter, food aid, legal support or a ticket to a safe country.'],
    ['nom_orphelinat', 'Aide LGBT Sénégal'],
    ['devise', 'XAF'],
];

$stmt = $pdo->prepare("INSERT OR IGNORE INTO parametres_site (cle, valeur) VALUES (?,?)");
foreach ($params as $p) {
    $stmt->execute($p);
}

echo "Base de données initialisée avec succès.\n";

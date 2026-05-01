<?php
$titre = 'Aide LGBT Sénégal — Solidarité & Soutien';
$params = $data['params'] ?? [];
$lang = $_SESSION['lang'] ?? 'fr';
$msg_accueil = $lang === 'en' ? ($params['message_accueil_en'] ?? '') : ($params['message_accueil_fr'] ?? '');
$presentation = $lang === 'en' ? ($params['presentation_orphelinat_en'] ?? '') : ($params['presentation_orphelinat_fr'] ?? '');
$objectif = (float)($params['objectif_financier'] ?? 500000);
$devise = $params['devise'] ?? 'XAF';
require __DIR__ . '/layout/header.php';
?>

<!-- ===== HERO ===== -->
<section class="hero-section position-relative overflow-hidden">
    <div class="hero-overlay"></div>
    <div class="hero-bg" style="background-image: url('https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=1600&q=80')"></div>

    <div class="container position-relative z-2 py-5 text-center text-white">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="hero-icon animate-float mb-3">🏳️‍🌈</div>
                <h1 class="hero-title display-4 fw-bold mb-3" data-i18n="hero_titre">
                    Aide LGBT Sénégal
                </h1>
                <p class="hero-subtitle lead mb-4" data-i18n="hero_sous_titre">
                    Votre solidarité peut sauver une vie menacée par l'homophobie.
                </p>
                <div class="hero-verse p-3 rounded mb-4">
                    <em class="d-block">
                        "Partout dans le monde, des personnes LGBT sont persécutées, emprisonnées ou chassées de chez elles simplement pour ce qu'elles sont. Au Sénégal, la situation s'aggrave. Agissons ensemble."
                    </em>
                    <small class="text-warning mt-1 d-block">— Aide LGBT Sénégal</small>
                </div>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="index.php?page=don" class="btn btn-donate btn-lg px-5 py-3">
                        <i class="bi bi-heart-fill me-2"></i>
                        <span data-i18n="btn_donner_maintenant">Soutenir maintenant</span>
                    </a>
                    <a href="#progression" class="btn btn-outline-light btn-lg px-4 py-3">
                        <i class="bi bi-bar-chart-fill me-2"></i>
                        <span data-i18n="btn_progression">Voir la progression</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-wave">
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="var(--bg-body)"/>
        </svg>
    </div>
</section>

<!-- ===== STATISTIQUES ===== -->
<section class="stats-section py-5" id="progression">
    <div class="container">
        <div class="row g-4 justify-content-center text-center mb-5">
            <div class="col-6 col-md-3">
                <div class="stat-card p-4 rounded-3 h-100">
                    <div class="stat-icon mb-2"><i class="bi bi-cash-coin fs-2 text-warning"></i></div>
                    <div class="stat-number fw-bold" id="statMontant">
                        <?= number_format($data['montant_total'], 0, ',', ' ') ?> <?= $devise ?>
                    </div>
                    <div class="stat-label small" data-i18n="stat_collecte">Collecté</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card p-4 rounded-3 h-100">
                    <div class="stat-icon mb-2"><i class="bi bi-flag-fill fs-2 text-success"></i></div>
                    <div class="stat-number fw-bold">
                        <?= number_format($objectif, 0, ',', ' ') ?> <?= $devise ?>
                    </div>
                    <div class="stat-label small" data-i18n="stat_objectif">Objectif</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card p-4 rounded-3 h-100">
                    <div class="stat-icon mb-2"><i class="bi bi-people-fill fs-2 text-info"></i></div>
                    <div class="stat-number fw-bold"><?= $data['nombre_contributeurs'] ?></div>
                    <div class="stat-label small" data-i18n="stat_donateurs">Donateurs</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card p-4 rounded-3 h-100">
                    <div class="stat-icon mb-2"><i class="bi bi-percent fs-2 text-danger"></i></div>
                    <div class="stat-number fw-bold"><?= $data['pourcentage'] ?>%</div>
                    <div class="stat-label small" data-i18n="stat_atteint">Atteint</div>
                </div>
            </div>
        </div>

        <!-- Barre de progression -->
        <div class="progress-section p-4 rounded-3">
            <div class="d-flex justify-content-between mb-2">
                <span class="fw-semibold" data-i18n="progression_label">Progression vers l'objectif</span>
                <span class="text-warning fw-bold"><?= $data['pourcentage'] ?>%</span>
            </div>
            <div class="progress" style="height: 20px; border-radius: 10px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated progress-bar-rainbow"
                     role="progressbar"
                     style="width: <?= $data['pourcentage'] ?>%"
                     aria-valuenow="<?= $data['pourcentage'] ?>"
                     aria-valuemin="0" aria-valuemax="100">
                </div>
            </div>
            <p class="text-body-readable small mt-2 text-center" data-i18n="progression_aide">
                Aidez-nous à atteindre notre objectif. Chaque contribution sauve des vies !
            </p>
        </div>
    </div>
</section>

<!-- ===== PRÉSENTATION DE LA CAUSE ===== -->
<section class="orphelinat-section py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="section-badge mb-3">
                    <i class="bi bi-megaphone me-2"></i>
                    <span data-i18n="badge_orphelinat">Notre mission</span>
                </div>
                <h2 class="section-title mb-4" data-i18n-placeholder="params_nom_orphelinat">
                    <?= htmlspecialchars($params['nom_orphelinat'] ?? 'Aide LGBT Sénégal') ?>
                </h2>
                <p class="text-body-readable lead mb-4" data-i18n-placeholder="params_presentation">
                    <?= htmlspecialchars($presentation) ?>
                </p>
                <a href="index.php?page=don" class="btn btn-donate px-4 py-2">
                    <i class="bi bi-heart me-2"></i>
                    <span data-i18n="btn_soutenir">Soutenir la cause</span>
                </a>
            </div>
            <div class="col-lg-6">
                <!-- Carousel photos solidarité -->
                <div id="carouselOrphelinat" class="carousel slide rounded-4 overflow-hidden shadow-lg" data-bs-ride="carousel" data-bs-interval="3500">
                    <div class="carousel-indicators">
                        <?php for ($i = 0; $i < 8; $i++): ?>
                        <button type="button" data-bs-target="#carouselOrphelinat" data-bs-slide-to="<?= $i ?>" <?= $i === 0 ? 'class="active" aria-current="true"' : '' ?> aria-label="Slide <?= $i+1 ?>"></button>
                        <?php endfor; ?>
                    </div>
                    <div class="carousel-inner" style="max-height:400px;">
                        <?php
                        $lgbtImages = [
                            ['src' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=800&q=80', 'alt' => 'Solidarité et soutien LGBT'],
                            ['src' => 'https://images.unsplash.com/photo-1573164713988-8665fc963095?w=800&q=80', 'alt' => 'Mains unies pour la solidarité'],
                            ['src' => 'https://images.unsplash.com/photo-1593341646782-e0b495cff86d?w=800&q=80', 'alt' => 'Ensemble contre l\'homophobie'],
                            ['src' => 'https://images.unsplash.com/photo-1582213782179-e316b12d3ad0?w=800&q=80', 'alt' => 'Communauté et soutien'],
                            ['src' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=800&q=80', 'alt' => 'Marchons ensemble'],
                            ['src' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=800&q=80', 'alt' => 'Aide et solidarité'],
                            ['src' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=800&q=80', 'alt' => 'Soutien entre personnes'],
                            ['src' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?w=800&q=80', 'alt' => 'Courage et solidarité'],
                        ];
                        foreach ($lgbtImages as $idx => $img): ?>
                        <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                            <img src="<?= $img['src'] ?>" class="d-block w-100" alt="<?= htmlspecialchars($img['alt']) ?>"
                                 style="object-fit:cover;height:400px;">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselOrphelinat" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselOrphelinat" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TÉMOIGNAGES ===== -->
<section class="spirituelle-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge mb-3 mx-auto">
                <i class="bi bi-chat-quote me-2"></i>
                <span data-i18n="badge_parole">Témoignages</span>
            </div>
            <h2 class="section-title" data-i18n="titre_spirituel">Ils souffrent. Ils ont besoin de vous.</h2>
            <p class="text-body-readable mt-2">Des voix réelles de personnes LGBT qui subissent la persécution aujourd'hui.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $temoignages = [
                [
                    'fr' => 'Perdre mon emploi, ma famille et mon logement en une seule journée parce que j\'ai été découvert... J\'avais 24 ans et je me suis retrouvé à la rue. Sans votre aide, je n\'aurais jamais pu reconstruire ma vie.',
                    'ref_fr' => '— Kwame O., Ghana',
                    'en' => 'Losing my job, my family and my home in one day because I was found out... I was 24 and suddenly homeless. Without your help, I could never have rebuilt my life.',
                    'ref_en' => '— Kwame O., Ghana',
                    'icon' => 'bi-person-heart',
                ],
                [
                    'fr' => 'Après la nouvelle loi, je ne pouvais plus travailler ni sortir sans risquer d\'être arrêté. Vos dons ont financé mon billet pour quitter le pays et commencer une nouvelle vie en sécurité.',
                    'ref_fr' => '— Aliou D., Sénégal',
                    'en' => 'After the new law, I couldn\'t work or go out without risking arrest. Your donations funded my ticket to leave the country and start a new life safely.',
                    'ref_en' => '— Aliou D., Senegal',
                    'icon' => 'bi-shield-x',
                ],
                [
                    'fr' => 'Ma famille m\'a mis à la porte à 17 ans. Pendant deux ans, j\'ai vécu dans la peur et la misère. L\'aide que j\'ai reçue de cette organisation m\'a littéralement sauvé la vie.',
                    'ref_fr' => '— Mariam K., Ouganda',
                    'en' => 'My family threw me out at 17. For two years I lived in fear and poverty. The help I received from this organization literally saved my life.',
                    'ref_en' => '— Mariam K., Uganda',
                    'icon' => 'bi-house-x',
                ],
                [
                    'fr' => 'J\'ai passé 6 mois en prison pour "comportement indécent". À ma sortie, je n\'avais plus rien. Les organisations comme la vôtre sont notre seule espérance dans ce monde qui nous rejette.',
                    'ref_fr' => '— Ibrahim S., Mauritanie',
                    'en' => 'I spent 6 months in prison for "indecent conduct". When I got out, I had nothing left. Organizations like yours are our only hope in a world that rejects us.',
                    'ref_en' => '— Ibrahim S., Mauritania',
                    'icon' => 'bi-lock',
                ],
            ];
            foreach ($temoignages as $t): ?>
            <div class="col-md-6 col-lg-3">
                <div class="verset-card p-4 rounded-3 h-100 text-center">
                    <div class="verset-icon mb-3"><i class="bi <?= $t['icon'] ?>"></i></div>
                    <blockquote class="verset-texte mb-2">
                        <em data-lang-fr="<?= htmlspecialchars($t['fr']) ?>"
                            data-lang-en="<?= htmlspecialchars($t['en']) ?>">
                            "<?= htmlspecialchars($t['fr']) ?>"
                        </em>
                    </blockquote>
                    <cite class="verset-ref d-block"
                          data-lang-fr="<?= htmlspecialchars($t['ref_fr']) ?>"
                          data-lang-en="<?= htmlspecialchars($t['ref_en']) ?>">
                        <?= htmlspecialchars($t['ref_fr']) ?>
                    </cite>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== APPEL À L'ACTION ===== -->
<section class="cta-section py-5 text-center">
    <div class="container">
        <div class="cta-box p-5 rounded-4">
            <h2 class="display-6 fw-bold mb-3" data-i18n="cta_titre">Votre solidarité peut tout changer</h2>
            <p class="cta-desc mb-4" data-i18n="cta_desc">
                Un simple don peut offrir un refuge, de la nourriture, un soutien juridique ou un billet de sortie à quelqu'un dont la vie est en danger à cause de son identité.
            </p>
            <a href="index.php?page=don" class="btn btn-donate btn-lg px-5 py-3">
                <i class="bi bi-heart-fill me-2"></i>
                <span data-i18n="btn_donner_maintenant">Soutenir maintenant</span>
            </a>
        </div>
    </div>
</section>

<!-- ===== SECTION PARTAGE ===== -->
<section class="partage-section py-5">
    <div class="container">
        <div class="cta-box p-4 p-md-5 rounded-4 text-center">
            <div class="section-badge mb-3 mx-auto">
                <i class="bi bi-share-fill me-2"></i>
                <span>Partager</span>
            </div>
            <h2 class="section-title mb-2">Partage pour aider même sans donner</h2>
            <p class="text-body-readable mb-4">
                Un simple partage peut toucher des centaines de personnes et changer une vie. Partagez maintenant !
            </p>
            <?php
            $shareUrl   = urlencode('https://sauverlgbt.zya.me/');
            $shareText  = urlencode('Soutenons les personnes LGBT au Sénégal qui souffrent à cause des lois répressives. Chaque don compte. 🏳️‍🌈');
            $whatsapp   = 'https://wa.me/?text=' . urlencode('Soutenons les personnes LGBT au Sénégal qui souffrent à cause des lois répressives. Chaque don compte. 🏳️‍🌈 https://sauverlgbt.zya.me/');
            $facebook   = 'https://www.facebook.com/sharer/sharer.php?u=' . $shareUrl;
            $telegram   = 'https://t.me/share/url?url=' . $shareUrl . '&text=' . $shareText;
            $tiktok     = 'https://www.tiktok.com/share?url=' . $shareUrl;
            ?>
            <div class="d-flex justify-content-center flex-wrap gap-3">
                <a href="<?= $whatsapp ?>" target="_blank" rel="noopener noreferrer"
                   class="btn btn-share btn-share-whatsapp px-4 py-2">
                    <i class="bi bi-whatsapp me-2"></i>WhatsApp
                </a>
                <a href="<?= $facebook ?>" target="_blank" rel="noopener noreferrer"
                   class="btn btn-share btn-share-facebook px-4 py-2">
                    <i class="bi bi-facebook me-2"></i>Facebook
                </a>
                <a href="<?= $telegram ?>" target="_blank" rel="noopener noreferrer"
                   class="btn btn-share btn-share-telegram px-4 py-2">
                    <i class="bi bi-telegram me-2"></i>Telegram
                </a>
                <a href="<?= $tiktok ?>" target="_blank" rel="noopener noreferrer"
                   class="btn btn-share btn-share-tiktok px-4 py-2">
                    <i class="bi bi-tiktok me-2"></i>TikTok
                </a>
            </div>
            <p class="text-muted small mt-3 mb-0">
                <i class="bi bi-link-45deg me-1"></i>
                Lien : <a href="https://sauverlgbt.zya.me/" target="_blank" class="text-warning text-decoration-none">sauverlgbt.zya.me</a>
            </p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/layout/footer.php'; ?>

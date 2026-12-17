<?php
/**
 * DPS Map - Reusable State & Regional Map Layout Component
 * Part of DPS Map MPA Migration & Modularization
 * Loads from /data/regions_data.json
 */

$docRoot = $_SERVER['DOCUMENT_ROOT'] ?: __DIR__ . '/..';

// Load Centralized Regional JSON Data
$jsonPath = $docRoot . '/data/regions_data.json';
if (!file_exists($jsonPath)) {
    $jsonPath = __DIR__ . '/../data/regions_data.json';
}

$regionsData = json_decode(file_get_contents($jsonPath), true);
$regionKey = $regionKey ?? 'shan';
$region = $regionsData['regions'][$regionKey] ?? null;

if (!$region) {
    die("Region data for '$regionKey' not found.");
}

// Page Metadata
$pageTitle = $region['meta']['title'] ?? ($region['name']['en'] . " Map | DPS Map");
$pageDescription = $region['meta']['description'] ?? "";
$pageKeywords = $region['meta']['keywords'] ?? "";
$activeNav = $activeNav ?? "maps";

// Dynamic Footer Credit Defaults
$lastModifiedDate = $lastModifiedDate ?? "25th Sept 2026";
$lastModifiedBy   = $lastModifiedBy ?? "Caleb Jawa Hkun";

// Prepare Random 6 Regional Destinations (excluding current region)
$regionalPool = $regionsData['regionalPool'] ?? [];
$filteredPool = array_filter($regionalPool, function($item) use ($regionKey, $region) {
    $itemUrl = strtolower($item['url'] ?? '');
    return strpos($itemUrl, '/' . $regionKey . '/') === false && strpos($itemUrl, '/' . strtolower($region['name']['en']) . '/') === false;
});
// Re-index array and shuffle for randomized selection on each page load
$filteredPool = array_values($filteredPool);
shuffle($filteredPool);
$selectedRegional = array_slice($filteredPool, 0, 6);

// Build Extra Head Styles
$extraHeadStyles = <<<'HTML'
<style>
/* ==========================================================================
   PAGE-SPECIFIC STYLES - STATE & REGION MAP TEMPLATE
   ========================================================================== */
.region-hero {
    position: relative;
    background: linear-gradient(120deg, #0b1f3a 0%, #1e40af 100%);
    color: #ffffff;
    padding: 55px 0 45px;
    text-align: center;
}
.region-hero .eyebrow {
    display: inline-block;
    padding: 0.4rem 0.9rem;
    color: #93c5fd;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 9999px;
    font-size: 0.8rem;
    font-weight: 750;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 0.8rem;
}
.region-hero h1 {
    font-size: clamp(2rem, 4.2vw, 3.1rem);
    line-height: 1.15;
    margin-bottom: 0.8rem;
    font-weight: 800;
}
.region-hero p {
    color: #dbeafe;
    max-width: 760px;
    margin: 0 auto;
    font-size: 1.05rem;
    line-height: 1.6;
}

.region-main-section {
    padding: 55px 0 70px;
    background: var(--white, #ffffff);
}
.region-grid {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    gap: 36px;
    align-items: start;
}

.region-about-box h2 {
    color: var(--navy, #0b1f3a);
    font-size: clamp(1.6rem, 2.8vw, 2.2rem);
    margin-bottom: 1rem;
    font-weight: 750;
}
.region-about-box p {
    color: var(--text-light, #6b7280);
    font-size: 0.98rem;
    line-height: 1.7;
    margin-bottom: 1rem;
}

.region-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-top: 1.8rem;
}
.region-stat-card {
    background: var(--surface, #f6f8fb);
    border: 1px solid var(--line, #dce3ec);
    border-radius: var(--radius, 14px);
    padding: 1.2rem 0.8rem;
    text-align: center;
    box-shadow: 0 4px 12px rgba(11, 31, 58, 0.03);
}
.region-stat-card h3 {
    font-size: 1.75rem;
    color: var(--primary-blue, #1e40af);
    font-weight: 800;
    margin-bottom: 0.25rem;
}
.region-stat-card p {
    color: var(--text-light, #6b7280);
    font-size: 0.85rem;
    margin: 0;
    font-weight: 600;
}

.region-download-card {
    background: #ffffff;
    border: 1px solid var(--line, #dce3ec);
    border-radius: var(--radius, 14px);
    box-shadow: var(--shadow, 0 16px 45px rgba(11, 31, 58, 0.08));
    padding: 24px;
}
.region-download-card img.preview-img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid var(--line, #dce3ec);
    margin-bottom: 1.1rem;
    background: #f8fafc;
}
.region-download-card h3 {
    color: var(--navy, #0b1f3a);
    font-size: 1.25rem;
    margin-bottom: 0.5rem;
    font-weight: 750;
}
.region-download-card > p.intro {
    color: var(--text-light, #6b7280);
    font-size: 0.9rem;
    margin-bottom: 0.9rem;
    line-height: 1.5;
}

.region-steps-list {
    counter-reset: step;
    margin: 1rem 0;
    list-style: none;
}
.region-steps-list li {
    counter-increment: step;
    display: flex;
    gap: 0.85rem;
    align-items: flex-start;
    margin-bottom: 0.75rem;
    font-size: 0.92rem;
    color: var(--text-dark, #1f2937);
    line-height: 1.45;
}
.region-steps-list li::before {
    content: counter(step);
    flex-shrink: 0;
    width: 1.6rem;
    height: 1.6rem;
    border-radius: 9999px;
    background: var(--primary-blue, #1e40af);
    color: #ffffff;
    font-size: 0.8rem;
    font-weight: 750;
    display: flex;
    align-items: center;
    justify-content: center;
}

.region-price-tag {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--surface, #f6f8fb);
    border: 1px solid var(--line, #dce3ec);
    border-radius: 8px;
    padding: 0.75rem 1.1rem;
    font-weight: 750;
    color: var(--primary-blue, #1e40af);
    font-size: 1.1rem;
    margin-top: 0.8rem;
}
.region-price-tag span.label {
    font-weight: 600;
    color: var(--text-light, #6b7280);
    font-size: 0.88rem;
}

.region-download-btn {
    display: block;
    width: 100%;
    padding: 0.85rem 1.5rem;
    background: var(--primary-blue, #1e40af);
    color: #ffffff;
    font-weight: 750;
    text-align: center;
    border-radius: 8px;
    text-decoration: none;
    margin-top: 1.1rem;
    transition: background 0.2s ease, transform 0.2s ease;
    box-shadow: 0 4px 12px rgba(30, 64, 175, 0.2);
}
.region-download-btn:hover {
    background: #173787;
    transform: translateY(-2px);
    color: #ffffff;
}

/* Landmarks / Highlights Section */
.region-landmarks-section {
    padding: 60px 0;
    background: var(--surface, #f6f8fb);
    border-top: 1px solid var(--line, #dce3ec);
}
.region-landmarks-heading {
    text-align: center;
    max-width: 720px;
    margin: 0 auto 36px;
}
.region-landmarks-heading h2 {
    font-size: clamp(1.6rem, 2.8vw, 2.1rem);
    color: var(--navy, #0b1f3a);
    margin-bottom: 0.5rem;
    font-weight: 750;
}
.region-landmarks-heading p {
    color: var(--text-light, #6b7280);
    font-size: 0.95rem;
}

.region-landmarks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.25rem;
}
.region-landmark-card {
    background: #ffffff;
    border: 1px solid var(--line, #dce3ec);
    border-radius: 12px;
    padding: 1.4rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.region-landmark-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(11, 31, 58, 0.06);
}
.region-landmark-card h3 {
    color: var(--primary-blue, #1e40af);
    font-size: 1.1rem;
    margin-bottom: 0.45rem;
    font-weight: 700;
}
.region-landmark-card p {
    color: var(--text-light, #6b7280);
    font-size: 0.88rem;
    line-height: 1.6;
    margin: 0;
}

/* More Regional Maps Section */
.region-regional-section {
    padding: 60px 0;
    background: var(--white, #ffffff);
    border-top: 1px solid var(--line, #dce3ec);
}
.region-regional-heading {
    text-align: center;
    max-width: 720px;
    margin: 0 auto 32px;
}
.region-regional-heading span.badge {
    display: inline-block;
    padding: 0.35rem 0.85rem;
    color: var(--primary-blue, #1e40af);
    background: var(--sky, #eaf3ff);
    border-radius: 9999px;
    font-size: 0.78rem;
    font-weight: 750;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 0.6rem;
}
.region-regional-heading h2 {
    font-size: clamp(1.6rem, 2.8vw, 2.1rem);
    color: var(--navy, #0b1f3a);
    margin-bottom: 0.4rem;
    font-weight: 750;
}
.region-regional-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.25rem;
}
.region-regional-card {
    display: flex;
    flex-direction: column;
    justify-content: center;
    background: var(--surface, #f6f8fb);
    border: 1px solid var(--line, #dce3ec);
    border-radius: 12px;
    padding: 1.4rem 1.6rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    text-decoration: none;
}
.region-regional-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(11, 31, 58, 0.08);
    border-color: var(--primary-blue, #1e40af);
}
.region-regional-card strong {
    color: var(--navy, #0b1f3a);
    font-size: 1.08rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}
.region-regional-card span {
    color: var(--text-light, #6b7280);
    font-size: 0.82rem;
}

@media (max-width: 990px) {
    .region-grid {
        grid-template-columns: 1fr;
    }
    .region-regional-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 640px) {
    .region-stats-grid {
        grid-template-columns: 1fr;
    }
    .region-regional-grid {
        grid-template-columns: 1fr;
    }
}
</style>
HTML;

$extraHead = $extraHeadStyles . ($customExtraHead ?? "");

include $docRoot . '/components/header.php';
?>

<main id="main-content">
    <!-- HERO SECTION -->
    <section class="region-hero">
        <div class="container">
            <span class="eyebrow" data-en="<?= htmlspecialchars($region['hero']['eyebrow']['en'] ?? 'Region Map') ?>" data-my="<?= htmlspecialchars($region['hero']['eyebrow']['my'] ?? 'ဒေသန္တရမြေပုံ') ?>">
                <?= htmlspecialchars($region['hero']['eyebrow']['en'] ?? 'Region Map') ?>
            </span>
            <h1 data-en="<?= htmlspecialchars($region['hero']['title']['en']) ?>" data-my="<?= htmlspecialchars($region['hero']['title']['my']) ?>">
                <?= htmlspecialchars($region['hero']['title']['en']) ?>
            </h1>
            <p data-en="<?= htmlspecialchars($region['hero']['desc']['en']) ?>" data-my="<?= htmlspecialchars($region['hero']['desc']['my']) ?>">
                <?= htmlspecialchars($region['hero']['desc']['en']) ?>
            </p>
        </div>
    </section>

    <!-- ABOUT & DOWNLOAD SECTION -->
    <section class="region-main-section">
        <div class="container region-grid">
            <!-- Left: About & Stats -->
            <div class="region-about-box">
                <h2 data-en="<?= htmlspecialchars($region['about']['title']['en']) ?>" data-my="<?= htmlspecialchars($region['about']['title']['my']) ?>">
                    <?= htmlspecialchars($region['about']['title']['en']) ?>
                </h2>
                <?php foreach ($region['about']['paragraphs'] as $p): ?>
                    <p data-en="<?= htmlspecialchars($p['en']) ?>" data-my="<?= htmlspecialchars($p['my']) ?>">
                        <?= htmlspecialchars($p['en']) ?>
                    </p>
                <?php endforeach; ?>

                <?php if (!empty($region['about']['stats'])): ?>
                    <div class="region-stats-grid">
                        <?php foreach ($region['about']['stats'] as $st): ?>
                            <div class="region-stat-card">
                                <h3><?= htmlspecialchars($st['value']) ?></h3>
                                <p data-en="<?= htmlspecialchars($st['label']['en']) ?>" data-my="<?= htmlspecialchars($st['label']['my']) ?>">
                                    <?= htmlspecialchars($st['label']['en']) ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right: Download Card -->
            <div class="region-download-card">
                <img class="preview-img" src="<?= htmlspecialchars($region['download']['image']) ?>" alt="<?= htmlspecialchars($region['name']['en']) ?> Map Preview" onerror="this.src='<?= htmlspecialchars($region['download']['fallbackImage'] ?? '/assets/hero-map-BQqU1087.jpg') ?>'">
                <h3 data-en="<?= htmlspecialchars($region['download']['title']['en']) ?>" data-my="<?= htmlspecialchars($region['download']['title']['my']) ?>">
                    <?= htmlspecialchars($region['download']['title']['en']) ?>
                </h3>
                <p class="intro" data-en="<?= htmlspecialchars($region['download']['intro']['en']) ?>" data-my="<?= htmlspecialchars($region['download']['intro']['my']) ?>">
                    <?= htmlspecialchars($region['download']['intro']['en']) ?>
                </p>
                <ol class="region-steps-list">
                    <?php foreach ($region['download']['steps'] as $step): ?>
                        <li>
                            <span data-en="<?= htmlspecialchars($step['en']) ?>" data-my="<?= htmlspecialchars($step['my']) ?>">
                                <?= htmlspecialchars($step['en']) ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <div class="region-price-tag">
                    <span class="label" data-en="Price" data-my="ဈေးနှုန်း">Price</span>
                    <span><?= htmlspecialchars($region['download']['price'] ?? '25,000 MMK') ?></span>
                </div>
                <a href="<?= htmlspecialchars($region['download']['downloadUrl']) ?>" class="region-download-btn" data-en="Download <?= htmlspecialchars($region['name']['en']) ?> Map →" data-my="<?= htmlspecialchars($region['name']['my']) ?>မြေပုံ ဒေါင်းလုဒ်ရယူရန် →">
                    Download <?= htmlspecialchars($region['name']['en']) ?> Map →
                </a>
            </div>
        </div>
    </section>

    <!-- LANDMARKS / HIGHLIGHTS (If Present) -->
    <?php if (!empty($region['landmarks'])): ?>
        <section class="region-landmarks-section">
            <div class="container">
                <div class="region-landmarks-heading">
                    <h2 data-en="<?= htmlspecialchars($region['landmarksSectionTitle']['en'] ?? 'Key Highlights & Districts') ?>" data-my="<?= htmlspecialchars($region['landmarksSectionTitle']['my'] ?? 'အဓိကနေရာများနှင့် ခရိုင်များ') ?>">
                        <?= htmlspecialchars($region['landmarksSectionTitle']['en'] ?? 'Key Highlights & Districts') ?>
                    </h2>
                    <?php if (!empty($region['landmarksSectionIntro'])): ?>
                        <p data-en="<?= htmlspecialchars($region['landmarksSectionIntro']['en']) ?>" data-my="<?= htmlspecialchars($region['landmarksSectionIntro']['my']) ?>">
                            <?= htmlspecialchars($region['landmarksSectionIntro']['en']) ?>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="region-landmarks-grid">
                    <?php foreach ($region['landmarks'] as $lm): ?>
                        <article class="region-landmark-card">
                            <h3 data-en="<?= htmlspecialchars($lm['title']['en']) ?>" data-my="<?= htmlspecialchars($lm['title']['my']) ?>">
                                <?= htmlspecialchars($lm['title']['en']) ?>
                            </h3>
                            <p data-en="<?= htmlspecialchars($lm['desc']['en']) ?>" data-my="<?= htmlspecialchars($lm['desc']['my']) ?>">
                                <?= htmlspecialchars($lm['desc']['en']) ?>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- OPTIONAL UNIQUE SECTION HOOK -->
    <?php
    if (isset($extraContentBeforeRelated) && is_callable($extraContentBeforeRelated)) {
        $extraContentBeforeRelated($region);
    }
    ?>

    <!-- MORE REGIONAL MAPS (RANDOMIZED 6 DESTINATIONS) -->
    <section class="region-regional-section">
        <div class="container">
            <div class="region-regional-heading">
                <span class="badge" data-en="Discover Myanmar" data-my="မြန်မာပြည်ကို လေ့လာပါ">Discover Myanmar</span>
                <h2 data-en="More Regional Maps" data-my="အခြားဒေသန္တရမြေပုံများ">More Regional Maps</h2>
            </div>
            <div class="region-regional-grid">
                <?php foreach ($selectedRegional as $reg): ?>
                    <a href="<?= htmlspecialchars($reg['url']) ?>" class="region-regional-card">
                        <strong data-en="<?= htmlspecialchars($reg['name']['en']) ?>" data-my="<?= htmlspecialchars($reg['name']['my']) ?>">
                            <?= htmlspecialchars($reg['name']['en']) ?>
                        </strong>
                        <span data-en="<?= htmlspecialchars($reg['tag']['en']) ?>" data-my="<?= htmlspecialchars($reg['tag']['my']) ?>">
                            <?= htmlspecialchars($reg['tag']['en']) ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<script>
window.pageTranslations = {
    en: {
        pageTitle: <?= json_encode($region['meta']['title']) ?>
    },
    my: {
        pageTitle: <?= json_encode(($region['name']['my'] ?? '') . " မြေပုံ | DPS Map") ?>
    }
};
</script>

<?php
include $docRoot . '/components/footer.php';
?>

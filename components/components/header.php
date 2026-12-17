<?php
/**
 * DPS Map - Reusable Header Component
 * Part of DPS Map MPA Migration
 * Last Modified: 21st Sept 2026 by Caleb Jawa Hkun
 *
 * Update: replaced Google search forms with the custom DPS search box
 * (/search-box/search-box.css, search-box-suggestions.css, search-box.js).
 */

$title = isset($pageTitle) && !empty($pageTitle) 
    ? htmlspecialchars($pageTitle) 
    : 'DPS Map | Myanmar Maps, GIS Data and Surveying Since 1995';

$description = isset($pageDescription) && !empty($pageDescription) 
    ? htmlspecialchars($pageDescription) 
    : 'DPS Map provides accurate Myanmar maps, GIS data, address databases, field surveying, map plotting, GPS tracking, and printing services.';

$keywords = isset($pageKeywords) && !empty($pageKeywords) 
    ? htmlspecialchars($pageKeywords) 
    : 'Myanmar maps, GIS Myanmar, DPS Map, Yangon mapping, Surveying, Cartography';

$nav = isset($activeNav) ? strtolower($activeNav) : '';
$classes = isset($bodyClass) && !empty($bodyClass) ? ' ' . htmlspecialchars($bodyClass) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $description ?>">
    <meta name="keywords" content="<?= $keywords ?>">
    <meta name="google-site-verification" content="fLa8xgJoz3j8ameNlxUbDmu13GE2d0MSwVV3aD-rnwo">
    <title><?= $title ?></title>

    <!-- Favicons -->
    <link rel="icon" type="image/png" href="/assets/favicon/favicon-48x48.png">
    <link rel="apple-touch-icon" href="/assets/favicon/favicon-48x48.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Myanmar:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Global Stylesheet -->
    <link rel="stylesheet" href="/style.css?v=28">

    <!-- Custom Search Box -->
    <link rel="stylesheet" href="/search-box/search-box.css">
    <link rel="stylesheet" href="/search-box/search-box-suggestions.css">
    <script>
        window.DPSMapSearchConfig = {
            indexUrl: "/search-box/search-index.json",
            resultsUrl: "/search-box/search-results.html"
        };
    </script>
    <script src="/search-box/search-box.js" defer></script>

    <?php if (isset($extraHead) && !empty($extraHead)): ?>
        <?= $extraHead ?>
    <?php endif; ?>
</head>
<body class="<?= trim($classes) ?>">

    <a class="skip-link" href="#main-content">Skip to content</a>

    <!-- ================================
         ANNOUNCEMENT BAR
    ================================= -->
    <div class="announcement-bar">
        <div class="container announcement-content">
            <marquee behavior="scroll" direction="left" scrollamount="6">
                <span>WE ARE HIRING</span>
            </marquee>
        </div>
    </div>

    <!-- ================================
         SITE HEADER & NAVBAR
    ================================= -->
    <header class="site-header">
        <div class="container">
            <nav class="navbar" aria-label="Primary navigation">

                <!-- LOGO (Left) -->
                <a href="https://dpsmap.com/" class="logo" aria-label="DPS Map home">
                    <img src="/assets/logo-DYT2u1Kn.png" alt="DPS Map logo">
                    <span class="logo-text">
                        <strong>DPS Map</strong>
                        <small>Precision Cartography</small>
                    </span>
                </a>

                <!-- CENTERED NAVIGATION LINKS (Includes Mobile Search within dropdown) -->
                <ul class="nav-links" id="primary-menu">
                    <!-- SEARCH BAR (Mobile dropdown view only) -->
                    <li class="nav-search-mobile-item">
                        <form class="nav-search nav-search-mobile" id="siteSearchFormMobile" data-dps-search-form role="search">
                            <label class="sr-only" for="site-search-mobile">Search</label>
                            <input type="search" id="site-search-mobile" name="q" data-dps-search-input placeholder="Search..." data-i18n-placeholder="searchPlaceholder" autocomplete="off">
                            <button type="submit" aria-label="Search">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7"></circle>
                                    <line x1="16.65" y1="16.65" x2="21" y2="21"></line>
                                </svg>
                            </button>
                        </form>
                    </li>
                    <li>
                        <a href="https://dpsmap.com/" class="<?= ($nav === 'home' || $nav === 'index') ? 'active' : '' ?>" data-i18n="navHome">Home</a>
                    </li>
                    <li>
                        <a href="https://dpsmap.com/myanmar/" class="<?= ($nav === 'maps' || $nav === 'myanmar') ? 'active' : '' ?>" data-i18n="navMaps">Maps</a>
                    </li>
                    <li>
                        <a href="https://dpsmap.com/gis/" class="<?= ($nav === 'gis' || $nav === 'gis-service') ? 'active' : '' ?>" data-i18n="navGis">GIS Services</a>
                    </li>
                    <li>
                        <a href="https://dpsmap.com/industrial/" class="<?= ($nav === 'industrial' || $nav === 'industrial-zones') ? 'active' : '' ?>" data-i18n="navIndustrial">Industrial Zones</a>
                    </li>
                    <li>
                        <a href="https://dpsmap.com/map-download/" class="<?= ($nav === 'download' || $nav === 'map-download') ? 'active' : '' ?>" data-i18n="navDownload">Downloads</a>
                    </li>
                    <li>
                        <a href="https://dpsmap.com/about-us/" class="<?= ($nav === 'about' || $nav === 'about-us') ? 'active' : '' ?>" data-i18n="navAbout">About Us</a>
                    </li>
                </ul>

                <!-- RIGHT-ALIGNED UTILITIES (Desktop Search + Lang Switcher + Hamburger) -->
                <div class="nav-actions">
                    <!-- DESKTOP SEARCH BAR (Hidden on mobile/tablet) -->
                    <form class="nav-search nav-search-desktop" id="siteSearchForm" data-dps-search-form role="search">
                        <label class="sr-only" for="site-search">Search</label>
                        <input type="search" id="site-search" name="q" data-dps-search-input placeholder="Search..." data-i18n-placeholder="searchPlaceholder" autocomplete="off">
                        <button type="submit" aria-label="Search">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"></circle>
                                <line x1="16.65" y1="16.65" x2="21" y2="21"></line>
                            </svg>
                        </button>
                    </form>

                    <!-- LANGUAGE SWITCHER -->
                    <div class="language-switcher" role="group" aria-label="Language">
                        <button class="language-button" type="button" data-language="my" lang="my" aria-pressed="false">မြန်မာ</button>
                        <button class="language-button active" type="button" data-language="en" aria-pressed="true">EN</button>
                    </div>

                    <!-- MOBILE MENU BUTTON (SVG Icon) -->
                    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu" aria-label="Open menu">
                        <svg class="menu-toggle-icon icon-bars" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                        <svg class="menu-toggle-icon icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>

            </nav>
        </div>
    </header>
<?php
/**
 * DPS Map - Reusable Footer Component
 * Part of DPS Map MPA Migration
 * Dynamic Footer Credit Architecture
 */

// Dynamic Credit Variable Resolution
$footerYear       = $footerYear ?? date('Y');
$footerDeveloper  = $footerDeveloper ?? null;
$footerDevDate    = $footerDevDate ?? null;
$lastModifiedDate = $lastModifiedDate ?? '23rd Sept 2026';
$lastModifiedBy   = $lastModifiedBy ?? 'Caleb Jawa Hkun';
// Additional maintenance credit
$additionalDeveloper = $additionalDeveloper ?? 'Arr Mann Win Myint';
$additionalDate = $additionalDate ?? '5th Nov 2026';

if (!isset($customFooterCredit)) {
    $creditParts = ["© " . htmlspecialchars((string)$footerYear) . " DPS Map. All rights reserved."];
    
    if (!empty($footerDeveloper)) {
        $devStr = "Developed by " . htmlspecialchars((string)$footerDeveloper);
        if (!empty($footerDevDate)) {
            $devStr .= " on " . htmlspecialchars((string)$footerDevDate);
        }
        $creditParts[] = $devStr . ".";
    }
    
    if (!empty($lastModifiedDate)) {
        if (!empty($lastModifiedBy)) {
            $creditParts[] = "Last Modified: " . htmlspecialchars((string)$lastModifiedDate) . " by " . htmlspecialchars((string)$lastModifiedBy) . ".";
        } else {
            $creditParts[] = "Last Modified: " . htmlspecialchars((string)$lastModifiedDate) . ".";
        }
    }
    
    // ✅ ADD YOUR NEW CODE HERE
    if (!empty($additionalDeveloper)) {
        $updatedBy = "Updated";
    
        if (!empty($additionalDate)) {
            $updatedBy .= " on " . htmlspecialchars(
                (string)$additionalDate,
                ENT_QUOTES,
                'UTF-8'
            );
        }
    
        $updatedBy .= " by " . htmlspecialchars(
            (string)$additionalDeveloper,
            ENT_QUOTES,
            'UTF-8'
        ) . ".";
    
        $creditParts[] = $updatedBy;
    }

    
    $footerCreditText = implode(" ", $creditParts);
} else {
    $footerCreditText = htmlspecialchars((string)$customFooterCredit);
}
?>
    <!-- ================================
         SITE FOOTER
    ================================= -->
    <footer class="site-footer">
        <div class="container footer-brand-row">
            <div class="footer-brand">
                <a href="https://dpsmap.com/" class="logo logo-footer" aria-label="DPS Map home">
                    <img src="/assets/logo-DYT2u1Kn.png" alt="DPS Map logo">
                    <span class="logo-text">
                        <strong>DPS Map</strong>
                        <small>Precision Cartography</small>
                    </span>
                </a>
                <p data-i18n="footerDescription">
                    Myanmar mapping, GIS, address data, field surveying, design and printing since 1995.
                </p>
            </div>
        </div>

        <div class="container footer-links-grid">
            <!-- LEFT SIDE -->
            <div class="footer-side footer-side-left">
                <!-- MAIN PAGES -->
                <div class="footer-column">
                    <h3 data-i18n="footerMainPages">Main Pages</h3>
                    <ul>
                        <li><a href="https://dpsmap.com/" data-i18n="navHome">Home</a></li>
                        <li><a href="https://dpsmap.com/about-us/" data-i18n="navAbout">About Us</a></li>
                        <li><a href="https://dpsmap.com/gis/" data-i18n="navGis">GIS Services</a></li>
                        <li><a href="https://dpsmap.com/industrial/" data-i18n="navIndustrial">Industrial Zones</a></li>
                        <li><a href="https://dpsmap.com/valuedclients/" data-i18n="valuedClients">Valued Clients</a></li>
                        <li><a href="https://dpsmap.com/map-download/" data-i18n="navDownload">Downloads</a></li>
                        <li><a href="https://dpsmap.com/products/" data-i18n="allProducts">Products</a></li>
                        <li><a href="https://dpsmap.com/contact/" data-i18n="contactUs">Contact Us</a></li>
                    </ul>
                </div>

                <!-- MYANMAR MAPS -->
                <div class="footer-column">
                    <h3 data-i18n="footerMyanmarMaps">Myanmar &amp; Major Map Pages</h3>
                    <ul>
                        <li><a href="https://dpsmap.com/myanmar/">Myanmar</a></li>
                        <li><a href="https://dpsmap.com/yangon/">Yangon</a></li>
                        <li><a href="https://dpsmap.com/mandalay/">Mandalay</a></li>
                        <li><a href="https://dpsmap.com/naypyitaw/">Naypyitaw</a></li>
                        <li><a href="https://dpsmap.com/districts/">Districts</a></li>
                        <li><a href="https://dpsmap.com/administrative-boundaries/">Administrative Boundaries</a></li>
                        <li><a href="https://dpsmap.com/shan/">Shan</a></li>
                        <li><a href="https://dpsmap.com/kachin/">Kachin</a></li>
                        <li><a href="https://dpsmap.com/kayah/">Kayah</a></li>
                        <li><a href="https://dpsmap.com/rakhine/">Rakhine</a></li>
                        <li><a href="https://dpsmap.com/chin/">Chin</a></li>
                        <li><a href="https://dpsmap.com/mon/">Mon</a></li>
                        <li><a href="https://dpsmap.com/bago/">Bago</a></li>
                        <li><a href="https://dpsmap.com/sagaing/">Sagaing</a></li>
                        <li><a href="https://dpsmap.com/magway/">Magway</a></li>
                        <li><a href="https://dpsmap.com/ayeyarwaddy/">Ayeyarwaddy</a></li>
                    </ul>
                </div>

                <!-- POPULAR CITY -->
                <div class="footer-column">
                    <h3 data-i18n="footerPopularCity">Popular City &amp; Tourist Maps</h3>
                    <ul>
                        <li><a href="https://dpsmap.com/taunggyi/">Taunggyi</a></li>
                        <li><a href="https://dpsmap.com/pyinoolwin/">Pyin Oo Lwin</a></li>
                        <li><a href="https://dpsmap.com/bagan/">Bagan</a></li>
                        <li><a href="https://dpsmap.com/inlay/">Inle</a></li>
                        <li><a href="https://dpsmap.com/amarapura/">Amarapura</a></li>
                        <li><a href="https://dpsmap.com/mawlamying/">Mawlamyine</a></li>
                        <li><a href="https://dpsmap.com/mrauku/">Mrauk U</a></li>
                        <li><a href="https://dpsmap.com/sittwe/">Sittwe</a></li>
                        <li><a href="https://dpsmap.com/kyaiktiyo/">Kyaiktiyo</a></li>
                        <li><a href="https://dpsmap.com/touristmap/">Tourist Map</a></li>
                    </ul>
                </div>

                <!-- GIS RESOURCES -->
                <div class="footer-column">
                    <h3 data-i18n="footerGisResources">Map &amp; GIS Resources</h3>
                    <ul>
                        <li><a href="https://dpsmap.com/housenumbermap/">House Number Map</a></li>
                        <li><a href="https://dpsmap.com/yangonbusservice/">Yangon Bus Service</a></li>
                        <li><a href="https://dpsmap.com/mapbox-busstop/">Bus Stop Map</a></li>
                        <li><a href="https://dpsmap.com/populationmap/">Population Map</a></li>
                        <li><a href="https://dpsmap.com/mapdir/">Map Directory</a></li>
                        <li><a href="https://dpsmap.com/carto/">Carto Map</a></li>
                        <li><a href="https://dpsmap.com/permittedarea/">Permitted Area</a></li>
                    </ul>
                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="footer-side footer-side-right">
                <!-- SERVICES -->
                <div class="footer-column">
                    <h3 data-i18n="footerServices">Services</h3>
                    <ul>
                        <li><a href="https://dpsmap.com/gis/">GIS Services</a></li>
                        <li><a href="https://dpsmap.com/printing-services/">Printing Services</a></li>
                        <li><a href="https://dpsmap.com/mapplotting/">Map Plotting</a></li>
                        <li><a href="https://dpsmap.com/gps/">GPS</a></li>
                        <li><a href="https://dpsmap.com/tracking/">Tracking</a></li>
                        <li><a href="https://dpsmap.com/website-services/">Website Services</a></li>
                        <li><a href="https://dpsmap.com/form105/">Form 105</a></li>
                    </ul>
                </div>

                <!-- PRODUCTS & DOWNLOADS -->
                <div class="footer-column">
                    <h3 data-i18n="footerProductsDownloads">Products &amp; Downloads</h3>
                    <ul>
                        <li><a href="https://dpsmap.com/products/">All Products</a></li>
                        <li><a href="https://dpsmap.com/map-download/">Map Download</a></li>
                        <li><a href="https://dpsmap.com/onlinemapshop/">Online Map Shop</a></li>
                        <li><a href="https://dpsmap.com/map-soft-copy/">Map Soft Copy</a></li>
                        <li><a href="https://dpsmap.com/shop/">Shop</a></li>
                    </ul>
                </div>

                <!-- COMPANY -->
                <div class="footer-column">
                    <h3 data-i18n="footerCompany">Company</h3>
                    <ul>
                        <li><a href="https://dpsmap.com/about-us/">About Us</a></li>
                        <li><a href="https://dpsmap.com/valuedclients/">Valued Clients</a></li>
                        <li><a href="https://dpsmap.com/contact/">Contact Us</a></li>
                        <li><a href="https://dpsmap.com/jobs/">Jobs</a></li>
                        <li><a href="https://dpsmap.com/wearehiring/">We Are Hiring</a></li>
                        <li><a href="https://dpsmap.com/privacy-and-policy/">Privacy Policy</a></li>
                        <li><a href="https://dpsmap.com/termsandconditions">Terms &amp; Conditions</a></li>
                    </ul>
                </div>

                <!-- CONTACT DPS MAP -->
                <div class="footer-contact-card">
                    <h3 data-i18n="contactDpsMap">Contact DPS Map</h3>
                    <address>
                        <span>Rm: 307, Yae Kyaw Complex, Pazundaung Township, Yangon</span>
                        <a href="tel:+959774204020">+95 (09) 774 204 020</a>
                        <a href="tel:+959775204020">+95 (09) 775 204 020</a>
                        <a href="mailto:dm@dpsmap.com">dm@dpsmap.com</a>
                    </address>
                </div>
            </div>
        </div>

        <!-- FOOTER BOTTOM ROW -->
        <div class="container footer-bottom">
            <span><?php echo $footerCreditText; ?></span>
            <div style="display: flex; gap: 16px; align-items: center;">
                <a href="https://dpsmap.com/termsandconditions" data-i18n="termsandconditions">Terms &amp; Conditions</a>
                <a href="https://dpsmap.com/pages/privacy-and-policy/" data-i18n="privacy">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <!-- =================================
         FLOATING VIBER CONTACT BUTTON
    ================================= -->
    <a href="viber://chat?number=%2B959775204020" class="viber-float" aria-label="DPS ကိုဆက်သွယ်ရန်" title="DPS ကိုဆက်သွယ်ရန်">
        <svg class="viber-float-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M17.6 2.1C14.5.5 9.5.4 6.4 2.1 3.1 3.8 1.4 7.2 1.5 11.2c.1 3.1 1.3 6 3.5 8.1l-.8 3.1c-.1.5.4.9.9.7l3.1-1.5c1.5.5 3.1.8 4.8.8 3.8 0 7.2-1.5 9.1-4.6 1.8-3 1.8-8.2.1-11.3-1-1.8-2.6-3.4-4.6-4.4zm-1.3 14.3c-.4.4-1 .6-1.6.5-2.1-.5-4.2-1.5-5.9-3-1.7-1.5-3-3.4-3.8-5.4-.2-.6-.1-1.2.3-1.7l1-1c.3-.3.8-.3 1.1 0l1.5 1.7c.3.3.3.8 0 1.1l-.6.6c-.1.1-.2.3-.1.5.5 1 1.2 1.9 2 2.6.8.8 1.7 1.4 2.7 1.8.2.1.4 0 .5-.1l.6-.7c.3-.3.8-.4 1.1-.1l1.8 1.5c.4.4.4.9 0 1.3l-.6.4zm-1.5-8.6c-.2 0-.4-.2-.4-.4 0-.2-.1-.5-.2-.7-.1-.2-.3-.4-.5-.6-.2-.2-.4-.3-.7-.4-.2-.1-.5-.1-.7-.1-.2 0-.4-.2-.4-.4s.2-.4.4-.4c.3 0 .6.1.9.2.3.1.6.3.8.5.2.2.4.5.5.8.1.3.2.6.2.9 0 .2-.1.4-.4.4zm2 0c-.2 0-.4-.2-.4-.4 0-.7-.1-1.3-.4-1.9-.3-.6-.6-1.1-1.1-1.5-.5-.4-1-.7-1.6-.9-.6-.2-1.2-.2-1.8-.2-.2 0-.4-.2-.4-.4s.2-.4.4-.4c.7 0 1.4.1 2 .3.7.2 1.3.6 1.8 1.1.5.5.9 1.1 1.2 1.8.3.7.4 1.4.4 2.1 0 .2-.1.4-.4.4zm1.9 0c-.2 0-.4-.2-.4-.4 0-1-.2-2-.6-2.9-.4-.9-1-1.7-1.7-2.3-.7-.6-1.6-1.1-2.5-1.4-1-.3-2-.4-3-.3-.2 0-.4-.1-.4-.4 0-.2.1-.4.4-.4 1.1-.1 2.2 0 3.3.3 1.1.3 2 .8 2.9 1.5.8.7 1.5 1.6 1.9 2.6.5 1 .7 2.2.7 3.3 0 .2-.2.4-.4.4z"/>
        </svg>
        <span class="viber-float-text" data-i18n="contactDps">DPS ကိုဆက်သွယ်ရန်</span>
    </a>
    
        <!-- ================================
         STATCOUNTER CODE
    ================================= -->
    <script type="text/javascript">
        var sc_project = 310175;
        var sc_invisible = 0;
        var sc_security = "df515d3d";
        var scJsHost = "https://";
    </script>
    <script type="text/javascript" src="https://www.statcounter.com/counter/counter.js" async></script>
    <noscript>
        <div class="statcounter">
            <a title="Web Analytics" href="https://statcounter.com/" target="_blank">
                <img class="statcounter" src="https://c.statcounter.com/310175/0/df515d3d/0/" alt="Web Analytics" referrerpolicy="no-referrer-when-downgrade">
            </a>
        </div>
    </noscript>
    <!-- End of Statcounter Code -->

    <!-- ================================
         GLOBAL SCRIPTS & I18N
    ================================= -->
    <script>
    /* =================================
       TRANSLATIONS DICTIONARY
    ================================= */
    const defaultTranslations = {
        en: {
            announcementNews: "Explore all types of maps at DPS and get 10% OFF with code DPS2026 until September 20, 2026. 🗺️🎁",
            contactDps: "Contact DPS",
            navHome: "Home",
            navMaps: "Maps",
            navGis: "GIS Services",
            navIndustrial: "Industrial Zones",
            navDownload: "Downloads",
            navAbout: "About Us",
            searchPlaceholder: "Search...",
            footerDescription: "Myanmar mapping, GIS, address data, field surveying, design and printing since 1995.",
            footerMainPages: "Main Pages",
            footerMyanmarMaps: "Myanmar & Major Map Pages",
            footerPopularCity: "Popular City & Tourist Maps",
            footerGisResources: "Map & GIS Resources",
            footerServices: "Services",
            footerProductsDownloads: "Products & Downloads",
            footerCompany: "Company",
            contactDpsMap: "Contact DPS Map",
            termsandconditions: "Terms & Conditions",
            privacy: "Privacy Policy",
            allProducts: "Products",
            freeMapDownload: "Map Download",
            valuedClients: "Valued Clients",
            contactUs: "Contact Us"
        },
        my: {
            announcementNews: "DPS မှာ မြေပုံအမျိုးအစားမျိုးစုံ ရရှိနိုင်ပြီး DPS2026Code အသုံးပြု၍ စက်တင်ဘာ ၂၀ ရက်နေ့အထိ 10% Discountရယူလိုက်ပါ။ 🗺️🎁",
            contactDps: "DPS ကိုဆက်သွယ်ရန်",
            navHome: "ပင်မစာမျက်နှာ",
            navMaps: "မြေပုံများ",
            navGis: "GIS ဝန်ဆောင်မှု",
            navIndustrial: "စက်မှုဇုန်များ",
            navDownload: "ဒေါင်းလုဒ်",
            navAbout: "ကျွန်ုပ်တို့အကြောင်း",
            searchPlaceholder: "ရှာဖွေရန်...",
            footerDescription: "၁၉၉၅ ခုနှစ်မှစ၍ မြန်မာနိုင်ငံအတွက် မြေပုံ၊ GIS၊ လိပ်စာဒေတာ၊ ကွင်းဆင်းတိုင်းတာရေး၊ ဒီဇိုင်းနှင့် ပုံနှိပ်ဝန်ဆောင်မှုများ။",
            footerMainPages: "ပင်မစာမျက်နှာများ",
            footerMyanmarMaps: "မြန်မာနိုင်ငံနှင့် အဓိကမြေပုံများ",
            footerPopularCity: "ထင်ရှားသောမြို့နှင့် ခရီးသွားမြေပုံများ",
            footerGisResources: "မြေပုံနှင့် GIS အရင်းအမြစ်များ",
            footerServices: "ဝန်ဆောင်မှုများ",
            footerProductsDownloads: "ထုတ်ကုန်များနှင့် ဒေါင်းလုဒ်များ",
            footerCompany: "ကုမ္ပဏီ",
            contactDpsMap: "DPS Map သို့ ဆက်သွယ်ရန်",
            termsandconditions: "စည်းမျဉ်းစည်းကမ်းများ",
            privacy: "ကိုယ်ရေးအချက်အလက် မူဝါဒ",
            allProducts: "ထုတ်ကုန်များ",
            freeMapDownload: "မြေပုံဒေါင်းလုဒ်",
            valuedClients: "လူကြီးမင်းများ",
            contactUs: "ဆက်သွယ်ရန်"
        }
    };

    /* Merge with page-specific translations if declared */
    const translations = typeof pageTranslations !== 'undefined' 
        ? {
            en: { ...defaultTranslations.en, ...(pageTranslations.en || {}) },
            my: { ...defaultTranslations.my, ...(pageTranslations.my || {}) }
          }
        : defaultTranslations;

    let currentLanguage = localStorage.getItem("dps-language") || "en";

    function translate(language) {
        currentLanguage = translations[language] ? language : "en";
        const dictionary = translations[currentLanguage];
        document.documentElement.lang = currentLanguage;
        document.body.classList.toggle("myanmar-language", currentLanguage === "my");

        /* Translate elements with data-i18n */
        document.querySelectorAll("[data-i18n]").forEach(element => {
            const key = element.dataset.i18n;
            if (dictionary[key]) {
                element.textContent = dictionary[key];
            }
        });

        /* Translate placeholder */
        document.querySelectorAll("[data-i18n-placeholder]").forEach(element => {
            const key = element.dataset.i18nPlaceholder;
            if (dictionary[key]) {
                element.placeholder = dictionary[key];
            }
        });

        /* Translate elements with data-en and data-my */
        document.querySelectorAll("[data-en]").forEach(element => {
            const text = element.getAttribute("data-" + currentLanguage);
            if (text) {
                if (element.tagName === "INPUT" || element.tagName === "TEXTAREA") {
                    element.placeholder = text;
                } else {
                    element.textContent = text;
                }
            }
        });

        /* Update Language Buttons */
        document.querySelectorAll("[data-language]").forEach(button => {
            const active = button.dataset.language === currentLanguage;
            button.classList.toggle("active", active);
            button.setAttribute("aria-pressed", String(active));
        });

        localStorage.setItem("dps-language", currentLanguage);
    }

    /* Language button click events */
    document.querySelectorAll("[data-language]").forEach(button => {
        button.addEventListener("click", () => {
            translate(button.dataset.language);
        });
    });

    /* =================================
       MOBILE HAMBURGER MENU
    ================================= */
    const menuToggle = document.querySelector(".menu-toggle");
    const primaryMenu = document.getElementById("primary-menu");

    if (menuToggle && primaryMenu) {
        menuToggle.addEventListener("click", (e) => {
            e.stopPropagation();
            const open = menuToggle.getAttribute("aria-expanded") === "true";
            menuToggle.setAttribute("aria-expanded", String(!open));
            menuToggle.setAttribute("aria-label", open ? "Open menu" : "Close menu");
            primaryMenu.classList.toggle("open", !open);
        });

        /* Close when clicking links */
        primaryMenu.querySelectorAll("a").forEach(link => {
            link.addEventListener("click", () => {
                primaryMenu.classList.remove("open");
                menuToggle.setAttribute("aria-expanded", "false");
                menuToggle.setAttribute("aria-label", "Open menu");
            });
        });

        /* Close when clicking outside */
        document.addEventListener("click", (event) => {
            if (!event.target.closest(".navbar") && primaryMenu.classList.contains("open")) {
                primaryMenu.classList.remove("open");
                menuToggle.setAttribute("aria-expanded", "false");
                menuToggle.setAttribute("aria-label", "Open menu");
            }
        });

        /* Reset on window resize */
        window.addEventListener("resize", () => {
            if (window.innerWidth > 1060 && primaryMenu.classList.contains("open")) {
                primaryMenu.classList.remove("open");
                menuToggle.setAttribute("aria-expanded", "false");
                menuToggle.setAttribute("aria-label", "Open menu");
            }
        });
    }

    /* =================================
       DIRECT GOOGLE SEARCH HANDLERS
    ================================= */
    document.querySelectorAll(".nav-search").forEach(form => {
        form.addEventListener("submit", (event) => {
            event.preventDefault();
            const input = form.querySelector("input[type='search'], input[name='q']");
            const query = input ? input.value.trim() : "";
            if (!query) {
                if (input) input.focus();
                return;
            }
            const googleQuery = "site:dpsmap.com " + query;
            const googleSearchUrl = "https://www.google.com/search?q=" + encodeURIComponent(googleQuery);
            window.location.href = googleSearchUrl;
        });
    });

    /* Initialize language */
    translate(currentLanguage);
    </script>



</body>

</html>

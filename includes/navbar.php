<!-- Google Fonts (Playfair Display & Poppins) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* ------------------------------------------------------------- */
    /* 🌿 1. FULL-WIDTH BOTANICAL HEADER CONTAINER                  */
    /* ------------------------------------------------------------- */
    .custom-navbar {
        position: -webkit-sticky;
        position: sticky;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        -webkit-transform: translateZ(0);
        transform: translateZ(0);
        
        background-color: #f8f6f0;
        border-bottom: 1px solid #eae5db;
        box-shadow: 0 2px 10px rgba(36, 58, 44, 0.03);
        
        padding: 0 48px;
        height: 86px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-sizing: border-box;
        position: relative; /* Keeps center menu locked in place */
        
        transition: background 0.3s ease, box-shadow 0.3s ease, height 0.3s ease;
    }

    /* Scroll Compact State (Smooth transition, no sudden jump) */
    .custom-navbar.scrolled {
        height: 76px;
        background-color: rgba(248, 246, 240, 0.98);
        box-shadow: 0 4px 16px rgba(36, 58, 44, 0.06);
    }

    /* ------------------------------------------------------------- */
    /* 🍃 2. SMART LOGO WRAPPER (Auto-clips whitespace & stays big)  */
    /* ------------------------------------------------------------- */
    .nav-logo {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        flex-shrink: 0;
        z-index: 2;
        transition: transform 0.25s ease, opacity 0.2s ease;
    }

    .nav-logo:hover {
        transform: translateY(-1px);
        opacity: 0.94;
    }

    /* Crop box: Is se 1024x1024 image ka extra whitespace bahar nahi nikalta */
    .logo-crop-box {
        height: 60px;
        width: 240px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: height 0.3s ease, width 0.3s ease;
    }

    .main-brand-logo {
        height: 290px; /* Zooms in on the center artwork */
        width: 290px;
        max-width: none;
        object-fit: contain;
        display: block;
        flex-shrink: 0;
        mix-blend-mode: multiply; /* Blends white canvas seamlessly into cream navbar */
        transition: transform 0.25s ease, height 0.3s ease, width 0.3s ease;
    }

    .nav-logo:hover .main-brand-logo {
        transform: scale(1.04);
    }

    /* Scroll par achanak chota nahi hoga, subtle & balanced scale hoga */
    .custom-navbar.scrolled .logo-crop-box {
        height: 52px;
        width: 215px;
    }

    .custom-navbar.scrolled .main-brand-logo {
        height: 255px;
        width: 255px;
    }

    /* ------------------------------------------------------------- */
    /* 🌾 3. MENU LINKS (LOCKED TO ABSOLUTE CENTER ON DESKTOP)      */
    /* ------------------------------------------------------------- */
    @media (min-width: 993px) {
        .mobile-nav-panel {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: auto;
        }
    }

    .nav-center {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 34px;
    }

    .nav-center > a, 
    .dropdown > a {
        text-decoration: none;
        color: #55685b;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 500;
        position: relative;
        padding: 8px 0;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        letter-spacing: 0.2px;
        transition: color 0.25s ease;
    }

    /* Herbal Green Underline */
    .nav-center > a::after, 
    .dropdown > a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2.5px;
        background-color: #4a674e;
        border-radius: 2px;
        transform: scaleX(0);
        transform-origin: center;
        transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.2s ease;
    }

    /* Hover & Active State */
    .nav-center > a:hover, 
    .dropdown > a:hover,
    .nav-center > a.active,
    .dropdown > a.active {
        color: #1e3827;
        font-weight: 600;
    }

    .nav-center > a:hover::after, 
    .dropdown > a:hover::after,
    .nav-center > a.active::after,
    .dropdown > a.active::after {
        transform: scaleX(1);
    }

    /* ------------------------------------------------------------- */
    /* 📂 4. DROPDOWN                                                */
    /* ------------------------------------------------------------- */
    .dropdown {
        position: relative;
    }

    .dropdown-arrow {
        display: inline-block;
        font-size: 11px;
        color: #728577;
        transition: transform 0.3s ease, color 0.2s ease;
    }

    .dropdown:hover .dropdown-arrow {
        transform: rotate(180deg);
        color: #1e3827;
    }

    .dropdown::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        height: 18px;
    }

    .dropdown-content {
        position: absolute;
        top: calc(100% + 10px);
        left: 50%;
        transform: translateX(-50%) translateY(8px);
        background: #faf8f3;
        border: 1px solid #e7e2d6;
        box-shadow: 0 14px 35px rgba(36, 58, 44, 0.08);
        border-radius: 12px;
        padding: 8px;
        min-width: 220px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s;
        z-index: 1050;
    }

    .dropdown:hover .dropdown-content {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateX(-50%) translateY(0);
    }

    .dropdown-content a {
        color: #4f6354;
        padding: 9px 16px;
        text-decoration: none;
        display: flex;
        align-items: center;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        font-weight: 500;
        border-radius: 8px;
        transition: background 0.2s ease, color 0.2s ease, padding-left 0.2s ease;
    }

    .dropdown-content a:hover {
        background-color: rgba(74, 103, 78, 0.09);
        color: #1e3827;
        font-weight: 600;
        padding-left: 20px;
    }

    .dropdown-content a.active {
        background-color: rgba(74, 103, 78, 0.09);
        color: #1e3827;
        font-weight: 600;
    }

    /* ------------------------------------------------------------- */
    /* 📱 5. HAMBURGER TOGGLE BUTTON & RIGHT CLUSTER                 */
    /* ------------------------------------------------------------- */
    .nav-right-cluster {
        display: flex;
        align-items: center;
        gap: 14px;
        z-index: 1002;
        flex-shrink: 0;
    }

    /* ------------------------------------------------------------- */
    /* 🌐 6. CLEAN LANGUAGE SWITCHER DROPDOWN WITH CIRCULAR FLAGS    */
    /* ------------------------------------------------------------- */
    .lang-switcher {
        position: relative;
        user-select: none;
    }

    .lang-switcher-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        height: 38px;
        background: #ffffff;
        border: 1px solid #ded8cb;
        border-radius: 20px;
        color: #2b3f30;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.25s ease;
        box-shadow: 0 1px 3px rgba(36, 58, 44, 0.04);
        outline: none;
        -webkit-tap-highlight-color: transparent;
    }

    .lang-switcher-btn * {
        pointer-events: none;
    }

    .lang-switcher-btn:hover,
    .lang-switcher.open .lang-switcher-btn {
        background: #faf8f3;
        border-color: #4a674e;
        color: #1e3827;
        box-shadow: 0 3px 8px rgba(74, 103, 78, 0.12);
    }

    /* Circular Flag Icon */
    .lang-flag {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.18), inset 0 0 0 1px rgba(0,0,0,0.1);
        background: #eae5da;
    }

    .lang-flag svg {
        width: 100%;
        height: 100%;
        display: block;
        border-radius: 50%;
        object-fit: cover;
    }

    .lang-current-label {
        letter-spacing: 0.5px;
        line-height: 1;
    }

    .lang-chevron {
        color: #728577;
        transition: transform 0.25s ease;
        flex-shrink: 0;
    }

    .lang-switcher.open .lang-chevron {
        transform: rotate(180deg);
        color: #1e3827;
    }

    .lang-dropdown-menu {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        width: 235px;
        background: #faf8f3;
        border: 1px solid #e7e2d6;
        border-radius: 12px;
        padding: 6px;
        box-shadow: 0 14px 35px rgba(36, 58, 44, 0.14);
        opacity: 0;
        visibility: hidden;
        -webkit-transform: translateY(8px);
        transform: translateY(8px);
        -webkit-transition: opacity 0.22s ease, -webkit-transform 0.22s ease, visibility 0.22s;
        transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s;
        z-index: 1050;
    }

    .lang-switcher.open .lang-dropdown-menu {
        opacity: 1;
        visibility: visible;
        -webkit-transform: translateY(0);
        transform: translateY(0);
    }

    .lang-menu-header {
        font-size: 10.5px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #7e8f82;
        font-weight: 600;
        padding: 6px 10px 4px;
        font-family: 'Poppins', sans-serif;
    }

    .lang-item {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 10px;
        border: none;
        background: transparent;
        color: #465b4c;
        border-radius: 8px;
        cursor: pointer;
        text-align: left;
        font-family: 'Poppins', sans-serif;
        transition: all 0.18s ease;
        outline: none;
        box-sizing: border-box;
        -webkit-tap-highlight-color: transparent;
    }

    .lang-item * {
        pointer-events: none;
    }

    .lang-item:hover {
        background: rgba(74, 103, 78, 0.08);
        color: #1e3827;
    }

    .lang-item.active {
        background: rgba(74, 103, 78, 0.13);
        color: #1e3827;
        font-weight: 600;
    }

    .lang-item-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .lang-item-text {
        display: flex;
        flex-direction: column;
        gap: 1px;
    }

    .lang-item-name {
        font-size: 13px;
        font-weight: 500;
        color: #273e2d;
    }

    .lang-item-native {
        font-size: 11px;
        color: #7a8c7e;
    }

    .lang-item.active .lang-item-name {
        font-weight: 600;
        color: #1e3827;
    }

    .lang-item-code {
        font-size: 11px;
        font-weight: 600;
        background: #eae5da;
        color: #55685b;
        padding: 3px 6px;
        border-radius: 4px;
        letter-spacing: 0.5px;
    }

    .lang-item.active .lang-item-code {
        background: #4a674e;
        color: #ffffff;
    }

    /* ============================================================= */
    /* 🚫 CLEANLY HIDE GOOGLE TRANSLATE TOP BANNER (KEEP ENGINE ALIVE) */
    /* ============================================================= */
    .VIpgJd-ZVi9od-ORHb-OEVmcd,
    iframe.VIpgJd-ZVi9od-ORHb-OEVmcd,
    .goog-te-banner-frame,
    .goog-te-banner-frame.skiptranslate,
    iframe.goog-te-banner-frame,
    .VIpgJd-ZVi9od-aZ2wEe-wOHMyf,
    .VIpgJd-ZVi9od-xl07Ob-OEVmcd,
    .VIpgJd-ZVi9od-SmfZ-OEVmcd {
        visibility: hidden !important;
        position: absolute !important;
        top: -9999px !important;
        left: -9999px !important;
        width: 1px !important;
        height: 1px !important;
        max-height: 0px !important;
        border: none !important;
        box-shadow: none !important;
        pointer-events: none !important;
        opacity: 0 !important;
        z-index: -999999 !important;
    }

    /* Prevent Google Translate from shifting the page down by 40px */
    html {
        top: 0px !important;
        margin-top: 0px !important;
        padding-top: 0px !important;
    }

    body {
        top: 0px !important;
        margin-top: 0px !important;
        padding-top: 0px !important;
    }

    body.rs-translating {
        opacity: 0.7;
        -webkit-transition: opacity 0.22s ease-in-out;
        transition: opacity 0.22s ease-in-out;
    }

    /* Hide Google hover tooltips and balloon popups */
    #goog-gt-tt,
    .goog-te-balloon-frame {
        display: none !important;
        visibility: hidden !important;
    }

    .goog-text-highlight {
        background: none !important;
        box-shadow: none !important;
    }

    /* Off-screen hide the Google Translate widget container so it stays functional in Safari */
    #google_translate_element {
        position: absolute !important;
        top: -9999px !important;
        left: -9999px !important;
        width: 1px !important;
        height: 1px !important;
        overflow: hidden !important;
        opacity: 0.001 !important;
        z-index: -9999 !important;
    }

    .mobile-menu-toggle {
        display: none;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 5px;
        width: 40px;
        height: 40px;
        padding: 0;
        border: 1px solid #e2ddd2;
        border-radius: 8px;
        background: transparent;
        cursor: pointer;
        transition: background 0.2s ease, border-color 0.2s ease;
        flex-shrink: 0;
        z-index: 2;
    }

    .mobile-menu-toggle:hover {
        background: rgba(74, 103, 78, 0.06);
        border-color: #4a674e;
    }

    .mobile-menu-toggle span {
        width: 20px;
        height: 2px;
        border-radius: 2px;
        background: #1e3827;
        transition: transform 0.3s ease, opacity 0.2s ease;
    }

    .mobile-menu-toggle.active span:nth-child(1) {
        transform: translateY(7px) rotate(45deg);
    }
    .mobile-menu-toggle.active span:nth-child(2) {
        opacity: 0;
    }
    .mobile-menu-toggle.active span:nth-child(3) {
        transform: translateY(-7px) rotate(-45deg);
    }

    /* ------------------------------------------------------------- */
    /* 📲 6. RESPONSIVE MOBILE VIEW (<= 992px)                       */
    /* ------------------------------------------------------------- */
    @media (max-width: 992px) {
        .custom-navbar {
            padding: 0 16px;
            height: 72px;
            justify-content: space-between;
        }

        .nav-right-cluster {
            gap: 8px;
        }

        .lang-switcher-btn {
            padding: 5px 9px;
            height: 34px;
            font-size: 12px;
            gap: 5px;
        }

        .lang-switcher-btn .globe-icon {
            width: 15px;
            height: 15px;
        }

        .lang-dropdown-menu {
            right: 0;
            width: 205px;
        }

        .logo-crop-box {
            height: 48px;
            width: 190px;
        }

        .main-brand-logo {
            height: 235px;
            width: 235px;
        }

        .custom-navbar.scrolled .logo-crop-box {
            height: 46px;
            width: 180px;
        }

        .custom-navbar.scrolled .main-brand-logo {
            height: 225px;
            width: 225px;
        }

        .mobile-menu-toggle {
            display: flex;
        }

        .mobile-nav-panel {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: #f8f6f0;
            border-bottom: 1px solid #eae5db;
            box-shadow: 0 16px 30px rgba(36, 58, 44, 0.08);
            flex-direction: column;
            align-items: stretch;
            padding: 16px 20px 24px;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(-8px);
            transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s;
            box-sizing: border-box;
        }

        .custom-navbar.menu-open .mobile-nav-panel {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0);
        }

        .nav-center {
            flex-direction: column;
            align-items: stretch;
            gap: 4px;
        }

        .nav-center > a, 
        .dropdown > a {
            width: 100%;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 15px;
            justify-content: space-between;
            box-sizing: border-box;
        }

        .nav-center > a:hover, 
        .dropdown > a:hover {
            background: rgba(74, 103, 78, 0.06);
        }

        .nav-center > a::after, 
        .dropdown > a::after {
            display: none;
        }

        .nav-center > a.active {
            background: rgba(74, 103, 78, 0.08);
            color: #1e3827;
            border-left: 3px solid #4a674e;
            border-radius: 0 8px 8px 0;
        }

        .dropdown::after {
            display: none;
        }

        .dropdown-content,
        .dropdown:hover .dropdown-content {
            display: none;
            position: static;
            transform: none;
            background: #f2eee5;
            border: 1px solid #e5dfd2;
            box-shadow: none;
            min-width: 0;
            width: 100%;
            margin: 4px 0 8px;
            padding: 6px;
            border-radius: 10px;
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            box-sizing: border-box;
        }

        .dropdown.open .dropdown-content {
            display: block;
        }

        .dropdown.open > a .dropdown-arrow {
            transform: rotate(180deg);
        }

        .dropdown-content a {
            padding: 10px 14px;
            font-size: 14px;
        }
    }
</style>

<?php
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$productPages = [
    'medicinal-herbs.php',
    'spices.php',
    'dry-fruits.php',
    'vegetable-seeds.php',
    'gums.php',
    'herbal-extracts.php',
];
?>

<!-- 🌟 Clean Botanical Header with Full Logo & Perfectly Centered Navigation -->
<nav class="custom-navbar" id="mainNavbar">
    
    <!-- 1. Full Brand Logo with Auto-Crop Box (logo4.png) -->
    <a href="index.php" class="nav-logo" title="R.S. International">
        <div class="logo-crop-box">
            <img src="assets/images/logo4.png" 
                 alt="R.S. International" 
                 class="main-brand-logo">
        </div>
    </a>

    <!-- 2. Mobile & Desktop Navigation Panel (Dead Centered on Desktop) -->
    <div class="mobile-nav-panel" id="mobileNavPanel">
        <div class="nav-center">
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>><span class="nav-text" data-key="Home">Home</span></a>
            <a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>" <?= $currentPage === 'about.php' ? 'aria-current="page"' : '' ?>><span class="nav-text" data-key="About Us">About Us</span></a>
            
            <!-- Products Dropdown -->
            <div class="dropdown">
                <a href="javascript:void(0)" id="productsDropdownToggle" class="<?= in_array($currentPage, $productPages, true) ? 'active' : '' ?>">
                    <span class="nav-text" data-key="Products">Products</span> <span class="dropdown-arrow">▾</span>
                </a>
                <div class="dropdown-content">
                    <a href="medicinal-herbs.php" class="<?= $currentPage === 'medicinal-herbs.php' ? 'active' : '' ?>" <?= $currentPage === 'medicinal-herbs.php' ? 'aria-current="page"' : '' ?>><span class="nav-text" data-key="Medicinal Herbs">Medicinal Herbs</span></a>
                    <a href="spices.php" class="<?= $currentPage === 'spices.php' ? 'active' : '' ?>" <?= $currentPage === 'spices.php' ? 'aria-current="page"' : '' ?>><span class="nav-text" data-key="Spices">Spices</span></a>
                    <a href="dry-fruits.php" class="<?= $currentPage === 'dry-fruits.php' ? 'active' : '' ?>" <?= $currentPage === 'dry-fruits.php' ? 'aria-current="page"' : '' ?>><span class="nav-text" data-key="Dry Fruits">Dry Fruits</span></a>
                    <a href="vegetable-seeds.php" class="<?= $currentPage === 'vegetable-seeds.php' ? 'active' : '' ?>" <?= $currentPage === 'vegetable-seeds.php' ? 'aria-current="page"' : '' ?>><span class="nav-text" data-key="Vegetable Seeds">Vegetable Seeds</span></a>
                    <a href="gums.php" class="<?= $currentPage === 'gums.php' ? 'active' : '' ?>" <?= $currentPage === 'gums.php' ? 'aria-current="page"' : '' ?>><span class="nav-text" data-key="Gums">Gums</span></a>
                    <a href="herbal-extracts.php" class="<?= $currentPage === 'herbal-extracts.php' ? 'active' : '' ?>" <?= $currentPage === 'herbal-extracts.php' ? 'aria-current="page"' : '' ?>><span class="nav-text" data-key="Herbal Extracts">Herbal Extracts</span></a>
                </div>
            </div>

            <a href="gallery.php" class="<?= $currentPage === 'gallery.php' ? 'active' : '' ?>" <?= $currentPage === 'gallery.php' ? 'aria-current="page"' : '' ?>><span class="nav-text" data-key="Gallery">Gallery</span></a>
            <a href="contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>" <?= $currentPage === 'contact.php' ? 'aria-current="page"' : '' ?>><span class="nav-text" data-key="Contact Us">Contact Us</span></a>
        </div>
    </div>

    <!-- 3. Right Action Cluster: Clean Language Switcher Dropdown & Mobile Menu Toggle -->
    <div class="nav-right-cluster">
        <!-- Language Switcher Dropdown (notranslate prevents translating language options) -->
        <div class="lang-switcher notranslate" id="langSwitcher">
            <button class="lang-switcher-btn" id="langSwitcherBtn" type="button" aria-haspopup="true" aria-expanded="false" aria-label="Select Language">
                <span class="lang-flag" id="langBtnFlag">
                    <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#012169"/><path d="M0,0 L60,60 M60,0 L0,60" stroke="#fff" stroke-width="10"/><path d="M0,0 L60,60 M60,0 L0,60" stroke="#c8102e" stroke-width="6"/><path d="M30,0 v60 M0,30 h60" stroke="#fff" stroke-width="14"/><path d="M30,0 v60 M0,30 h60" stroke="#c8102e" stroke-width="8"/></svg>
                </span>
                <span class="lang-current-label" id="langCurrentLabel">EN</span>
                <svg class="lang-chevron" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>
            <div class="lang-dropdown-menu" id="langDropdownMenu" role="menu">
                <div class="lang-menu-header">Select Language</div>
                <button type="button" class="lang-item active" data-lang="en" role="menuitem">
                    <div class="lang-item-left">
                        <span class="lang-flag">
                            <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#012169"/><path d="M0,0 L60,60 M60,0 L0,60" stroke="#fff" stroke-width="10"/><path d="M0,0 L60,60 M60,0 L0,60" stroke="#c8102e" stroke-width="6"/><path d="M30,0 v60 M0,30 h60" stroke="#fff" stroke-width="14"/><path d="M30,0 v60 M0,30 h60" stroke="#c8102e" stroke-width="8"/></svg>
                        </span>
                        <div class="lang-item-text">
                            <span class="lang-item-name">English</span>
                            <span class="lang-item-native">English</span>
                        </div>
                    </div>
                    <span class="lang-item-code">EN</span>
                </button>
                <button type="button" class="lang-item" data-lang="ru" role="menuitem">
                    <div class="lang-item-left">
                        <span class="lang-flag">
                            <svg viewBox="0 0 60 60"><rect width="60" height="20" fill="#ffffff"/><rect y="20" width="60" height="20" fill="#0039a6"/><rect y="40" width="60" height="20" fill="#d52b1e"/></svg>
                        </span>
                        <div class="lang-item-text">
                            <span class="lang-item-name">Russian</span>
                            <span class="lang-item-native">Русский</span>
                        </div>
                    </div>
                    <span class="lang-item-code">RU</span>
                </button>
                <button type="button" class="lang-item" data-lang="zh" role="menuitem">
                    <div class="lang-item-left">
                        <span class="lang-flag">
                            <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#de2910"/><polygon fill="#ffde00" points="16,6 18.5,13.5 26,13.5 20,18 22.5,25.5 16,21 9.5,25.5 12,18 6,13.5 13.5,13.5"/><polygon fill="#ffde00" points="30,7 31,10 34,10 31.5,12 32.5,15 30,13.5 27.5,15 28.5,12 26,10 29,10" transform="scale(0.8) translate(8, 2)"/><polygon fill="#ffde00" points="36,13 37,16 40,16 37.5,18 38.5,21 36,19.5 33.5,21 34.5,18 32,16 35,16" transform="scale(0.8) translate(8, 2)"/><polygon fill="#ffde00" points="36,23 37,26 40,26 37.5,28 38.5,31 36,29.5 33.5,31 34.5,28 32,26 35,26" transform="scale(0.8) translate(8, 2)"/><polygon fill="#ffde00" points="30,29 31,32 34,32 31.5,34 32.5,37 30,35.5 27.5,37 28.5,34 26,32 29,32" transform="scale(0.8) translate(8, 2)"/></svg>
                        </span>
                        <div class="lang-item-text">
                            <span class="lang-item-name">Chinese</span>
                            <span class="lang-item-native">中文 (简体)</span>
                        </div>
                    </div>
                    <span class="lang-item-code">ZH</span>
                </button>
                <button type="button" class="lang-item" data-lang="ja" role="menuitem">
                    <div class="lang-item-left">
                        <span class="lang-flag">
                            <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#ffffff"/><circle cx="30" cy="30" r="16" fill="#bc002d"/></svg>
                        </span>
                        <div class="lang-item-text">
                            <span class="lang-item-name">Japanese</span>
                            <span class="lang-item-native">日本語</span>
                        </div>
                    </div>
                    <span class="lang-item-code">JA</span>
                </button>
                <button type="button" class="lang-item" data-lang="de" role="menuitem">
                    <div class="lang-item-left">
                        <span class="lang-flag">
                            <svg viewBox="0 0 60 60"><rect width="60" height="20" fill="#000000"/><rect y="20" width="60" height="20" fill="#dd0000"/><rect y="40" width="60" height="20" fill="#ffce00"/></svg>
                        </span>
                        <div class="lang-item-text">
                            <span class="lang-item-name">German</span>
                            <span class="lang-item-native">Deutsch</span>
                        </div>
                    </div>
                    <span class="lang-item-code">DE</span>
                </button>
                <button type="button" class="lang-item" data-lang="es" role="menuitem">
                    <div class="lang-item-left">
                        <span class="lang-flag">
                            <svg viewBox="0 0 60 60"><rect width="60" height="15" fill="#aa151b"/><rect y="15" width="60" height="30" fill="#f1bf00"/><rect y="45" width="60" height="15" fill="#aa151b"/><circle cx="20" cy="30" r="5" fill="#aa151b" opacity="0.85"/></svg>
                        </span>
                        <div class="lang-item-text">
                            <span class="lang-item-name">Spanish</span>
                            <span class="lang-item-native">Español</span>
                        </div>
                    </div>
                    <span class="lang-item-code">ES</span>
                </button>
                <button type="button" class="lang-item" data-lang="fr" role="menuitem">
                    <div class="lang-item-left">
                        <span class="lang-flag">
                            <svg viewBox="0 0 60 60"><rect width="20" height="60" fill="#002654"/><rect x="20" width="20" height="60" fill="#ffffff"/><rect x="40" width="20" height="60" fill="#ed2939"/></svg>
                        </span>
                        <div class="lang-item-text">
                            <span class="lang-item-name">French</span>
                            <span class="lang-item-native">Français</span>
                        </div>
                    </div>
                    <span class="lang-item-code">FR</span>
                </button>
                <button type="button" class="lang-item" data-lang="it" role="menuitem">
                    <div class="lang-item-left">
                        <span class="lang-flag">
                            <svg viewBox="0 0 60 60"><rect width="20" height="60" fill="#009246"/><rect x="20" width="20" height="60" fill="#ffffff"/><rect x="40" width="20" height="60" fill="#ce2b37"/></svg>
                        </span>
                        <div class="lang-item-text">
                            <span class="lang-item-name">Italian</span>
                            <span class="lang-item-native">Italiano</span>
                        </div>
                    </div>
                    <span class="lang-item-code">IT</span>
                </button>
            </div>
        </div>

        <!-- Mobile Hamburger Toggle Button -->
        <button class="mobile-menu-toggle" id="mobileMenuToggle" type="button" aria-label="Toggle navigation menu" aria-controls="mobileNavPanel" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>

<!-- Google Translate Element Container (hidden off-screen so engine stays active) -->
<div id="google_translate_element" class="notranslate"></div>

<script>
(function() {
    // 🌐 1. Supported Languages Configuration with Flag SVGs
    var RS_FLAG_SVGS = {
        'en': '<svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#012169"/><path d="M0,0 L60,60 M60,0 L0,60" stroke="#fff" stroke-width="10"/><path d="M0,0 L60,60 M60,0 L0,60" stroke="#c8102e" stroke-width="6"/><path d="M30,0 v60 M0,30 h60" stroke="#fff" stroke-width="14"/><path d="M30,0 v60 M0,30 h60" stroke="#c8102e" stroke-width="8"/></svg>',
        'ru': '<svg viewBox="0 0 60 60"><rect width="60" height="20" fill="#ffffff"/><rect y="20" width="60" height="20" fill="#0039a6"/><rect y="40" width="60" height="20" fill="#d52b1e"/></svg>',
        'zh': '<svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#de2910"/><polygon fill="#ffde00" points="16,6 18.5,13.5 26,13.5 20,18 22.5,25.5 16,21 9.5,25.5 12,18 6,13.5 13.5,13.5"/><polygon fill="#ffde00" points="30,7 31,10 34,10 31.5,12 32.5,15 30,13.5 27.5,15 28.5,12 26,10 29,10" transform="scale(0.8) translate(8, 2)"/><polygon fill="#ffde00" points="36,13 37,16 40,16 37.5,18 38.5,21 36,19.5 33.5,21 34.5,18 32,16 35,16" transform="scale(0.8) translate(8, 2)"/><polygon fill="#ffde00" points="36,23 37,26 40,26 37.5,28 38.5,31 36,29.5 33.5,31 34.5,28 32,26 35,26" transform="scale(0.8) translate(8, 2)"/><polygon fill="#ffde00" points="30,29 31,32 34,32 31.5,34 32.5,37 30,35.5 27.5,37 28.5,34 26,32 29,32" transform="scale(0.8) translate(8, 2)"/></svg>',
        'ja': '<svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#ffffff"/><circle cx="30" cy="30" r="16" fill="#bc002d"/></svg>',
        'de': '<svg viewBox="0 0 60 60"><rect width="60" height="20" fill="#000000"/><rect y="20" width="60" height="20" fill="#dd0000"/><rect y="40" width="60" height="20" fill="#ffce00"/></svg>',
        'es': '<svg viewBox="0 0 60 60"><rect width="60" height="15" fill="#aa151b"/><rect y="15" width="60" height="30" fill="#f1bf00"/><rect y="45" width="60" height="15" fill="#aa151b"/><circle cx="20" cy="30" r="5" fill="#aa151b" opacity="0.85"/></svg>',
        'fr': '<svg viewBox="0 0 60 60"><rect width="20" height="60" fill="#002654"/><rect x="20" width="20" height="60" fill="#ffffff"/><rect x="40" width="20" height="60" fill="#ed2939"/></svg>',
        'it': '<svg viewBox="0 0 60 60"><rect width="20" height="60" fill="#009246"/><rect x="20" width="20" height="60" fill="#ffffff"/><rect x="40" width="20" height="60" fill="#ce2b37"/></svg>'
    };

    var RS_LANGUAGES = {
        'en': { name: 'English', code: 'EN', google: 'en' },
        'ru': { name: 'Russian', code: 'RU', google: 'ru' },
        'zh': { name: 'Chinese', code: 'ZH', google: 'zh-CN' },
        'ja': { name: 'Japanese', code: 'JA', google: 'ja' },
        'de': { name: 'German', code: 'DE', google: 'de' },
        'es': { name: 'Spanish', code: 'ES', google: 'es' },
        'fr': { name: 'French', code: 'FR', google: 'fr' },
        'it': { name: 'Italian', code: 'IT', google: 'it' }
    };

    // 🌿 2. Instant UI Dictionary for Immediate Response
    var UI_TRANSLATIONS = {
        'en': {
            'Home': 'Home',
            'About Us': 'About Us',
            'Products': 'Products',
            'Medicinal Herbs': 'Medicinal Herbs',
            'Spices': 'Spices',
            'Dry Fruits': 'Dry Fruits',
            'Vegetable Seeds': 'Vegetable Seeds',
            'Gums': 'Gums',
            'Herbal Extracts': 'Herbal Extracts',
            'Gallery': 'Gallery',
            'Contact Us': 'Contact Us'
        },
        'ru': {
            'Home': 'Главная',
            'About Us': 'О нас',
            'Products': 'Продукция',
            'Medicinal Herbs': 'Лекарственные травы',
            'Spices': 'Специи',
            'Dry Fruits': 'Сухофрукты',
            'Vegetable Seeds': 'Семена овощей',
            'Gums': 'Камеди и смолы',
            'Herbal Extracts': 'Растительные экстракты',
            'Gallery': 'Галерея',
            'Contact Us': 'Контакты'
        },
        'zh': {
            'Home': '首页',
            'About Us': '关于我们',
            'Products': '产品系列',
            'Medicinal Herbs': '药用草本',
            'Spices': '纯正香料',
            'Dry Fruits': '精选干果',
            'Vegetable Seeds': '蔬菜种子',
            'Gums': '天然树胶',
            'Herbal Extracts': '草本提取物',
            'Gallery': '图片长廊',
            'Contact Us': '联系我们'
        },
        'ja': {
            'Home': 'ホーム',
            'About Us': '会社概要',
            'Products': '製品一覧',
            'Medicinal Herbs': '薬用ハーブ',
            'Spices': '純スパイス',
            'Dry Fruits': 'ドライフルーツ',
            'Vegetable Seeds': '野菜の種子',
            'Gums': '天然ガム・樹脂',
            'Herbal Extracts': 'ハーブエキス',
            'Gallery': 'ギャラリー',
            'Contact Us': 'お問い合わせ'
        },
        'de': {
            'Home': 'Startseite',
            'About Us': 'Über Uns',
            'Products': 'Produkte',
            'Medicinal Herbs': 'Heilkräuter',
            'Spices': 'Gewürze',
            'Dry Fruits': 'Trockenfrüchte',
            'Vegetable Seeds': 'Gemüsesamen',
            'Gums': 'Pflanzliche Harze',
            'Herbal Extracts': 'Kräuterextrakte',
            'Gallery': 'Galerie',
            'Contact Us': 'Kontakt'
        },
        'es': {
            'Home': 'Inicio',
            'About Us': 'Sobre Nosotros',
            'Products': 'Productos',
            'Medicinal Herbs': 'Hierbas Medicinales',
            'Spices': 'Especias',
            'Dry Fruits': 'Frutos Secos',
            'Vegetable Seeds': 'Semillas de Hortalizas',
            'Gums': 'Gomas y Resinas',
            'Herbal Extracts': 'Extractos de Hierbas',
            'Gallery': 'Galería',
            'Contact Us': 'Contacto'
        },
        'fr': {
            'Home': 'Accueil',
            'About Us': 'À Propos',
            'Products': 'Produits',
            'Medicinal Herbs': 'Plantes Médicinales',
            'Spices': 'Épices',
            'Dry Fruits': 'Fruits Secs',
            'Vegetable Seeds': 'Graines Potagères',
            'Gums': 'Gommes Naturelles',
            'Herbal Extracts': 'Extraits Végétaux',
            'Gallery': 'Galerie',
            'Contact Us': 'Contactez-nous'
        },
        'it': {
            'Home': 'Home',
            'About Us': 'Chi Siamo',
            'Products': 'Prodotti',
            'Medicinal Herbs': 'Erbe Medicinali',
            'Spices': 'Spezie',
            'Dry Fruits': 'Frutta Secca',
            'Vegetable Seeds': 'Semi di Ortaggi',
            'Gums': 'Gomme e Resine',
            'Herbal Extracts': 'Estratti di Erbe',
            'Gallery': 'Galleria',
            'Contact Us': 'Contattaci'
        }
    };

    function getStoredLang() {
        return localStorage.getItem('rs_selected_lang') || 'en';
    }

    function setCookie(name, val) {
        var host = window.location.hostname;
        document.cookie = name + '=' + val + '; path=/;';
        if (host && host !== 'localhost' && !/^\d+\.\d+\.\d+\.\d+$/.test(host)) {
            document.cookie = name + '=' + val + '; path=/; domain=' + host + ';';
            var parts = host.split('.');
            if (parts.length > 1) {
                document.cookie = name + '=' + val + '; path=/; domain=.' + parts.slice(-2).join('.') + ';';
            }
        }
    }

    function clearCookie(name) {
        var host = window.location.hostname;
        var exps = [
            '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; max-age=0; path=/;',
            '=none; expires=Thu, 01 Jan 1970 00:00:00 GMT; max-age=0; path=/;'
        ];
        exps.forEach(function(exp) {
            document.cookie = name + exp;
            if (host) {
                document.cookie = name + exp + ' domain=' + host + ';';
                var parts = host.split('.');
                while (parts.length > 1) {
                    document.cookie = name + exp + ' domain=.' + parts.join('.') + ';';
                    parts.shift();
                }
            }
        });
    }

    // 🚫 Keep Google Translate banner hidden & prevent page shifting down (Safari optimized)
    function suppressGoogleBanner() {
        var banners = document.querySelectorAll('.VIpgJd-ZVi9od-ORHb-OEVmcd, iframe.VIpgJd-ZVi9od-ORHb-OEVmcd, iframe.goog-te-banner-frame, .goog-te-banner-frame, .VIpgJd-ZVi9od-aZ2wEe-wOHMyf, .VIpgJd-ZVi9od-xl07Ob-OEVmcd, .VIpgJd-ZVi9od-SmfZ-OEVmcd');
        for (var i = 0; i < banners.length; i++) {
            var b = banners[i];
            b.style.setProperty('visibility', 'hidden', 'important');
            b.style.setProperty('opacity', '0', 'important');
            b.style.setProperty('position', 'absolute', 'important');
            b.style.setProperty('top', '-9999px', 'important');
            b.style.setProperty('left', '-9999px', 'important');
            b.style.setProperty('height', '0px', 'important');
            b.style.setProperty('width', '0px', 'important');
            b.style.setProperty('border', 'none', 'important');
            b.style.setProperty('box-shadow', 'none', 'important');
            b.style.setProperty('z-index', '-999999', 'important');
        }
        if (document.body && document.body.style.top && document.body.style.top !== '0px') {
            document.body.style.top = '0px';
        }
    }

    suppressGoogleBanner();
    window.setInterval(suppressGoogleBanner, 300);

    // Pre-sync cookie before Google Translate script loads
    var preLang = getStoredLang();
    if (preLang && preLang !== 'en' && RS_LANGUAGES[preLang]) {
        setCookie('googtrans', '/en/' + RS_LANGUAGES[preLang].google);
    } else if (preLang === 'en') {
        clearCookie('googtrans');
    }

    // Google Translate callback
    window.googleTranslateElementInit = function() {
        try {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: 'de,es,fr,it,ja,ru,zh-CN',
                autoDisplay: false
            }, 'google_translate_element');
        } catch(e) {}

        var current = getStoredLang();
        if (current && current !== 'en') {
            setTimeout(function() {
                applyTranslation(current);
            }, 100);
        }
        suppressGoogleBanner();
    };

    function triggerGoogleCombo(googleCode) {
        var combo = document.querySelector('select.goog-te-combo');
        if (!combo) return false;

        var target = (googleCode || '').toLowerCase();
        var selectedValue = '';

        if (target === 'en' || target === '') {
            selectedValue = '';
            combo.selectedIndex = 0;
        } else {
            // 1. Exact match on option value
            for (var i = 0; i < combo.options.length; i++) {
                var v = (combo.options[i].value || '').toLowerCase();
                if (v === target) {
                    selectedValue = combo.options[i].value;
                    combo.selectedIndex = i;
                    break;
                }
            }
            // 2. Prefix match (e.g. 'zh' matches 'zh-CN')
            if (!selectedValue) {
                for (var j = 0; j < combo.options.length; j++) {
                    var v2 = (combo.options[j].value || '').toLowerCase();
                    if (v2 && (v2.indexOf(target) === 0 || target.indexOf(v2) === 0)) {
                        selectedValue = combo.options[j].value;
                        combo.selectedIndex = j;
                        break;
                    }
                }
            }
            if (!selectedValue) {
                selectedValue = googleCode;
            }
        }

        combo.value = selectedValue;
        if (typeof combo.onchange === 'function') {
            combo.onchange();
        }
        try {
            var evt = new Event('change', { bubbles: true, cancelable: true });
            combo.dispatchEvent(evt);
        } catch (e) {
            var legacy = document.createEvent('HTMLEvents');
            legacy.initEvent('change', true, true);
            combo.dispatchEvent(legacy);
        }
        suppressGoogleBanner();
        return true;
    }

    function applyTranslation(langKey) {
        if (!RS_LANGUAGES[langKey]) langKey = 'en';
        var googleCode = RS_LANGUAGES[langKey].google;

        // Smooth visual transition effect across the entire page
        if (document.body) {
            document.body.classList.add('rs-translating');
            setTimeout(function() {
                document.body.classList.remove('rs-translating');
            }, 380);
        }

        if (langKey === 'en') {
            clearCookie('googtrans');
            localStorage.setItem('rs_selected_lang', 'en');
            // Give Safari WebKit 80ms to flush cookie to disk before reloading
            setTimeout(function() {
                window.location.reload();
            }, 80);
            return;
        }

        setCookie('googtrans', '/en/' + googleCode);

        if (!triggerGoogleCombo(googleCode)) {
            var attempts = 0;
            var poll = setInterval(function() {
                attempts++;
                if (triggerGoogleCombo(googleCode) || attempts > 50) {
                    clearInterval(poll);
                    suppressGoogleBanner();
                }
            }, 60);
        }
        suppressGoogleBanner();
    }

    // Navbar events and mobile toggle
    document.addEventListener("DOMContentLoaded", function() {
        const navbar = document.getElementById('mainNavbar');
        const menuToggle = document.getElementById('mobileMenuToggle');
        const navPanel = document.getElementById('mobileNavPanel');
        const productsToggle = document.getElementById('productsDropdownToggle');
        const productsDropdown = productsToggle ? productsToggle.closest('.dropdown') : null;
        
        const langSwitcher = document.getElementById('langSwitcher');
        const langSwitcherBtn = document.getElementById('langSwitcherBtn');
        const langLabel = document.getElementById('langCurrentLabel');
        const langBtnFlag = document.getElementById('langBtnFlag');
        const langItems = document.querySelectorAll('.lang-item');

        function updateSwitcherUI(langKey) {
            if (!RS_LANGUAGES[langKey]) langKey = 'en';
            if (langLabel) langLabel.textContent = RS_LANGUAGES[langKey].code;
            if (langBtnFlag && RS_FLAG_SVGS[langKey]) {
                langBtnFlag.innerHTML = RS_FLAG_SVGS[langKey];
            }
            langItems.forEach(function(item) {
                if (item.getAttribute('data-lang') === langKey) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        }

        // Initialize state from localStorage
        var initial = getStoredLang();
        updateSwitcherUI(initial);
        if (initial && initial !== 'en') {
            applyTranslation(initial);
        }

        // Toggle Language Switcher Dropdown
        if (langSwitcherBtn && langSwitcher) {
            langSwitcherBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                var isOpen = langSwitcher.classList.toggle('open');
                langSwitcherBtn.setAttribute('aria-expanded', String(isOpen));
            });
        }

        // Language Item Click Handler
        langItems.forEach(function(item) {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var chosen = item.getAttribute('data-lang');
                if (!chosen || !RS_LANGUAGES[chosen]) return;

                var prevLang = getStoredLang();

                // Save to localStorage immediately
                localStorage.setItem('rs_selected_lang', chosen);
                updateSwitcherUI(chosen);

                // Close dropdown smoothly
                if (langSwitcher) langSwitcher.classList.remove('open');
                if (langSwitcherBtn) langSwitcherBtn.setAttribute('aria-expanded', 'false');

                // If user selected English while on a foreign language
                if (chosen === 'en') {
                    if (prevLang !== 'en') {
                        clearCookie('googtrans');
                        // Immediate reload for Safari & all browsers
                        setTimeout(function() {
                            window.location.reload();
                        }, 80);
                    }
                    return;
                }

                // If clicked the already active language, do nothing
                if (chosen === prevLang) return;

                // Trigger seamless translation across the entire website without reloading
                applyTranslation(chosen);
            });
        });

        // Close dropdown when clicking outside (works on desktop and touch in Safari)
        function closeDropdownOutside(e) {
            if (langSwitcher && !langSwitcher.contains(e.target)) {
                langSwitcher.classList.remove('open');
                if (langSwitcherBtn) langSwitcherBtn.setAttribute('aria-expanded', 'false');
            }
        }
        document.addEventListener('click', closeDropdownOutside);
        document.addEventListener('touchend', closeDropdownOutside, { passive: true });

        // Mobile Menu Logic
        function closeMobileMenu() {
            navbar.classList.remove('menu-open');
            if (menuToggle) {
                menuToggle.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
            if (productsDropdown) productsDropdown.classList.remove('open');
        }

        if (menuToggle) {
            menuToggle.addEventListener('click', function(event) {
                event.stopPropagation();
                const isOpen = navbar.classList.toggle('menu-open');
                menuToggle.classList.toggle('active', isOpen);
                menuToggle.setAttribute('aria-expanded', String(isOpen));
                if (!isOpen && productsDropdown) productsDropdown.classList.remove('open');
                if (langSwitcher) langSwitcher.classList.remove('open');
            });
        }

        if (productsToggle && productsDropdown) {
            productsToggle.addEventListener('click', function(event) {
                if (window.innerWidth <= 992) {
                    event.preventDefault();
                    event.stopPropagation();
                    productsDropdown.classList.toggle('open');
                }
            });
        }

        if (navPanel) {
            navPanel.querySelectorAll('.nav-center > a, .dropdown-content a').forEach(function(link) {
                link.addEventListener('click', function() {
                    if (link === productsToggle && window.innerWidth <= 992) return;
                    closeMobileMenu();
                });
            });
        }

        document.addEventListener('click', function(event) {
            if (navbar && !navbar.contains(event.target)) {
                closeMobileMenu();
            }
        });
        
        window.addEventListener('scroll', function() {
            if (window.scrollY > 20) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    });
})();
</script>
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
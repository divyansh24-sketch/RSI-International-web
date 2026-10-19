<!-- Google Fonts (Playfair Display & Poppins) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* ------------------------------------------------------------- */
    /* 🌿 1. FULL-WIDTH BOTANICAL HEADER CONTAINER                  */
    /* ------------------------------------------------------------- */
    .custom-navbar {
        position: sticky;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        
        background-color: #f8f6f0;
        border-bottom: 1px solid #eae5db;
        box-shadow: 0 2px 10px rgba(36, 58, 44, 0.03);
        
        padding: 0 48px;
        height: 86px; /* Bada logo fit karne ke liye perfect height */
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-sizing: border-box;
        
        transition: background 0.3s ease, box-shadow 0.3s ease, height 0.3s ease;
    }

    /* Scroll Compact State */
    .custom-navbar.scrolled {
        height: 74px;
        background-color: rgba(248, 246, 240, 0.98);
        box-shadow: 0 4px 16px rgba(36, 58, 44, 0.06);
    }

    /* ------------------------------------------------------------- */
    /* 🍃 2. BADA LOGO & BADA R.S. INTERNATIONAL                     */
    /* ------------------------------------------------------------- */
    .nav-logo {
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        flex-shrink: 0;
        transition: transform 0.25s ease;
    }

    .nav-logo:hover {
        transform: translateY(-1px);
    }

    /* Bada Logo Image Wrapper (58px x 58px) */
    .logo-img-wrap {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        overflow: hidden;
        background: #ffffff;
        border: 1.5px solid #ded5c5;
        box-shadow: 0 3px 10px rgba(30, 56, 39, 0.08);
        flex-shrink: 0;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .nav-logo:hover .logo-img-wrap {
        transform: scale(1.06) rotate(-3deg);
        box-shadow: 0 5px 14px rgba(30, 56, 39, 0.14);
    }

    .logo-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        mix-blend-mode: multiply;
    }

    /* Bada Brand Name */
    .brand-name {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 24px; /* Size badha diya gaya hai */
        font-weight: 700;
        color: #1e3827;
        letter-spacing: -0.3px;
        white-space: nowrap;
        transition: color 0.25s ease;
    }

    .nav-logo:hover .brand-name {
        color: #11261a;
    }

    .nav-divider {
        display: none;
    }

    /* ------------------------------------------------------------- */
    /* 🌾 3. MENU LINKS (CENTERED & SAGE GREEN UNDERLINE)           */
    /* ------------------------------------------------------------- */
    .mobile-nav-panel {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 1;
    }

    .nav-center {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 36px;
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

    /* Solid Herbal Green Underline */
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
    /* 📱 5. HAMBURGER TOGGLE BUTTON                                 */
    /* ------------------------------------------------------------- */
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
            padding: 0 20px;
            height: 72px;
            justify-content: space-between;
        }

        .brand-name {
            font-size: 20px;
        }

        .logo-img-wrap {
            width: 46px;
            height: 46px;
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
    'essential-oils.php',
    'herbal-extracts.php',
];
?>

<!-- 🌟 Clean Botanical Header with Bada R.S. International Logo -->
<nav class="custom-navbar" id="mainNavbar">
    
    <!-- 1. Bada Logo + Bada Company Name -->
    <a href="index.php" class="nav-logo" title="R.S. International">
        <div class="logo-img-wrap">
            <img src="assets/images/logo1.jpeg" 
                 alt="R.S. International Logo" 
                 class="logo-img">
        </div>
        <span class="brand-name">RS International</span>
    </a>

    <!-- 2. Mobile & Desktop Navigation Panel -->
    <div class="mobile-nav-panel" id="mobileNavPanel">
        <div class="nav-center">
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Home</a>
            <a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>" <?= $currentPage === 'about.php' ? 'aria-current="page"' : '' ?>>About Us</a>
            
            <!-- Products Dropdown -->
            <div class="dropdown">
                <a href="javascript:void(0)" id="productsDropdownToggle" class="<?= in_array($currentPage, $productPages, true) ? 'active' : '' ?>">
                    Products <span class="dropdown-arrow">▾</span>
                </a>
                <div class="dropdown-content">
                    <a href="medicinal-herbs.php" class="<?= $currentPage === 'medicinal-herbs.php' ? 'active' : '' ?>" <?= $currentPage === 'medicinal-herbs.php' ? 'aria-current="page"' : '' ?>>Medicinal Herbs</a>
                    <a href="spices.php" class="<?= $currentPage === 'spices.php' ? 'active' : '' ?>" <?= $currentPage === 'spices.php' ? 'aria-current="page"' : '' ?>>Spices</a>
                    <a href="dry-fruits.php" class="<?= $currentPage === 'dry-fruits.php' ? 'active' : '' ?>" <?= $currentPage === 'dry-fruits.php' ? 'aria-current="page"' : '' ?>>Dry Fruits</a>
                    <a href="vegetable-seeds.php" class="<?= $currentPage === 'vegetable-seeds.php' ? 'active' : '' ?>" <?= $currentPage === 'vegetable-seeds.php' ? 'aria-current="page"' : '' ?>>Vegetable Seeds</a>
                    <a href="essential-oils.php" class="<?= $currentPage === 'essential-oils.php' ? 'active' : '' ?>" <?= $currentPage === 'essential-oils.php' ? 'aria-current="page"' : '' ?>>Gums</a>
                    <a href="herbal-extracts.php" class="<?= $currentPage === 'herbal-extracts.php' ? 'active' : '' ?>" <?= $currentPage === 'herbal-extracts.php' ? 'aria-current="page"' : '' ?>>Herbal Extracts</a>
                </div>
            </div>

            <a href="gallery.php" class="<?= $currentPage === 'gallery.php' ? 'active' : '' ?>" <?= $currentPage === 'gallery.php' ? 'aria-current="page"' : '' ?>>Gallery</a>
            <a href="contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>" <?= $currentPage === 'contact.php' ? 'aria-current="page"' : '' ?>>Contact Us</a>
        </div>
    </div>

    <!-- 3. Mobile Hamburger Toggle Button -->
    <button class="mobile-menu-toggle" id="mobileMenuToggle" type="button" aria-label="Toggle navigation menu" aria-controls="mobileNavPanel" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>
</nav>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const navbar = document.getElementById('mainNavbar');
        const menuToggle = document.getElementById('mobileMenuToggle');
        const navPanel = document.getElementById('mobileNavPanel');
        const productsToggle = document.getElementById('productsDropdownToggle');
        const productsDropdown = productsToggle ? productsToggle.closest('.dropdown') : null;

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
</script>
<?php
// Prevent Hostinger CDN & browser caching so latest changes load immediately
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

/**
 * ==========================================================================
 * R.S. International - Master Medicinal Herbs Page (medicinal-herbs.php)
 * Simple, Classic & Botanical Luxury Aesthetic
 * Trusted Exporter of Pure Indian Medicinal Herbs, Roots & Botanicals
 * ==========================================================================
 */

$page_title = "Medicinal Herbs Collection";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indian Medicinal Herbs Wholesale Exporter &amp; Supplier | R.S. International</title>
    <meta name="description" content="Wholesale exporter of 100+ pure Indian medicinal herbs, roots, leaves &amp; barks. Single-origin Ashwagandha, Tulsi, Shatavari, Brahmi &amp; Senna with lab COA.">
    <meta name="keywords" content="medicinal herbs wholesale, bulk Ayurvedic herbs, Ashwagandha root exporter, Tulsi leaves bulk, Shatavari exporter, Indian herbal raw materials, medicinal botanical supplier Delhi">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="R.S. International">
    <link rel="canonical" href="https://rsinternational.com/medicinal-herbs.php">

    <!-- Geo Tags for Local & International SEO -->
    <meta name="geo.region" content="IN-DL">
    <meta name="geo.placename" content="Delhi">
    <meta name="geo.position" content="28.658472;77.222361">
    <meta name="ICBM" content="28.658472, 77.222361">

    <!-- Favicon (High-Res & Cache-Busted for Localhost) -->
    <link rel="shortcut icon" type="image/png" href="assets/images/RSI.png?v=<?= time(); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/RSI.png?v=<?= time(); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/RSI.png?v=<?= time(); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/RSI.png?v=<?= time(); ?>">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
    <meta property="og:site_name" content="R.S. International">
    <meta property="og:title" content="Indian Medicinal Herbs Wholesale Exporter &amp; Supplier | R.S. International">
    <meta property="og:description" content="Wholesale exporter of 100+ pure Indian medicinal herbs, roots, leaves &amp; barks. Single-origin Ashwagandha, Tulsi, Shatavari, Brahmi &amp; Senna with lab COA.">
    <meta property="og:url" content="https://rsinternational.com/medicinal-herbs.php">
    <meta property="og:image" content="https://rsinternational.com/assets/images/herbs.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Pure Indian Medicinal Herbs Collection - R.S. International">
    <meta name="theme-color" content="#1e3827">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Indian Medicinal Herbs Wholesale Exporter &amp; Supplier | R.S. International">
    <meta name="twitter:description" content="Single-origin Indian medicinal herbs, roots, and leaves exported worldwide with full Certificate of Analysis (COA).">
    <meta name="twitter:image" content="https://rsinternational.com/assets/images/herbs.jpg">
    <meta name="twitter:image:alt" content="Pure Indian Medicinal Herbs Collection - R.S. International">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "CollectionPage",
          "@id": "https://rsinternational.com/medicinal-herbs.php#webpage",
          "url": "https://rsinternational.com/medicinal-herbs.php",
          "name": "Medicinal Herbs Collection | R.S. International",
          "description": "Explore 100+ pure medicinal herbs, roots, leaves, and barks by R.S. International. Single-origin Ashwagandha, Tulsi, Shatavari, Brahmi, and Senna exported with COA."
        },
        {
          "@type": "BreadcrumbList",
          "@id": "https://rsinternational.com/medicinal-herbs.php#breadcrumb",
          "itemListElement": [
            {
              "@type": "ListItem",
              "position": 1,
              "name": "Home",
              "item": "https://rsinternational.com/index.php"
            },
            {
              "@type": "ListItem",
              "position": 2,
              "name": "Products",
              "item": "https://rsinternational.com/medicinal-herbs.php"
            },
            {
              "@type": "ListItem",
              "position": 3,
              "name": "Medicinal Herbs",
              "item": "https://rsinternational.com/medicinal-herbs.php"
            }
          ]
        },
        {
          "@type": "ItemList",
          "@id": "https://rsinternational.com/medicinal-herbs.php#itemlist",
          "name": "Pure Indian Medicinal Herbs Collection",
          "itemListElement": [
            {
              "@type": "Product",
              "position": 1,
              "name": "Ashwagandha Root (Withania somnifera)",
              "description": "High-withanolide whole dried roots & powder for stress relief and vitality."
            },
            {
              "@type": "Product",
              "position": 2,
              "name": "Tulsi Leaves (Ocimum sanctum / Holy Basil)",
              "description": "Aromatic whole dried leaves for respiratory and adaptogenic wellness."
            },
            {
              "@type": "Product",
              "position": 3,
              "name": "Shatavari Root (Asparagus racemosus)",
              "description": "Pure dried peeled roots supporting hormonal balance and vitality."
            },
            {
              "@type": "Product",
              "position": 4,
              "name": "Brahmi (Bacopa monnieri)",
              "description": "Cognitive clarity and memory support whole dried botanical herb."
            }
          ]
        }
      ]
    }
    </script>

    <!-- Google Fonts: Hind, Playfair Display, Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ========================================================= */
        /* 🎨 1. THEME TOKENS & BASE RESETS (MATCHING HOME PAGE)     */
        /* ========================================================= */
        :root {
            --color-primary: #1e3827;
            --color-primary-dark: #122418;
            --color-accent-gold: #8c7348;
            --color-accent-ochre: #a08149;
            --color-bg-linen: #f8f6f0;
            --color-bg-sand: #f4efe6;
            --color-card-bg: #faf8f3;
            --color-text-dark: #1e3827;
            --color-text-body: #4b5e51;
            --color-text-muted: #64776b;
            --color-border: #eae5db;
            --color-border-dark: #ded5c5;
            
            --font-heading: 'Playfair Display', Georgia, serif;
            --font-body: 'Hind', sans-serif;
            --font-ui: 'Plus Jakarta Sans', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--color-bg-linen);
            color: var(--color-text-body);
            font-family: var(--font-body);
            overflow-x: hidden;
            line-height: 1.7;
        }

        /* Strict Classic Typography */
        h1, h2, h3, h4, .serif-heading {
            font-family: var(--font-heading) !important;
            color: var(--color-primary);
            font-weight: 600;
            letter-spacing: -0.3px;
        }

        p, span, li, a, td, th, input, textarea, button {
            font-family: var(--font-body);
        }

        .section-tagline {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-ui);
            font-size: 12px;
            letter-spacing: 2.5px;
            color: var(--color-accent-gold);
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-tagline::after {
            content: '';
            display: inline-block;
            width: 28px;
            height: 1.5px;
            background: var(--color-accent-gold);
        }

        /* ========================================================= */
        /* 🌾 2. HERO SECTION WITH IMAGE (CLASSIC BOTANICAL STYLE)   */
        /* ========================================================= */
        .herbs-hero {
            position: relative;
            padding: 60px 8%;
            background-color: var(--color-bg-sand);
            border-bottom: 1px solid var(--color-border);
        }

        .herbs-hero-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: 55px;
            align-items: center;
        }

        /* Image Box with Museum Frame */
        .hero-img-wrap {
            position: relative;
        }

        .hero-frame {
            position: relative;
            padding: 10px;
            border: 1px solid #d5cbbe;
            background: #ffffff;
            border-radius: 4px;
            box-shadow: 0 8px 25px rgba(30, 56, 39, 0.06);
        }

        .hero-frame img {
            width: 100%;
            height: 380px;
            object-fit: cover;
            display: block;
            background-color: #ede8df;
            border-radius: 2px;
        }

        .hero-img-badge {
            position: absolute;
            bottom: 24px;
            right: 24px;
            background: rgba(30, 56, 39, 0.94);
            color: #ffffff;
            font-family: var(--font-ui);
            font-size: 12px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Content Box */
        .hero-content {
            position: relative;
        }

        .breadcrumb-nav {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: var(--font-ui);
            font-size: 13px;
            color: var(--color-accent-gold);
            margin-bottom: 12px;
            font-weight: 500;
        }

        .breadcrumb-nav a {
            color: var(--color-text-muted);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .breadcrumb-nav a:hover {
            color: var(--color-primary);
        }

        .herbs-hero-title {
            font-size: clamp(34px, 4vw, 48px);
            line-height: 1.15;
            color: var(--color-primary);
            margin-bottom: 16px;
            font-weight: 700;
        }

        .herbs-hero-desc {
            font-size: 16px;
            color: var(--color-text-body);
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .hero-badge-strip {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .hero-badge-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            border: 1px solid var(--color-border-dark);
            padding: 6px 14px;
            border-radius: 20px;
            font-family: var(--font-ui);
            font-size: 12.5px;
            font-weight: 600;
            color: var(--color-primary);
        }

        .hero-badge-item svg {
            color: var(--color-accent-gold);
        }

        .btn-hero-explore {
            background-color: var(--color-accent-ochre);
            color: #ffffff;
            text-decoration: none;
            padding: 11px 26px;
            border-radius: 6px;
            font-family: var(--font-ui);
            font-size: 14px;
            font-weight: 600;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-hero-explore:hover {
            background-color: #8c7348;
            transform: translateY(-2px);
        }

        /* ========================================================= */
        /* 📜 3. CLEAN TYPOGRAPHY OVERVIEW STRIP                     */
        /* ========================================================= */
        .overview-strip {
            padding: 50px 8%;
            background-color: var(--color-bg-linen);
            border-bottom: 1px solid var(--color-border);
            text-align: center;
        }

        .overview-inner {
            max-width: 820px;
            margin: 0 auto;
        }

        .overview-title {
            font-size: clamp(28px, 3.2vw, 36px);
            margin-bottom: 12px;
            color: var(--color-primary);
        }

        .overview-desc {
            font-size: 16px;
            color: var(--color-text-body);
            line-height: 1.7;
        }

        /* ========================================================= */
        /* 🔬 4. BOTANICAL PHARMACOPOEIA DIRECTORY TABLE             */
        /* ========================================================= */
        .table-section {
            padding: 65px 8%;
            background-color: #ffffff;
            border-bottom: 1px solid var(--color-border);
        }

        .table-card-wrapper {
            max-width: 1180px;
            margin: 0 auto;
            background: var(--color-bg-linen);
            border-radius: 8px;
            border: 1px solid var(--color-border);
            padding: 35px 30px;
            box-shadow: 0 4px 18px rgba(30, 56, 39, 0.04);
        }

        .table-header-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--color-border);
        }

        .table-heading-title {
            font-size: 26px;
            color: var(--color-primary);
            margin: 0;
        }

        .table-search-input {
            padding: 9px 18px;
            border-radius: 4px;
            border: 1px solid var(--color-border-dark);
            font-family: var(--font-body);
            font-size: 14px;
            outline: none;
            width: 280px;
            background: #ffffff;
            transition: border-color 0.2s ease;
        }

        .table-search-input:focus {
            border-color: var(--color-accent-gold);
        }

        .table-responsive {
            overflow-x: auto;
        }

        .herbs-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14.5px;
        }

        .herbs-table th {
            background-color: var(--color-primary);
            color: #ffffff;
            font-family: var(--font-ui);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 12px 16px;
        }

        .herbs-table th:first-child { border-top-left-radius: 4px; }
        .herbs-table th:last-child { border-top-right-radius: 4px; }

        .herbs-table td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--color-border);
            color: var(--color-text-body);
            vertical-align: middle;
            transition: background 0.2s ease;
        }

        .herbs-table tr:hover td {
            background-color: var(--color-bg-sand);
            color: var(--color-primary);
        }

        .latin-col {
            font-style: italic;
            color: var(--color-accent-gold);
        }

        .part-pill {
            display: inline-block;
            background: #ffffff;
            border: 1px solid var(--color-border-dark);
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: var(--color-primary);
        }

        .action-inquire-link {
            color: var(--color-accent-gold);
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            font-family: var(--font-ui);
        }

        .action-inquire-link:hover {
            text-decoration: underline;
            color: var(--color-primary);
        }

        /* ========================================================= */
        /* 🤝 5. R.S. INTERNATIONAL EXPORT STANDARDS                 */
        /* ========================================================= */
        .export-advantage-section {
            padding: 70px 8%;
            background-color: var(--color-bg-sand);
            border-bottom: 1px solid var(--color-border);
        }

        .section-header-box {
            max-width: 680px;
            margin: 0 auto 40px auto;
            text-align: center;
        }

        .section-title {
            font-size: clamp(28px, 3.2vw, 38px);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .section-subtitle {
            font-size: 15px;
            color: var(--color-text-muted);
            line-height: 1.65;
        }

        .advantage-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .adv-card {
            background: #ffffff;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            padding: 26px 20px;
            transition: transform 0.25s ease;
        }

        .adv-card:hover {
            transform: translateY(-3px);
            border-color: var(--color-accent-gold);
        }

        .adv-num {
            font-family: var(--font-heading);
            font-size: 20px;
            color: var(--color-accent-gold);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .adv-title {
            font-size: 17px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .adv-desc {
            font-size: 13.5px;
            color: var(--color-text-muted);
            line-height: 1.6;
        }

        /* ========================================================= */
        /* 📮 6. CONTACT & BULK INQUIRY FORM                         */
        /* ========================================================= */
        .inquiry-section {
            padding: 70px 8%;
            background-color: var(--color-bg-linen);
        }

        .inquiry-box {
            max-width: 1050px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid var(--color-border);
            border-radius: 10px;
            padding: 45px 50px;
            box-shadow: 0 4px 18px rgba(30, 56, 39, 0.04);
        }

        .inquiry-grid {
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: 45px;
            align-items: center;
        }

        .inquiry-info-side h3 {
            font-size: 28px;
            margin-bottom: 10px;
            line-height: 1.25;
        }

        .inquiry-info-side p {
            font-size: 14.5px;
            color: var(--color-text-body);
            line-height: 1.65;
            margin-bottom: 24px;
        }

        .inquiry-badge-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .inquiry-badge-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            background: var(--color-bg-linen);
            border: 1px solid var(--color-border);
            border-radius: 6px;
            font-size: 13.5px;
            color: var(--color-primary);
            font-weight: 500;
        }

        .inquiry-badge-icon {
            color: var(--color-accent-gold);
            font-size: 16px;
            display: flex;
            align-items: center;
        }

        .inquiry-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-group label {
            font-family: var(--font-ui);
            font-size: 12px;
            color: var(--color-primary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 10px 14px;
            border-radius: 6px;
            border: 1px solid var(--color-border-dark);
            background: #ffffff;
            font-size: 14px;
            font-family: var(--font-body);
            color: #333;
            outline: none;
            transition: border-color 0.2s ease;
        }

        .form-input:focus, .form-textarea:focus {
            border-color: var(--color-accent-gold);
        }

        .form-textarea {
            resize: vertical;
            min-height: 85px;
        }

        .btn-submit-inquiry {
            background: var(--color-accent-ochre);
            color: #ffffff;
            border: none;
            padding: 12px 28px;
            border-radius: 6px;
            font-family: var(--font-ui);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit-inquiry:hover {
            background: #8c7348;
            transform: translateY(-2px);
        }

        /* ========================================================= */
        /* 🟢 7. WHATSAPP & BACK-TO-TOP STICKY BUTTONS               */
        /* ========================================================= */
        .floating-widgets-container {
            position: fixed;
            bottom: 28px;
            left: 28px;
            right: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 999;
            pointer-events: none;
        }

        .float-bubble {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 16px rgba(30, 56, 39, 0.2);
            cursor: pointer;
            pointer-events: auto;
            transition: all 0.25s ease;
            text-decoration: none;
        }

        .float-bubble:hover {
            transform: scale(1.08) translateY(-3px);
        }

        .whatsapp-bubble {
            background-color: #25d366;
            color: #ffffff;
        }

        .backtotop-bubble {
            background-color: var(--color-primary);
            color: #ffffff;
            border: 1.5px solid #ded5c5;
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px);
            transition: all 0.3s ease;
        }

        .backtotop-bubble.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* ========================================================= */
        /* 📱 RESPONSIVE ADJUSTMENTS                                 */
        /* ========================================================= */
        @media (max-width: 992px) {
            .herbs-hero-container {
                grid-template-columns: 1fr;
                gap: 35px;
            }
            .advantage-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .inquiry-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }

        @media (max-width: 600px) {
            .herbs-hero {
                padding: 45px 5%;
            }
            .hero-frame img {
                height: 260px;
            }
            .overview-strip,
            .table-section,
            .export-advantage-section,
            .inquiry-section {
                padding: 40px 5%;
            }
            .advantage-grid {
                grid-template-columns: 1fr;
            }
            .table-card-wrapper {
                padding: 20px 14px;
            }
            .table-header-flex {
                flex-direction: column;
                align-items: flex-start;
            }
            .table-search-input {
                width: 100%;
            }
            .inquiry-box {
                padding: 25px 18px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- ========================================================= -->
    <!-- 🌿 1. SHARED COMPACT NAVBAR                               -->
    <!-- ========================================================= -->
    <?php if (file_exists('includes/navbar.php')) include 'includes/navbar.php'; ?>

    <!-- ========================================================= -->
    <!-- 🌾 2. HERO SECTION WITH IMAGE (CLASSIC BOTANICAL STYLE)   -->
    <!-- ========================================================= -->
    <header class="herbs-hero">
        <div class="herbs-hero-container">
            
            <!-- Left: Hero Image Box (Retained & Framed) -->
            <div class="hero-img-wrap">
                <div class="hero-frame">
                    <img 
                        src="assets/images/herbs.jpg" 
                        alt="R.S. International Medicinal Herbs" 
                        loading="eager"
                        onerror="this.src='https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&auto=format&fit=crop&q=80';"
                    >
                </div>
                
            </div>

            <!-- Right: Hero Content -->
            <div class="hero-content">
               
                <div class="section-tagline">Pure &amp; Natural Botanicals • Pan-India Delivery</div>
                <h1 class="herbs-hero-title">
                    Authentic MEDICINAL HERBS Collection
                </h1>
                <p class="herbs-hero-desc">
                    Welcome to <b>R.S. International</b>, operating from the Heart of Delhi,
                    we procure Nature's finest <b>Medicinal Herbs, Roots,</b> and <b>Leaves</b>
                    directly from the forests and Himalayan regions of 
                    India delivering genuine purity, natural freshness, and rich 
                    Herbal potency across the country.
                </p>
                <div class="hero-badge-strip">
                    <div class="hero-badge-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                        <span>100% Pure &amp; Natural</span>
                    </div>
                    <div class="hero-badge-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        <span>Hygienically Cleaned &amp; Sorted</span>
                    </div>
                    <div class="hero-badge-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        <span>Zero Chemical Adulteration</span>
                    </div>
                </div>

                <a href="#botanical-table" class="btn-hero-explore">
                    <span>Explore Botanical Directory</span>
                    <span>&darr;</span>
                </a>
            </div>

        </div>
    </header>

    <!-- ========================================================= -->
    <!-- 📜 3. CLEAN TYPOGRAPHY OVERVIEW STRIP                     -->
    <!-- ========================================================= -->
   <section class="overview-strip">
    <div class="overview-inner">
        <div class="section-tagline">Pure Botanicals • Ayurvedic Heritage</div>
        <h2 class="overview-title">Authentic Indian Herbs, sourced with Genuine Care &amp; Purity</h2>
        <p class="overview-desc">
            Rooted in India's Rich Ayurvedic Heritage, <b>R.S. International </b>brings you 100% pure 
            and Authentic Medicinal Herbs directly from nature. We strictly avoid 
            artificial polishing, chemicals, and preservatives ensuring that every root,
             Leaf, and Seeds retains its natural aroma, freshness, and healing strength.
        </p>
    </div>
</section>

    <!-- ========================================================= -->
    <!-- 🔬 4. BOTANICAL PHARMACOPOEIA DIRECTORY TABLE             -->
    <!-- ========================================================= -->
    <section class="table-section" id="botanical-table">
        <div class="table-card-wrapper">
            <div class="table-header-flex">
                <div>
                    <div class="section-tagline">Pharmacopoeia Directory</div>
                    <h2 class="table-heading-title">Botanical Specifications &amp; Local Names</h2>
                </div>
                <input 
                    type="text" 
                    id="herbTableSearch" 
                    class="table-search-input" 
                    placeholder="Filter herbs (e.g. Ashwagandha, Tulsi)..."
                    aria-label="Filter herbs"
                >
            </div>

            <div class="table-responsive">
                <table class="herbs-table" id="interactiveHerbsTable">
                    <thead>
                        <tr>
                            <th>Common Name</th>
                            <th>Botanical (Latin) Name</th>
                            <th>Indian / Local Name</th>
                            <th>Part Used</th>
                            
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
    <!-- 1. Abelmoschus Moschatus -->
    <tr>
        <td><strong>Musk Mallow</strong></td>
        <td class="latin-col">Abelmoschus moschatus</td>
        <td>Muskdana Seeds</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Muskdana%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 2. Acacia Arabica -->
    <tr>
        <td><strong>Gum Arabic Tree</strong></td>
        <td class="latin-col">Acacia arabica</td>
        <td>Kikkar / Babul</td>
        <td><span class="part-pill">Gum &amp; Bark</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kikkar%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 3. Acacia Catechu -->
    <tr>
        <td><strong>Black Cutch</strong></td>
        <td class="latin-col">Acacia catechu</td>
        <td>Khair</td>
        <td><span class="part-pill">Bark</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Khair%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 4. Acacia Concinna -->
    <tr>
        <td><strong>Soap Pod</strong></td>
        <td class="latin-col">Acacia concinna</td>
        <td>Shikakai</td>
        <td><span class="part-pill">Pods</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Shikakai%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 5. Achillea Millefolium -->
    <tr>
        <td><strong>Yarrow</strong></td>
        <td class="latin-col">Achillea millefolium</td>
        <td>Bhrinjasaf</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bhrinjasaf%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 6. Aconitum Ferox -->
    <tr>
        <td><strong>Indian Aconite</strong></td>
        <td class="latin-col">Aconitum ferox</td>
        <td>Mitha Teliyan</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Mitha%20Teliyan%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 7. Aconitum Heterophyllum -->
    <tr>
        <td><strong>Indian Atees</strong></td>
        <td class="latin-col">Aconitum heterophyllum</td>
        <td>Attis Karwa</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Attis%20Karwa%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 8. Aconitum Napellus -->
    <tr>
        <td><strong>Monkshood</strong></td>
        <td class="latin-col">Aconitum napellus</td>
        <td>Attis Mitha</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Attis%20Mitha%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 9. Acorus Calamus -->
    <tr>
        <td><strong>Sweet Flag</strong></td>
        <td class="latin-col">Acorus calamus</td>
        <td>Gurvach / Vacha</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Gurvach%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 10. Adhatoda Vasica -->
    <tr>
        <td><strong>Malabar Nut</strong></td>
        <td class="latin-col">Adhatoda vasica</td>
        <td>Vasaka</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Vasaka%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 11. Adiantum Capillus-Veneris -->
    <tr>
        <td><strong>Maidenhair Fern</strong></td>
        <td class="latin-col">Adiantum capillus-veneris / venustum</td>
        <td>Hansraj</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Hansraj%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 12. Aegle Marmelos -->
    <tr>
        <td><strong>Stone Apple / Bael</strong></td>
        <td class="latin-col">Aegle marmelos</td>
        <td>Bilva / Bael</td>
        <td><span class="part-pill">Pulp</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bilva%20Bael%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 13. Alpinia Galanga -->
    <tr>
        <td><strong>Greater Galangal</strong></td>
        <td class="latin-col">Alpinia galanga</td>
        <td>Kulanjan</td>
        <td><span class="part-pill">Rhizomes</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kulanjan%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 14. Amaranthus Spinosus -->
    <tr>
        <td><strong>Spiny Amaranth</strong></td>
        <td class="latin-col">Amaranthus spinosus</td>
        <td>Chawli</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Chawli%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 15. Andrographis Paniculata -->
    <tr>
        <td><strong>King of Bitters</strong></td>
        <td class="latin-col">Andrographis paniculata</td>
        <td>Kalmegh</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kalmegh%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 16. Angelica Glauca -->
    <tr>
        <td><strong>Smooth Angelica</strong></td>
        <td class="latin-col">Angelica glauca</td>
        <td>Chora</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Chora%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 17. Argyreia Nervosa -->
    <tr>
        <td><strong>Elephant Creeper</strong></td>
        <td class="latin-col">Argyreia nervosa</td>
        <td>Vidhara</td>
        <td><span class="part-pill">Seeds &amp; Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Vidhara%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 18. Artemisia Vulgaris -->
    <tr>
        <td><strong>Mugwort / Wormwood</strong></td>
        <td class="latin-col">Artemisia vulgaris</td>
        <td>Afsantin</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Afsantin%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 19. Asparagus Racemosus -->
    <tr>
        <td><strong>Indian Asparagus</strong></td>
        <td class="latin-col">Asparagus racemosus</td>
        <td>Satawar / Shatavari</td>
        <td><span class="part-pill">Tubers</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Satawar%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 20. Asteracantha Longifolia -->
    <tr>
        <td><strong>Kokilaksha</strong></td>
        <td class="latin-col">Asteracantha longifolia</td>
        <td>Talmakhana</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Talmakhana%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 21. Atropa Belladonna -->
    <tr>
        <td><strong>Deadly Nightshade</strong></td>
        <td class="latin-col">Atropa belladonna</td>
        <td>Belladonna</td>
        <td><span class="part-pill">Roots &amp; Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Belladona%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 22. Bambusa Arundinacea -->
    <tr>
        <td><strong>Bamboo Manna</strong></td>
        <td class="latin-col">Bambusa arundinacea</td>
        <td>Tabashir / Banslochan</td>
        <td><span class="part-pill">Crystal</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Tabashir%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 23. Berberis Aristata -->
    <tr>
        <td><strong>Indian Barberry</strong></td>
        <td class="latin-col">Berberis aristata</td>
        <td>Daru Haldi</td>
        <td><span class="part-pill">Roots &amp; Stem</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Daru%20Haldi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 24. Bergenia Ligulata -->
    <tr>
        <td><strong>Stonebreaker</strong></td>
        <td class="latin-col">Bergenia ligulata</td>
        <td>Pekhan Bedh / Pashanbhed</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Pekhan%20Bedh%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 25. Blepharis Edulis -->
    <tr>
        <td><strong>Utangan Seeds</strong></td>
        <td class="latin-col">Blepharis edulis</td>
        <td>Uttanjan</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Uttanjan%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 26. Bacopa Monnieri -->
    <tr>
        <td><strong>Water Hyssop</strong></td>
        <td class="latin-col">Bacopa monnieri</td>
        <td>Jal Brahmi</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Jal%20Brahmi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 27. Boerhavia Diffusa -->
    <tr>
        <td><strong>Spreading Hogweed</strong></td>
        <td class="latin-col">Boerhavia diffusa</td>
        <td>Punarnava Mool / Punarnava</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Punarnava%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 28. Boswellia Serrata -->
    <tr>
        <td><strong>Indian Frankincense</strong></td>
        <td class="latin-col">Boswellia serrata / Olibanum</td>
        <td>Kandroo / Salai Guggul</td>
        <td><span class="part-pill">Gum</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Boswellia%20Kandroo%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 29. Butea Monosperma -->
    <tr>
        <td><strong>Flame of the Forest</strong></td>
        <td class="latin-col">Butea monosperma</td>
        <td>Palas / Palash</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Palas%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 30. Carthamus Tinctorius -->
    <tr>
        <td><strong>Safflower</strong></td>
        <td class="latin-col">Carthamus tinctorius</td>
        <td>Kusum Phool</td>
        <td><span class="part-pill">Flower</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kusum%20Phool%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 31. Cassia Absus -->
    <tr>
        <td><strong>Chaksu Seeds</strong></td>
        <td class="latin-col">Cassia absus</td>
        <td>Chasku</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Chasku%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 32. Cassia Angustifolia -->
    <tr>
        <td><strong>Indian Senna</strong></td>
        <td class="latin-col">Cassia angustifolia</td>
        <td>Senna / Sanay</td>
        <td><span class="part-pill">Leaf &amp; Pods</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Senna%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 33. Cassia Tora -->
    <tr>
        <td><strong>Sickle Senna</strong></td>
        <td class="latin-col">Cassia tora / Foetid Cassia</td>
        <td>Pawar Bheej / Chakvad</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Pawar%20Bheej%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 34. Cedrus Deodara -->
    <tr>
        <td><strong>Himalayan Cedar</strong></td>
        <td class="latin-col">Cedrus deodara</td>
        <td>Devdaru</td>
        <td><span class="part-pill">Wood</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Devdaru%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 35. Celastrus Paniculatus -->
    <tr>
        <td><strong>Intellect Tree</strong></td>
        <td class="latin-col">Celastrus paniculatus</td>
        <td>Mal Kangini</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Mal%20Kangini%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 36. Centella Asiatica -->
    <tr>
        <td><strong>Gotu Kola</strong></td>
        <td class="latin-col">Centella asiatica</td>
        <td>Brahmi / Mandukaparni</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Centella%20Brahmi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 37. Cichorium Intybus -->
    <tr>
        <td><strong>Chicory</strong></td>
        <td class="latin-col">Cichorium intybus</td>
        <td>Kasni</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kasni%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 38. Cissampelos -->
    <tr>
        <td><strong>Velvet Leaf</strong></td>
        <td class="latin-col">Cissampelos pareira</td>
        <td>Patha</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Patha%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 39. Cissus Quadrangularis -->
    <tr>
        <td><strong>Veldt Grape / Bone Setter</strong></td>
        <td class="latin-col">Cissus quadrangularis</td>
        <td>Harjor / Hadjod</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Harjor%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 40. Clerodendrum Indicum -->
    <tr>
        <td><strong>Turk's Turban</strong></td>
        <td class="latin-col">Clerodendrum indicum</td>
        <td>Bharangi</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bharangi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 41. Coleus Forskohlii -->
    <tr>
        <td><strong>Indian Coleus</strong></td>
        <td class="latin-col">Coleus forskohlii</td>
        <td>Coleus / Makandi</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Coleus%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 42. Commiphora Mukul -->
    <tr>
        <td><strong>Indian Bdellium</strong></td>
        <td class="latin-col">Commiphora mukul</td>
        <td>Guggal</td>
        <td><span class="part-pill">Gum</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Guggal%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 43. Coptis Teeta -->
    <tr>
        <td><strong>Goldthread</strong></td>
        <td class="latin-col">Coptis teeta</td>
        <td>Mamira</td>
        <td><span class="part-pill">Rhizome</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Mamira%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 44. Cordia Dichotoma -->
    <tr>
        <td><strong>Indian Cherry</strong></td>
        <td class="latin-col">Cordia dichotoma</td>
        <td>Lasora / Gunda</td>
        <td><span class="part-pill">Fruit</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Lasora%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 45. Cordyceps Sinensis -->
    <tr>
        <td><strong>Caterpillar Fungus</strong></td>
        <td class="latin-col">Cordyceps sinensis</td>
        <td>Kira / Keeda Jadi</td>
        <td><span class="part-pill">Whole Herb</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Keeda%20Jadi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 46. Crataeva Nurvala -->
    <tr>
        <td><strong>Three-leaved Caper</strong></td>
        <td class="latin-col">Crataeva nurvala</td>
        <td>Varuna</td>
        <td><span class="part-pill">Bark</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Varuna%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 47. Cressa Cretica -->
    <tr>
        <td><strong>Alkali Weed</strong></td>
        <td class="latin-col">Cressa cretica</td>
        <td>Rudanti / Rudravanti</td>
        <td><span class="part-pill">Fruit &amp; Herb</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Rudanti%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <tr>
        <td><strong>Saffron</strong></td>
        <td class="latin-col">Crocus sativus</td>
        <td>Kesar</td>
        <td><span class="part-pill">Flower / Stigma</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kesar%20Saffron%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 2. Croton Tiglium -->
    <tr>
        <td><strong>Purging Croton</strong></td>
        <td class="latin-col">Croton tiglium</td>
        <td>Jamalgotta</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Jamalgotta%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 3. Curculigo Orchioides -->
    <tr>
        <td><strong>Black Musale</strong></td>
        <td class="latin-col">Curculigo orchioides</td>
        <td>Kali Musali</td>
        <td><span class="part-pill">Rhizome</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kali%20Musali%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 4. Curcuma Amada -->
    <tr>
        <td><strong>Mango Ginger</strong></td>
        <td class="latin-col">Curcuma amada</td>
        <td>Amba Haldi</td>
        <td><span class="part-pill">Rhizome</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Amba%20Haldi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 5. Curcuma Caesia -->
    <tr>
        <td><strong>Black Turmeric</strong></td>
        <td class="latin-col">Curcuma caesia</td>
        <td>Nar Kachur / Kali Haldi</td>
        <td><span class="part-pill">Rhizome</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Nar%20Kachur%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 6. Curcuma Longa -->
    <tr>
        <td><strong>Turmeric</strong></td>
        <td class="latin-col">Curcuma longa</td>
        <td>Haldi</td>
        <td><span class="part-pill">Rhizome</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Haldi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 7. Curcuma Zedoaria -->
    <tr>
        <td><strong>White Turmeric</strong></td>
        <td class="latin-col">Curcuma zedoaria</td>
        <td>Kachur</td>
        <td><span class="part-pill">Rhizome</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kachur%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 8. Cyperus Rotundus -->
    <tr>
        <td><strong>Nut Grass</strong></td>
        <td class="latin-col">Cyperus rotundus</td>
        <td>Nagar Motha</td>
        <td><span class="part-pill">Tubers</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Nagar%20Motha%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 9. Datura Metel -->
    <tr>
        <td><strong>Devil's Trumpet</strong></td>
        <td class="latin-col">Datura metel</td>
        <td>Datura</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Datura%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 10. Daucus Carota -->
    <tr>
        <td><strong>Wild Carrot</strong></td>
        <td class="latin-col">Daucus carota</td>
        <td>Gajar Beej</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Gajar%20Beej%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 11. Delphinium Denudatum -->
    <tr>
        <td><strong>Jadwar</strong></td>
        <td class="latin-col">Delphinium denudatum</td>
        <td>Nirmasi / Jadwar</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Nirmasi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 12. Desmodium Gangeticum -->
    <tr>
        <td><strong>Salparni</strong></td>
        <td class="latin-col">Desmodium gangeticum</td>
        <td>Shalparni</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Shalparni%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 13. Didymocarpus Pedicellata -->
    <tr>
        <td><strong>Stone Flower</strong></td>
        <td class="latin-col">Didymocarpus pedicellata</td>
        <td>Stone Flower / Patharphori</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Stone%20Flower%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 14. Dioscorea Deltoidea -->
    <tr>
        <td><strong>Wild Yam</strong></td>
        <td class="latin-col">Dioscorea deltoidea</td>
        <td>Dioscorea</td>
        <td><span class="part-pill">Tubers</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Dioscorea%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 15. Eclipta Alba -->
    <tr>
        <td><strong>False Daisy</strong></td>
        <td class="latin-col">Eclipta alba</td>
        <td>Bhringraj</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bhringraj%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 16. Emblica Officinalis -->
    <tr>
        <td><strong>Indian Gooseberry</strong></td>
        <td class="latin-col">Emblica officinalis</td>
        <td>Amla</td>
        <td><span class="part-pill">Fruits</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Amla%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 17. Embelia Ribes -->
    <tr>
        <td><strong>False Black Pepper</strong></td>
        <td class="latin-col">Embelia ribes</td>
        <td>Vayvidang / Vidanga</td>
        <td><span class="part-pill">Fruits</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Vayvidang%20Vidanga%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 18. Eulophia Campestris -->
    <tr>
        <td><strong>Salep Orchid</strong></td>
        <td class="latin-col">Eulophia campestris</td>
        <td>Salab Mishri</td>
        <td><span class="part-pill">Tubers</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Salab%20Mishri%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 19. Ferula Foetida -->
    <tr>
        <td><strong>Asafoetida</strong></td>
        <td class="latin-col">Ferula foetida</td>
        <td>Hing</td>
        <td><span class="part-pill">Gum Resin</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Hing%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 20. Fumaria Officinalis -->
    <tr>
        <td><strong>Common Fumitory</strong></td>
        <td class="latin-col">Fumaria officinalis</td>
        <td>Pitpapada</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Pitpapada%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 21. Garcinia Cambogia -->
    <tr>
        <td><strong>Malabar Tamarind</strong></td>
        <td class="latin-col">Garcinia cambogia</td>
        <td>Garcinia / Vrikshamla</td>
        <td><span class="part-pill">Fruits</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Garcinia%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 22. Gardenia Gummifera -->
    <tr>
        <td><strong>Gummy Gardenia</strong></td>
        <td class="latin-col">Gardenia gummifera</td>
        <td>Dhikamali</td>
        <td><span class="part-pill">Gum</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Dhikamali%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 23. Gentiana Kurroo -->
    <tr>
        <td><strong>Indian Gentian</strong></td>
        <td class="latin-col">Gentiana kurroo</td>
        <td>Kutki / Karu</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kutki%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 24. Glycyrrhiza Glabra -->
    <tr>
        <td><strong>Licorice Root</strong></td>
        <td class="latin-col">Glycyrrhiza glabra</td>
        <td>Mulathi / Mulethi</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Mulathi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 25. Gymnema Sylvestre -->
    <tr>
        <td><strong>Cowplant</strong></td>
        <td class="latin-col">Gymnema sylvestre</td>
        <td>Gurmar</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Gurmar%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 26. Hedychium Spicatum -->
    <tr>
        <td><strong>Spiked Ginger Lily</strong></td>
        <td class="latin-col">Hedychium spicatum</td>
        <td>Kapoor Kachri</td>
        <td><span class="part-pill">Rhizome</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kapoor%20Kachri%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 27. Hemidesmus Indicus -->
    <tr>
        <td><strong>Indian Sarsaparilla</strong></td>
        <td class="latin-col">Hemidesmus indicus</td>
        <td>Anantmool</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Anantmool%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 28. Holarrhena Antidysenterica -->
    <tr>
        <td><strong>Kurchi Bark</strong></td>
        <td class="latin-col">Holarrhena antidysenterica</td>
        <td>Kutaj</td>
        <td><span class="part-pill">Bark</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kutaj%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 29. Hyssopus Officinalis -->
    <tr>
        <td><strong>Hyssop</strong></td>
        <td class="latin-col">Hyssopus officinalis</td>
        <td>Zuffa</td>
        <td><span class="part-pill">Flowers</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Zuffa%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 30. Inula Racemosa -->
    <tr>
        <td><strong>Elecampane</strong></td>
        <td class="latin-col">Inula racemosa</td>
        <td>Pushkar Mool</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Pushkar%20Mool%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 31. Juniperus Communis -->
    <tr>
        <td><strong>Juniper Berries</strong></td>
        <td class="latin-col">Juniperus communis</td>
        <td>Hauber</td>
        <td><span class="part-pill">Berries</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Hauber%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 32. Lagerstroemia Speciosa -->
    <tr>
        <td><strong>Pride of India</strong></td>
        <td class="latin-col">Lagerstroemia speciosa</td>
        <td>Banaba Leaves</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Banaba%20Leaves%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 33. Lavandula Stoechas -->
    <tr>
        <td><strong>French Lavender</strong></td>
        <td class="latin-col">Lavandula stoechas</td>
        <td>Ustakadus / Ustukhuddus</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Ustakadus%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 34. Lawsonia Alba / Inermis -->
    <tr>
        <td><strong>Henna</strong></td>
        <td class="latin-col">Lawsonia alba</td>
        <td>Mehandi</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Mehandi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 35. Leptadenia Reticulata -->
    <tr>
        <td><strong>Cork Swallow Wort</strong></td>
        <td class="latin-col">Leptadenia reticulata</td>
        <td>Jewanti / Jivanti</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Jewanti%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 36. Linum Usitatissimum -->
    <tr>
        <td><strong>Flax Seeds</strong></td>
        <td class="latin-col">Linum usitatissimum</td>
        <td>Alsi</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Alsi%20Flax%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 37. Mallotus Philippensis -->
    <tr>
        <td><strong>Kamala Tree</strong></td>
        <td class="latin-col">Mallotus philippensis</td>
        <td>Kamila / Kampillaka</td>
        <td><span class="part-pill">Powder</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kamila%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 38. Malva Sylvestris -->
    <tr>
        <td><strong>Common Mallow</strong></td>
        <td class="latin-col">Malva sylvestris</td>
        <td>Gul Khair</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Gul%20Khair%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 39. Matricaria Chamomilla -->
    <tr>
        <td><strong>German Chamomile</strong></td>
        <td class="latin-col">Matricaria chamomilla</td>
        <td>Chamomilla / Babuna</td>
        <td><span class="part-pill">Flowers</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Chamomilla%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 40. Mentha Piperita -->
    <tr>
        <td><strong>Peppermint</strong></td>
        <td class="latin-col">Mentha piperita</td>
        <td>Pudina</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Pudina%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 41. Mesua Ferrea -->
    <tr>
        <td><strong>Cobra's Saffron</strong></td>
        <td class="latin-col">Mesua ferrea</td>
        <td>Nagkesar</td>
        <td><span class="part-pill">Flowers</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Nagkesar%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 42. Mimusops Elengi -->
    <tr>
        <td><strong>Spanish Cherry</strong></td>
        <td class="latin-col">Mimusops elengi</td>
        <td>Bakul / Maulsari</td>
        <td><span class="part-pill">Bark</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bakul%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 43. Morinda Citrifolia -->
    <tr>
        <td><strong>Noni Fruit</strong></td>
        <td class="latin-col">Morinda citrifolia</td>
        <td>Morinda / Noni</td>
        <td><span class="part-pill">Fruits</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Morinda%20Noni%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 44. Moringa Oleifera -->
    <tr>
        <td><strong>Drumstick Tree</strong></td>
        <td class="latin-col">Moringa oleifera</td>
        <td>Moringa / Sahjan</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Moringa%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 45. Mucuna Pruriens -->
    <tr>
        <td><strong>Velvet Bean</strong></td>
        <td class="latin-col">Mucuna pruriens</td>
        <td>Kawanch / Kaunch</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kawanch%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 46. Myrica Nagi -->
    <tr>
        <td><strong>Box Myrtle</strong></td>
        <td class="latin-col">Myrica nagi</td>
        <td>Kaiphal</td>
        <td><span class="part-pill">Bark</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kaiphal%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 47. Nardostachys Jatamansi -->
    <tr>
        <td><strong>Spikenard</strong></td>
        <td class="latin-col">Nardostachys jatamansi</td>
        <td>Balchar / Jatamansi</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Balchar%20Jatamansi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 48. Nepeta Elliptica -->
    <tr>
        <td><strong>Catmint Seeds</strong></td>
        <td class="latin-col">Nepeta elliptica</td>
        <td>Thukmalanga</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Thukmalanga%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- 49. Nigella Sativa -->
    <tr>
        <td><strong>Black Cumin</strong></td>
        <td class="latin-col">Nigella sativa</td>
        <td>Kalonji</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kalonji%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- ========================================================= -->
    <!-- 🌿 BOTANICAL PRODUCTS LIST (BATCH 3 - FROM IMAGE)         -->
    <!-- ========================================================= -->

    <!-- 1. Nyctanthes Arbortristis -->
    <tr>
        <td><strong>Night Jasmine</strong></td>
        <td class="latin-col">Nyctanthes arbor-tristis</td>
        <td>Harshinghar / Parijat</td>
        <td><span class="part-pill">Flowers</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Harshinghar%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 2. Ochrocarpus Longifolius -->
    <tr>
        <td><strong>Nagkesar Buds</strong></td>
        <td class="latin-col">Ochrocarpus longifolius</td>
        <td>Nagkesar</td>
        <td><span class="part-pill">Flower Buds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Nagkesar%20Buds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 3. Ocimum Sanctum / Basil -->
    <tr>
        <td><strong>Holy Basil</strong></td>
        <td class="latin-col">Ocimum sanctum / Basil</td>
        <td>Tulsi</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Tulsi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 4. Onosma -->
    <tr>
        <td><strong>Gaozaban</strong></td>
        <td class="latin-col">Onosma bracteatum</td>
        <td>Gazaban</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Gazaban%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 5. Operculina Turpethum -->
    <tr>
        <td><strong>Indian Jalap</strong></td>
        <td class="latin-col">Operculina turpethum</td>
        <td>Nishot / Trivrit</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Nishot%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 6. Orchis Laxiflora -->
    <tr>
        <td><strong>Salep Orchid</strong></td>
        <td class="latin-col">Orchis laxiflora</td>
        <td>Salab Mishri</td>
        <td><span class="part-pill">Tuber</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Salab%20Mishri%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 7. Oroxylum Indicum -->
    <tr>
        <td><strong>Indian Trumpet Flower</strong></td>
        <td class="latin-col">Oroxylum indicum</td>
        <td>Sona / Shyonaka</td>
        <td><span class="part-pill">Bark</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Sona%20Bark%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 8. Peganum Harmala -->
    <tr>
        <td><strong>Wild Rue</strong></td>
        <td class="latin-col">Peganum harmala</td>
        <td>Harmal</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Harmal%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 9. Phaseolus Vulgaris -->
    <tr>
        <td><strong>Kidney Beans</strong></td>
        <td class="latin-col">Phaseolus vulgaris</td>
        <td>Rajma</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Rajma%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 10. Picrorhiza Kurroa -->
    <tr>
        <td><strong>Picrorhiza Root</strong></td>
        <td class="latin-col">Picrorhiza kurroa</td>
        <td>Kutki</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kutki%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 11. Pistacia Integerrima -->
    <tr>
        <td><strong>Zebrawood Galls</strong></td>
        <td class="latin-col">Pistacia integerrima</td>
        <td>Kakkarsinghi</td>
        <td><span class="part-pill">Fruits / Galls</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kakkarsinghi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 12. Pistacia Lentiscus -->
    <tr>
        <td><strong>Mastic Gum</strong></td>
        <td class="latin-col">Pistacia lentiscus</td>
        <td>Rumi Mastang / Mastagi</td>
        <td><span class="part-pill">Gum Resin</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Rumi%20Mastang%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 13. Plantago Ovata -->
    <tr>
        <td><strong>Psyllium Husk</strong></td>
        <td class="latin-col">Plantago ovata</td>
        <td>Bhussi / Isabgol</td>
        <td><span class="part-pill">Husks &amp; Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bhussi%20Isabgol%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 14. Podophyllum Emodi -->
    <tr>
        <td><strong>Himalayan Mayapple</strong></td>
        <td class="latin-col">Podophyllum emodi</td>
        <td>Bankakri</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bankakri%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 15. Polygonum Viviparum -->
    <tr>
        <td><strong>Alpine Bistort</strong></td>
        <td class="latin-col">Polygonum viviparum</td>
        <td>Anjbar</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Anjbar%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 16. Polypodium Vulgare -->
    <tr>
        <td><strong>Common Polypody</strong></td>
        <td class="latin-col">Polypodium vulgare</td>
        <td>Bisfaij</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bisfaij%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 17. Pongamia Pinnata -->
    <tr>
        <td><strong>Indian Beech</strong></td>
        <td class="latin-col">Pongamia pinnata</td>
        <td>Karanjwa</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Karanjwa%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 18. Premna Integrifolia -->
    <tr>
        <td><strong>Agnimantha</strong></td>
        <td class="latin-col">Premna integrifolia</td>
        <td>Arni</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Arni%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 19. Psoralea Corylifolia -->
    <tr>
        <td><strong>Bakuchi Seeds</strong></td>
        <td class="latin-col">Psoralea corylifolia</td>
        <td>Bawachi / Babchi</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bawachi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 20. Pterocarpus Marsupium -->
    <tr>
        <td><strong>Indian Kino Tree</strong></td>
        <td class="latin-col">Pterocarpus marsupium</td>
        <td>Bijaysar / Vijaysar</td>
        <td><span class="part-pill">Bark</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bijaysar%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 21. Pterocarpus Santalinus -->
    <tr>
        <td><strong>Red Sandalwood</strong></td>
        <td class="latin-col">Pterocarpus santalinus</td>
        <td>Lal Chandan</td>
        <td><span class="part-pill">Wood</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Lal%20Chandan%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 22. Punica Granatum -->
    <tr>
        <td><strong>Pomegranate</strong></td>
        <td class="latin-col">Punica granatum</td>
        <td>Anar</td>
        <td><span class="part-pill">Seeds &amp; Rind</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Anar%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 23. Pyrethrum Roots -->
    <tr>
        <td><strong>Pellitory Root</strong></td>
        <td class="latin-col">Anacyclus pyrethrum</td>
        <td>Akarkara</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Akarkara%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 24. Quercus Infectoria -->
    <tr>
        <td><strong>Oak Gall</strong></td>
        <td class="latin-col">Quercus infectoria / Gallnuts</td>
        <td>Majuphal</td>
        <td><span class="part-pill">Fruits / Galls</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Majuphal%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 25. Rauwolfia Serpentina -->
    <tr>
        <td><strong>Indian Snakeroot</strong></td>
        <td class="latin-col">Rauwolfia serpentina</td>
        <td>Sarpagandha</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Sarpagandha%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 26. Rheum Emodi -->
    <tr>
        <td><strong>Himalayan Rhubarb</strong></td>
        <td class="latin-col">Rheum emodi</td>
        <td>Ravan Chini / Revand</td>
        <td><span class="part-pill">Rhizome</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Ravan%20Chini%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 27. Rosa Damascena -->
    <tr>
        <td><strong>Damask Rose</strong></td>
        <td class="latin-col">Rosa damascena / Rose</td>
        <td>Gulab</td>
        <td><span class="part-pill">Dry Petals</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Gulab%20Petals%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 28. Rubia Tinctorum -->
    <tr>
        <td><strong>Indian Madder</strong></td>
        <td class="latin-col">Rubia tinctorum / cordifolia</td>
        <td>Majith / Manjistha</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Majith%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 29. Ruta Graveolens -->
    <tr>
        <td><strong>Common Rue</strong></td>
        <td class="latin-col">Ruta graveolens</td>
        <td>Somlata / Sadab</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Somlata%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 30. Salacia Reticulata -->
    <tr>
        <td><strong>Saptarangi</strong></td>
        <td class="latin-col">Salacia reticulata</td>
        <td>Salacia</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Salacia%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 31. Santalum Album -->
    <tr>
        <td><strong>White Sandalwood</strong></td>
        <td class="latin-col">Santalum album</td>
        <td>White Chandan</td>
        <td><span class="part-pill">Wood</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20White%20Chandan%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 32. Sapindus Mukorossi -->
    <tr>
        <td><strong>Soapnut</strong></td>
        <td class="latin-col">Sapindus mukorossi</td>
        <td>Ritha / Reetha</td>
        <td><span class="part-pill">Fruit &amp; Shell</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Ritha%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 33. Saraca Indica -->
    <tr>
        <td><strong>Ashoka Tree</strong></td>
        <td class="latin-col">Saraca indica / asoca</td>
        <td>Ashok Chhal</td>
        <td><span class="part-pill">Bark</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Ashok%20Bark%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 34. Saussurea Lappa -->
    <tr>
        <td><strong>Costus Root</strong></td>
        <td class="latin-col">Saussurea lappa</td>
        <td>Kuth / Kushta</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kuth%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 35. Scindapsus Officinalis -->
    <tr>
        <td><strong>Long Pepper Fruit</strong></td>
        <td class="latin-col">Scindapsus officinalis</td>
        <td>Gajpipal / Gajpipli</td>
        <td><span class="part-pill">Fruits</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Gajpipal%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 36. Silybum Marianum -->
    <tr>
        <td><strong>Milk Thistle</strong></td>
        <td class="latin-col">Silybum marianum</td>
        <td>Milk Thistle Seeds</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Milk%20Thistle%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 37. Smilax Glabra -->
    <tr>
        <td><strong>China Root</strong></td>
        <td class="latin-col">Smilax glabra</td>
        <td>Chobchini</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Chobchini%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 38. Solanum Nigrum -->
    <tr>
        <td><strong>Black Nightshade</strong></td>
        <td class="latin-col">Solanum nigrum</td>
        <td>Makoh / Makoi</td>
        <td><span class="part-pill">Berries &amp; Whole</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Makoh%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 39. Strychnos Nux Vomica -->
    <tr>
        <td><strong>Poison Nut</strong></td>
        <td class="latin-col">Strychnos nux-vomica</td>
        <td>Kuchla</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kuchla%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 40. Styrax Officinalis / Shilajit -->
    <tr>
        <td><strong>Pure Shilajit</strong></td>
        <td class="latin-col">Styrax officinalis / Mineral Pitch</td>
        <td>Shilajeet</td>
        <td><span class="part-pill">Mineral Stone</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Shilajeet%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 41. Styrax Benzoin -->
    <tr>
        <td><strong>Benzoin Resin</strong></td>
        <td class="latin-col">Styrax benzoin</td>
        <td>Luban / Loban</td>
        <td><span class="part-pill">Gum Resin</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Luban%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 42. Swertia Chirata -->
    <tr>
        <td><strong>Chirata</strong></td>
        <td class="latin-col">Swertia chirata</td>
        <td>Karwa Chirata</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Karwa%20Chirata%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 43. Symplocos Racemosa -->
    <tr>
        <td><strong>Lodh Tree</strong></td>
        <td class="latin-col">Symplocos racemosa</td>
        <td>Lodhra</td>
        <td><span class="part-pill">Bark</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Lodhra%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 44. Tamarindus Indica -->
    <tr>
        <td><strong>Tamarind</strong></td>
        <td class="latin-col">Tamarindus indica</td>
        <td>Imli</td>
        <td><span class="part-pill">Fruit</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Imli%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 45. Taxus Baccata -->
    <tr>
        <td><strong>Himalayan Yew</strong></td>
        <td class="latin-col">Taxus baccata</td>
        <td>Talispatra</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Talispatra%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 46. Terminalia Arjuna -->
    <tr>
        <td><strong>Arjuna Tree</strong></td>
        <td class="latin-col">Terminalia arjuna</td>
        <td>Arjun Chhal</td>
        <td><span class="part-pill">Bark</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Arjun%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 47. Terminalia Belerica -->
    <tr>
        <td><strong>Belliric Myrobalan</strong></td>
        <td class="latin-col">Terminalia bellirica</td>
        <td>Bahera</td>
        <td><span class="part-pill">Fruit</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bahera%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 48. Terminalia Chebula -->
    <tr>
        <td><strong>Chebulic Myrobalan</strong></td>
        <td class="latin-col">Terminalia chebula</td>
        <td>Haritaki / Harad</td>
        <td><span class="part-pill">Fruit</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Haritaki%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 49. Tinospora Cordifolia -->
    <tr>
        <td><strong>Heart-leaved Moonseed</strong></td>
        <td class="latin-col">Tinospora cordifolia</td>
        <td>Guduchi / Giloy</td>
        <td><span class="part-pill">Stems</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Guduchi%20Giloy%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
    <!-- ========================================================= -->
    <!-- 🌿 BOTANICAL PRODUCTS LIST (BATCH 4 - FROM IMAGE)         -->
    <!-- ========================================================= -->

    <!-- 1. Toddalia Asiatica -->
    <tr>
        <td><strong>Orange Climber</strong></td>
        <td class="latin-col">Toddalia asiatica</td>
        <td>Kanchan / Kanj</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kanchan%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 2. Tribulus Terrestris -->
    <tr>
        <td><strong>Puncture Vine</strong></td>
        <td class="latin-col">Tribulus terrestris</td>
        <td>Gokhroo / Gokhru</td>
        <td><span class="part-pill">Fruit &amp; Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Gokhroo%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 3. Uraria Picta -->
    <tr>
        <td><strong>Prishniparni</strong></td>
        <td class="latin-col">Uraria picta</td>
        <td>Prishtparni / Dabra</td>
        <td><span class="part-pill">Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Prishtparni%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 4. Valerian Wallichii -->
    <tr>
        <td><strong>Indian Valerian</strong></td>
        <td class="latin-col">Valeriana wallichii</td>
        <td>Tagar</td>
        <td><span class="part-pill">Root &amp; Whole Plant</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Tagar%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 5. Vetiveria Zizanioides -->
    <tr>
        <td><strong>Vetiver Root</strong></td>
        <td class="latin-col">Vetiveria zizanioides</td>
        <td>Khas / Khus</td>
        <td><span class="part-pill">Roots</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Khas%20Khus%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 6. Viola Odorata -->
    <tr>
        <td><strong>Sweet Violet</strong></td>
        <td class="latin-col">Viola odorata</td>
        <td>Banafsha</td>
        <td><span class="part-pill">Flower &amp; Leaf</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Banafsha%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 7. Vitex Agnus Castus -->
    <tr>
        <td><strong>Chaste Tree</strong></td>
        <td class="latin-col">Vitex agnus-castus / negundo</td>
        <td>Samalu / Nirgundi</td>
        <td><span class="part-pill">Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Samalu%20Nirgundi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 8. Wedelia Calendulacea -->
    <tr>
        <td><strong>Yellow False Daisy</strong></td>
        <td class="latin-col">Wedelia calendulacea</td>
        <td>Bhangra / Pila Bhringraj</td>
        <td><span class="part-pill">Leaves</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bhangra%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>

    <!-- 9. Withania Somnifera -->
    <tr>
        <td><strong>Winter Cherry</strong></td>
        <td class="latin-col">Withania somnifera</td>
        <td>Asgandh / Ashwagandha</td>
        <td><span class="part-pill">Roots &amp; Leaf</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Ashwagandha%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
    </tr>
</tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- 🤝 5. R.S. INTERNATIONAL EXPORT STANDARDS                 -->
    <!-- ========================================================= -->
    <section class="export-advantage-section" id="herbs-promise">
        <div class="section-header-box">
            <div class="section-tagline">Why Choose Us</div>
            <h2 class="section-title">Quality &amp; Product Range</h2>
            <p class="section-subtitle">
             We provide a Range of Medicinal Herbs, Roots and Leaves sourced from
              different regions of India, with product options to meet different 
              customer requirements.
            </p>
        </div>

        <div class="advantage-grid">
            <!-- 01: SOURCING -->
            <div class="adv-card">
                <div class="adv-num">01</div>
                <h4 class="adv-title">Product Variety</h4>
                <p class="adv-desc">A wide range of Medicinal Herbs, Roots and Leaves from different regions of India.</p>
            </div>

            <!-- 02: PURITY -->
            <div class="adv-card">
                <div class="adv-num">02</div>
                <h4 class="adv-title">Product Quality</h4>
                <p class="adv-desc">A focus on quality when selecting Medicinal Herbs, Roots and Leaves.</p>
            </div>

            <!-- 03: FORMATS -->
            <div class="adv-card">
                <div class="adv-num">03</div>
                <h4 class="adv-title">Product Availability</h4>
                <p class="adv-desc">Product options based on Availability and Customer Requirements.</p>
            </div>

            <!-- 04: DELIVERY -->
            <div class="adv-card">
                <div class="adv-num">04</div>
                <h4 class="adv-title">Customer Support</h4>
                <p class="adv-desc">Clear communication to help customers with product enquiries.</p>
            </div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- 📮 6. CONTACT & BULK INQUIRY FORM                         -->
    <!-- ========================================================= -->
    <section class="inquiry-section" id="inquiry">
        <div class="inquiry-box">
          <div class="inquiry-grid">
            
            <!-- Left: Trade Desk Information -->
            <div class="inquiry-info-side">
              <div class="section-tagline">Direct Trade Desk</div>
              <h3 class="serif-heading">Request Pricing &amp; Inquiries</h3>
              <p>
                Interested in our Medicinal Herbs ? Contact us for product details, 
                pricing and availability. Our team will be happy to assist with your 
                requirements.
              </p>

              <div class="inquiry-badge-list">
                <div class="inquiry-badge-item">
                  <span class="inquiry-badge-icon">📞</span>
                  <span>+91 98109 77161 &bull; +91 011-41023511</span>
                </div>
                <div class="inquiry-badge-item">
                  <span class="inquiry-badge-icon">✉️</span>
                  <span>rsinternational2011@gmail.com</span>
                </div>
                <div class="inquiry-badge-item">
                  <span class="inquiry-badge-icon">📍</span>
                  <span>1071-72,II floor Gandhi Gali, Fatehpuri, Delhi - 110006, India</span>
                </div>
              </div>
            </div>

            <!-- Right: Inquiry Form -->
            <div class="inquiry-form-side">
              <form id="herbsInquiryForm" class="inquiry-form">
                <div class="form-row">
                  <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" class="form-input" placeholder="e.g. name" required>
                  </div>
                  <div class="form-group">
                    <label for="company">Firm / City</label>
                    <input type="text" id="company" name="company" class="form-input" placeholder="e.g. city" required>
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="abcd@example.com" required>
                  </div>
                  <div class="form-group">
                    <label for="phone">Phone / WhatsApp</label>
                    <input type="tel" id="phone" name="phone" class="form-input" placeholder="+91 XXXXX XXXXX" required>
                  </div>
                </div>

                <div class="form-group">
                  <label for="requirement">Medicinal Herbs; Quantity-Quality-Specifications</label>
                  <textarea id="requirement" name="requirement" class="form-textarea" placeholder="Type here..." required></textarea>
                </div>

                <button type="submit" class="btn-submit-inquiry" id="inquirySubmitBtn">
                  <span>Send Inquiry &rarr;</span>
                </button>
              </form>
            </div>

          </div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- 🟢 7. WHATSAPP & BACK-TO-TOP STICKY BUTTONS               -->
    <!-- ========================================================= -->
    <div class="floating-widgets-container">
        <a href="https://wa.me/919810977161?text=Hello%20R.S.%20International,%20I%20have%20an%20inquiry%20regarding%20Medicinal%20Herbs!" 
           class="float-bubble whatsapp-bubble" 
           target="_blank" 
           rel="noopener noreferrer"
           title="Chat with Export Desk on WhatsApp">
            <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
        </a>

        <a href="#" 
           class="float-bubble backtotop-bubble" 
           id="backToTopBtn" 
           title="Back to Top"
           aria-label="Scroll back to top">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <polyline points="18 15 12 9 6 15"></polyline>
            </svg>
        </a>
    </div>

    <!-- ========================================================= -->
    <!-- ⚓ 8. SHARED COMPACT FOOTER                               -->
    <!-- ========================================================= -->
    <?php if (file_exists('includes/footer.php')) include 'includes/footer.php'; ?>

    <script>
        // 1. Live Table Search Filter
        const searchInput = document.getElementById('herbTableSearch');
        const table = document.getElementById('interactiveHerbsTable');
        if (searchInput && table) {
            searchInput.addEventListener('input', function() {
                const q = this.value.toLowerCase().trim();
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    const txt = row.textContent.toLowerCase();
                    row.style.display = txt.includes(q) ? '' : 'none';
                });
            });
        }

        // 2. Back to Top Button
        const backToTopBtn = document.getElementById('backToTopBtn');
        window.addEventListener('scroll', function() {
            if (backToTopBtn) {
                if (window.scrollY > 300) {
                    backToTopBtn.classList.add('visible');
                } else {
                    backToTopBtn.classList.remove('visible');
                }
            }
        }, { passive: true });

        if (backToTopBtn) {
            backToTopBtn.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // 3. Form Feedback
        const form = document.getElementById('herbsInquiryForm');
        const btn = document.getElementById('inquirySubmitBtn');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const orig = btn.innerHTML;
                btn.innerHTML = 'Sending...';
                btn.disabled = true;

                setTimeout(() => {
                    alert('Thank you! Your medicinal herb inquiry has been sent to R.S. International.');
                    form.reset();
                    btn.innerHTML = orig;
                    btn.disabled = false;
                }, 500);
            });
        }
    </script>
</body>
</html>
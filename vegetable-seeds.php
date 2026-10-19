<?php
/**
 * ==========================================================================
 * R.S. International - Master Organic Vegetable Seeds Page (vegetable-seeds.php)
 * Premium Non-GMO, Open-Pollinated & Heirloom Vegetable Seeds for Global Export
 * Design & Layout identical to medicinal-herbs.php, spices.php & dry-fruits.php
 * ==========================================================================
 */

$page_title = "Vegetable & Heirloom Seeds for Export";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Organic Vegetable &amp; Heirloom Seeds for Export | R.S. International</title>
  <meta name="description" content="Export-quality non-GMO and heirloom vegetable seeds with high germination rates: Okra, Tomato, Chilli, Eggplant, Cucumber, and leafy greens for commercial agriculture.">
  <meta name="keywords" content="vegetable seeds exporter India, non-GMO heirloom seeds, commercial vegetable seeds wholesale, organic farm seeds, open pollinated seeds India">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="author" content="R.S. International">
  <link rel="canonical" href="https://rsinternational.com/vegetable-seeds.php">

  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="assets/images/logo1.jpeg">
  <link rel="apple-touch-icon" href="assets/images/logo1.jpeg">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_US">
  <meta property="og:site_name" content="R.S. International">
  <meta property="og:title" content="Organic Vegetable &amp; Heirloom Seeds for Export | R.S. International">
  <meta property="og:description" content="Export-quality non-GMO and heirloom vegetable seeds with high germination rates for commercial farming and export.">
  <meta property="og:url" content="https://rsinternational.com/vegetable-seeds.php">
  <meta property="og:image" content="assets/images/vegetable.png">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Organic Vegetable &amp; Heirloom Seeds for Export | R.S. International">
  <meta name="twitter:description" content="High-germination heirloom and non-GMO vegetable seeds for commercial farming and export.">
  <meta name="twitter:image" content="assets/images/vegetable.png">

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "CollectionPage",
        "@id": "https://rsinternational.com/vegetable-seeds.php#webpage",
        "url": "https://rsinternational.com/vegetable-seeds.php",
        "name": "Organic Vegetable & Heirloom Seeds Collection | R.S. International",
        "description": "Export-quality non-GMO and heirloom vegetable seeds with high germination rates: Okra, Tomato, Chilli, Eggplant, Cucumber, and leafy greens for commercial agriculture."
      },
      {
        "@type": "BreadcrumbList",
        "@id": "https://rsinternational.com/vegetable-seeds.php#breadcrumb",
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
            "item": "https://rsinternational.com/vegetable-seeds.php"
          },
          {
            "@type": "ListItem",
            "position": 3,
            "name": "Vegetable & Heirloom Seeds",
            "item": "https://rsinternational.com/vegetable-seeds.php"
          }
        ]
      },
      {
        "@type": "ItemList",
        "@id": "https://rsinternational.com/vegetable-seeds.php#itemlist",
        "name": "Heirloom & Non-GMO Vegetable Seeds for Export",
        "itemListElement": [
          {
            "@type": "Product",
            "position": 1,
            "name": "Heirloom Okra Seeds (Abelmoschus esculentus)",
            "description": "High-yield, disease-resistant okra seeds with >90% germination test score."
          },
          {
            "@type": "Product",
            "position": 2,
            "name": "Desi Pusa Ruby Tomato Seeds",
            "description": "Open-pollinated indeterminate tomato seeds with deep red flesh and high acidity."
          },
          {
            "@type": "Product",
            "position": 3,
            "name": "Pungent Hot Chilli Seeds (Guntur Sannam)",
            "description": "Heavy-fruiting export variety yielding uniform spicy pods."
          },
          {
            "@type": "Product",
            "position": 4,
            "name": "Crisp Garden Cucumber Seeds",
            "description": "Early-maturing prolific cucumber seeds ideal for greenhouse and open field."
          }
        ]
      }
    ]
  }
  </script>
  
  <!-- Google Fonts: Hind (Body), Playfair Display (Headings), Plus Jakarta Sans (UI) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

  <style>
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
    /* 🌾 1. HERO SECTION WITH IMAGE (CLASSIC BOTANICAL STYLE)   */
    /* ========================================================= */
    .seeds-hero {
      position: relative;
      padding: 60px 8%;
      background-color: var(--color-bg-sand);
      border-bottom: 1px solid var(--color-border);
    }

    .seeds-hero-container {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1.15fr;
      gap: 55px;
      align-items: center;
    }

    /* Image Box with Fine Museum Frame */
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

    .hero-main-title {
      font-size: clamp(34px, 4vw, 48px);
      line-height: 1.15;
      color: var(--color-primary);
      margin-bottom: 16px;
      font-weight: 700;
    }

    .hero-main-desc {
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
    /* 📜 2. CLEAN TYPOGRAPHY OVERVIEW STRIP                     */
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
    /* 🔬 3. SEEDS SPECIFICATIONS TABLE                          */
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

    .seeds-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      font-size: 14.5px;
    }

    .seeds-table th {
      background-color: var(--color-primary);
      color: #ffffff;
      font-family: var(--font-ui);
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      padding: 12px 16px;
    }

    .seeds-table th:first-child { border-top-left-radius: 4px; }
    .seeds-table th:last-child { border-top-right-radius: 4px; }

    .seeds-table td {
      padding: 12px 16px;
      border-bottom: 1px solid var(--color-border);
      color: var(--color-text-body);
      vertical-align: middle;
      transition: background 0.2s ease;
    }

    .seeds-table tr:hover td {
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
    /* 🤝 4. R.S. INTERNATIONAL EXPORT STANDARDS                 */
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
    /* 📮 5. CONTACT & BULK INQUIRY FORM                         */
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

    /* Floating WhatsApp & Back to top */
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

    .whatsapp-bubble { background-color: #25d366; color: #ffffff; }
    .backtotop-bubble {
      background-color: var(--color-primary);
      color: #ffffff;
      border: 1.5px solid #ded5c5;
      opacity: 0;
      visibility: hidden;
      transform: translateY(15px);
      transition: all 0.3s ease;
    }
    .backtotop-bubble.visible { opacity: 1; visibility: visible; transform: translateY(0); }

    /* Responsive */
    @media (max-width: 992px) {
      .seeds-hero-container {
        grid-template-columns: 1fr;
        gap: 35px;
      }
      .advantage-grid { grid-template-columns: repeat(2, 1fr); }
      .inquiry-grid { grid-template-columns: 1fr; gap: 30px; }
    }

    @media (max-width: 600px) {
      .seeds-hero { padding: 45px 5%; }
      .hero-frame img { height: 260px; }
      .overview-strip, .table-section, .export-advantage-section, .inquiry-section { padding: 40px 5%; }
      .advantage-grid { grid-template-columns: 1fr; }
      .table-card-wrapper { padding: 20px 14px; }
      .table-header-flex { flex-direction: column; align-items: flex-start; }
      .table-search-input { width: 100%; }
      .inquiry-box { padding: 25px 18px; }
      .form-row { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <!-- 🌿 NAVIGATION -->
  <?php if (file_exists('includes/navbar.php')) include 'includes/navbar.php'; ?>

  <!-- 🌾 1. HERO SECTION WITH IMAGE -->
  <header class="seeds-hero">
    <div class="seeds-hero-container">
      
      <!-- Left: Framed Hero Image -->
      <div class="hero-img-wrap">
        <div class="hero-frame">
          <img 
            src="assets/images/vegetable.png" 
            alt="R.S. International Organic Vegetable Seeds" 
            loading="eager"
            onerror="this.src='https://images.unsplash.com/photo-1592417817098-8f3d69109853?w=800&auto=format&fit=crop&q=80';"
          >
        </div>
        <div class="hero-img-badge">
          <span>🌱</span>
          <span>100% Non-GMO &amp; Heirloom Seeds</span>
        </div>
      </div>

      <!-- Right: Content -->
      <div class="hero-content">
        <div class="breadcrumb-nav">
          <a href="index.php">Home</a>
          <span>/</span>
          <span>Vegetable Seeds</span>
        </div>

        <div class="section-tagline">Trusted Exporter • Pure Botanicals</div>

        <h1 class="hero-main-title">
          Organic Vegetable Seeds
        </h1>

        <p class="hero-main-desc">
          Welcome to RS International. Sourced from native seed-keeper networks, certified agronomy institutes, and organic farm cooperatives across India. 100% open-pollinated, untreated, non-hybrid seeds offering 90%+ germination vigor.
        </p>

        <div class="hero-badge-strip">
          <div class="hero-badge-item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
            <span>90%+ Germination Tested</span>
          </div>
          <div class="hero-badge-item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span>100% Non-GMO Open Pollinated</span>
          </div>
          <div class="hero-badge-item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            <span>Zero Chemical Coating</span>
          </div>
        </div>

        <a href="#botanical-table" class="btn-hero-explore">
          <span>Explore Seeds Directory</span>
          <span>&darr;</span>
        </a>
      </div>

    </div>
  </header>

  <!-- 📜 2. OVERVIEW STRIP -->
 
  <!-- ========================================================= -->
  <!-- 🌱 SHORT OVERVIEW STRIP (VEGETABLE SEEDS - DOMESTIC)       -->
  <!-- ========================================================= -->
  <section class="overview-strip">
    <div class="overview-inner">
      <div class="section-tagline">Pure Desi Seeds • High Germination</div>
      <h2 class="overview-title">Natural Vegetable Seeds for Healthy Crops</h2>
      <p class="overview-desc">
        We supply clean, chemical-free native vegetable seeds directly to farmers, nurseries, and seed dealers across India—carefully selected for quick sprouting, vigorous plant growth, and authentic farm taste.
      </p>
    </div>
  </section>
  <!-- 🔬 3. SEEDS SPECIFICATIONS TABLE -->
  <section class="table-section" id="botanical-table">
    <div class="table-card-wrapper">
      <div class="table-header-flex">
        <div>
          <div class="section-tagline">Vegetable Seeds Directory</div>
          <h2 class="table-heading-title">Botanical Specifications &amp; Variety Profiles</h2>
        </div>
        <input 
          type="text" 
          id="seedTableSearch" 
          class="table-search-input" 
          placeholder="Filter seeds (e.g. Tomato, Palak)..."
          aria-label="Filter Seeds"
        >
      </div>

      <div class="table-responsive">
        <table class="seeds-table" id="interactiveSeedsTable">
          <thead>
            <tr>
              <th>Common / Variety Name</th>
              <th>Botanical (Latin) Name</th>
              <th>Indian / Local Name</th>
              <th>Seed Class / Type</th>
              <th>Germination / Purity</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>Tomato (Pusa Ruby)</strong></td>
              <td class="latin-col">Solanum lycopersicum</td>
              <td>Pusa Ruby Desi Tamatar</td>
              <td><span class="part-pill">Open-Pollinated Seeds</span></td>
              <td>90%+ Germination • 99% Pure</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Tomato%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Spinach (Broad Leaf)</strong></td>
              <td class="latin-col">Spinacia oleracea</td>
              <td>Desi Broad-Leaf Palak</td>
              <td><span class="part-pill">Cold-Hardy Foliage Seeds</span></td>
              <td>High Viability • Multi-Cut</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Spinach%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Cucumber (Crisp Heirloom)</strong></td>
              <td class="latin-col">Cucumis sativus</td>
              <td>Desi Crisp Kheera</td>
              <td><span class="part-pill">Summer Vine Seeds</span></td>
              <td>Sortex Cleaned • Non-Hybrid</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Cucumber%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Red Carrot (Desi Lal)</strong></td>
              <td class="latin-col">Daucus carota</td>
              <td>Desi Red Gajar</td>
              <td><span class="part-pill">Winter Heirloom Seeds</span></td>
              <td>High Germination • Untreated</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Carrot%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Okra / Lady Finger</strong></td>
              <td class="latin-col">Abelmoschus esculentus</td>
              <td>Pusa Sawani Bhindi</td>
              <td><span class="part-pill">Tender Green Pod Seeds</span></td>
              <td>Certified Germination &gt; 85%</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Okra%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Green Chilli (Jwala)</strong></td>
              <td class="latin-col">Capsicum annuum</td>
              <td>Jwala Teekhi Hari Mirch</td>
              <td><span class="part-pill">Sun-Cured Pungent Seeds</span></td>
              <td>High Pungency • Grade A</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Chilli%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>French Bean (Climbing)</strong></td>
              <td class="latin-col">Phaseolus vulgaris</td>
              <td>Kashmiri French Bean / Rajma</td>
              <td><span class="part-pill">Climbing Pod Seeds</span></td>
              <td>Organic Certified • Vigorous</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20French%20Bean%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Radish (Pusa Chetki)</strong></td>
              <td class="latin-col">Raphanus sativus</td>
              <td>Pusa Chetki Desi Mooli</td>
              <td><span class="part-pill">Crisp Taproot Seeds</span></td>
              <td>Fast 40-Day Maturity</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Radish%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Coriander (Pant Haritima)</strong></td>
              <td class="latin-col">Coriandrum sativum</td>
              <td>Pant Haritima Desi Dhaniya</td>
              <td><span class="part-pill">Multi-Cut Aromatic Seeds</span></td>
              <td>Double Split • High Essential Oil</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Coriander%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Brinjal / Eggplant</strong></td>
              <td class="latin-col">Solanum melongena</td>
              <td>Pusa Purple Gol Baingan</td>
              <td><span class="part-pill">Native Heirloom Seeds</span></td>
              <td>High Purity • Heat Tolerant</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Brinjal%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Bottle Gourd (Lauki)</strong></td>
              <td class="latin-col">Lagenaria siceraria</td>
              <td>Desi Gol / Lambi Lauki</td>
              <td><span class="part-pill">Summer Vine Seeds</span></td>
              <td>Bold Kernel • 90%+ Germination</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Bottle%20Gourd%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Bitter Gourd (Karela)</strong></td>
              <td class="latin-col">Momordica charantia</td>
              <td>Desi Chhota Karela</td>
              <td><span class="part-pill">Medicative Vine Seeds</span></td>
              <td>Deep Ridged • High Germination</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Bitter%20Gourd%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Fenugreek Greens (Methi)</strong></td>
              <td class="latin-col">Trigonella foenum-graecum</td>
              <td>Kasuri / Desi Methi</td>
              <td><span class="part-pill">Leafy Herb Seeds</span></td>
              <td>98% Sortex Purity • Multi-Cut</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Methi%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
            <tr>
              <td><strong>Onion (Nasik Red)</strong></td>
              <td class="latin-col">Allium cepa</td>
              <td>Nasik Lal Pyaz</td>
              <td><span class="part-pill">Bulb Crop Seeds</span></td>
              <td>High Storage Viability • True Heirloom</td>
              <td><a href="https://wa.me/919876543210?text=Inquiry%20for%20Onion%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- 🤝 4. R.S. INTERNATIONAL EXPORT STANDARDS -->
      <!-- ========================================================= -->
    <!-- 🌱 SIMPLE QUALITY PROMISE SECTION (VEGETABLE SEEDS)        -->
    <!-- ========================================================= -->
    <section class="export-advantage-section" id="seeds-promise">
        <div class="section-header-box">
            <div class="section-tagline">Why Choose Us</div>
            <h2 class="section-title">Our Seed Quality Promise</h2>
            <p class="section-subtitle">
                Supplying clean, high-germination vegetable seeds directly to farmers, nurseries, and seed dealers across India.
            </p>
        </div>

        <div class="advantage-grid">
            <!-- 01: DESI SEEDS -->
            <div class="adv-card">
                <div class="adv-num">01</div>
                <h4 class="adv-title">Traditional Desi Seeds</h4>
                <p class="adv-desc">Pure open-pollinated native varieties that produce healthy crops, strong plants, and authentic taste.</p>
            </div>

            <!-- 02: HIGH GERMINATION -->
            <div class="adv-card">
                <div class="adv-num">02</div>
                <h4 class="adv-title">High Germination Vigour</h4>
                <p class="adv-desc">Freshly harvested, sound seeds selected to sprout quickly and grow vigorously in Indian soil and climate.</p>
            </div>

            <!-- 03: NO CHEMICALS -->
            <div class="adv-card">
                <div class="adv-num">03</div>
                <h4 class="adv-title">Zero Chemical Coatings</h4>
                <p class="adv-desc">100% natural seeds completely free from toxic chemical dyes, synthetic powder, or artificial treatments.</p>
            </div>

            <!-- 04: AIRTIGHT PACKING -->
            <div class="adv-card">
                <div class="adv-num">04</div>
                <h4 class="adv-title">Moisture-Proof Packing</h4>
                <p class="adv-desc">Sealed in airtight packets to protect seed life and freshness, with prompt delivery directly from Delhi across India.</p>
            </div>
        </div>
    </section>

  <!-- 📮 5. CONTACT & BULK INQUIRY FORM -->
    <!-- ========================================================= -->
  <!-- 📩 DOMESTIC TRADE INQUIRY & CONTACT SECTION                -->
  <!-- ========================================================= -->
  <section class="inquiry-section" id="inquiry">
    <div class="inquiry-box">
      <div class="inquiry-grid">
        
        <!-- Left: Trade Desk Information -->
        <div class="inquiry-info-side">
          <div class="section-tagline">Direct Trade Desk</div>
          <h3 class="serif-heading">Request Pricing &amp; Inquiries</h3>
          <p>
            Looking for pure vegetable seeds, custom retail packing, or bulk supply? Connect directly with our central Delhi trade desk for prompt assistance and best quotes.
          </p>

          <div class="inquiry-badge-list">
            <div class="inquiry-badge-item">
              <span class="inquiry-badge-icon">📞</span>
              <span>+91 98109 77161 &bull; 011-41023511</span>
            </div>
            <div class="inquiry-badge-item">
              <span class="inquiry-badge-icon">✉️</span>
              <span>rsinternational2011@gmail.com</span>
            </div>
            <div class="inquiry-badge-item">
              <span class="inquiry-badge-icon">📍</span>
              <span>1071-72, Gandhi Gali, Fatehpuri, Delhi - 110006</span>
            </div>
          </div>
        </div>

        <!-- Right: Inquiry Form -->
        <div class="inquiry-form-side">
          <form id="seedsInquiryForm" class="inquiry-form">
            <div class="form-row">
              <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" class="form-input" placeholder="e.g. Rajesh Kumar" required>
              </div>
              <div class="form-group">
                <label for="company">Firm / City</label>
                <input type="text" id="company" name="company" class="form-input" placeholder="e.g. Kisan Agro, Jaipur" required>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="rajesh@example.com" required>
              </div>
              <div class="form-group">
                <label for="phone">Phone / WhatsApp</label>
                <input type="tel" id="phone" name="phone" class="form-input" placeholder="+91 98109 XXXXX" required>
              </div>
            </div>

            <div class="form-group">
              <label for="requirement">Seed Varieties &amp; Estimated Quantity</label>
              <textarea id="requirement" name="requirement" class="form-textarea" placeholder="Specify varieties needed (e.g. Desi Palak 100kg, Pusa Ruby Tomato 50kg, Kheera Seeds)..." required></textarea>
            </div>

            <button type="submit" class="btn-submit-inquiry" id="inquirySubmitBtn">
              <span>Send Inquiry &rarr;</span>
            </button>
          </form>
        </div>

      </div>
    </div>
  </section>

  <!-- 🟢 WHATSAPP & BACK-TO-TOP STICKY BUTTONS -->
  <div class="floating-widgets-container">
    <a href="https://wa.me/919876543210?text=Hello%20R.S.%20International,%20I%20have%20an%20inquiry%20regarding%20Organic%20Vegetable%20Seeds!" 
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

  <!-- 🌿 FOOTER -->
  <?php if (file_exists('includes/footer.php')) include 'includes/footer.php'; ?>

  <script>
    // Live Search Filter
    const searchInput = document.getElementById('seedTableSearch');
    const table = document.getElementById('interactiveSeedsTable');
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

    // Back to Top Scroll Behavior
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

    // Bulk Inquiry Form Client Simulation
    const form = document.getElementById('seedsInquiryForm');
    const btn = document.getElementById('inquirySubmitBtn');
    if (form) {
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        const orig = btn.innerHTML;
        btn.innerHTML = 'Sending...';
        btn.disabled = true;

        setTimeout(() => {
          alert('Thank you! Your seed inquiry has been sent to R.S. International.');
          form.reset();
          btn.innerHTML = orig;
          btn.disabled = false;
        }, 500);
      });
    }
  </script>
</body>
</html>
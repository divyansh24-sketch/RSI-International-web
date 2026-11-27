<?php
// Prevent Hostinger CDN & browser caching so latest changes load immediately
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

/**
 * ==========================================================================
 * R.S. International - Indian Spices & Botanicals (spices.php)
 * Premium Whole & Ground Spices | Pure & Farm-Direct Sourcing
 * Hub: 1071-72, Gandhi Gali, Fatehpuri, Delhi - 110006
 * ==========================================================================
 */

$page_title = "Pure Indian Spices & Direct Sourcing - R.S. International";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pure Indian Spices Wholesale Exporter &amp; Supplier | R.S. International</title>
  <meta name="description" content="Wholesale exporter of authentic whole &amp; ground Indian spices: black pepper, turmeric, cardamom, cumin &amp; cloves from Khari Baoli, Delhi. Inquire for bulk rates.">
  <meta name="keywords" content="pure Indian spices wholesale, spice exporter Delhi, authentic whole spices, Khari Baoli spice merchant, black pepper bulk exporter, turmeric finger India, green cardamom wholesale">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="author" content="R.S. International">
  <link rel="canonical" href="https://rsinternational.com/spices.php">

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
  <meta property="og:title" content="Pure Indian Spices Wholesale Exporter &amp; Supplier | R.S. International">
  <meta property="og:description" content="Wholesale exporter of authentic whole &amp; ground Indian spices: black pepper, turmeric, cardamom, cumin &amp; cloves from Khari Baoli, Delhi. Inquire for bulk rates.">
  <meta property="og:url" content="https://rsinternational.com/spices.php">
  <meta property="og:image" content="https://rsinternational.com/assets/images/spices.jpg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="Authentic Indian Spices Collection - R.S. International">
  <meta name="theme-color" content="#1e3827">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Pure Indian Spices Wholesale Exporter &amp; Supplier | R.S. International">
  <meta name="twitter:description" content="Single-origin whole &amp; ground Indian spices supplied across the globe with lab-verified purity and export packaging.">
  <meta name="twitter:image" content="https://rsinternational.com/assets/images/spices.jpg">
  <meta name="twitter:image:alt" content="Authentic Indian Spices Collection - R.S. International">

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "CollectionPage",
        "@id": "https://rsinternational.com/spices.php#webpage",
        "url": "https://rsinternational.com/spices.php",
        "name": "Indian Spices Direct Collection | R.S. International",
        "description": "Premium whole and ground spices for food brands, processors, and bulk buyers across India."
      },
      {
        "@type": "BreadcrumbList",
        "@id": "https://rsinternational.com/spices.php#breadcrumb",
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
            "item": "https://rsinternational.com/spices.php"
          },
          {
            "@type": "ListItem",
            "position": 3,
            "name": "Indian Spices",
            "item": "https://rsinternational.com/spices.php"
          }
        ]
      },
      {
        "@type": "ItemList",
        "@id": "https://rsinternational.com/spices.php#itemlist",
        "name": "Authentic Indian Spices for Export",
        "itemListElement": [
          {
            "@type": "Product",
            "position": 1,
            "name": "Tellicherry Bold Black Pepper (Piper nigrum)",
            "description": "Sun-dried bold black peppercorns with high natural piperine content."
          },
          {
            "@type": "Product",
            "position": 2,
            "name": "Alleppey Finger Turmeric (Curcuma longa)",
            "description": "High-curcumin whole cured turmeric fingers for pharmaceutical and spice trade."
          },
          {
            "@type": "Product",
            "position": 3,
            "name": "Extra-Bold Green Cardamom (Elettaria cardamomum)",
            "description": "8mm+ extra bold aromatic green cardamom pods from Western Ghats."
          },
          {
            "@type": "Product",
            "position": 4,
            "name": "Whole Zanzibar & Indian Cloves (Syzygium aromaticum)",
            "description": "High essential oil content whole headless and headed cloves for wholesale export."
          }
        ]
      }
    ]
  }
  </script>
  
  <!-- Google Fonts -->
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
    /* 🌾 1. HERO SECTION WITH IMAGE                             */
    /* ========================================================= */
    .spices-hero {
      position: relative;
      padding: 60px 8%;
      background-color: var(--color-bg-sand);
      border-bottom: 1px solid var(--color-border);
    }

    .spices-hero-container {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1.15fr;
      gap: 55px;
      align-items: center;
    }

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

    .spices-hero-title {
      font-size: clamp(34px, 4vw, 48px);
      line-height: 1.15;
      color: var(--color-primary);
      margin-bottom: 16px;
      font-weight: 700;
    }

    .spices-hero-desc {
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
    /* 📜 2. OVERVIEW STRIP                                      */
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
    /* 🔬 3. SPICES SPECIFICATIONS TABLE                         */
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

    .spices-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      font-size: 14.5px;
    }

    .spices-table th {
      background-color: var(--color-primary);
      color: #ffffff;
      font-family: var(--font-ui);
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      padding: 13px 18px;
    }

    .spices-table th:first-child { border-top-left-radius: 4px; }
    .spices-table th:last-child { border-top-right-radius: 4px; }

    .spices-table td {
      padding: 13px 18px;
      border-bottom: 1px solid var(--color-border);
      color: var(--color-text-body);
      vertical-align: middle;
      transition: background 0.2s ease;
    }

    .spices-table tr:hover td {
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
      padding: 3px 12px;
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
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    .action-inquire-link:hover {
      text-decoration: underline;
      color: var(--color-primary);
    }

    /* ========================================================= */
    /* 🤝 4. R.S. INTERNATIONAL QUALITY & HERITAGE STANDARDS     */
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

    .inquiry-badge-item a {
      color: var(--color-primary);
      text-decoration: none;
    }

    .inquiry-badge-item a:hover {
      text-decoration: underline;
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

    /* Responsive adjustments */
    @media (max-width: 992px) {
      .spices-hero-container {
        grid-template-columns: 1fr;
        gap: 35px;
      }
      .advantage-grid { grid-template-columns: repeat(2, 1fr); }
      .inquiry-grid { grid-template-columns: 1fr; gap: 30px; }
    }

    @media (max-width: 600px) {
      .spices-hero { padding: 45px 5%; }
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

  <!-- 🌾 1. HERO SECTION -->
  <header class="spices-hero">
    <div class="spices-hero-container">
      
      <!-- Left: Framed Hero Image -->
      <div class="hero-img-wrap">
        <div class="hero-frame">
          <img 
            src="assets/images/spices.png" 
            alt="R.S. International Pure &amp; Authentic Spices" 
            loading="eager"
            onerror="this.src='https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=700&auto=format&fit=crop&q=80';"
          >
        </div>
        
      </div>

      <!-- Right: Content -->
      <div class="hero-content">
        

        <div class="section-tagline">Heritage Quality • Direct Farm Sourcing • Delhi Hub</div>

        <h1 class="spices-hero-title">
          Pure &amp; Authentic INDIAN SPICES.
        </h1>

        <p class="spices-hero-desc">
          Welcome to <b>R.S. International</b>. based in Delhi, we offer a wide range of whole and ground Spices for commercial
           kitchens, food industries and other businesses across India.
        </p>

        <div class="hero-badge-strip">
          <div class="hero-badge-item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
            <span>Rich Aroma &amp; Natural Oils</span>
          </div>
          <div class="hero-badge-item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span>Machine Cleaned &amp; Sorted</span>
          </div>
          <div class="hero-badge-item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            <span>100% Unadulterated</span>
          </div>
        </div>

        <a href="#botanical-table" class="btn-hero-explore">
          <span>View Spices Directory</span>
          <span>&darr;</span>
        </a>
      </div>

    </div>
  </header>

  <!-- 📜 2. OVERVIEW STRIP -->
  <section class="overview-strip">
    <div class="overview-inner">
      <div class="section-tagline">Quality &amp; Purity Assured</div>
      <h2 class="overview-title">Finest INDIAN SPICES for Domestic Markets &amp; Leading Brands</h2>
      <p class="overview-desc">
       At <b>R.S. International</b>, we offer a range of Whole and Ground Spices for 
       cooking, food production and Ayurvedic products. Our selection caters to the 
       needs of food industries,
        commercial kitchens and other businesses across India.</p>
    </div>
  </section>

  <!-- 🔬 3. SPICES SPECIFICATIONS TABLE (EXACT 27 ITEMS FROM IMAGE, NO EXPORT FORMAT COLUMN) -->
  <section class="table-section" id="botanical-table">
    <div class="table-card-wrapper">
      <div class="table-header-flex">
        <div>
          <div class="section-tagline">Product Directory</div>
          <h2 class="table-heading-title">Spices Specifications &amp; Local Names</h2>
        </div>
        <input 
          type="text" 
          id="spiceTableSearch" 
          class="table-search-input" 
          placeholder="Search spices (e.g. Jeera, Haldi, Kali Mirch)..."
          aria-label="Filter spices"
        >
      </div>

      <div class="table-responsive">
        <table class="spices-table" id="interactiveSpicesTable">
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
            <!-- 1. Allium Sativum -->
            <tr>
              <td><strong>Garlic</strong></td>
              <td class="latin-col">Allium sativum</td>
              <td>Lahsun / Garlic</td>
              <td><span class="part-pill">Bulb</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Lason%20Garlic%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 2. Anethum Graveolens -->
            <tr>
              <td><strong>Dill Seeds</strong></td>
              <td class="latin-col">Anethum graveolens</td>
              <td>Dill Seeds / Soya</td>
              <td><span class="part-pill">Seeds</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Dil%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 3. Bay Leaves -->
            <tr>
              <td><strong>Bay Leaves</strong></td>
              <td class="latin-col">Cinnamomum tamala</td>
              <td>Tej Patra</td>
              <td><span class="part-pill">Leaves</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Tej%20Patra%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 4. Black Cardamomum -->
            <tr>
              <td><strong>Black Cardamom</strong></td>
              <td class="latin-col">Amomum subulatum</td>
              <td>Badi Elaichi</td>
              <td><span class="part-pill">Fruit / Seeds</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Bari%20Illachi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 5. Capsicum Annum -->
            <tr>
              <td><strong>Red Chilli</strong></td>
              <td class="latin-col">Capsicum annuum</td>
              <td>Chilly / Lal Mirch</td>
              <td><span class="part-pill">Pods</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Chilly%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 6. Cinnamomum Cassia -->
            <tr>
              <td><strong>Cinnamon</strong></td>
              <td class="latin-col">Cinnamomum cassia</td>
              <td>Dalchini</td>
              <td><span class="part-pill">Bark</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Dalchini%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 7. Coriander Sativam -->
            <tr>
              <td><strong>Coriander Seeds</strong></td>
              <td class="latin-col">Coriandrum sativum</td>
              <td>Dhania</td>
              <td><span class="part-pill">Seeds</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Dhania%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 8. Crocus Sativus -->
            <tr>
              <td><strong>Saffron</strong></td>
              <td class="latin-col">Crocus sativus</td>
              <td>Kesar</td>
              <td><span class="part-pill">Flower / Leaf</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kesar%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 9. Cumin Seeds -->
            <tr>
              <td><strong>Cumin Seeds</strong></td>
              <td class="latin-col">Cuminum cyminum</td>
              <td>Jeera</td>
              <td><span class="part-pill">Seeds</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Jeera%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 10. Curcuma Longa -->
            <tr>
              <td><strong>Turmeric</strong></td>
              <td class="latin-col">Curcuma longa</td>
              <td>Haldi</td>
              <td><span class="part-pill">Rhizome</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Haldi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 11. Elettaria Cardamomum -->
            <tr>
              <td><strong>Green Cardamom</strong></td>
              <td class="latin-col">Elettaria cardamomum</td>
              <td>Chhoti Elaichi</td>
              <td><span class="part-pill">Fruit / Seeds</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Ch.Illachi%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 12. Ferula Asafetida -->
            <tr>
              <td><strong>Asafoetida</strong></td>
              <td class="latin-col">Ferula assa-foetida</td>
              <td>Hing</td>
              <td><span class="part-pill">Resin</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Hing%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 13. Foeniculum Vulgare Miller -->
            <tr>
              <td><strong>Fennel Seeds</strong></td>
              <td class="latin-col">Foeniculum vulgare</td>
              <td>Saunf</td>
              <td><span class="part-pill">Seeds</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Saunf%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 14. Illicium Anisatum -->
            <tr>
              <td><strong>Star Anise</strong></td>
              <td class="latin-col">Illicium anisatum / verum</td>
              <td>Badiyan / Chakri Phool</td>
              <td><span class="part-pill">Flower</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Baidyan%20Star%20Anise%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 15. Mangifera Indica -->
            <tr>
              <td><strong>Dry Mango Powder</strong></td>
              <td class="latin-col">Mangifera indica</td>
              <td>Amchur</td>
              <td><span class="part-pill">Fruit</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Amchur%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 16. Murraya Koenigii -->
            <tr>
              <td><strong>Curry Leaves</strong></td>
              <td class="latin-col">Murraya koenigii</td>
              <td>Curry / Kadi Patta</td>
              <td><span class="part-pill">Leaves</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Curry%20Leaves%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 17. Myristica Fragrans -->
            <tr>
              <td><strong>Nutmeg</strong></td>
              <td class="latin-col">Myristica fragrans</td>
              <td>Jaiphal</td>
              <td><span class="part-pill">Fruit</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Jaiphal%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 18. Ocimum Sanctum -->
            <tr>
              <td><strong>Holy Basil</strong></td>
              <td class="latin-col">Ocimum sanctum</td>
              <td>Tulsi / Basil</td>
              <td><span class="part-pill">Leaves</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Tulsi%20Basil%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 19. Piper Nigrum -->
            <tr>
              <td><strong>Black Pepper</strong></td>
              <td class="latin-col">Piper nigrum</td>
              <td>Kali Mirch</td>
              <td><span class="part-pill">Fruit</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Kali%20Mirch%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 20. Pipperita Mentha -->
            <tr>
              <td><strong>Mint / Peppermint</strong></td>
              <td class="latin-col">Mentha piperita</td>
              <td>Pudina</td>
              <td><span class="part-pill">Leaves</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Pudina%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 21. Poppy Seeds -->
            <tr>
              <td><strong>Poppy Seeds</strong></td>
              <td class="latin-col">Papaver somniferum</td>
              <td>Khas-Khas / Posta Dana</td>
              <td><span class="part-pill">Seeds</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Khaskhas%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 22. Sesamum Indicum -->
            <tr>
              <td><strong>Sesame Seeds</strong></td>
              <td class="latin-col">Sesamum indicum</td>
              <td>Til (White / Black)</td>
              <td><span class="part-pill">Seeds</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Til%20Seeds%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 23. Syzygium Aromaticum -->
            <tr>
              <td><strong>Cloves</strong></td>
              <td class="latin-col">Syzygium aromaticum</td>
              <td>Cloves / Laung</td>
              <td><span class="part-pill">Bud</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Cloves%20Laung%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 24. Tamarindus Indiaca -->
            <tr>
              <td><strong>Tamarind</strong></td>
              <td class="latin-col">Tamarindus indica</td>
              <td>Imli</td>
              <td><span class="part-pill">Pods</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Imli%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 25. Trachyspermum Amoni -->
            <tr>
              <td><strong>Carom Seeds</strong></td>
              <td class="latin-col">Trachyspermum ammi</td>
              <td>Ajwain</td>
              <td><span class="part-pill">Fruit</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Ajwain%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 26. Trigonella Foenumgraecum -->
            <tr>
              <td><strong>Fenugreek Seeds</strong></td>
              <td class="latin-col">Trigonella foenum-graecum</td>
              <td>Fenugreek / Methi</td>
              <td><span class="part-pill">Seeds</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Methi%20Fenugreek%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>

            <!-- 27. Zinger Officinale -->
            <tr>
              <td><strong>Dry Ginger</strong></td>
              <td class="latin-col">Zingiber officinale</td>
              <td>Saunth</td>
              <td><span class="part-pill">Rhizome</span></td>
              <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Sounth%20Saunth%20from%20RS%20International" class="action-inquire-link" target="_blank">Inquire &rarr;</a></td>
            </tr>
       <tr>
        <td><strong>Nigella Seeds</strong></td>
        <td class="latin-col">Nigella sativa</td>
        <td>Kalonji</td>
        <td><span class="part-pill">Edible Spice Seeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Nigella%20Seeds" class="action-inquire-link" target="_blank" rel="noopener noreferrer">Inquire &rarr;</a></td>
      </tr>
      <tr>
        <td><strong>Mustard Seeds</strong></td>
        <td class="latin-col">Brassica juncea</td>
        <td>Rai / Sarson</td>
        <td><span class="part-pill">Edible Oilseeds</span></td>
        <td><a href="https://wa.me/919810977161?text=Inquiry%20for%20Mustard%20Seeds" class="action-inquire-link" target="_blank" rel="noopener noreferrer">Inquire &rarr;</a></td>
      </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- 🤝 4. R.S. INTERNATIONAL QUALITY & HERITAGE STANDARDS -->
  <section class="export-advantage-section" id="export-standards">
    <div class="section-header-box">
      <div class="section-tagline">Why Choose RS International</div>
      <h2 class="section-title">Quality & Spice Selection</h2>
      <p class="section-subtitle">
        We offer a Selection of Whole and Ground Spices for everyday cooking and commercial use. Our focus is on product variety and quality, with options for customers across India.
      </p>
    </div>

    <div class="advantage-grid">
      <div class="adv-card">
        <div class="adv-num">01</div>
        <h4 class="adv-title">Spice Variety</h4>
        <p class="adv-desc">A Range of Whole and Ground Spices for everyday cooking.</p>
      </div>

      <div class="adv-card">
        <div class="adv-num">02</div>
        <h4 class="adv-title">Flavour in Every Spice</h4>
        <p class="adv-desc">A Range of Spices that adds rich flavour and Aroma to different dishes.</p>
      </div>

      <div class="adv-card">
        <div class="adv-num">03</div>
        <h4 class="adv-title">100% Shuddh &amp; Authentic</h4>
        <p class="adv-desc">Strict quality controls Ensuring to avoid artificial color polishing, chemical processing, or adulterants.</p>
      </div>

      <div class="adv-card">
        <div class="adv-num">04</div>
        <h4 class="adv-title">Supply Across India</h4>
        <p class="adv-desc">Spice products available for customers across India.</p>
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
           Interested in Our Spices ? Contact us for product details, pricing and 
           availability.
            Our team will be happy to assist with your requirements.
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
          <form id="spicesInquiryForm" class="inquiry-form">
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
              <label for="requirement">Spices; Quantity-Quality-Specifications</label>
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

  <!-- 🟢 WHATSAPP & BACK-TO-TOP STICKY BUTTONS -->
  <div class="floating-widgets-container">
    <a href="https://wa.me/919810977161?text=Hello%20R.S.%20International,%20I%20have%20an%20inquiry%20regarding%20Pure%20Spices!" 
       class="float-bubble whatsapp-bubble" 
       target="_blank" 
       rel="noopener noreferrer"
       title="Chat with Direct Trade Desk on WhatsApp">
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
    const searchInput = document.getElementById('spiceTableSearch');
    const table = document.getElementById('interactiveSpicesTable');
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
    const form = document.getElementById('spicesInquiryForm');
    const btn = document.getElementById('inquirySubmitBtn');
    if (form) {
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        const orig = btn.innerHTML;
        btn.innerHTML = 'Submitting...';
        btn.disabled = true;

        setTimeout(() => {
          alert('Thank you! Your spice inquiry has been sent to R.S. International.');
          form.reset();
          btn.innerHTML = orig;
          btn.disabled = false;
        }, 500);
      });
    }
  </script>
</body>
</html>
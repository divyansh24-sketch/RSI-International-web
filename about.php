<?php
// Prevent Hostinger CDN & browser caching so latest changes load immediately
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

/**
 * ==========================================================================
 * R.S. International - About Us Experience Page (about.php)
 * Simple, Classic & Botanical Luxury Aesthetic
 * Trusted Exporter of Pure Indian Botanicals, Herbs, Extracts & Spices
 * 50+ Years of Botanical & Agricultural Sourcing Experience
 * ==========================================================================
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | 50+ Years Indian Herbs &amp; Spices Sourcing — R.S. International</title>
  <meta name="description" content="Discover R.S. International: over 50 years of trusted legacy in sourcing and exporting pure Indian medicinal herbs, extracts, and spices to global markets.">
  <meta name="keywords" content="about R.S. International, botanical exporters India, herbal company history, authentic herbs supplier Khari Baoli, medicinal plant exporters Delhi, Ayurvedic raw materials wholesale">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="author" content="R.S. International">
  <link rel="canonical" href="https://rsinternational.com/about.php">

  <!-- Geo Tags for Local & International SEO -->
  <meta name="geo.region" content="IN-DL">
  <meta name="geo.placename" content="Delhi">
  <meta name="geo.position" content="28.658472;77.222361">
  <meta name="ICBM" content="28.658472, 77.222361">

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/png" href="assets/images/RSI.png?v=<?= filemtime(__DIR__ . '/assets/images/RSI.png'); ?>">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/images/RSI.png?v=<?= filemtime(__DIR__ . '/assets/images/RSI.png'); ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="assets/images/RSI.png?v=<?= filemtime(__DIR__ . '/assets/images/RSI.png'); ?>">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_US">
  <meta property="og:site_name" content="R.S. International">
  <meta property="og:title" content="About Us | 50+ Years Indian Herbs &amp; Spices Sourcing — R.S. International">
  <meta property="og:description" content="Discover R.S. International: over 50 years of trusted legacy in sourcing and exporting pure Indian medicinal herbs, extracts, and spices to global markets.">
  <meta property="og:url" content="https://rsinternational.com/about.php">
  <meta property="og:image" content="https://rsinternational.com/assets/images/a3.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="R.S. International Botanical Heritage &amp; Sourcing Facility">
  <meta name="theme-color" content="#1e3827">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="About Us | 50+ Years Indian Herbs &amp; Spices Sourcing — R.S. International">
  <meta name="twitter:description" content="Discover R.S. International: over 50 years of trusted legacy in sourcing and exporting pure Indian medicinal herbs, extracts, and spices to global markets.">
  <meta name="twitter:image" content="https://rsinternational.com/assets/images/a3.png">
  <meta name="twitter:image:alt" content="R.S. International Botanical Heritage &amp; Sourcing Facility">

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "AboutPage",
        "@id": "https://rsinternational.com/about.php#webpage",
        "url": "https://rsinternational.com/about.php",
        "name": "About Us | R.S. International",
        "description": "Learn about R.S. International: more than 50 years of work experience in sourcing, processing, and exporting pure medicinal herbs, botanical extracts, aromatic spices, and agricultural seeds worldwide."
      },
      {
        "@type": "BreadcrumbList",
        "@id": "https://rsinternational.com/about.php#breadcrumb",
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
            "name": "About Us",
            "item": "https://rsinternational.com/about.php"
          }
        ]
      },
      {
        "@type": "Organization",
        "@id": "https://rsinternational.com/#organization",
        "name": "R.S. International",
        "url": "https://rsinternational.com/",
        "logo": "https://rsinternational.com/assets/images/RSI.png"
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
      line-height: 1.65;
    }

    /* Strict Classic Typography */
    h1, h2, h3, h4, .serif-heading {
      font-family: var(--font-heading) !important;
      color: var(--color-primary);
      font-weight: 600;
      letter-spacing: -0.3px;
    }

    p, span, li, a {
      font-family: var(--font-body);
    }

    .section-tagline {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: var(--font-ui);
      font-size: 11.5px;
      letter-spacing: 2.2px;
      color: var(--color-accent-gold);
      font-weight: 600;
      text-transform: uppercase;
      margin-bottom: 8px;
    }

    .section-tagline::after {
      content: '';
      display: inline-block;
      width: 24px;
      height: 1.5px;
      background: var(--color-accent-gold);
    }

    /* ========================================================= */
    /* 🌾 2. CLASSIC HERO BANNER (REDUCED PADDING & MARGINS)     */
    /* ========================================================= */
    .about-hero {
      position: relative;
      padding: 48px 6% 38px;
      background-color: var(--color-bg-sand);
      border-bottom: 1px solid var(--color-border);
      text-align: center;
    }

    .about-hero-inner {
      max-width: 820px;
      margin: 0 auto;
      position: relative;
      z-index: 2;
    }

    .breadcrumb-nav {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: var(--font-ui);
      font-size: 12.5px;
      color: var(--color-accent-gold);
      margin-bottom: 10px;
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

    .about-hero-title {
      font-size: clamp(30px, 3.8vw, 44px);
      line-height: 1.2;
      color: var(--color-primary);
      margin-bottom: 12px;
      font-weight: 700;
    }

    .about-hero-desc {
      font-size: 15.5px;
      color: var(--color-text-body);
      line-height: 1.65;
      max-width: 720px;
      margin: 0 auto 20px;
    }

    .hero-badge-strip {
      display: flex;
      justify-content: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .hero-badge-item {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      background: #ffffff;
      border: 1px solid var(--color-border-dark);
      padding: 6px 14px;
      border-radius: 30px;
      font-family: var(--font-ui);
      font-size: 12.5px;
      font-weight: 600;
      color: var(--color-primary);
      box-shadow: 0 2px 6px rgba(30, 56, 39, 0.04);
    }

    .hero-badge-item svg {
      color: var(--color-accent-gold);
    }

    /* ========================================================= */
    /* 🌿 3. OUR STORY SECTION (COMPACT MARGINS)                 */
    /* ========================================================= */
    .story-section {
      padding: 48px 6%;
      background-color: var(--color-bg-linen);
      border-bottom: 1px solid var(--color-border);
      position: relative;
    }

    .story-grid {
      display: grid;
      grid-template-columns: 1fr 1.05fr;
      gap: 36px;
      align-items: center;
      max-width: 1200px;
      margin: 0 auto;
    }

    .story-media-wrap {
      position: relative;
    }

    .story-frame {
      position: relative;
      padding: 10px;
      border: 1px solid #d5cbbe;
      background: transparent;
      border-radius: 2px;
      box-sizing: border-box;
    }

    .story-frame img {
      width: 100%;
      height: 380px;
      object-fit: cover;
      display: block;
      background-color: #e8efe9;
      box-shadow: 0 6px 18px rgba(30, 56, 39, 0.06);
      transition: transform 0.35s ease;
    }

    .story-frame:hover img {
      transform: scale(1.012);
    }

    .story-content {
      position: relative;
    }

    .story-heading {
      font-size: clamp(26px, 2.6vw, 34px);
      line-height: 1.25;
      margin-bottom: 14px;
      font-weight: 600;
    }

    .story-text p {
      font-size: 15px;
      color: var(--color-text-body);
      line-height: 1.68;
      margin-bottom: 10px;
    }

    .story-quote-card {
      background-color: #ffffff;
      border-left: 3px solid var(--color-accent-gold);
      padding: 12px 18px;
      border-radius: 0 6px 6px 0;
      margin: 14px 0 16px;
      font-style: italic;
      color: var(--color-primary);
      font-size: 14.5px;
      line-height: 1.6;
      box-shadow: 0 3px 12px rgba(30, 56, 39, 0.04);
      border-top: 1px solid var(--color-border);
      border-right: 1px solid var(--color-border);
      border-bottom: 1px solid var(--color-border);
    }

    /* 4-Column Heritage Stats Strip */
    .story-stats {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      padding-top: 14px;
      border-top: 1px solid var(--color-border-dark);
    }

    .stat-item h3 {
      font-family: var(--font-heading);
      font-size: 24px;
      color: var(--color-accent-gold);
      margin-bottom: 2px;
      font-weight: 700;
    }

    .stat-item p {
      font-family: var(--font-ui);
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      color: var(--color-text-muted);
      font-weight: 600;
      margin: 0;
    }

    /* ========================================================= */
    /* 🌾 4. OUR PRODUCT PORTFOLIO SECTION (COMPACT MARGINS)     */
    /* ========================================================= */
    .spectrum-section {
      padding: 48px 6%;
      background-color: #ffffff;
      border-bottom: 1px solid var(--color-border);
      text-align: center;
    }

    .section-header-box {
      max-width: 1200px;
      margin: 0 auto 30px auto;
    }

    .section-title {
      font-size: clamp(26px, 2.8vw, 34px);
      margin-bottom: 10px;
      font-weight: 600;
    }

    .section-subtitle-p1 {
      font-size: clamp(11px, 1.1vw, 15px);
      color: var(--color-primary);
      font-weight: 500;
      line-height: 1.65;
      margin-bottom: 6px;
      white-space: nowrap;
    }

    .section-subtitle-p2 {
      font-size: 14px;
      color: var(--color-text-muted);
      line-height: 1.6;
    }

    .spectrum-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      grid-auto-rows: 1fr;
      gap: 18px;
      max-width: 1200px;
      margin: 0 auto;
      text-align: left;
    }

    .spectrum-card {
      background-color: var(--color-bg-linen);
      border: 1px solid var(--color-border);
      border-radius: 8px;
      padding: 22px 20px;
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
      display: flex;
      flex-direction: column;
    }

    .spectrum-card-link {
      display: flex;
      color: inherit;
      text-decoration: none;
    }

    .spectrum-card:hover {
      transform: translateY(-3px);
      border-color: var(--color-accent-gold);
      box-shadow: 0 8px 20px rgba(30, 56, 39, 0.05);
    }

    .spectrum-card-link:focus-visible {
      outline: 3px solid var(--color-accent-gold);
      outline-offset: 4px;
      border-radius: 8px;
    }

    .spectrum-icon-box {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #ffffff;
      border: 1px solid var(--color-border-dark);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--color-accent-gold);
      margin-bottom: 12px;
      font-size: 18px;
    }

    .spectrum-title {
      font-size: 18px;
      margin-bottom: 6px;
      font-weight: 600;
    }

    .spectrum-desc {
      font-size: 13.5px;
      color: var(--color-text-muted);
      line-height: 1.55;
      margin-bottom: 12px;
      flex-grow: 1;
    }

    .spectrum-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 5px;
    }

    .spec-tag {
      background: #ffffff;
      border: 1px solid var(--color-border-dark);
      padding: 2px 8px;
      border-radius: 12px;
      font-size: 11px;
      color: var(--color-primary);
      font-family: var(--font-ui);
      font-weight: 500;
    }

    /* ========================================================= */
    /* 🔬 5. QUALITY AND RELIABILITY SECTION (COMPACT MARGINS)   */
    /* ========================================================= */
    .quality-section {
      padding: 48px 6%;
      background-color: var(--color-bg-linen);
      border-bottom: 1px solid var(--color-border);
    }

    .quality-grid {
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 36px;
      max-width: 1200px;
      margin: 0 auto;
      align-items: center;
    }

    .quality-left h3 {
      font-size: clamp(26px, 2.6vw, 32px);
      margin-bottom: 12px;
      line-height: 1.25;
    }

    .quality-left-desc {
      font-size: 15px;
      color: var(--color-text-body);
      line-height: 1.68;
      margin-bottom: 10px;
    }

    .quality-check-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 9px;
      margin-top: 14px;
    }

    .quality-check-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 14px;
      color: var(--color-primary);
      line-height: 1.45;
    }

    .quality-check-item svg {
      color: var(--color-accent-gold);
      flex-shrink: 0;
      margin-top: 3px;
    }

    .certs-box {
      background: #ffffff;
      border: 1px solid var(--color-border);
      border-radius: 8px;
      padding: 26px 22px;
      text-align: center;
      box-shadow: 0 4px 14px rgba(30, 56, 39, 0.04);
    }

    .certs-title {
      font-family: var(--font-heading);
      font-size: 19px;
      color: var(--color-primary);
      margin-bottom: 4px;
    }

    .certs-sub {
      font-size: 13px;
      color: var(--color-text-muted);
      margin-bottom: 16px;
    }

    .certs-badges {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
    }

    .cert-item {
      border: 1px solid var(--color-border-dark);
      background: var(--color-bg-linen);
      border-radius: 6px;
      padding: 10px 8px;
      text-align: center;
    }

    .cert-item strong {
      display: block;
      color: var(--color-primary);
      font-family: var(--font-ui);
      font-size: 13px;
      margin-bottom: 2px;
    }

    .cert-item span {
      font-size: 10.5px;
      color: var(--color-accent-gold);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-weight: 600;
    }

    /* ========================================================= */
    /* 🌐 6. OUR GLOBAL OUTLOOK SECTION (COMPACT MARGINS)        */
    /* ========================================================= */
    .outlook-section {
      padding: 48px 6%;
      background-color: var(--color-bg-sand);
      border-bottom: 1px solid var(--color-border);
      text-align: center;
    }

    .outlook-inner {
      max-width: 1050px;
      margin: 0 auto;
    }

    .outlook-desc-wrap {
      max-width: 820px;
      margin: 0 auto 24px;
    }

    .outlook-p {
      font-size: 15px;
      color: var(--color-text-body);
      line-height: 1.68;
      margin-bottom: 8px;
    }

    .outlook-cards-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      text-align: left;
    }

    .outlook-card {
      background: #ffffff;
      border: 1px solid var(--color-border);
      border-radius: 8px;
      padding: 20px 18px;
      transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .outlook-card:hover {
      transform: translateY(-2px);
      border-color: var(--color-accent-gold);
      box-shadow: 0 6px 16px rgba(30, 56, 39, 0.05);
    }

    .outlook-card-icon {
      font-size: 22px;
      margin-bottom: 8px;
      color: var(--color-accent-gold);
    }

    .outlook-card-title {
      font-size: 16.5px;
      font-weight: 600;
      color: var(--color-primary);
      margin-bottom: 4px;
    }

    .outlook-card-desc {
      font-size: 13px;
      color: var(--color-text-muted);
      line-height: 1.55;
    }

    /* ========================================================= */
    /* 📣 7. CLEAN BOTANICAL CTA (COMPACT MARGINS)               */
    /* ========================================================= */
    .about-cta {
      padding: 40px 6%;
      background-color: #ffffff;
      text-align: center;
    }

    .about-cta-box {
      max-width: 820px;
      margin: 0 auto;
      background-color: var(--color-bg-sand);
      border: 1px solid var(--color-border-dark);
      border-radius: 10px;
      padding: 30px 24px;
    }

    .about-cta-box h3 {
      font-size: 25px;
      margin-bottom: 8px;
    }

    .about-cta-box p {
      font-size: 14.5px;
      color: var(--color-text-body);
      max-width: 580px;
      margin: 0 auto 16px;
      line-height: 1.6;
    }

    .cta-btn-group {
      display: inline-flex;
      gap: 12px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .btn-gold {
      background-color: var(--color-accent-ochre);
      color: #ffffff;
      text-decoration: none;
      padding: 10px 24px;
      border-radius: 6px;
      font-family: var(--font-ui);
      font-size: 13.5px;
      font-weight: 600;
      transition: all 0.25s ease;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-gold:hover {
      background-color: #8c7348;
      transform: translateY(-2px);
      box-shadow: 0 4px 14px rgba(140, 115, 72, 0.25);
    }

    .btn-outline {
      background: transparent;
      color: var(--color-primary);
      border: 1.5px solid var(--color-primary);
      text-decoration: none;
      padding: 10px 22px;
      border-radius: 6px;
      font-family: var(--font-ui);
      font-size: 13.5px;
      font-weight: 600;
      transition: all 0.25s ease;
    }

    .btn-outline:hover {
      background-color: var(--color-primary);
      color: #ffffff;
      transform: translateY(-2px);
    }

    /* ========================================================= */
    /* 🟢 WHATSAPP & BACK-TO-TOP STICKY BUTTONS                  */
    /* ========================================================= */
    .floating-widgets-container {
      position: fixed;
      bottom: 24px;
      left: 24px;
      right: 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 999;
      pointer-events: none;
    }

    .float-bubble {
      width: 46px;
      height: 46px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 14px rgba(30, 56, 39, 0.2);
      cursor: pointer;
      pointer-events: auto;
      transition: all 0.25s ease;
      text-decoration: none;
    }

    .float-bubble:hover {
      transform: scale(1.06) translateY(-2px);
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
      transform: translateY(12px);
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
    @media (max-width: 1024px) {
      .story-grid,
      .quality-grid {
        grid-template-columns: 1fr;
        gap: 28px;
      }
      .outlook-cards-grid {
        grid-template-columns: 1fr;
        gap: 14px;
      }
    }

    @media (max-width: 768px) {
      .about-hero {
        padding: 36px 5% 28px;
      }
      .story-section,
      .spectrum-section,
      .quality-section,
      .outlook-section {
        padding: 32px 5%;
      }
      .story-stats {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
      }
      .spectrum-grid {
        grid-template-columns: 1fr;
        gap: 14px;
      }
      .section-subtitle-p1 {
        white-space: normal;
      }
      .about-cta-box {
        padding: 22px 16px;
      }
      .certs-badges {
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
  <!-- 🌾 2. CLASSIC HERO BANNER                                 -->
  <!-- ========================================================= -->
  <header class="about-hero">
    <div class="about-hero-inner">
      <div class="breadcrumb-nav">
       
      </div>

      <div class="section-tagline">50+ Years Experience • Botanical Supplier &amp; Exporter</div>
      
      <h1 class="about-hero-title">
        Rooted in Nature, Committed to Pure Quality
      </h1>

      <p class="about-hero-desc">
        Welcome to <strong>R.S. International</strong>. An India-based Supplier and Exporter with more than 50years of work experience in Authentic <b>MEDICINAL HERBS, HERBAL EXTRACTS, SPICES, DRY FRUITS, VEGETABLE SEEDS </b>and <b>NATURAL RESINS</b> for clients across India and worldwide.
      </p>

      <div class="hero-badge-strip">
        <div class="hero-badge-item">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
          <span>50+ Years Work Experience</span>
        </div>
        <div class="hero-badge-item">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
          <span>Laboratory Verified</span>
        </div>
        <div class="hero-badge-item">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
          <span>Global Export Grade</span>
        </div>
      </div>
    </div>
  </header>

  <!-- ========================================================= -->
  <!-- 📜 3. OUR STORY SECTION (50+ YEARS WORK EXPERIENCE)       -->
  <!-- ========================================================= -->
  <section class="story-section" id="story">
    <div class="story-grid">
      
      <!-- Left: Museum Gallery Framed Image -->
      <div class="story-media-wrap">
        <div class="story-frame">
          <img 
            src="assets/images/a3.png" 
            alt="R.S. International Botanical Purity" 
            loading="lazy"
            onerror="this.src='https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&auto=format&fit=crop&q=80';"
          >
        </div>
      </div>

      <!-- Right: Authentic R.S. International Story -->
      <div class="story-content">
        <div class="section-tagline">Our Heritage &amp; Experience</div>
        <h2 class="story-heading">Over 50 Years of Excellence in Indian Botanicals</h2>

        <div class="story-text">
          <p>
            <strong>R.S. International</strong> is an India-based Supplier and Exporter from more than 50Years work experience on 
            <b>MEDICINAL HERBS, HERBAL EXTRACTS, SPICES, DRY FRUITS, VEGETABLE SEEDS</b> and <b>NATURAL RESINS</b>. We connect the diversity of India's natural resources with the sourcing requirements of businesses across domestic and international markets.
          </p>
          <p>
            Our approach combines product knowledge, sourcing expertise and a commitment to building dependable business relationships. We aim to serve as a reliable partner for Importers, distributors, wholesalers and manufacturers seeking natural ingredients from India.
          </p>
        </div>

        <div class="story-quote-card">
          "At <strong>R.S. International</strong>, Our Pledge Is Simple: Pure Quality, Reliable Supply, And Honoring The Timeless Wisdom OF Traditional Natural Healing."
        </div>

        <!-- 4-Column Heritage Stats Strip -->
       
      </div>

    </div>
  </section>

  <!-- ========================================================= -->
  <!-- 🌾 4. OUR PRODUCT PORTFOLIO SECTION                       -->
  <!-- ========================================================= -->
  <section class="spectrum-section" id="spectrum">
    <div class="section-header-box">
      <div class="section-tagline">Our Product Portfolio</div>
      <h2 class="section-title">Our Herbal Collection</h2>
      <p class="section-subtitle-p1">
      We offer a wide range of Medicinal Herbs, Herbal Extracts, Spices, Dry Fruits, Vegetable Seeds and Natural Resins.
      </p>
      <p class="section-subtitle-p2">
        We recognise that every market and application has distinct requirements. accordingly, we focus on understanding customer specifications and coordinating appropriate sourcing, product handling, processing and packaging to support individual business needs.
      </p>
    </div>

    <div class="spectrum-grid">
      
      <!-- Card 1: Medicinal Herbs -->
      <a class="spectrum-card-link" href="medicinal-herbs.php" aria-label="Explore Medicinal Herbs">
      <div class="spectrum-card">
        <div class="spectrum-icon-box">🌿</div>
        <h3 class="spectrum-title">MEDICINAL HERBS</h3>
        <p class="spectrum-desc">
         A Wide Range of Herbs, Roots and Leaves used in traditional Ayurveda and Herbal Products.
        </p>
        <div class="spectrum-tags">
          <span class="spec-tag">Ashwagandha</span>
          <span class="spec-tag">Tulsi</span>
          <span class="spec-tag">Brahmi</span>
          <span class="spec-tag">Shatavari</span>
          <span class="spec-tag">Giloy</span>
        </div>
      </div>
      </a>

      <!-- Card 2: Herbal Extracts -->
      <a class="spectrum-card-link" href="herbal-extracts.php" aria-label="Explore Herbal Extracts">
      <div class="spectrum-card">
        <div class="spectrum-icon-box">🧪</div>
        <h3 class="spectrum-title">HERBAL EXTRACTS</h3>
        <p class="spectrum-desc">
         Plant-Based Extracts from different Herbs, widely used in Herbal products, health supplements and skincare.
        </p>
        <div class="spectrum-tags">
          <span class="spec-tag">Curcumin</span>
          <span class="spec-tag">Boswellia</span>
          <span class="spec-tag">Gymnema</span>
          <span class="spec-tag">Moringa Powder</span>
        </div>
      </div>
      </a>

      <!-- Card 3: Whole Spices -->
      <a class="spectrum-card-link" href="spices.php" aria-label="Explore Whole Spices">
      <div class="spectrum-card">
        <div class="spectrum-icon-box">🌶️</div>
        <h3 class="spectrum-title">WHOLE SPICES</h3>
        <p class="spectrum-desc">
         A Variety of spices known for their rich aroma, natural taste and everyday use in Indian cooking.</p>
        <div class="spectrum-tags">
          <span class="spec-tag">Turmeric</span>
          <span class="spec-tag">Black Pepper</span>
          <span class="spec-tag">Green Cardamom</span>
          <span class="spec-tag">Cumin Seeds</span>
          <span class="spec-tag">Cloves</span>
        </div>
      </div>
      </a>

      <!-- Card 4: Premium Dry Fruits -->
      <a class="spectrum-card-link" href="dry-fruits.php" aria-label="Explore Premium Dry Fruits">
      <div class="spectrum-card">
        <div class="spectrum-icon-box">🥜</div>
        <h3 class="spectrum-title">DRY FRUITS & NUTS</h3>
        <p class="spectrum-desc">
          Varieties of Nuts and Dry Fruits enjoyed as snacks and used in sweets, desserts and many food products.
        </p>
        <div class="spectrum-tags">
          <span class="spec-tag">Almonds (Badam)</span>
          <span class="spec-tag">Cashews (Kaju)</span>
          <span class="spec-tag">Walnuts</span>
          <span class="spec-tag">Raisins (Kishmish)</span>
          <span class="spec-tag">Pistachios</span>
        </div>
      </div>
      </a>

      <!-- Card 5: Vegetable Seeds -->
      <a class="spectrum-card-link" href="vegetable-seeds.php" aria-label="Explore Vegetable Seeds">
      <div class="spectrum-card">
        <div class="spectrum-icon-box">🫘</div>
        <h3 class="spectrum-title">VEGETABLE SEEDS</h3>
        <p class="spectrum-desc">
         Different Edible Seeds commonly used in daily diets, snacks and a variety of food products.
        </p>
        <div class="spectrum-tags">
          <span class="spec-tag">Pumpkin Seeds</span>
          <span class="spec-tag">Melon Seeds</span>
          <span class="spec-tag">Chia Seeds</span>
          <span class="spec-tag">Flax Seeds</span>
        </div>
      </div>
      </a>

      <!-- Card 6: Natural Gums & Resins -->
      <a class="spectrum-card-link" href="gums.php" aria-label="Explore Gums and Resins">
      <div class="spectrum-card">
        <div class="spectrum-icon-box">🍯</div>
        <h3 class="spectrum-title">GUMS &amp; RESINS</h3>
        <p class="spectrum-desc">
        Natural Gums and Resins used in traditional preparations and various commercial products.
        </p>
        <div class="spectrum-tags">
          <span class="spec-tag">Guggul Gum</span>
          <span class="spec-tag">Acacia Resin</span>
          <span class="spec-tag">Natural Loban</span>
          <span class="spec-tag">Gond Katira</span>
        </div>
      </div>
      </a>

    </div>
  </section>

  <!-- ========================================================= -->
  <!-- 🔬 5. QUALITY AND RELIABILITY SECTION                     -->
  <!-- ========================================================= -->
  <section class="quality-section" id="quality">
    <div class="quality-grid">
      
      <!-- Left: Standards Description -->
      <div class="quality-left">
        <div class="section-tagline">Quality &amp; Standards</div>
        <h3 class="serif-heading">Quality and Reliability</h3>
        <p class="quality-left-desc">
         We offer a wide range of <b>MEDICINAL HERBS, HERBAL EXTRACTS, SPICES, VEGETABLE SEEDS,
          DRY FRUITS & NUTS </b>and <b>NATURAL RESINS</b> to meet our customers’ needs. Our focus 
          is on Product Quality, 
         consistency and offering suitable options for different requirements.
        </p>
        <p class="quality-left-desc">
          Our aim is to provide quality products, maintain consistency and ensure a reliable experience for every customer.
        </p>

        <ul class="quality-check-list">
          
          <li class="quality-check-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>Quality You Can Trust: A focus on product quality and consistency.</span>
          </li>
          <li class="quality-check-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>Product Variety: A selection of Herbs, Spices, Seeds, Dry Fruits and Other Natural Products.</span>
          </li>
           <li class="quality-check-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>Bulk Availability: Products Available in Larger Quantities to Meet Customer Requirements.</span>
          </li>
        </ul>
      </div>

      <!-- Right: Highlights Box -->
      <div class="certs-box">
        <h4 class="certs-title">Our Business Strengths</h4>
        <p class="certs-sub">Committed to reliable wholesale supply</p>

        <div class="certs-badges">
          <div class="cert-item">
            <strong>Direct Sourcing</strong>
            <span>Pure &amp; Natural Produce</span>
          </div>
          <div class="cert-item">
            <strong>Trusted Supplier</strong>
            <span>Reliable Bulk Partner</span>
          </div>
          <div class="cert-item">
            <strong>Hygienic Handling</strong>
            <span>Clean &amp; Safe Processing</span>
          </div>
          <div class="cert-item">
            <strong>100% Authentic</strong>
            <span>Genuine Quality Seeds &amp; Herbs</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- 🌐 6. OUR GLOBAL OUTLOOK SECTION                          -->
  <!-- ========================================================= -->
  <section class="outlook-section" id="global-outlook">
    <div class="outlook-inner">
      <div class="section-tagline">International Reach &amp; Vision</div>
      <h2 class="section-title">Our Global Outlook</h2>
      
      <div class="outlook-desc-wrap">
        <p class="outlook-p">
          With a focus on long-term partnerships and responsible business growth, <b>R.S. International</b> seeks to strengthen connections between India's botanical and agricultural sectors and the wider global marketplace.
        </p>
        <p class="outlook-p">
          Our ambition is to make sourcing Natural Ingredients from India a more dependable and straight forward experience for our customers, supported by responsive service, practical solutions and enduring business relationships.
        </p>
      </div>

      <div class="outlook-cards-grid">
        <div class="outlook-card">
          <div class="outlook-card-icon">🌏</div>
          <h3 class="outlook-card-title">Global Reach</h3>
          <p class="outlook-card-desc">
           Connecting Indian Natural Products With International Markets.
          </p>
        </div>

        <div class="outlook-card">
          <div class="outlook-card-icon">🤝</div>
          <h3 class="outlook-card-title">Dependable Sourcing</h3>
          <p class="outlook-card-desc">
            Providing clear communication, dependable support, and product options to meet customer requirements.
          </p>
        </div>

        <div class="outlook-card">
          <div class="outlook-card-icon">🌱</div>
          <h3 class="outlook-card-title">Enduring Partnerships</h3>
          <p class="outlook-card-desc">
           Building long-term Relationships based on Trust, Honesty, and Mutual growth.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- 📣 7. CALL TO ACTION                                      -->
  <!-- ========================================================= -->
  <section class="about-cta">
    <div class="about-cta-box">
      <div class="section-tagline">Get In Touch</div>
      <h3 class="serif-heading">Partner with <strong>R.S. International</strong></h3>
      <p>
        Whether you need product details or information about our range, we’re here to help you find the right products for your requirements and future business needs.
      </p>
      <div class="cta-btn-group">
        <a href="contact.php" class="btn-gold">Contact Export Desk &rarr;</a>
        <a href="medicinal-herbs.php" class="btn-outline">Browse Products</a>
      </div>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- 🟢 WHATSAPP & BACK-TO-TOP STICKY BUTTONS                  -->
  <!-- ========================================================= -->
  <div class="floating-widgets-container">
    <a href="https://wa.me/919876543210?text=Hello%20R.S.%20International,%20I%20have%20an%20inquiry%20regarding%20pure%20botanicals!" 
       class="float-bubble whatsapp-bubble" 
       target="_blank" 
       rel="noopener noreferrer"
       title="Chat on WhatsApp">
      <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
      </svg>
    </a>

    <a href="#" 
       class="float-bubble backtotop-bubble" 
       id="backToTopBtn" 
       title="Back to Top"
       aria-label="Scroll to top">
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
    // Back to top scroll handler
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
  </script>
</body>
</html>

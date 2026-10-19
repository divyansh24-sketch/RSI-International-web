<?php
/**
 * ==========================================================================
 * R.S. International - About Us Experience Page (about.php)
 * Simple, Classic & Botanical Luxury Aesthetic
 * Trusted Exporter of Pure Indian Botanicals, Herbs, Extracts & Spices
 * ==========================================================================
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | R.S. International — Pure Botanical &amp; Herb Exporters India</title>
  <meta name="description" content="Learn about R.S. International: over two decades of excellence in sourcing, processing, and exporting pure medicinal herbs, standardized extracts, and spices worldwide.">
  <meta name="keywords" content="about RS International, botanical exporters India, herbal company profile, certified herb exporter, sustainable medicinal plants India, Ayurvedic raw materials exporter">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="author" content="R.S. International">
  <link rel="canonical" href="https://rsinternational.com/about.php">

  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="assets/images/logo1.jpeg">
  <link rel="apple-touch-icon" href="assets/images/logo1.jpeg">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_US">
  <meta property="og:site_name" content="R.S. International">
  <meta property="og:title" content="About Us | R.S. International — Pure Botanical &amp; Herb Exporters India">
  <meta property="og:description" content="Learn about R.S. International: our sustainable sourcing, ISO &amp; GMP certified processing, and global export of pure medicinal herbs and botanicals.">
  <meta property="og:url" content="https://rsinternational.com/about.php">
  <meta property="og:image" content="https://rsinternational.com/assets/images/a3.png">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="About Us | R.S. International — Pure Botanical &amp; Herb Exporters India">
  <meta name="twitter:description" content="Learn about R.S. International: sustainable sourcing, certified processing, and global export of pure medicinal herbs.">
  <meta name="twitter:image" content="https://rsinternational.com/assets/images/a3.png">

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
        "description": "Learn about R.S. International: over two decades of excellence in sourcing, processing, and exporting pure medicinal herbs, standardized extracts, and spices worldwide."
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
      line-height: 1.7;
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
    /* 🌾 2. CLASSIC HERO BANNER                                 */
    /* ========================================================= */
    .about-hero {
      position: relative;
      padding: 85px 8% 70px;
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
      font-size: 13px;
      color: var(--color-accent-gold);
      margin-bottom: 18px;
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
      font-size: clamp(36px, 4.5vw, 52px);
      line-height: 1.15;
      color: var(--color-primary);
      margin-bottom: 18px;
      font-weight: 700;
    }

    .about-hero-desc {
      font-size: 17px;
      color: var(--color-text-body);
      line-height: 1.7;
      max-width: 680px;
      margin: 0 auto 30px;
    }

    .hero-badge-strip {
      display: flex;
      justify-content: center;
      gap: 14px;
      flex-wrap: wrap;
    }

    .hero-badge-item {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #ffffff;
      border: 1px solid var(--color-border-dark);
      padding: 7px 18px;
      border-radius: 30px;
      font-family: var(--font-ui);
      font-size: 13px;
      font-weight: 600;
      color: var(--color-primary);
      box-shadow: 0 2px 8px rgba(30, 56, 39, 0.04);
    }

    .hero-badge-item svg {
      color: var(--color-accent-gold);
    }

    /* ========================================================= */
    /* 🌿 3. OUR STORY SECTION (R.S. INTERNATIONAL)              */
    /* ========================================================= */
    .story-section {
      padding: 75px 8%;
      background-color: var(--color-bg-linen);
      border-bottom: 1px solid var(--color-border);
      position: relative;
    }

    .story-grid {
      display: grid;
      grid-template-columns: 1fr 1.05fr;
      gap: 65px;
      align-items: center;
      max-width: 1200px;
      margin: 0 auto;
    }

    /* Classic Museum Outline Frame */
    .story-media-wrap {
      position: relative;
    }

    .story-frame {
      position: relative;
      padding: 12px;
      border: 1px solid #d5cbbe;
      background: transparent;
      border-radius: 2px;
      box-sizing: border-box;
    }

    .story-frame img {
      width: 100%;
      height: 420px;
      object-fit: cover;
      display: block;
      background-color: #e8efe9;
      box-shadow: 0 8px 24px rgba(30, 56, 39, 0.06);
      transition: transform 0.35s ease;
    }

    .story-frame:hover img {
      transform: scale(1.015);
    }

    .story-content {
      position: relative;
    }

    .story-heading {
      font-size: clamp(30px, 3.2vw, 40px);
      line-height: 1.2;
      margin-bottom: 20px;
      font-weight: 600;
    }

    .story-text p {
      font-size: 15.5px;
      color: var(--color-text-body);
      line-height: 1.75;
      margin-bottom: 16px;
    }

    .story-quote-card {
      background-color: #ffffff;
      border-left: 3px solid var(--color-accent-gold);
      padding: 18px 22px;
      border-radius: 0 8px 8px 0;
      margin: 22px 0 26px;
      font-style: italic;
      color: var(--color-primary);
      font-size: 15px;
      line-height: 1.65;
      box-shadow: 0 4px 15px rgba(30, 56, 39, 0.04);
      border-top: 1px solid var(--color-border);
      border-right: 1px solid var(--color-border);
      border-bottom: 1px solid var(--color-border);
    }

    /* 4-Column Stats Strip */
    .story-stats {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 15px;
      padding-top: 22px;
      border-top: 1px solid var(--color-border-dark);
    }

    .stat-item h3 {
      font-family: var(--font-heading);
      font-size: 28px;
      color: var(--color-accent-gold);
      margin-bottom: 3px;
      font-weight: 700;
    }

    .stat-item p {
      font-family: var(--font-ui);
      font-size: 11.5px;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--color-text-muted);
      font-weight: 600;
      margin: 0;
    }

    /* ========================================================= */
    /* 🌾 4. OUR 6 CORE BOTANICAL PRODUCT PILLARS (3 PER ROW)    */
    /* ========================================================= */
    .spectrum-section {
      padding: 75px 8%;
      background-color: #ffffff;
      border-bottom: 1px solid var(--color-border);
      text-align: center;
    }

    .section-header-box {
      max-width: 680px;
      margin: 0 auto 45px auto;
    }

    .section-title {
      font-size: clamp(30px, 3.2vw, 38px);
      margin-bottom: 12px;
      font-weight: 600;
    }

    .section-subtitle {
      font-size: 15.5px;
      color: var(--color-text-muted);
      line-height: 1.65;
    }

    /* 3 Cards per Line on Desktop */
    .spectrum-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      max-width: 1200px;
      margin: 0 auto;
      text-align: left;
    }

    .spectrum-card {
      background-color: var(--color-bg-linen);
      border: 1px solid var(--color-border);
      border-radius: 8px;
      padding: 28px 24px;
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
      display: flex;
      flex-direction: column;
    }

    .spectrum-card-link {
      display: block;
      color: inherit;
      text-decoration: none;
    }

    .spectrum-card:hover {
      transform: translateY(-4px);
      border-color: var(--color-accent-gold);
      box-shadow: 0 10px 24px rgba(30, 56, 39, 0.06);
    }

    .spectrum-card-link:focus-visible {
      outline: 3px solid var(--color-accent-gold);
      outline-offset: 4px;
      border-radius: 8px;
    }

    .spectrum-icon-box {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: #ffffff;
      border: 1px solid var(--color-border-dark);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--color-accent-gold);
      margin-bottom: 18px;
      font-size: 20px;
    }

    .spectrum-title {
      font-size: 19px;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .spectrum-desc {
      font-size: 14px;
      color: var(--color-text-muted);
      line-height: 1.6;
      margin-bottom: 16px;
      flex-grow: 1;
    }

    .spectrum-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
    }

    .spec-tag {
      background: #ffffff;
      border: 1px solid var(--color-border-dark);
      padding: 3px 10px;
      border-radius: 14px;
      font-size: 11.5px;
      color: var(--color-primary);
      font-family: var(--font-ui);
      font-weight: 500;
    }

    /* ========================================================= */
    /* 🤝 5. OUR VALUES & ETHICAL EXPORT ADVANTAGE               */
    /* ========================================================= */
    .values-section {
      padding: 75px 8%;
      background-color: var(--color-bg-sand);
      border-bottom: 1px solid var(--color-border);
      text-align: center;
    }

    .values-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 22px;
      max-width: 1200px;
      margin: 0 auto;
      text-align: left;
    }

    .value-card {
      background: #ffffff;
      border: 1px solid var(--color-border);
      border-radius: 8px;
      padding: 28px 22px;
      transition: transform 0.25s ease;
    }

    .value-card:hover {
      transform: translateY(-3px);
      border-color: var(--color-accent-gold);
    }

    .value-num {
      font-family: var(--font-heading);
      font-size: 20px;
      color: var(--color-accent-gold);
      margin-bottom: 12px;
      font-weight: 700;
    }

    .value-title {
      font-size: 17.5px;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .value-desc {
      font-size: 13.5px;
      color: var(--color-text-muted);
      line-height: 1.65;
    }

    /* ========================================================= */
    /* 🔬 6. QUALITY ASSURANCE & CERTIFICATIONS                  */
    /* ========================================================= */
    .quality-section {
      padding: 75px 8%;
      background-color: var(--color-bg-linen);
      border-bottom: 1px solid var(--color-border);
    }

    .quality-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 50px;
      max-width: 1200px;
      margin: 0 auto;
      align-items: center;
    }

    .quality-left h3 {
      font-size: 32px;
      margin-bottom: 16px;
      line-height: 1.25;
    }

    .quality-left p {
      font-size: 15px;
      color: var(--color-text-body);
      line-height: 1.7;
      margin-bottom: 24px;
    }

    .quality-check-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .quality-check-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      font-size: 14.5px;
      color: var(--color-primary);
      line-height: 1.5;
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
      padding: 36px 30px;
      text-align: center;
      box-shadow: 0 4px 18px rgba(30, 56, 39, 0.04);
    }

    .certs-title {
      font-family: var(--font-heading);
      font-size: 21px;
      color: var(--color-primary);
      margin-bottom: 8px;
    }

    .certs-sub {
      font-size: 13.5px;
      color: var(--color-text-muted);
      margin-bottom: 24px;
    }

    .certs-badges {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 14px;
    }

    .cert-item {
      border: 1px solid var(--color-border-dark);
      background: var(--color-bg-linen);
      border-radius: 6px;
      padding: 14px 10px;
      text-align: center;
    }

    .cert-item strong {
      display: block;
      color: var(--color-primary);
      font-family: var(--font-ui);
      font-size: 13.5px;
      margin-bottom: 3px;
    }

    .cert-item span {
      font-size: 11px;
      color: var(--color-accent-gold);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-weight: 600;
    }

    /* ========================================================= */
    /* 📣 7. CLEAN BOTANICAL CTA                                 */
    /* ========================================================= */
    .about-cta {
      padding: 65px 8%;
      background-color: #ffffff;
      text-align: center;
    }

    .about-cta-box {
      max-width: 820px;
      margin: 0 auto;
      background-color: var(--color-bg-sand);
      border: 1px solid var(--color-border-dark);
      border-radius: 12px;
      padding: 45px 40px;
    }

    .about-cta-box h3 {
      font-size: 28px;
      margin-bottom: 12px;
    }

    .about-cta-box p {
      font-size: 15px;
      color: var(--color-text-body);
      max-width: 580px;
      margin: 0 auto 24px;
      line-height: 1.65;
    }

    .cta-btn-group {
      display: inline-flex;
      gap: 14px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .btn-gold {
      background-color: var(--color-accent-ochre);
      color: #ffffff;
      text-decoration: none;
      padding: 11px 28px;
      border-radius: 6px;
      font-family: var(--font-ui);
      font-size: 14px;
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
      padding: 11px 26px;
      border-radius: 6px;
      font-family: var(--font-ui);
      font-size: 14px;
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
    @media (max-width: 1024px) {
      .story-grid,
      .quality-grid {
        grid-template-columns: 1fr;
        gap: 40px;
      }
      .values-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 768px) {
      .about-hero {
        padding: 55px 6% 45px;
      }
      .story-section,
      .spectrum-section,
      .values-section,
      .quality-section {
        padding: 50px 6%;
      }
      .story-stats {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
      }
      .spectrum-grid,
      .values-grid {
        grid-template-columns: 1fr;
        gap: 18px;
      }
      .about-cta-box {
        padding: 32px 20px;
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
        <a href="index.php">Home</a>
        <span>/</span>
        <span>About RS International</span>
      </div>

      <div class="section-tagline">Trusted Supplier • Pure &amp; Natural Quality</div>
      
      <h1 class="about-hero-title">
       Rooted in Nature, Committed to Pure Quality
      </h1>

      <p class="about-hero-desc">
      Welcome to RS International. A trusted exporter and supplier of authentic medicinal herbs, natural extracts, quality spices, dry fruits, and edible/vegetable seeds, bringing India's finest natural products to customers across India and worldwide.
      </p>
      <div class="hero-badge-strip">
        <div class="hero-badge-item">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
          <span>100% Pure &amp; Natural</span>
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
  <!-- 📜 3. OUR STORY SECTION (R.S. INTERNATIONAL)              -->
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
        <div class="section-tagline">Our Heritage</div>
        <h2 class="story-heading">Bringing Pure Natural Goods Across Borders and Home</h2>

        <div class="story-text">
          <p>
            Established with a vision for purity and excellence, RS International has grown to become a respected name in supplying authentic medicinal herbs, rich herbal extracts, raw whole spices, dry-fruits and nutrient-dense vegetable seeds to clients worldwide and across India.
          </p>
          <p>
            We recognize that modern wellness demands integrity. That is why our supply chain is anchored in ethical relationships with trusted farmers, dedicated cultivators, and reliable sources. We ensure that every product is harvested properly at peak quality and handled with complete care for all our international and domestic customers.
          </p>
        </div>

        <div class="story-quote-card">
          "At RS International, our pledge is simple: pure quality, reliable supply, and honoring the timeless wisdom of traditional natural healing."
        </div>
      </div>

    </div>
  </section>

  <!-- ========================================================= -->
  <!-- 🌾 4. OUR 6 CORE PRODUCT CATEGORIES (3 PER LINE)          -->
  <!-- ========================================================= -->
  <section class="spectrum-section" id="spectrum">
    <div class="section-header-box">
      <div class="section-tagline">Our Expertise</div>
      <h2 class="section-title">Pure Variety of Natural Products</h2>
      <p class="section-subtitle">
      We specialize in 6 categories of natural products, carefully processed under clean and hygienic conditions to preserve their original aroma and natural goodness.
      </p>
    </div>

    <div class="spectrum-grid">
      
      <!-- Card 1: Medicinal Herbs -->
      <a class="spectrum-card-link" href="medicinal-herbs.php" aria-label="Explore Medicinal Herbs">
      <div class="spectrum-card">
        <div class="spectrum-icon-box">🌿</div>
        <h3 class="spectrum-title">Medicinal Herbs</h3>
        <p class="spectrum-desc">
          Whole roots, dried leaves, bark, and rhizomes dried below 38°C to keep bioactive enzymes fully intact.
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
        <h3 class="spectrum-title">Herbal Extracts</h3>
        <p class="spectrum-desc">
          Standardized plant extracts with guaranteed marker compounds for nutraceutical and cosmetic formulations.
        </p>
        <div class="spectrum-tags">
          <span class="spec-tag">Curcumin 95%</span>
          <span class="spec-tag">Boswellia</span>
          <span class="spec-tag">Gymnema</span>
          <span class="spec-tag">Moringa Powder</span>
        </div>
      </div>
      </a>

      <!-- Card 3: Whole Spices (Added) -->
      <a class="spectrum-card-link" href="spices.php" aria-label="Explore Whole Spices">
      <div class="spectrum-card">
        <div class="spectrum-icon-box">🌶️</div>
        <h3 class="spectrum-title">Whole Spices</h3>
        <p class="spectrum-desc">
          Pure, aromatic whole and ground spices carefully sourced from origin to ensure rich essential oils and pungent flavor.
        </p>
        <div class="spectrum-tags">
          <span class="spec-tag">Turmeric</span>
          <span class="spec-tag">Black Pepper</span>
          <span class="spec-tag">Green Cardamom</span>
          <span class="spec-tag">Cumin Seeds</span>
          <span class="spec-tag">Cloves</span>
        </div>
      </div>
      </a>

      <!-- Card 4: Premium Dry Fruits (Added) -->
      <a class="spectrum-card-link" href="dry-fruits.php" aria-label="Explore Premium Dry Fruits">
      <div class="spectrum-card">
        <div class="spectrum-icon-box">🥜</div>
        <h3 class="spectrum-title">Premium Dry Fruits</h3>
        <p class="spectrum-desc">
          High-grade, nutrient-dense dry fruits and nuts sorted and packed to preserve natural crunch, sweetness, and nutrition.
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
        <h3 class="spectrum-title">Vegetable Seeds</h3>
        <p class="spectrum-desc">
          Nutrient-dense and wholesome edible seeds carefully cleaned and sorted for maximum freshness and quality.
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
      <a class="spectrum-card-link" href="essential-oils.php" aria-label="Explore Gums and Resins">
      <div class="spectrum-card">
        <div class="spectrum-icon-box">🍯</div>
        <h3 class="spectrum-title">Gums &amp; Resins</h3>
        <p class="spectrum-desc">
          Pure and natural herbal gums sourced directly for traditional, medicinal, and industrial applications.
        </p>
        <div class="spectrum-tags">
          <span class="spec-tag">Guggul Gum</span>
          <span class="spec-tag">Acacia Resin</span>
          <span class="spec-tag">Natural Loban</span>
          <span class="spec-tag">Natural Gum</span>
        </div>
      </div>
      </a>

    </div>
  </section>

  <!-- ========================================================= -->
  <!-- 🔬 6. QUALITY ASSURANCE & CERTIFICATIONS                  -->
  <!-- ========================================================= -->
  <section class="quality-section" id="quality">
    <div class="quality-grid">
      
      <!-- Left: Standards Description -->
      <div class="quality-left">
        <div class="section-tagline">Quality Assurance</div>
        <h3 class="serif-heading">Quality You Can Always Trust</h3>
        <p>
          From direct sourcing to final delivery, we maintain the best quality for all our domestic and international customers.
        </p>

        <ul class="quality-check-list">
          <li class="quality-check-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>Pure and clean quality checked carefully before every dispatch.</span>
          </li>
          <li class="quality-check-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>100% natural goods, completely free from any artificial treatments.</span>
          </li>
          <li class="quality-check-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>Flexible packaging and sizing options available for bulk and retail.</span>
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
  <!-- 📣 7. CALL TO ACTION                                      -->
  <!-- ========================================================= -->
  <section class="about-cta">
    <div class="about-cta-box">
      <div class="section-tagline">Get In Touch</div>
      <h3 class="serif-heading">Partner with R.S. International</h3>
      <p>
        Whether you are seeking bulk medicinal herbs, custom extracts, or sample verification for your brand, our global export team is ready to serve you.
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
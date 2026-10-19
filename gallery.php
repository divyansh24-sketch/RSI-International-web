<?php
/**
 * ==========================================================================
 * R.S. International - Botanical & Sourcing Gallery (gallery.php)
 * Simple, Classic & Botanical Luxury Aesthetic
 * Pure Indian Botanicals, Herbs, Whole Spices, Dry Fruits, Gums & Seeds
 * ==========================================================================
 */

$page_title = "Photo Gallery - R.S. International";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Photo Gallery | R.S. International — Pure Botanical &amp; Herb Sourcing India</title>
  <meta name="description" content="Explore our visual gallery: photography of authentic Indian medicinal herbs, whole spices, premium dry fruits, natural gums &amp; resins, and vegetable seeds by R.S. International.">
  <meta name="keywords" content="botanical gallery, herbs photos Delhi, Indian whole spices, herbal gums resins, vegetable seeds India, RS International gallery">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="author" content="R.S. International">
  <link rel="canonical" href="https://rsinternational.com/gallery.php">

  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="assets/images/logo1.jpeg">
  <link rel="apple-touch-icon" href="assets/images/logo1.jpeg">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_US">
  <meta property="og:site_name" content="R.S. International">
  <meta property="og:title" content="Photo Gallery | R.S. International — Pure Botanical &amp; Herb Sourcing">
  <meta property="og:description" content="Visual showcase of authentic herbs, aromatic spices, and natural produce sourced with purity by R.S. International.">
  <meta property="og:url" content="https://rsinternational.com/gallery.php">
  <meta property="og:image" content="https://rsinternational.com/assets/images/a3.png">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Photo Gallery | R.S. International">
  <meta name="twitter:description" content="Visual showcase of authentic herbs, spices, and natural sourcing by R.S. International.">
  <meta name="twitter:image" content="https://rsinternational.com/assets/images/a3.png">

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "ImageGallery",
        "@id": "https://rsinternational.com/gallery.php#webpage",
        "url": "https://rsinternational.com/gallery.php",
        "name": "Photo Gallery | R.S. International",
        "description": "Visual tour of authentic Indian herbs, whole spices, dry fruits, and natural sourcing."
      },
      {
        "@type": "BreadcrumbList",
        "@id": "https://rsinternational.com/gallery.php#breadcrumb",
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
            "name": "Gallery",
            "item": "https://rsinternational.com/gallery.php"
          }
        ]
      }
    ]
  }
  </script>

  <!-- Google Fonts: Playfair Display, Hind, Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ========================================================= */
    /* 🎨 1. R.S. INTERNATIONAL THEME TOKENS & BASE RESETS       */
    /* ========================================================= */
    :root {
      --color-primary: #1e3827;
      --color-primary-dark: #122418;
      --color-accent-gold: #8c7348;
      --color-accent-ochre: #a08149;
      --color-bg-linen: #f8f6f0;
      --color-bg-sand: #f4efe6;
      --color-card-bg: #ffffff;
      --color-text-dark: #1e3827;
      --color-text-body: #4b5e51;
      --color-text-muted: #6b7280;
      --color-border-light: rgba(140, 115, 72, 0.18);
      --color-border-dark: rgba(30, 56, 39, 0.12);
      
      --font-serif: 'Playfair Display', Georgia, serif;
      --font-body: 'Hind', -apple-system, BlinkMacSystemFont, sans-serif;
      --font-ui: 'Plus Jakarta Sans', sans-serif;

      --shadow-sm: 0 2px 8px rgba(30, 56, 39, 0.05);
      --shadow-md: 0 8px 24px rgba(30, 56, 39, 0.08);
      --shadow-lg: 0 16px 36px rgba(30, 56, 39, 0.12);
      --radius-sm: 8px;
      --radius-md: 12px;
      --radius-lg: 18px;
    }

    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: var(--color-bg-linen);
      color: var(--color-text-body);
      font-family: var(--font-body);
      font-size: 16px;
      line-height: 1.65;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    img {
      max-width: 100%;
      height: auto;
      display: block;
    }

    /* Headings */
    h1, h2, h3, h4, .serif-heading {
      font-family: var(--font-serif);
      color: var(--color-primary);
      font-weight: 600;
      line-height: 1.25;
    }

    /* Section Taglines */
    .section-tagline {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: var(--font-ui);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--color-accent-gold);
      margin-bottom: 12px;
    }
    .section-tagline::before,
    .section-tagline::after {
      content: '';
      display: inline-block;
      width: 18px;
      height: 1.5px;
      background-color: var(--color-accent-gold);
    }

    /* ========================================================= */
    /* 🏛️ 2. TOP BAR & HERO BANNER                               */
    /* ========================================================= */
    .gallery-hero {
      position: relative;
      background: linear-gradient(180deg, #ffffff 0%, var(--color-bg-sand) 100%);
      padding: 70px 24px 50px;
      text-align: center;
      border-bottom: 1px solid var(--color-border-light);
    }

    .gallery-hero-inner {
      max-width: 860px;
      margin: 0 auto;
    }

    .breadcrumb-nav {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      font-size: 13px;
      font-family: var(--font-ui);
      color: var(--color-text-muted);
      margin-bottom: 18px;
    }
    .breadcrumb-nav a {
      color: var(--color-primary);
      transition: color 0.2s;
    }
    .breadcrumb-nav a:hover {
      color: var(--color-accent-gold);
    }

    .gallery-hero-title {
      font-size: clamp(32px, 4.5vw, 48px);
      margin-bottom: 16px;
      color: var(--color-primary);
    }

    .gallery-hero-desc {
      font-size: clamp(16px, 1.8vw, 18px);
      color: var(--color-text-body);
      max-width: 720px;
      margin: 0 auto 28px;
    }

    .hero-badge-strip {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
      padding: 10px 24px;
      background: #ffffff;
      border-radius: 40px;
      border: 1px solid var(--color-border-light);
      box-shadow: var(--shadow-sm);
    }
    .hero-badge-item {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-family: var(--font-ui);
      font-weight: 600;
      color: var(--color-primary);
    }
    .hero-badge-item svg {
      color: var(--color-accent-gold);
    }

    /* ========================================================= */
    /* 🖼️ 3. FILTER BAR                                          */
    /* ========================================================= */
    .gallery-section {
      max-width: 1280px;
      margin: 0 auto;
      padding: 60px 24px 80px;
    }

    .gallery-header-box {
      text-align: center;
      margin-bottom: 35px;
    }

    .gallery-filter-bar {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 45px;
    }

    .filter-btn {
      background: var(--color-bg-linen);
      border: 1px solid var(--color-border-dark);
      color: var(--color-primary);
      padding: 9px 20px;
      border-radius: 30px;
      font-family: var(--font-ui);
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.25s ease;
      outline: none;
    }
    .filter-btn:hover {
      background: #ffffff;
      border-color: var(--color-accent-gold);
      color: var(--color-primary);
      transform: translateY(-2px);
    }
    .filter-btn.active {
      background: var(--color-primary);
      color: #ffffff;
      border-color: var(--color-primary);
      box-shadow: 0 4px 14px rgba(30, 56, 39, 0.2);
    }
    .filter-count {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 20px;
      height: 20px;
      padding: 0 6px;
      border-radius: 10px;
      font-size: 11px;
      font-weight: 700;
      background: rgba(30, 56, 39, 0.08);
      color: var(--color-primary);
    }
    .filter-btn.active .filter-count {
      background: rgba(255, 255, 255, 0.2);
      color: #ffffff;
    }

    /* ========================================================= */
    /* 📦 4. GALLERY GRID & CARDS                                */
    /* ========================================================= */
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
      gap: 32px;
    }

    @media (max-width: 768px) {
      .gallery-grid {
        grid-template-columns: 1fr;
        gap: 24px;
      }
    }

    .gallery-card {
      background: var(--color-card-bg);
      border-radius: var(--radius-md);
      overflow: hidden;
      border: 1px solid var(--color-border-light);
      box-shadow: var(--shadow-sm);
      transition: transform 0.3s cubic-bezier(0.2, 0.9, 0.3, 1), box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
      cursor: pointer;
    }

    .gallery-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-lg);
      border-color: var(--color-accent-gold);
    }

    .gallery-card.hidden {
      display: none;
    }

    .gallery-media-wrapper {
      position: relative;
      width: 100%;
      height: 260px;
      background-color: var(--color-bg-sand);
      overflow: hidden;
    }

    .gallery-card-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    .gallery-card:hover .gallery-card-img {
      transform: scale(1.06);
    }

    .card-origin-pill {
      position: absolute;
      top: 14px;
      left: 14px;
      background: rgba(18, 36, 24, 0.82);
      backdrop-filter: blur(4px);
      color: #ffffff;
      font-size: 11px;
      font-family: var(--font-ui);
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 20px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      z-index: 2;
    }

    .card-cat-badge {
      position: absolute;
      top: 14px;
      right: 14px;
      background: var(--color-accent-gold);
      color: #ffffff;
      font-size: 11px;
      font-family: var(--font-ui);
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      padding: 4px 10px;
      border-radius: 20px;
      z-index: 2;
    }

    .gallery-hover-overlay {
      position: absolute;
      inset: 0;
      background: rgba(30, 56, 39, 0.45);
      opacity: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: opacity 0.3s ease;
      z-index: 1;
    }

    .gallery-card:hover .gallery-hover-overlay {
      opacity: 1;
    }

    .zoom-btn {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: #ffffff;
      color: var(--color-primary);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 16px rgba(0,0,0,0.25);
      transform: scale(0.8);
      transition: transform 0.25s ease;
      font-size: 20px;
    }

    .gallery-card:hover .zoom-btn {
      transform: scale(1);
    }

    .gallery-card-body {
      padding: 24px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }

    .gallery-card-tag {
      font-size: 11px;
      font-family: var(--font-ui);
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: var(--color-accent-gold);
      margin-bottom: 6px;
    }

    .gallery-card-title {
      font-size: 20px;
      margin-bottom: 10px;
      color: var(--color-primary);
    }

    .gallery-card-desc {
      font-size: 14px;
      color: var(--color-text-body);
      line-height: 1.6;
      margin-bottom: 18px;
      flex-grow: 1;
    }

    .gallery-card-footer {
      border-top: 1px solid var(--color-border-dark);
      padding-top: 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 13px;
      font-family: var(--font-ui);
      color: var(--color-accent-gold);
      font-weight: 600;
    }

    .card-action-link {
      color: var(--color-primary);
      display: inline-flex;
      align-items: center;
      gap: 4px;
      transition: color 0.2s;
    }

    .gallery-card:hover .card-action-link {
      color: var(--color-accent-gold);
    }

    /* ========================================================= */
    /* 🌾 5. TRUST BANNER STRIP                                  */
    /* ========================================================= */
    .gallery-trust-banner {
      background: var(--color-primary);
      color: #ffffff;
      padding: 60px 24px;
      margin-top: 40px;
    }

    .trust-banner-grid {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 30px;
      text-align: center;
    }

    @media (max-width: 992px) {
      .trust-banner-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 576px) {
      .trust-banner-grid {
        grid-template-columns: 1fr;
        gap: 24px;
      }
    }

    .trust-banner-card {
      padding: 10px;
    }

    .trust-card-icon {
      font-size: 28px;
      margin-bottom: 10px;
      color: var(--color-accent-gold);
    }

    .trust-card-number {
      font-family: var(--font-serif);
      font-size: 32px;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 4px;
    }

    .trust-card-title {
      font-family: var(--font-ui);
      font-size: 15px;
      font-weight: 600;
      color: var(--color-bg-sand);
      margin-bottom: 4px;
    }

    .trust-card-sub {
      font-size: 13px;
      color: rgba(248, 246, 240, 0.7);
    }

    /* ========================================================= */
    /* 📣 6. CALL TO ACTION BOX                                  */
    /* ========================================================= */
    .gallery-cta-section {
      max-width: 1000px;
      margin: 80px auto;
      padding: 0 24px;
    }

    .gallery-cta-box {
      background: #ffffff;
      border: 1px solid var(--color-border-light);
      border-radius: var(--radius-lg);
      padding: 50px 36px;
      text-align: center;
      box-shadow: var(--shadow-md);
      position: relative;
    }

    .gallery-cta-box .section-tagline {
      margin-bottom: 8px;
    }

    .gallery-cta-box h3 {
      font-size: clamp(26px, 3vw, 34px);
      margin-bottom: 14px;
    }

    .gallery-cta-box p {
      max-width: 650px;
      margin: 0 auto 28px;
      color: var(--color-text-body);
      font-size: 16px;
    }

    .cta-btn-group {
      display: inline-flex;
      gap: 16px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .btn-gold {
      background: var(--color-accent-gold);
      color: #ffffff;
      font-family: var(--font-ui);
      font-weight: 600;
      font-size: 14px;
      padding: 12px 28px;
      border-radius: 30px;
      transition: all 0.25s ease;
      box-shadow: 0 4px 12px rgba(140, 115, 72, 0.25);
    }
    .btn-gold:hover {
      background: var(--color-accent-ochre);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(140, 115, 72, 0.35);
    }

    .btn-outline {
      background: transparent;
      border: 1.5px solid var(--color-primary);
      color: var(--color-primary);
      font-family: var(--font-ui);
      font-weight: 600;
      font-size: 14px;
      padding: 12px 28px;
      border-radius: 30px;
      transition: all 0.25s ease;
    }
    .btn-outline:hover {
      background: var(--color-primary);
      color: #ffffff;
      transform: translateY(-2px);
    }

    /* ========================================================= */
    /* 🔍 7. CLEAN CINEMA LIGHTBOX MODAL                         */
    /* ========================================================= */
    .lightbox-modal {
      position: fixed;
      inset: 0;
      background: rgba(10, 20, 14, 0.94);
      backdrop-filter: blur(8px);
      z-index: 99999;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 24px;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .lightbox-modal.is-open {
      display: flex;
      opacity: 1;
    }

    .lightbox-container {
      position: relative;
      max-width: 1050px;
      width: 100%;
      background: #ffffff;
      border-radius: var(--radius-md);
      overflow: hidden;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
      display: flex;
      flex-direction: column;
      animation: modalZoom 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    @keyframes modalZoom {
      from { transform: scale(0.94); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    .lightbox-topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 20px;
      background: var(--color-bg-sand);
      border-bottom: 1px solid var(--color-border-light);
    }

    .lightbox-counter-badge {
      font-family: var(--font-ui);
      font-size: 13px;
      font-weight: 700;
      color: var(--color-primary);
    }

    .lightbox-close-btn {
      background: none;
      border: none;
      font-size: 26px;
      line-height: 1;
      color: var(--color-primary);
      cursor: pointer;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: background 0.2s;
    }
    .lightbox-close-btn:hover {
      background: rgba(30, 56, 39, 0.1);
      color: var(--color-accent-gold);
    }

    .lightbox-image-frame {
      position: relative;
      width: 100%;
      height: 520px;
      background: #0d1710;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    @media (max-width: 768px) {
      .lightbox-image-frame {
        height: 340px;
      }
    }

    .lightbox-img-el {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .lightbox-nav-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.85);
      color: var(--color-primary);
      border: none;
      font-size: 20px;
      font-weight: bold;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
      transition: all 0.2s ease;
      z-index: 10;
    }
    .lightbox-nav-btn:hover {
      background: #ffffff;
      color: var(--color-accent-gold);
      transform: translateY(-50%) scale(1.08);
    }
    .lightbox-prev-btn { left: 16px; }
    .lightbox-next-btn { right: 16px; }

    .lightbox-info-drawer {
      padding: 20px 24px;
      background: #ffffff;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 20px;
    }
    @media (max-width: 576px) {
      .lightbox-info-drawer {
        flex-direction: column;
      }
    }

    .lightbox-title-text {
      font-size: 20px;
      margin-bottom: 4px;
      color: var(--color-primary);
    }

    .lightbox-desc-text {
      font-size: 14px;
      color: var(--color-text-body);
      line-height: 1.5;
    }

    .lightbox-origin-badge {
      font-family: var(--font-ui);
      font-size: 13px;
      font-weight: 600;
      color: var(--color-accent-gold);
      white-space: nowrap;
      background: var(--color-bg-sand);
      padding: 6px 14px;
      border-radius: 20px;
      border: 1px solid var(--color-border-light);
    }

    /* ========================================================= */
    /* 📞 8. FLOATING WHATSAPP & BACK TO TOP                      */
    /* ========================================================= */
    .floating-action-cluster {
      position: fixed;
      bottom: 24px;
      right: 24px;
      display: flex;
      flex-direction: column;
      gap: 12px;
      z-index: 999;
    }

    .float-bubble {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: var(--shadow-lg);
      transition: all 0.25s ease;
      cursor: pointer;
    }

    .whatsapp-bubble {
      background: #25D366;
      color: #ffffff;
    }
    .whatsapp-bubble:hover {
      transform: scale(1.1);
      box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
    }

    .backtotop-bubble {
      background: var(--color-primary);
      color: #ffffff;
      opacity: 0;
      visibility: hidden;
      transform: translateY(10px);
    }
    .backtotop-bubble.visible {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }
    .backtotop-bubble:hover {
      background: var(--color-accent-gold);
      transform: translateY(-3px);
    }
  </style>
</head>
<body>

   <!-- 🌿 NAVIGATION -->
  <?php if (file_exists('includes/navbar.php')) include 'includes/navbar.php'; ?>
  <!-- ========================================================= -->
  <!-- 🏛️ 2. HERO INTRO BANNER                                   -->
  <!-- ========================================================= -->
  <header class="gallery-hero">
    <div class="gallery-hero-inner">
      <div class="breadcrumb-nav">
        <a href="index.php">Home</a>
        <span>/</span>
        <span>Visual Gallery</span>
      </div>

      <div class="section-tagline">Pure Botanicals • Sourced from Nature</div>
      
      <h1 class="gallery-hero-title">
        A Visual Tour of Pure Quality &amp; Sourcing
      </h1>

      <p class="gallery-hero-desc">
        Explore our authentic collection of pure medicinal roots, whole spices, premium dry fruits, natural herbal gums, and high-vitality vegetable seeds delivered directly to our central Delhi trade facility.
      </p>

      <div class="hero-badge-strip">
        <div class="hero-badge-item">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
          <span>100% Pure &amp; Natural</span>
        </div>
        <div class="hero-badge-item">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
          <span>Hygienically Sorted</span>
        </div>
        <div class="hero-badge-item">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          <span>Zero Adulteration</span>
        </div>
      </div>
    </div>
  </header>

  <!-- ========================================================= -->
  <!-- 🖼️ 3. GALLERY SHOWCASE & FILTER CONTROLS                  -->
  <!-- ========================================================= -->
  <section class="gallery-section">
    
    <div class="gallery-header-box">
      <div class="section-tagline">Curated Showcase</div>
      <h2 class="serif-heading" style="font-size: clamp(28px, 3.2vw, 36px); margin-bottom: 10px;">Authentic Produce &amp; Native Roots</h2>
      <p style="color: var(--color-text-muted); font-size: 15px;">
        Click on any photo to inspect it in full high-resolution with details.
      </p>
    </div>

    <!-- Filter Buttons Bar (Sync with Category Breakdown) -->
    <div class="gallery-filter-bar" id="galleryFilters">
      <button class="filter-btn active" data-filter="all">
        <span>All Photos</span>
        <span class="filter-count">12</span>
      </button>
      <button class="filter-btn" data-filter="herbs">
        <span>Medicinal Herbs</span>
        <span class="filter-count">2</span>
      </button>
      <button class="filter-btn" data-filter="spices">
        <span>Whole Spices</span>
        <span class="filter-count">3</span>
      </button>
      <button class="filter-btn" data-filter="dryfruits">
        <span>Dry Fruits &amp; Nuts</span>
        <span class="filter-count">3</span>
      </button>
      <button class="filter-btn" data-filter="gums">
        <span>Gums &amp; Resins</span>
        <span class="filter-count">2</span>
      </button>
      <button class="filter-btn" data-filter="seeds">
        <span>Vegetable Seeds</span>
        <span class="filter-count">2</span>
      </button>
    </div>

    <!-- Gallery Grid (12 Items) -->
    <div class="gallery-grid" id="galleryGrid">

      <!-- ITEM 1: HERBS (Ashwagandha) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Natural Ashwagandha Roots"
               data-origin="Rajasthan &amp; Central India"
               data-tag="Medicinal Herbs"
               data-desc="Hand-dug mature Nagori Ashwagandha roots thoroughly washed and shade-dried to retain high natural withanolides."
               data-fullimg="assets/images/g1.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g1.jpg" 
               alt="Natural Ashwagandha Roots" loading="lazy">
          <span class="card-origin-pill">📍 Rajasthan Belt</span>
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Nagori Ashwagandha Roots</h3>
          <p class="gallery-card-desc">Thick, mature winter roots dried under shaded air circulation without any sulfur or artificial polish.</p>
          <div class="gallery-card-footer">
            <span>Natural Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 2: SPICES (Turmeric) -->
      <article class="gallery-card" data-category="spices"
               data-title="Golden Curcumin Turmeric Fingers"
               data-origin="Erode &amp; Salem, South India"
               data-tag="Whole Spices"
               data-desc="Naturally cured whole finger turmeric boasting rich natural color and intense essential oil content."
               data-fullimg="assets/images/g2.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g2.jpg" 
               alt="Golden Curcumin Turmeric Fingers" loading="lazy">
          <span class="card-origin-pill">📍 Salem &amp; Erode</span>
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title">High-Curcumin Turmeric</h3>
          <p class="gallery-card-desc">Hand-sorted whole Salem fingers with bold earthy fragrance and authentic natural golden richness.</p>
          <div class="gallery-card-footer">
            <span>Natural Finger</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 3: DRY FRUITS (Walnuts) -->
      <article class="gallery-card" data-category="dryfruits"
               data-title="Kashmiri Snow-White Walnuts"
               data-origin="Anantnag, Kashmir Valley"
               data-tag="Dry Fruits &amp; Nuts"
               data-desc="Pure organic walnut kernels harvested from heritage trees in high Himalayan valleys."
               data-fullimg="assets/images/g3.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g3.jpg" 
               alt="Kashmiri Snow-White Walnuts" loading="lazy">
          <span class="card-origin-pill">📍 Kashmir Valley</span>
          <span class="card-cat-badge">Dry Fruits</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
          <h3 class="gallery-card-title">Kashmiri Walnut Kernels</h3>
          <p class="gallery-card-desc">Crunchy snow-white walnut halves with high natural oil concentration and pleasant mild nutty sweetness.</p>
          <div class="gallery-card-footer">
            <span>Extra Bold Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 4: GUMS & RESINS (Shuddha Guggulu) -->
      <article class="gallery-card" data-category="gums"
               data-title="Pure Shuddha Guggulu Resin"
               data-origin="Rajasthan &amp; Gujarat Forest Belts"
               data-tag="Gums &amp; Resins"
               data-desc="Authentic wild oleo-gum-resin hand-tapped from Commiphora mukul trees and purified using traditional Ayurvedic standards."
               data-fullimg="assets/images/g5.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g5.jpg" 
               alt="Pure Shuddha Guggulu Resin" loading="lazy">
          <span class="card-origin-pill">📍 Thar Forest Belts</span>
          <span class="card-cat-badge">Gums</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Gums &amp; Resins</span>
          <h3 class="gallery-card-title">Shuddha Guggulu Resin</h3>
          <p class="gallery-card-desc">Wild-tapped oleo-gum-resin naturally purified and graded for Ayurvedic formulations, herbal extracts, and premium wellness preparations.</p>
          <div class="gallery-card-footer">
            <span>Purified Oleo-Resin</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 5: SPICES (Cardamom) -->
      <article class="gallery-card" data-category="spices"
               data-title="Alleppey Green Cardamom"
               data-origin="Idukki Hills, Kerala"
               data-tag="Whole Spices"
               data-desc="Bold 8mm+ green cardamom pods shade-cured to lock in intense aroma and essential cineole oils."
               data-fullimg="assets/images/g4.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g4.jpg" 
               alt="Alleppey Green Cardamom" loading="lazy">
          <span class="card-origin-pill">📍 Idukki, Kerala</span>
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title">Alleppey Bold Green Cardamom</h3>
          <p class="gallery-card-desc">Plump, deep green aromatic pods harvested from mist-covered Western Ghats estates.</p>
          <div class="gallery-card-footer">
            <span>8mm+ Extra Bold</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 6: DRY FRUITS (Almonds) -->
      <article class="gallery-card" data-category="dryfruits"
               data-title="Sun-Ripened Premium Almonds"
               data-origin="Kashmir &amp; Sourced Orchards"
               data-tag="Dry Fruits &amp; Nuts"
               data-desc="Plump whole sweet almonds rich in natural vitamin E, heart-healthy oils, and dietary minerals."
               data-fullimg="assets/images/g6.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g6.jpg" 
               alt="Sun-Ripened Premium Almonds" loading="lazy">
          <span class="card-origin-pill">📍 Kashmir Orchards</span>
          <span class="card-cat-badge">Dry Fruits</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
          <h3 class="gallery-card-title">Crisp Natural Almonds</h3>
          <p class="gallery-card-desc">Double-sorted whole nuts with thin shells and firm kernels, packed fresh to retain wholesome crunch.</p>
          <div class="gallery-card-footer">
            <span>Premium Bold</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 7: VEGETABLE SEEDS (Char Magaz) -->
      <article class="gallery-card" data-category="seeds"
               data-title="Muskmelon &amp; Cucumber Seeds (Char Magaz)"
               data-origin="Agro-Farming Belts, North India"
               data-tag="Vegetable Seeds"
               data-desc="Naturally hulled, double-cleaned edible melon and cucumber seeds rich in plant proteins, zinc, and healthy dietary fats."
               data-fullimg="assets/images/g7.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g7.jpg" 
               alt="Cleaned Muskmelon and Cucumber Seeds" loading="lazy">
          <span class="card-origin-pill">📍 Punjab &amp; UP Belts</span>
          <span class="card-cat-badge">Seeds</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Vegetable Seeds</span>
          <h3 class="gallery-card-title">Edible Melon &amp; Cucumber Seeds</h3>
          <p class="gallery-card-desc">Triple-sorted and cleaned vegetable seeds free from broken kernels or chemical bleaching, ideal for traditional sweets, culinary, and health formulations.</p>
          <div class="gallery-card-footer">
            <span>Double-Cleaned Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 8: SPICES (Black Pepper) -->
      <article class="gallery-card" data-category="spices"
               data-title="Malabar Garbled Black Pepper"
               data-origin="Wayanad, Kerala"
               data-tag="Whole Spices"
               data-desc="Hand-winnowed Tellicherry bold black peppercorns offering high piperine punch and intense woody fragrance."
               data-fullimg="assets/images/g8.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g8.jpg" 
               alt="Malabar Garbled Black Pepper" loading="lazy">
          <span class="card-origin-pill">📍 Wayanad, Kerala</span>
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title">Tellicherry Garbled Black Pepper</h3>
          <p class="gallery-card-desc">Naturally sun-dried berries with wrinkled black pericarps and sharp pungency for commercial and culinary supply.</p>
          <div class="gallery-card-footer">
            <span>TGSEB Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 9: GUMS & RESINS (Gond Katira & Babul Gum) -->
      <article class="gallery-card" data-category="gums"
               data-title="Natural Gond Katira &amp; Babul Gum"
               data-origin="Bundelkhand &amp; Central India"
               data-tag="Gums &amp; Resins"
               data-desc="Translucent, food-grade tree resin crystals collected sustainably and sun-dried with superior water-swelling purity."
               data-fullimg="assets/images/g9.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g9.jpg" 
               alt="Natural Gond Katira Crystals" loading="lazy">
          <span class="card-origin-pill">📍 Central India Forests</span>
          <span class="card-cat-badge">Gums</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Gums &amp; Resins</span>
          <h3 class="gallery-card-title">Gond Katira &amp; Acacia Gum</h3>
          <p class="gallery-card-desc">Pure botanical exudate harvested sustainably from wild Acacia and Astragalus trees. 100% natural water-soluble crystals free from chemical bleaching.</p>
          <div class="gallery-card-footer">
            <span>Natural Tree Gum</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 10: DRY FRUITS (Figs / Anjeer) -->
      <article class="gallery-card" data-category="dryfruits"
               data-title="Natural Sun-Dried Figs (Anjeer)"
               data-origin="Native Growing Valleys"
               data-tag="Dry Fruits &amp; Nuts"
               data-desc="Golden whole figs strung and sun-dried naturally, with soft flesh and delicate crunchy seeds."
               data-fullimg="assets/images/g10.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g10.jpg" 
               alt="Natural Sun-Dried Figs" loading="lazy">
          <span class="card-origin-pill">📍 Valley Orchards</span>
          <span class="card-cat-badge">Dry Fruits</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
          <h3 class="gallery-card-title">Sun-Dried Golden Anjeer</h3>
          <p class="gallery-card-desc">Rich in dietary fiber and essential minerals, untreated with artificial sugar syrups or sulphur.</p>
          <div class="gallery-card-footer">
            <span>Naturally Dried</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 11: HERBS (Shatavari Roots) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Himalayan Shatavari Roots"
               data-origin="Himalayan Foothills &amp; Tarai Belt"
               data-tag="Medicinal Herbs"
               data-desc="Naturally shade-dried, peeled tuberous roots packed with natural saponins, revered for longevity and vital nourishment."
               data-fullimg="assets/images/g11.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g11.jpg" 
               alt="Pure Himalayan Shatavari Roots" loading="lazy">
          <span class="card-origin-pill">📍 Himalayan Foothills</span>
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Himalayan Shatavari Roots</h3>
          <p class="gallery-card-desc">Hand-dug mature roots naturally dried without sulfur fumigation, preserving essential saponin content and therapeutic sweetness.</p>
          <div class="gallery-card-footer">
            <span>Peeled Tuber Roots</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 12: VEGETABLE SEEDS (Desi Vegetable Seeds) -->
      <article class="gallery-card" data-category="seeds"
               data-title="Open-Pollinated Desi Vegetable Seeds"
               data-origin="Native Agro Seed Belts, India"
               data-tag="Vegetable Seeds"
               data-desc="Pure indigenous open-pollinated seeds including Pusa Ruby Desi Tomato, Spinach, and Summer Cucumbers with high germination vigor."
               data-fullimg="assets/images/g12.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g12.jpg" 
               alt="Open-Pollinated Desi Vegetable Seeds" loading="lazy">
          <span class="card-origin-pill">📍 Certified Seed Belts</span>
          <span class="card-cat-badge">Seeds</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Vegetable Seeds</span>
          <h3 class="gallery-card-title">Indigenous Vegetable Seeds</h3>
          <p class="gallery-card-desc">Traditional open-pollinated vegetable seed varieties selected for robust field vigor, disease resistance, and high natural germination.</p>
          <div class="gallery-card-footer">
            <span>High Germination</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

    </div>
  </section>

  <!-- ========================================================= -->
  <!-- 🌾 4. TRUST & AUTHENTICITY STRIP                          -->
  <!-- ========================================================= -->
  <section class="gallery-trust-banner">
    <div class="trust-banner-grid">
      <div class="trust-banner-card">
        <div class="trust-card-icon">🌿</div>
        <div class="trust-card-number">100+</div>
        <div class="trust-card-title">Pure Botanicals</div>
        <div class="trust-card-sub">Medicinal roots, herbs &amp; seeds</div>
      </div>
      <div class="trust-banner-card">
        <div class="trust-card-icon">📍</div>
        <div class="trust-card-number">Delhi Hub</div>
        <div class="trust-card-title">Gandhi Gali, Fatehpuri</div>
        <div class="trust-card-sub">Historic center for spice trade</div>
      </div>
      <div class="trust-banner-card">
        <div class="trust-card-icon">☀️</div>
        <div class="trust-card-number">100%</div>
        <div class="trust-card-title">Natural Curing</div>
        <div class="trust-card-sub">Zero synthetic polish or additives</div>
      </div>
      <div class="trust-banner-card">
        <div class="trust-card-icon">🚚</div>
        <div class="trust-card-number">Pan-India</div>
        <div class="trust-card-title">Reliable Delivery</div>
        <div class="trust-card-sub">Commercial &amp; bulk supply</div>
      </div>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- 📣 5. CALL TO ACTION BOX                                  -->
  <!-- ========================================================= -->
  <section class="gallery-cta-section">
    <div class="gallery-cta-box">
      <div class="section-tagline">Connect With Us</div>
      <h3 class="serif-heading">Looking for Authentic Quality Produce?</h3>
      <p>
        Whether you require bulk medicinal roots, pure single-estate spices, or premium dry fruits for your brand or retail, our Delhi trade desk is here to serve you.
      </p>
      <div class="cta-btn-group">
        <a href="contact.php" class="btn-gold">Contact Trade Desk &rarr;</a>
        <a href="medicinal-herbs.php" class="btn-outline">Browse Botanical Herbs</a>
      </div>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- 🔍 6. CLEAN CINEMA LIGHTBOX MODAL                         -->
  <!-- ========================================================= -->
  <div class="lightbox-modal" id="lightboxModal" role="dialog" aria-modal="true" aria-label="Image viewer">
    <div class="lightbox-container" id="lightboxContainer">
      
      <div class="lightbox-topbar">
        <div class="lightbox-counter-badge" id="lightboxCounter">Photo 1 of 12</div>
        <button class="lightbox-close-btn" id="lightboxClose" aria-label="Close" type="button">&times;</button>
      </div>

      <div class="lightbox-image-frame" id="lightboxFrame">
        <button class="lightbox-nav-btn lightbox-prev-btn" id="lightboxPrev" aria-label="Previous image" type="button">
          &#10094;
        </button>
        <img class="lightbox-img-el" id="lightboxImg" src="" alt="Enlarged view">
        <button class="lightbox-nav-btn lightbox-next-btn" id="lightboxNext" aria-label="Next image" type="button">
          &#10095;
        </button>
      </div>

      <div class="lightbox-info-drawer">
        <div>
          <h3 class="lightbox-title-text" id="lightboxTitle">Title</h3>
          <p class="lightbox-desc-text" id="lightboxDesc">Description</p>
        </div>
        <div class="lightbox-origin-badge" id="lightboxOrigin">📍 Location</div>
      </div>

    </div>
  </div>

  <!-- ========================================================= -->
  <!-- 📞 7. FLOATING ACTIONS (WHATSAPP + BACK TO TOP)           -->
  <!-- ========================================================= -->
  <div class="floating-action-cluster">
    <a href="https://wa.me/919810977161?text=Hello%20R.S.%20International,%20I%20have%20an%20inquiry%20regarding%20pure%20botanicals!" 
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
       aria-label="Scroll back to top">
      <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
        <polyline points="18 15 12 9 6 15"></polyline>
      </svg>
    </a>
  </div>

  <!-- ⚓ 8. SHARED FOOTER -->
  <?php if (file_exists('includes/footer.php')) include 'includes/footer.php'; ?>

  <!-- ========================================================= -->
  <!-- 🚀 9. FILTER & LIGHTBOX INTERACTION JS                    -->
  <!-- ========================================================= -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // 1. Filter Tabs
      const filterButtons = document.querySelectorAll('.gallery-filter-bar .filter-btn');
      const galleryCards = Array.from(document.querySelectorAll('.gallery-card'));

      filterButtons.forEach(button => {
        button.addEventListener('click', function() {
          const selectedFilter = this.getAttribute('data-filter');

          filterButtons.forEach(btn => btn.classList.remove('active'));
          this.classList.add('active');

          galleryCards.forEach(card => {
            const cardCat = card.getAttribute('data-category');
            if (selectedFilter === 'all' || cardCat === selectedFilter) {
              card.classList.remove('hidden');
            } else {
              card.classList.add('hidden');
            }
          });
        });
      });

      // 2. Lightbox Modal
      const lightboxModal = document.getElementById('lightboxModal');
      const lightboxContainer = document.getElementById('lightboxContainer');
      const lightboxImg = document.getElementById('lightboxImg');
      const lightboxClose = document.getElementById('lightboxClose');
      const lightboxPrev = document.getElementById('lightboxPrev');
      const lightboxNext = document.getElementById('lightboxNext');
      const lightboxCounter = document.getElementById('lightboxCounter');
      const lightboxTitle = document.getElementById('lightboxTitle');
      const lightboxDesc = document.getElementById('lightboxDesc');
      const lightboxOrigin = document.getElementById('lightboxOrigin');

      let currentActiveIndex = 0;
      let visibleCards = [];

      function updateVisibleCards() {
        visibleCards = galleryCards.filter(card => !card.classList.contains('hidden'));
      }

      function showImageAtIndex(index) {
        updateVisibleCards();
        if (visibleCards.length === 0) return;

        if (index < 0) index = visibleCards.length - 1;
        if (index >= visibleCards.length) index = 0;

        currentActiveIndex = index;
        const currentCard = visibleCards[currentActiveIndex];

        const fullSrc = currentCard.getAttribute('data-fullimg') || currentCard.querySelector('img').src;
        const title = currentCard.getAttribute('data-title') || '';
        const desc = currentCard.getAttribute('data-desc') || '';
        const origin = currentCard.getAttribute('data-origin') || '';

        lightboxImg.src = fullSrc;
        lightboxTitle.textContent = title;
        lightboxDesc.textContent = desc;
        lightboxOrigin.textContent = '📍 ' + origin;
        lightboxCounter.textContent = `Photo ${currentActiveIndex + 1} of ${visibleCards.length}`;
      }

      function openLightbox(card) {
        updateVisibleCards();
        const cardIndex = visibleCards.indexOf(card);
        showImageAtIndex(cardIndex !== -1 ? cardIndex : 0);
        lightboxModal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
      }

      function closeLightbox() {
        lightboxModal.classList.remove('is-open');
        document.body.style.overflow = '';
      }

      galleryCards.forEach(card => {
        card.addEventListener('click', function() {
          openLightbox(this);
        });
      });

      lightboxPrev.addEventListener('click', (e) => {
        e.stopPropagation();
        showImageAtIndex(currentActiveIndex - 1);
      });

      lightboxNext.addEventListener('click', (e) => {
        e.stopPropagation();
        showImageAtIndex(currentActiveIndex + 1);
      });

      lightboxClose.addEventListener('click', (e) => {
        e.stopPropagation();
        closeLightbox();
      });

      lightboxModal.addEventListener('click', (e) => {
        if (!lightboxContainer.contains(e.target)) {
          closeLightbox();
        }
      });

      document.addEventListener('keydown', function(e) {
        if (!lightboxModal.classList.contains('is-open')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') showImageAtIndex(currentActiveIndex - 1);
        if (e.key === 'ArrowRight') showImageAtIndex(currentActiveIndex + 1);
      });

      // 3. Back-to-Top Scroll Behavior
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
    });
  </script>
</body>
</html>
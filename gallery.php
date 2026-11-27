<?php
// Prevent Hostinger CDN & browser caching so latest changes load immediately
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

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
  <title>Botanical Sourcing &amp; Product Gallery | R.S. International Khari Baoli</title>
  <meta name="description" content="Explore high-definition photos of authentic Indian medicinal herbs, spices, dry fruits, natural resins &amp; seeds sourced from Khari Baoli by R.S. International.">
  <meta name="keywords" content="botanical sourcing gallery, herbs photos Delhi, Indian whole spices photography, Khari Baoli warehouse photos, R.S. International facility, raw herbs gallery">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="author" content="R.S. International">
  <link rel="canonical" href="https://rsinternational.com/gallery.php">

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
  <meta property="og:title" content="Botanical Sourcing &amp; Product Gallery | R.S. International Khari Baoli">
  <meta property="og:description" content="Explore high-definition photos of authentic Indian medicinal herbs, spices, dry fruits, natural resins &amp; seeds sourced from Khari Baoli by R.S. International.">
  <meta property="og:url" content="https://rsinternational.com/gallery.php">
  <meta property="og:image" content="https://rsinternational.com/assets/images/ghero.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="R.S. International Botanical Sourcing and Produce Gallery">
  <meta name="theme-color" content="#1e3827">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Botanical Sourcing &amp; Product Gallery | R.S. International Khari Baoli">
  <meta name="twitter:description" content="Visual showcase of authentic herbs, spices, and natural sourcing by R.S. International.">
  <meta name="twitter:image" content="https://rsinternational.com/assets/images/ghero.png">
  <meta name="twitter:image:alt" content="R.S. International Botanical Sourcing and Produce Gallery">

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
      .gallery-filter-bar {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
      }

      .gallery-filter-bar .filter-btn {
        justify-content: center;
        padding: 9px 8px;
        gap: 5px;
        font-size: 11px;
      }

      .gallery-grid {
        grid-template-columns: 1fr;
        gap: 24px;
      }

      .gallery-grid:not(.has-filter-selection) .gallery-card {
        display: none;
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
     

      <div class="section-tagline">Pure Botanicals • Sourced from Nature</div>
      
      <h1 class="gallery-hero-title">
        A Visual Tour of Pure Quality &amp; Sourcing
      </h1>

      <p class="gallery-hero-desc">
        Explore our authentic collection of pure <b>Medicinal Roots, Whole Spices, Premium Dry Fruits, Natural Herbal Gums,</b> and high-vitality <b>Vegetable Seeds</b> delivered directly to our central Delhi trade facility.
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
      
      </button>
      <button class="filter-btn" data-filter="herbs">
        <span>Medicinal Herbs</span>
      
      </button>
      <button class="filter-btn" data-filter="spices">
        <span>Whole Spices</span>
    
      </button>
      <button class="filter-btn" data-filter="dryfruits">
        <span>Dry Fruits &amp; Nuts</span>
      
      </button>
      <button class="filter-btn" data-filter="gums">
        <span>Gums &amp; Resins</span>
        
      </button>
      <button class="filter-btn" data-filter="seeds">
        <span>Vegetable Seeds</span>
       
      </button>
    </div>

    <!-- Gallery Grid (60 Items: Original + Requested additions, zero duplicates) -->
    <div class="gallery-grid" id="galleryGrid">

      <!-- ========================================================= -->
      <!-- ORIGINAL BASE CARDS                                       -->
      <!-- ========================================================= -->

      <!-- ITEM 1: HERBS (Ashwagandha / Asgandh) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Natural Ashwagandha Roots (Asgandh)"
               data-origin="Rajasthan &amp; Central India"
               data-tag="Medicinal Herbs"
               data-desc="Hand-dug mature Nagori Ashwagandha roots thoroughly washed and shade-dried to retain high natural withanolides."
               data-fullimg="assets/images/m1.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m1.jpg" 
               alt="Natural Ashwagandha Roots" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Ashwagandha Roots (Asgandh)</h3>
          <p class="gallery-card-desc">Thick, Mature Winter Roots Dried under shaded Air Circulation without any Sulfur or Artificial Polish.</p>
          <div class="gallery-card-footer">
            <span>Natural Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 2: SPICES (Turmeric / Haldi) -->
      <article class="gallery-card" data-category="spices"
               data-title="Golden Curcumin Turmeric Fingers (Haldi)"
               data-origin="Erode &amp; Salem, South India"
               data-tag="Whole Spices"
               data-desc="Naturally cured whole finger turmeric boasting rich natural color and intense essential oil content."
               data-fullimg="assets/images/t1.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/t1.jpg" 
               alt="Golden Curcumin Turmeric Fingers" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title"> Turmeric (Haldi)</h3>
          <p class="gallery-card-desc">Hand-sorted Whole Salem Fingers with bold earthy fragrance and Authentic Natural Golden Richness.</p>
          <div class="gallery-card-footer">
            <span>Natural Finger</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 3: DRY FRUITS (Walnuts / Akhrot) -->
      <article class="gallery-card" data-category="dryfruits"
               data-title="Kashmiri Snow-White Walnuts (Akhrot)"
               data-origin="Anantnag, Kashmir Valley"
               data-tag="Dry Fruits &amp; Nuts"
               data-desc="Pure organic walnut kernels harvested from heritage trees in high Himalayan valleys."
               data-fullimg="assets/images/d1.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/d1.jpg" 
               alt="Kashmiri Snow-White Walnuts" loading="lazy">
          <span class="card-cat-badge">Dry Fruits</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
          <h3 class="gallery-card-title"> Walnut Kernels (Akhrot)</h3>
          <p class="gallery-card-desc">Crunchy snow-white walnut halves with high Natural Oil concentration and pleasant mild nutty sweetness.</p>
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
          <span class="card-cat-badge">Gums</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Gums &amp; Resins</span>
          <h3 class="gallery-card-title"> Guggal </h3>
          <p class="gallery-card-desc">Wild-tapped Oleo-Gum-Resin Naturally purified and graded for Ayurvedic Formulations, Herbal Extracts, and Premium Wellness Preparations.</p>
          <div class="gallery-card-footer">
            <span>Purified Oleo-Resin</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 5: SPICES (Green Cardamom) -->
      <article class="gallery-card" data-category="spices"
               data-title="Alleppey Green Cardamom (Hari Elaichi)"
               data-origin="Idukki Hills, Kerala"
               data-tag="Whole Spices"
               data-desc="Bold 8mm+ green cardamom pods shade-cured to lock in intense aroma and essential cineole oils."
               data-fullimg="assets/images/s2.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/s2.jpg" 
               alt="Alleppey Green Cardamom" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title">Green Cardamom</h3>
          <p class="gallery-card-desc">Plump, Deep Green Aromatic pods Harvested from mist-covered Western Ghats estates.</p>
          <div class="gallery-card-footer">
            <span>8mm+ Extra Bold</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 6: DRY FRUITS (Almonds) -->
      <article class="gallery-card" data-category="dryfruits"
               data-title="Sun-Ripened Premium Almonds (Badam)"
               data-origin="Kashmir &amp; Sourced Orchards"
               data-tag="Dry Fruits &amp; Nuts"
               data-desc="Plump whole sweet almonds rich in natural vitamin E, heart-healthy oils, and dietary minerals."
               data-fullimg="assets/images/d2.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/d2.jpg" 
               alt="Sun-Ripened Premium Almonds" loading="lazy">
          <span class="card-cat-badge">Dry Fruits</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
          <h3 class="gallery-card-title">Almonds (Badam)</h3>
          <p class="gallery-card-desc">Double-sorted Whole Nuts with thin Shells and Firm Kernels, Packed Fresh to retain wholesome crunch.</p>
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
               data-fullimg="assets/images/v1.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/v1.jpg" 
               alt="Cleaned Muskmelon and Cucumber Seeds" loading="lazy">
          <span class="card-cat-badge">Seeds</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Vegetable Seeds</span>
          <h3 class="gallery-card-title">Edible Melon &amp; Cucumber Seeds</h3>
          <p class="gallery-card-desc">Triple-sorted and cleaned Vegetable Seeds free from Broken Kernels or Chemical Bleaching, ideal for Traditional Sweets, Culinary, and Health Formulations.</p>
          <div class="gallery-card-footer">
            <span>Double-Cleaned Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 8: SPICES (Black Pepper) -->
      <article class="gallery-card" data-category="spices"
               data-title="Malabar Garbled Black Pepper (Kali Mirch)"
               data-origin="Wayanad, Kerala"
               data-tag="Whole Spices"
               data-desc="Hand-winnowed Tellicherry bold black peppercorns offering high piperine punch and intense woody fragrance."
               data-fullimg="assets/images/g8.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g8.jpg" 
               alt="Malabar Garbled Black Pepper" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title"> Black Pepper</h3>
          <p class="gallery-card-desc">Naturally Sun-Dried Berries with Wrinkled black pericarps and sharp pungency for commercial and culinary supply.</p>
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
          <span class="card-cat-badge">Gums</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Gums &amp; Resins</span>
          <h3 class="gallery-card-title">Gond Katira (Acacia Gum)</h3>
          <p class="gallery-card-desc">Pure Botanical Exudate Harvested sustainably from wild Acacia and Astragalus Trees. 100% Natural Water-Soluble crystals free from Chemical Bleaching.</p>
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
          <span class="card-cat-badge">Dry Fruits</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
          <h3 class="gallery-card-title">Sun-Dried Golden Anjeer</h3>
          <p class="gallery-card-desc">Rich in Dietary Fiber and Essential Minerals, untreated with Artificial Sugar Syrups or Sulphur.</p>
          <div class="gallery-card-footer">
            <span>Naturally Dried</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 11: HERBS (Shatavari / Satawar Roots) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Himalayan Shatavari Roots (Satawar)"
               data-origin="Himalayan Foothills &amp; Tarai Belt"
               data-tag="Medicinal Herbs"
               data-desc="Naturally shade-dried, peeled tuberous roots packed with natural saponins, revered for longevity and vital nourishment."
               data-fullimg="assets/images/g11.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g11.jpg" 
               alt="Pure Himalayan Shatavari Roots" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay">
            <div class="zoom-btn">🔍</div>
          </div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Shatavari</h3>
          <p class="gallery-card-desc">Hand-dug Natural Roots Naturally Dried without Sulphur Fumigation, Preserving Essential Saponin content and Therapeutic Sweetness.</p>
          <div class="gallery-card-footer">
            <span>Peeled Tuber Roots</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 12: VEGETABLE SEEDS (Desi Vegetable Seeds) -->
      


      <!-- ========================================================= -->
      <!-- 🌿 NEW MEDICINAL HERBS ADDITIONS (24 NEW CARDS)          -->
      <!-- ========================================================= -->

      <!-- ITEM 13: HERBS (Gurvach / Vacha) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Gurvach (Sweet Flag / Vacha Rhizomes)"
               data-origin="Himalayan Wetlands &amp; Assam"
               data-tag="Medicinal Herbs"
               data-desc="Aromatic dried rhizomes of Acorus calamus, thoroughly sun-dried and cleaned for speech, cognitive, and classical Ayurvedic remedies."
               data-fullimg="assets/images/m2.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m2.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Natural Gurvach Vacha Roots" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Natural Gurvach </h3>
          <p class="gallery-card-desc">Premium Grade Acorus Calamus Rhizomes with intense Natural Therapeutic Aroma, Dried without Artificial Polish or Bleaching.</p>
          <div class="gallery-card-footer">
            <span>Raw Root Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 14: HERBS (Banslochan / Bansolation Silicate) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Banslochan / Bansolation (Natural Bamboo Silicate)"
               data-origin="Forest Bamboo Belts, North-East India"
               data-tag="Medicinal Herbs"
               data-desc="Pure organic bamboo manna (Tabasheer) harvested from female bamboo nodes, rich in plant bio-silicate for bone density and respiratory vitality."
               data-fullimg="assets/images/m3.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m3.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Pure Banslochan Silicate" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Banslochan</h3>
          <p class="gallery-card-desc">Pristine White Mineral-rich Bamboo Silica Exudate, Traditionally Purified for Natural Calcium, bone Strength, and Pulmonary Formulations.</p>
          <div class="gallery-card-footer">
            <span>Pure Bio-Silicate</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 15: HERBS (Vasaka / Adhatoda) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Vasaka Leaves (Adhatoda Vasica)"
               data-origin="Sub-Himalayan &amp; Shivalik Hills"
               data-tag="Medicinal Herbs"
               data-desc="Natural shade-dried Malabar Nut leaves rich in vasicine alkaloid, globally recognized for bronchial expansion and respiratory care."
               data-fullimg="assets/images/m4.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m4.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Pure Vasaka Leaves" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Adusa</h3>
          <p class="gallery-card-desc">Crisp Shade-Cured Whole Leaves Preserving Active Vasicine Alkaloids, Widely Traded for Natural Cough and Lung Wellness Syrups.</p>
          <div class="gallery-card-footer">
            <span>Shade-Dried Whole</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 16: HERBS (Kalmegh / Andrographis) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Natural Kalmegh Whole Herb (Andrographis Paniculata)"
               data-origin="Madhya Pradesh &amp; Odisha Forests"
               data-tag="Medicinal Herbs"
               data-desc="Potent King of Bitters harvested in central wild forests, air-dried to lock in maximum andrographolide concentration for liver detox and immunity."
               data-fullimg="assets/images/m5.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m5.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Natural Kalmegh Whole Herb" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Kalmegh</h3>
          <p class="gallery-card-desc">Wild-Crafted Whole Dried Herb Sorted free from sand or field dust, intensely rich in Bioactive bitter principles for liver health.</p>
          <div class="gallery-card-footer">
            <span>High-Potency Herb</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 17: HERBS (Brahmi / Bacopa Monnieri) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Brahmi Herb (Bacopa Monnieri)"
               data-origin="Wetland Belts, North &amp; Eastern India"
               data-tag="Medicinal Herbs"
               data-desc="Naturally harvested and clean-dried Bacopa whole plant, packed with natural bacosides that support intellect and calm memory functions."
               data-fullimg="assets/images/m7.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m7.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Pure Brahmi Herb" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Brahmi</h3>
          <p class="gallery-card-desc">Naturally Processed Water Hyssop Rich in Active Bacoside Saponins, revered for memory enhancement and neuro-tonic formulations.</p>
          <div class="gallery-card-footer">
            <span>Natural Dried Herb</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 18: HERBS (Kusum Phool / Safflower Petals) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Wild Kusum Phool (Natural Safflower Petals)"
               data-origin="Maharashtra &amp; Deccan Plateau"
               data-tag="Medicinal Herbs"
               data-desc="Vibrant scarlet-orange Carthamus tinctorius petals hand-plucked and sun-dried for medicinal decoctions, herbal teas, and natural color extracts."
               data-fullimg="assets/images/m8.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m8.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Wild Kusum Phool Petals" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title"> Kusum, Kusumphal, Karrah</h3>
          <p class="gallery-card-desc">Pure Orange-Red Whole Dried Petals free from Synthetic Dyes, celebrated in Traditional Ayurvedic Wellness and Botanical Extractions.</p>
          <div class="gallery-card-footer">
            <span>Dried Petals Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 19: HERBS (Pawar Bheej / Cassia Tora Seeds) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Cleaned Pawar Bheej (Panwar / Cassia Tora Seeds)"
               data-origin="Central &amp; Western India"
               data-tag="Medicinal Herbs"
               data-desc="Double-cleaned rhombic seeds of Cassia tora (Chakwad / Charota), extensively utilized in skin care remedies and liver detox blends."
               data-fullimg="assets/images/m9.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m9.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Cleaned Pawar Bheej Seeds" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Charota, Chakvad, Pawad, Panwad</h3>
          <p class="gallery-card-desc">Hard, Glossy Seeds Machine-Sorted to eliminate Husks and Dust, Highly valued in Traditional Dermatological Formulations.</p>
          <div class="gallery-card-footer">
            <span>Machine-Cleaned Seeds</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 20: HERBS (Malkangni / Jyotishmati Seeds) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Wild Malkangni Seeds (Jyotishmati / Celastrus)"
               data-origin="Western Ghats &amp; Central India"
               data-tag="Medicinal Herbs"
               data-desc="Orange-red Celastrus paniculatus seeds (Intellect Tree Seeds), naturally dried for cognitive sharpness and joint oil extractions."
               data-fullimg="assets/images/m10.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m10.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Wild Malkangni Jyotishmati Seeds" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Malkangni Seeds</h3>
          <p class="gallery-card-desc">High Oil Potency Seeds prized in Ancient Ayurveda for Mental Acuity, Neural Strength, and Therapeutic Muscle Relaxation Oils.</p>
          <div class="gallery-card-footer">
            <span>High Oil Potency</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 21: HERBS (Harjor / Hadjod) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Natural Harjor (Cissus Quadrangularis / Hadjod)"
               data-origin="Deccan &amp; Southern Dry Deciduous Forests"
               data-tag="Medicinal Herbs"
               data-desc="Segmented quadrangular stems of Hadjod, sun-cured to lock in natural phytosterols and minerals essential for bone knitting and tendon repair."
               data-fullimg="assets/images/m11.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m11.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Natural Harjor Hadjod" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Harjor,Hadjod</h3>
          <p class="gallery-card-desc">Authentic Dried Quadrangular stems Traditionally utilized for fracture Rehabilitation, Natural Calcium, and Bone Density Support.</p>
          <div class="gallery-card-footer">
            <span>Dried Segmented Stem</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 22: HERBS (Lasora / Cordia Myxa) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Dried Lasora Berries (Cordia Myxa / Indian Cherry)"
               data-origin="Rajasthan &amp; Gujarat Semi-Arid Belts"
               data-tag="Medicinal Herbs"
               data-desc="Mucilaginous dried Indian cherry berries harvested mature, sun-dried without chemicals, known for soothing throat and bronchial pathways."
               data-fullimg="assets/images/m12.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m12.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Dried Lasora Berries" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title"> Lasoda, Lasora, Gunda, Lehsua</h3>
          <p class="gallery-card-desc">Wholesome Sun-Dried Lasode Berries Packed with Natural Demulcent Mucilage, valued in Pulmonary and Throat Soothing Mixtures.</p>
          <div class="gallery-card-footer">
            <span>Natural Sun-Dried</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 23: HERBS (Rudravanti / Cressa Cretica) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Wild Rudravanti (Cressa Cretica Whole Herb)"
               data-origin="Saline &amp; Coastal Belts, Gujarat"
               data-tag="Medicinal Herbs"
               data-desc="Indigenous halophyte plant harvested from coastal saline tracts, dried naturally for traditional respiratory, anti-tubercular, and vitality remedies."
               data-fullimg="assets/images/m13.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m13.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Wild Rudravanti Herb" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Rudravanti, Rudanti, Rudanti Phal</h3>
          <p class="gallery-card-desc">Rare wild Halophyte Whole Herb collected sustainably, Revered in classical Rasayana formulations for chronic cough and vital restoration.</p>
          <div class="gallery-card-footer">
            <span>Wild-Harvested Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 24: HERBS (Amba Haldi / Mango Ginger) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Wild Amba Haldi (Mango Ginger / Curcuma Amada)"
               data-origin="South India &amp; Odisha Foothills"
               data-tag="Medicinal Herbs"
               data-desc="Fragrant rhizomes having distinct raw mango aroma, thoroughly shade-dried for anti-inflammatory, joint relief, and skin ubtan applications."
               data-fullimg="assets/images/m14.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m14.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Amba Haldi Rhizomes" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Amba Haldi</h3>
          <p class="gallery-card-desc">Unpolished Whole Rhizomes Retaining Authentic Volatile Oils, Widely Demanded for Herbal Cosmetics, Skin Radiance, and Joint Care.</p>
          <div class="gallery-card-footer">
            <span>Aromatic Whole Rhizome</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 25: HERBS (Mulathi / Mulethi / Licorice) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Mulathi Roots (Licorice / Glycyrrhiza Glabra)"
               data-origin="Sourced Agro-Belts &amp; Riverbed Zones"
               data-tag="Medicinal Herbs"
               data-desc="Sweet, fibrous licorice root sticks naturally cured and graded for glycyrrhizin concentration, ideal for throat soothing and digestive health."
               data-fullimg="assets/images/m15.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m15.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Pure Mulathi Mulethi Roots" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title"> Mulathi </h3>
          <p class="gallery-card-desc">Thick Unbleached Root Sticks with Characteristic Natural Sweetness, High Glycyrrhizin Yield, and Pure Comforting Aroma.</p>
          <div class="gallery-card-footer">
            <span>Unbleached Root Sticks</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 26: HERBS (Gurmar / Gymnema Sylvestre) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Authentic Gurmar Leaves (Gymnema Sylvestre)"
               data-origin="Tropical Forests of Central &amp; South India"
               data-tag="Medicinal Herbs"
               data-desc="Wild forest-harvested 'Sugar Destroyer' leaves shade-dried to retain gymnemic acids, universally trusted for metabolic balance."
               data-fullimg="assets/images/m16.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m16.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Authentic Gurmar Leaves" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Gurmar, Gudmar, Merashingi</h3>
          <p class="gallery-card-desc">Deep Green Whole Dried Leaves Rich in Bioactive Gymnemic Acids, Scientifically Sorted for Blood Glucose and Metabolic Wellness.</p>
          <div class="gallery-card-footer">
            <span>Shade-Cured Leaves</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 27: HERBS (Moringa / Drumstick Leaves) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Moringa Leaves &amp; Pods (Moringa Oleifera)"
               data-origin="Tamil Nadu &amp; Andhra Pradesh Belts"
               data-tag="Medicinal Herbs"
               data-desc="Green sun-screened Moringa leaves packed with vitamins, amino acids, and minerals, sorted hygienically for nutraceutical use."
               data-fullimg="assets/images/m17.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m17.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Pure Moringa Leaves" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Sahjan, Sujna, Senjan, Munga</h3>
          <p class="gallery-card-desc">Vibrant Shade-Dried Green Leaves and Nutrient-Dense pods processed with Minimal Heat to Preserve Natural Chlorophyll and Antioxidants.</p>
          <div class="gallery-card-footer">
            <span>Nutraceutical Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 28: HERBS (Kaunch / Mucuna Pruriens Seeds) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Cleaned Kaunch Beej (Mucuna Pruriens / Velvet Bean)"
               data-origin="Madhya Pradesh &amp; Uttar Pradesh"
               data-tag="Medicinal Herbs"
               data-desc="Pure black and white velvet bean seeds naturally separated from stinging pods, rich in organic L-DOPA for stamina and neurological vitality."
               data-fullimg="assets/images/m18.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m18.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Cleaned Kaunch Beej Seeds" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title"> Kaunch, Kevanch, Goncha</h3>
          <p class="gallery-card-desc">Dense, Glossy Seeds Carefully Sorted to ensure High Seed-Kernel Purity, prized for Neuromuscular Vigor and Reproductive Tonicity.</p>
          <div class="gallery-card-footer">
            <span>Grade-A Seed Kernels</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 29: HERBS (Tulsi / Holy Basil Leaves) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Krishna &amp; Rama Tulsi Leaves (Holy Basil)"
               data-origin="Certified Belts, Northern India"
               data-tag="Medicinal Herbs"
               data-desc="Fragrant whole dried Ocimum sanctum leaves possessing high eugenol content, harvested at peak aroma for teas, immunity, and formulations."
               data-fullimg="assets/images/m19.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m19.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Pure Tulsi Leaves" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Tulsi, Kalatulsi</h3>
          <p class="gallery-card-desc">Naturally Air-Dried Whole Leaves Preserving Precious Essential Oils, Celebrated for Deep Cellular Immunity and Adaptogenic Wellness.</p>
          <div class="gallery-card-footer">
            <span>Pure Aromatic Leaves</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 30: HERBS (Nishot / Trivrit Roots) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Natural Nishot Roots (Operculina Turpethum / Trivrit)"
               data-origin="Central &amp; Western India Forests"
               data-tag="Medicinal Herbs"
               data-desc="Authentic white Trivrit root and bark, sorted and sun-dried without chemicals, recognized as an effective classical Ayurvedic detoxifier."
               data-fullimg="assets/images/m20.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m20.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Natural Nishot Roots" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Nishoth, Nisoth, Nisot</h3>
          <p class="gallery-card-desc">Cleaned Woody Root Sections containing Natural Turpethin Resins, Traditionally valued for Liver Cleansing and Natural body Detoxification.</p>
          <div class="gallery-card-footer">
            <span>Cleaned Root Bark</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 31: HERBS (Majith / Manjistha Roots) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Majith Roots (Manjistha / Rubia Cordifolia)"
               data-origin="Himalayan Ranges &amp; Uttarakhand"
               data-tag="Medicinal Herbs"
               data-desc="Deep crimson woody roots of Indian Madder, packed with purpurin and munjistin, hailed as the supreme blood purifying botanical."
               data-fullimg="assets/images/m21.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m21.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Pure Majith Manjistha Roots" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Manjith,Manjishtha</h3>
          <p class="gallery-card-desc">Vibrant Scarlet-Red Dried Root Sticks free from Moisture and mould, Widely Processed for Radiant Skin Formulations and Blood Purification.</p>
          <div class="gallery-card-footer">
            <span>Crimson Blood Purifier</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 32: HERBS (Shilajeet / Purified Shilajit) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Himalayan Shilajeet (Purified Asphaltum)"
               data-origin="High Altitude Himalayan Rocks (16,000+ ft)"
               data-tag="Medicinal Herbs"
               data-desc="Authentic mineral pitch exudate purified using traditional Triphala Shodhana, exceptionally rich in fulvic acid and trace bio-minerals."
               data-fullimg="assets/images/m22.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m22.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Pure Himalayan Shilajit" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Shilajeet Stone</h3>
          <p class="gallery-card-desc">Gold-Grade thick Purified Mineral Resin Lab-Verified for Purity and Fulvic Potency, the ultimate Rejuvenator for Physical Endurance and Vigor.</p>
          <div class="gallery-card-footer">
            <span>Shodhita Mineral Resin</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 33: HERBS (Lodh / Lodhra Bark) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Natural Lodh Bark (Symplocos Racemosa / Lodhra)"
               data-origin="Himalayan Foothills &amp; Assam Forests"
               data-tag="Medicinal Herbs"
               data-desc="Thick, fibrous stem bark of Lodhra tree, naturally shade-dried and cleaned for women's reproductive health, wound recovery, and skincare."
               data-fullimg="assets/images/m23.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m23.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Natural Lodh Bark" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Lodhra, Lodh, Lodha, Bodhra</h3>
          <p class="gallery-card-desc">Astringent Unadulterated tree bark pieces rich in Loturine and Symplocoside, Essential for Gynecological and Skin Complexion Preparations.</p>
          <div class="gallery-card-footer">
            <span>Selected Tree Bark</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 34: HERBS (Harrar / Haritaki) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Whole Harrar Fruit (Haritaki / Terminalia Chebula)"
               data-origin="Sub-Himalayan &amp; Forest Belts of India"
               data-tag="Medicinal Herbs"
               data-desc="Golden-brown mature whole Haritaki myrobalans, sun-dried without chemicals, celebrated as the king of medicines in classical Ayurveda."
               data-fullimg="assets/images/m24.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m24.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Whole Harrar Haritaki" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title"> Harrar (Chebula)</h3>
          <p class="gallery-card-desc">Plump, Ridged Yellow-Brown Myrobalan Fruits packed with Natural Tannins, Cornerstone of Triphala and Digestive Longevity.</p>
          <div class="gallery-card-footer">
            <span>Mature Whole Fruit</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 35: HERBS (Gokhroo / Gokshura) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Cleaned Gokhroo Fruit (Tribulus Terrestris / Gokshura)"
               data-origin="Rajasthan &amp; Gujarat Semi-Arid Belts"
               data-tag="Medicinal Herbs"
               data-desc="Natural spiny fruits of Gokshura, winnowed and cleaned of sand, celebrated for kidney, urinary tract, and muscular stamina support."
               data-fullimg="assets/images/m25.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m25.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Cleaned Gokhroo Fruit" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Gokhroo (Tribulus Terrestris)</h3>
          <p class="gallery-card-desc">Firm Spiny Fruitlets loaded with Natural Saponins, Graded for Purity to Supply Urological Remedies and Natural Athletic Tonics.</p>
          <div class="gallery-card-footer">
            <span>Winnowed Whole Fruit</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 36: HERBS (Bhringraj / False Daisy) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Bhringraj Whole Herb (Eclipta Alba / Keshraj)"
               data-origin="Moist Agro-Belts of Central India"
               data-tag="Medicinal Herbs"
               data-desc="Naturally harvested False Daisy whole herb, dried in shaded airflow to retain precious wedelolactone for hair root and liver vitality."
               data-fullimg="assets/images/m26.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/m26.jpg" onerror="this.onerror=null;this.src='assets/images/g1.jpg';"
               alt="Pure Bhringraj Herb" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Bhringraj Herb (Eclipta Alba)</h3>
          <p class="gallery-card-desc">Pure Dark Green Whole Dried Plants with Leaves and Flowers, Revered as Keshraj for Luxurious Hair Oil Infusions and Liver Tonics.</p>
          <div class="gallery-card-footer">
            <span>Dark Shade-Dried Herb</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>
            <!-- ITEM: HERBS (Karlla / Karela / Bitter Gourd) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Pure Dried Karela / Karlla (Momordica Charantia Slices)"
               data-origin="Agro Belts, Northern &amp; Central India"
               data-tag="Medicinal Herbs"
               data-desc="Natural sun-dried unpolished bitter gourd rings retaining active charantin, momordicin, and polypeptide-p for blood sugar and metabolic wellness."
               data-fullimg="assets/images/k1.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/k1.jpg" onerror="this.onerror=null;this.src='assets/images/cat-herbs.jpg';"
               alt="Dried Karela Karlla Slices" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Karela / Karlla</h3>
          <p class="gallery-card-desc">Carefully Sorted Whole Green Bitter Gourd Slices Naturally Sun-Cured to lock in pure Bitter Principles, Widely Supplied for Herbal Tea Blends and Glucose Support.</p>
          <div class="gallery-card-footer">
            <span>Sun-Dried Flakes</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM: HERBS (Senna Leaves / Sanay) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Prime Senna Leaves (Cassia Angustifolia / Sanay Patti)"
               data-origin="Thar Desert &amp; Tuticorin, South India"
               data-tag="Medicinal Herbs"
               data-desc="High-sennoside golden-green whole dry Senna leaves, winnowed and cleaned of sand and stems, globally valued for colon detox and digestive regularity."
               data-fullimg="assets/images/sh.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/sh.jpg" onerror="this.onerror=null;this.src='assets/images/cat-herbs.jpg';"
               alt="Prime Senna Leaves Sanay" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Senna Leaves (Sanay)</h3>
          <p class="gallery-card-desc">Prime-Grade Unadulterated Dried Whole Foliage with Rich sennoside A &amp; B Concentration, Trusted Internationally for Natural Detox and Digestive Teas.</p>
          <div class="gallery-card-footer">
            <span>Prime Grade-A Leaves</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM: HERBS (Belgiri / Dried Bael Fruit) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Authentic Belgiri (Aegle Marmelos / Dried Bael Fruit Slices)"
               data-origin="Central Deciduous Forests &amp; UP"
               data-tag="Medicinal Herbs"
               data-desc="Hand-cut, sun-cured disc slices of ripe and semi-ripe Bilva / Bael fruit pulp, celebrated in classical Ayurveda for soothing gut health, IBS, and cooling digestion."
               data-fullimg="assets/images/b1.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/b1.jpg" onerror="this.onerror=null;this.src='assets/images/cat-herbs.jpg';"
               alt="Dried Belgiri Bael Slices" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Belgiri (Bael Slices)</h3>
          <p class="gallery-card-desc">Thick, Aromatic Golden-Brown Fruit Roundels packed with Mucilage and Natural Tannins, Essential for Traditional Gastrointestinal Wellness Formulations.</p>
          <div class="gallery-card-footer">
            <span>Sun-Dried Fruit Discs</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM: HERBS (Amla / Dried Indian Gooseberry) -->
      <article class="gallery-card" data-category="herbs"
               data-title="Wild Dried Amla (Emblica Officinalis / Indian Gooseberry)"
               data-origin="Pratapgarh &amp; Vindhya Forest Belts"
               data-tag="Medicinal Herbs"
               data-desc="Pure sun-dried seedless Amla segments rich in natural heat-stable Vitamin C, bioflavonoids, and antioxidants, the primary foundation of Triphala."
               data-fullimg="assets/images/a1.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/a1.jpg" onerror="this.onerror=null;this.src='assets/images/cat-herbs.jpg';"
               alt="Natural Dried Amla" loading="lazy">
          <span class="card-cat-badge">Herbs</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Medicinal Herbs</span>
          <h3 class="gallery-card-title">Amla </h3>
          <p class="gallery-card-desc">Deep Blackish-Brown Seedless Dry Segments free from Synthetic Sulfur or Chemical Dyes, revered as the ultimate Rasayana for cellular Rejuvenation, Hair, and Immunity.</p>
          <div class="gallery-card-footer">
            <span>Seedless Dry Segments</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>


      <!-- ========================================================= -->
      <!-- 🌲 NEW GUMS & RESINS ADDITIONS (5 NEW CARDS)              -->
      <!-- ========================================================= -->

      <!-- ITEM 37: GUMS (Kandroo / Kundru Gum) -->
      <article class="gallery-card" data-category="gums"
               data-title="Pure Kandroo / Kundru Gum (Boswellia Serrata Resin)"
               data-origin="Madhya Pradesh &amp; Rajasthan Hills"
               data-tag="Gums &amp; Resins"
               data-desc="Fragrant tear crystals of Indian frankincense (Salai Guggul) tapped from Boswellia trees, rich in boswellic acids for joint flexibility."
               data-fullimg="assets/images/g3.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g3.jpg" onerror="this.onerror=null;this.src='assets/images/g5.jpg';"
               alt="Pure Kandroo Kundru Gum" loading="lazy">
          <span class="card-cat-badge">Gums</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Gums &amp; Resins</span>
          <h3 class="gallery-card-title">Kandroo / Kundru (Boswellia Gum)</h3>
          <p class="gallery-card-desc">Golden-white translucent aromatic resin tears with natural balsamic fragrance, extensively used in joint formulations and sacred incense.</p>
          <div class="gallery-card-footer">
            <span>Natural Resin Tears</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 38: GUMS (Damar Batu) -->
      <article class="gallery-card" data-category="gums"
               data-title="Pure Damar Batu Resin (Natural Shorea Gum)"
               data-origin="Forest Resin Belts &amp; Port Trade"
               data-tag="Gums &amp; Resins"
               data-desc="Hard natural fossilized and tree-tapped Shorea resin, sorted into clean brown-amber lumps for varnish, aromatic incense, and natural adhesives."
               data-fullimg="assets/images/g4.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g4.jpg" onerror="this.onerror=null;this.src='assets/images/g5.jpg';"
               alt="Pure Damar Batu Resin" loading="lazy">
          <span class="card-cat-badge">Gums</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Gums &amp; Resins</span>
          <h3 class="gallery-card-title">Damar Batu (Natural Tree Resin)</h3>
          <p class="gallery-card-desc">High-Grade Crystalline Lumps Characterized by low ash content and High Resinous Gloss, Trusted for Varnish and Incense Compounding.</p>
          <div class="gallery-card-footer">
            <span>Sorted Hard Lumps</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 39: GUMS (Myrrh / Gum Myrrh) -->
      <article class="gallery-card" data-category="gums"
               data-title="Authentic Aromatic Myrrh Gum Resin"
               data-origin="Direct Trade Inflow &amp; Desert Belts"
               data-tag="Gums &amp; Resins"
               data-desc="Reddish-brown oleo-gum-resin tears with rich warm earthy aroma, prized since antiquity for oral care, incense, and antiseptic balms."
               data-fullimg="assets/images/g21.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g21.jpg" onerror="this.onerror=null;this.src='assets/images/g5.jpg';"
               alt="Authentic Myrrh Gum Resin" loading="lazy">
          <span class="card-cat-badge">Gums</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Gums &amp; Resins</span>
          <h3 class="gallery-card-title">Natural Myrrh Resin (Gum Myrrh)</h3>
          <p class="gallery-card-desc">Clean whole Aromatic Resin Lumps Releasing Pungent Therapeutic Vapors, Graded for Pharmaceutical Tinctures and Luxury Perfumery.</p>
          <div class="gallery-card-footer">
            <span>Aromatic Gum Resin</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 40: GUMS (Gondh Karaya) -->
      <article class="gallery-card" data-category="gums"
               data-title="Pure Gondh Karaya (Sterculia Urens Gum)"
               data-origin="Deccan &amp; Satpura Forest Ranges"
               data-tag="Gums &amp; Resins"
               data-desc="Natural tree exudate with high moisture swelling capacity and viscous emulsifying properties, sorted into clean pale granules."
               data-fullimg="assets/images/g6.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g6.jpg" onerror="this.onerror=null;this.src='assets/images/g5.jpg';"
               alt="Pure Gondh Karaya" loading="lazy">
          <span class="card-cat-badge">Gums</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Gums &amp; Resins</span>
          <h3 class="gallery-card-title">Gondh Karaya (Indian Tragacanth)</h3>
          <p class="gallery-card-desc">Food-Grade Crystalline White-Amber Tears that Swell Rapidly in Water, Widely Supplied for Confectionery, Pharmaceutical, and Health Use.</p>
          <div class="gallery-card-footer">
            <span>Pure Swelling Exudate</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 41: GUMS (Hirabol / Bol Resin) -->
      <article class="gallery-card" data-category="gums"
               data-title="Traditional Hirabol Resin (Purified Bitter Gum)"
               data-origin="Desert Forest Sourcing"
               data-tag="Gums &amp; Resins"
               data-desc="Dark balsamic resin clumps tapped from wild Commiphora varieties, known for intense bitter tonifying properties and healing salves."
               data-fullimg="assets/images/g7.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/g7.jpg" onerror="this.onerror=null;this.src='assets/images/g5.jpg';"
               alt="Traditional Hirabol Resin" loading="lazy">
          <span class="card-cat-badge">Gums</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Gums &amp; Resins</span>
          <h3 class="gallery-card-title">Authentic Hirabol (Commiphora)</h3>
          <p class="gallery-card-desc">Carefully Sorted Natural Dark Brown Resin Chunks free From bark Impurities, used in Postpartum Remedies, joint Salves, and Classical Ayurveda.</p>
          <div class="gallery-card-footer">
            <span>Therapeutic Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>


      <!-- ========================================================= -->
      <!-- 🌶️ NEW WHOLE SPICES ADDITIONS (9 NEW CARDS)              -->
      <!-- ========================================================= -->

      <!-- ITEM 42: SPICES (Kesar / Kashmiri Saffron) -->
      <article class="gallery-card" data-category="spices"
               data-title="Pure Kashmiri Kesar (Mongra Saffron Strands)"
               data-origin="Pampore Valley, Kashmir"
               data-tag="Whole Spices"
               data-desc="Authentic Grade-A deep crimson Crocus sativus stigmas delivering rich aroma, unmatched golden color release, and therapeutic safranal."
               data-fullimg="assets/images/s4.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/s4.jpg" onerror="this.onerror=null;this.src='assets/images/g2.jpg';"
               alt="Pure Kashmiri Kesar" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title">Kesar (Saffron)</h3>
          <p class="gallery-card-desc">Whole Deep-Red Stigmas free from Floral waste or Artificial Dyes, Delivering Intense Natural Fragrance and Rich Golden-Yellow Radiance.</p>
          <div class="gallery-card-footer">
            <span>Grade-1 Mongra Strands</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 43: SPICES (Hing / Asafoetida) -->
      <article class="gallery-card" data-category="spices"
               data-title="Pure Compounded Asafoetida (Hing Crystals)"
               data-origin="Traditional Trade Inflow &amp; Processing"
               data-tag="Whole Spices"
               data-desc="Strong, authentic Ferula foetida gum resin compounded for extraordinary pungency, aiding digestive health and gourmet Indian seasoning."
               data-fullimg="assets/images/s5.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/s5.jpg" onerror="this.onerror=null;this.src='assets/images/g2.jpg';"
               alt="Pure Compounded Hing" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title">Hing (Asafoetida)</h3>
          <p class="gallery-card-desc">Intensely Pungent Digestive Spice With Bold Umami Aroma, Meticulously Refined for Authentic Commercial Culinary and Wellness Preparations.</p>
          <div class="gallery-card-footer">
            <span>High-Aroma Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 44: SPICES (Dhania / Coriander Seeds) -->
      <article class="gallery-card" data-category="spices"
               data-title="Whole Green Coriander Seeds (Sabut Dhania)"
               data-origin="Kota &amp; Ramganj Mandi, Rajasthan"
               data-tag="Whole Spices"
               data-desc="Sun-dried round coriander fruits with sweet lemony aroma and rich linalool volatile oil, machine-cleaned for retail and grinding."
               data-fullimg="assets/images/s6.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/s6.jpg" onerror="this.onerror=null;this.src='assets/images/g2.jpg';"
               alt="Sabut Dhania Coriander" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title"> Dhania (Coriander)</h3>
          <p class="gallery-card-desc">Uniformly Bold, Golden-Green Seed Globes Rich in Volatile Oils, Delivering a Crisp Citrus-Spice punch without dust or Hollow Hulls.</p>
          <div class="gallery-card-footer">
            <span>Machine-Cleaned Whole</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 45: SPICES (Zeera / Cumin Seeds) -->
      <article class="gallery-card" data-category="spices"
               data-title="Unpolished Royal Cumin Seeds (Sabut Zeera)"
               data-origin="Unjha &amp; Saurashtra, Gujarat"
               data-tag="Whole Spices"
               data-desc="Extra-bold grayish-brown Cuminum cyminum seeds boasting intense cuminaldehyde fragrance and robust warm taste."
               data-fullimg="assets/images/s7.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/s7.jpg" onerror="this.onerror=null;this.src='assets/images/g2.jpg';"
               alt="Sabut Zeera Cumin" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title"> Zeera (Cumin)</h3>
          <p class="gallery-card-desc">Premium Unpolished Seeds Sorted to 99.5% Purity, free from foreign seeds, delivering maximum crackle and Aroma Upon Tempering.</p>
          <div class="gallery-card-footer">
            <span>99.5% Machine Clean</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 46: SPICES (Methi / Fenugreek Seeds) -->
      <article class="gallery-card" data-category="spices"
               data-title="Natural Golden Fenugreek Seeds (Methi Dana)"
               data-origin="Nagaur &amp; Kota, Rajasthan"
               data-tag="Whole Spices"
               data-desc="Hard rhombic golden-yellow seeds packed with soluble fiber and natural diosgenin, cleaned thoroughly for culinary and herbal extracts."
               data-fullimg="assets/images/s8.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/s8.jpg" onerror="this.onerror=null;this.src='assets/images/g2.jpg';"
               alt="Golden Methi Dana" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title">Methi Dana (Fenugreek)</h3>
          <p class="gallery-card-desc">Uniformly Sized Golden Seeds with a Characteristic Bitter-Warm Taste, Essential for Indian Pickles, Curry Blends, and Glucose Balance.</p>
          <div class="gallery-card-footer">
            <span>Bold Golden Seeds</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 47: SPICES (Tejpatta / Bay Leaves) -->
      <article class="gallery-card" data-category="spices"
               data-title="Authentic Indian Bay Leaves (Tejpatta)"
               data-origin="Meghalaya &amp; Sub-Himalayan Forests"
               data-tag="Whole Spices"
               data-desc="Wild triple-veined Cinnamomum tamala leaves shade-dried with rich cinnamon-clove aromatic notes, sorted by whole leaf intactness."
               data-fullimg="assets/images/s9.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/s9.jpg" onerror="this.onerror=null;this.src='assets/images/g2.jpg';"
               alt="Indian Tejpatta Bay Leaves" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title"> Tejpatta (Bay Leaf)</h3>
          <p class="gallery-card-desc">Intact Olive-Green Leaves Possessing Authentic 3-rib Longitudinal Venation, Imparting Sweet Woodsy Aroma to Gravies and Spice Blends.</p>
          <div class="gallery-card-footer">
            <span>Whole Intact Leaves</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 48: SPICES (Saunf / Fennel Seeds) -->
      <article class="gallery-card" data-category="spices"
               data-title="Lucknowi &amp; Gujarat Green Fennel Seeds (Saunf)"
               data-origin="Lucknow &amp; Gujarat Green Belts"
               data-tag="Whole Spices"
               data-desc="Sweet, slim, bright-green fennel seeds with refreshing anethole flavor, celebrated as the royal post-meal digestive and spice blend."
               data-fullimg="assets/images/s10.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/s10.jpg" onerror="this.onerror=null;this.src='assets/images/g2.jpg';"
               alt="Green Saunf Fennel" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title">Saunf (Fennel Seeds)</h3>
          <p class="gallery-card-desc">Vibrant Natural Green Seeds without Artificial Food Dye, Celebrated for Delicate Sweetness, High Oil Content, and Digestive Coolness.</p>
          <div class="gallery-card-footer">
            <span>Extra Sweet Bold</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 49: SPICES (Long / Cloves) -->
      <article class="gallery-card" data-category="spices"
               data-title="Handpicked Whole Aromatic Cloves (Laung)"
               data-origin="Kanyakumari &amp; Kerala Plantations"
               data-tag="Whole Spices"
               data-desc="Plump, oil-rich whole unopened flower buds with intact crown heads, offering rich eugenol pungency and natural antiseptic power."
               data-fullimg="assets/images/s11.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/s11.jpg" onerror="this.onerror=null;this.src='assets/images/g2.jpg';"
               alt="Aromatic Cloves Laung" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title"> Cloves (Laung)</h3>
          <p class="gallery-card-desc">Full-Bodied Whole Cloves with fully intact heads and wrinkled Reddish-Brown Stems, Ensuring Peak Essential Oil Concentration.</p>
          <div class="gallery-card-footer">
            <span>Intact Crown Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 50: SPICES (Ginger / Sonth) -->
      <article class="gallery-card" data-category="spices"
               data-title="Natural Sun-Dried Whole Ginger (Sonth)"
               data-origin="Wayanad &amp; Cochin, Kerala"
               data-tag="Whole Spices"
               data-desc="Firm, fibrous sun-dried whole ginger rhizomes (Sonth) naturally peeled and cured without chalk or sulphur bleaching."
               data-fullimg="assets/images/s12.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/s12.jpg" onerror="this.onerror=null;this.src='assets/images/g2.jpg';"
               alt="Sun-Dried Ginger Sonth" loading="lazy">
          <span class="card-cat-badge">Spices</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Whole Spices</span>
          <h3 class="gallery-card-title">Dried Ginger (Sonth)</h3>
          <p class="gallery-card-desc">Unbleached Natural Whole Dry Ginger Fingers Delivering High Gingerol Warmth and Woody Fragrance, Essential for Winter Tonics and Masalas.</p>
          <div class="gallery-card-footer">
            <span>Unbleached Sun-Dried</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>


      <!-- ========================================================= -->
      <!-- 🥜 NEW DRY FRUITS ADDITIONS (4 NEW CARDS)                 -->
      <!-- ========================================================= -->

      <!-- ITEM 51: DRY FRUITS (Pista / Pistachios) -->
      <article class="gallery-card" data-category="dryfruits"
               data-title="Royal Green Pistachio Kernels (Pista)"
               data-origin="Selected Mountain Orchards &amp; Trade Hubs"
               data-tag="Dry Fruits &amp; Nuts"
               data-desc="Emerald-green natural pistachio kernels packed with antioxidant lutein, plant protein, and creamy nutty sweetness."
               data-fullimg="assets/images/d4.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/d4.jpg" onerror="this.onerror=null;this.src='assets/images/g3.jpg';"
               alt="Green Pista Pistachio Kernels" loading="lazy">
          <span class="card-cat-badge">Dry Fruits</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
          <h3 class="gallery-card-title">Green Pista (Kernels)</h3>
          <p class="gallery-card-desc">Clean Whole Unroasted Pistachio Nuts with Rich Natural Jade Coloration and Delicate Crunch, Ideal for Luxury Confectionery and Health.</p>
          <div class="gallery-card-footer">
            <span>Extra Green Kernels</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 52: DRY FRUITS (Karan / Chironji / Charoli) -->
      <article class="gallery-card" data-category="dryfruits"
               data-title="Pure Chironji Nuts / Karan (Charoli Seeds)"
               data-origin="Madhya Pradesh &amp; Chhattisgarh Forests"
               data-tag="Dry Fruits &amp; Nuts"
               data-desc="Tiny almond-flavored tree seed kernels harvested from wild Buchanania trees, traditionally known as Karan / Chironji."
               data-fullimg="assets/images/d5.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/d5.jpg" onerror="this.onerror=null;this.src='assets/images/g3.jpg';"
               alt="Pure Chironji Karan Nuts" loading="lazy">
          <span class="card-cat-badge">Dry Fruits</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
          <h3 class="gallery-card-title">Chironji (Cuddapah Almond) </h3>
          <p class="gallery-card-desc">Delicate, Nutty Whole Kernel Seeds boasting Healthy Lipids and Vitamin E, Cherished in Royal Indian Sweets and Ayurvedic Tonics.</p>
          <div class="gallery-card-footer">
            <span>Wild-Gathered Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>
      <article class="gallery-card" data-category="dryfruits"
         data-title="Premium Fox Nuts (Makhana)"
         data-origin="Bihar, India"
         data-tag="Dry Fruits &amp; Nuts"
         data-desc="Light, crunchy fox nuts harvested from the seeds of the Euryale ferox aquatic plant, widely enjoyed as a nutritious snack."
         data-fullimg="assets/images/d16.jpg">
  <div class="gallery-media-wrapper">
    <img class="gallery-card-img"
         src="assets/images/d16.jpg" onerror="this.onerror=null;this.src='assets/images/g3.jpg';"
         alt="Premium Fox Nuts Makhana" loading="lazy">
    <span class="card-cat-badge">Dry Fruits</span>
    <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
  </div>
  <div class="gallery-card-body">
    <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
    <h3 class="gallery-card-title">Fox Nuts (Makhana)</h3>
    <p class="gallery-card-desc">Light, Crunchy, and Naturally Delicious Fox Nuts, Valued for Their Versatility in Snacks, Traditional Dishes, and Healthy Eating.</p>
    <div class="gallery-card-footer">
      <span>Premium Quality</span>
      <span class="card-action-link">View Fullscreen &rarr;</span>
    </div>
  </div>
</article>
<article class="gallery-card" data-category="dryfruits"
         data-title="Premium Cashew Nuts (Kaju)"
         data-origin="India"
         data-tag="Dry Fruits &amp; Nuts"
         data-desc="Creamy, rich-flavored cashew kernels, carefully processed and selected for quality, taste, and freshness."
         data-fullimg="assets/images/d24.jpg">
  <div class="gallery-media-wrapper">
    <img class="gallery-card-img"
         src="assets/images/d24.jpg" onerror="this.onerror=null;this.src='assets/images/g3.jpg';"
         alt="Premium Cashew Nuts Kaju" loading="lazy">
    <span class="card-cat-badge">Dry Fruits</span>
    <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
  </div>
  <div class="gallery-card-body">
    <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
    <h3 class="gallery-card-title">Cashew Nuts (Kaju)</h3>
    <p class="gallery-card-desc">Premium Cashew Kernels with a Smooth Texture and Naturally Rich Flavor, Ideal for Snacking, Confectionery, and Culinary Applications.</p>
    <div class="gallery-card-footer">
      <span>Premium Quality</span>
      <span class="card-action-link">View Fullscreen &rarr;</span>
    </div>
  </div>
</article>

      <!-- ITEM 53: DRY FRUITS (Kishmish / Golden Raisins) -->
      <article class="gallery-card" data-category="dryfruits"
               data-title="Golden Long Raisins (Kishmish / Sundekhani)"
               data-origin="Nashik &amp; Sangli Green Vineyards"
               data-tag="Dry Fruits &amp; Nuts"
               data-desc="Plump, seedless golden-amber raisins naturally dehydrated in shade houses to preserve soft juicy chew and pure honey sweetness."
               data-fullimg="assets/images/d6.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/d6.jpg" onerror="this.onerror=null;this.src='assets/images/g3.jpg';"
               alt="Golden Long Kishmish" loading="lazy">
          <span class="card-cat-badge">Dry Fruits</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
          <h3 class="gallery-card-title"> Kishmish (Raisins)</h3>
          <p class="gallery-card-desc">Soft, Uniform Seedless Raisins Naturally Sun-Cured without Synthetic Sweeteners, packed with Natural Iron, Potassium, and Energy.</p>
          <div class="gallery-card-footer">
            <span>Grade-A Long Seedless</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 54: DRY FRUITS (Chhaura / Dry Dates) -->
      <article class="gallery-card" data-category="dryfruits"
               data-title="Premium Sun-Dried Dry Dates (Chhaura / Chhuhara)"
               data-origin="Arid Oasis Orchards &amp; Direct Trade"
               data-tag="Dry Fruits &amp; Nuts"
               data-desc="Hard whole yellow and black dry dates naturally cured, loaded with dietary fiber, iron, and deep natural caramel sweetness."
               data-fullimg="assets/images/d7.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/d7.jpg" onerror="this.onerror=null;this.src='assets/images/g3.jpg';"
               alt="Premium Sun-Dried Chhaura" loading="lazy">
          <span class="card-cat-badge">Dry Fruits</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Dry Fruits &amp; Nuts</span>
          <h3 class="gallery-card-title"> Dry Dates </h3>
          <p class="gallery-card-desc">Firm Whole Dried Dates Celebrated for Strengthening Stamina and Vitality, Sorted for Size, Meatiness, and Absence of Blemishes.</p>
          <div class="gallery-card-footer">
            <span>Extra Bold Dry Dates</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>


      <!-- ========================================================= -->
      <!-- 🌱 NEW VEGETABLE SEEDS ADDITIONS (6 NEW CARDS)            -->
      <!-- ========================================================= -->

      <!-- ITEM 55: SEEDS (Alsi Seeds / Flax Seeds) -->
      <article class="gallery-card" data-category="seeds"
               data-title="Natural Brown Flax Seeds (Alsi Seeds / Linseed)"
               data-origin="Madhya Pradesh &amp; Rajasthan Agro Belts"
               data-tag="Vegetable Seeds"
               data-desc="Shiny, double-cleaned brown flax seeds rich in Omega-3 alpha-linolenic acid (ALA), lignans, and soluble dietary fiber."
               data-fullimg="assets/images/v2.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/v2.jpg" onerror="this.onerror=null;this.src='assets/images/g7.jpg';"
               alt="Natural Alsi Flax Seeds" loading="lazy">
          <span class="card-cat-badge">Seeds</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Vegetable Seeds</span>
          <h3 class="gallery-card-title">Golden-Brown Alsi Seeds (Flax)</h3>
          <p class="gallery-card-desc">Triple-Cleaned Whole Flaxseeds Free from Dust or Foreign Grains, Ideal for Healthy Superfood Mixes, Cold-Pressing, and Wellness Blends.</p>
          <div class="gallery-card-footer">
            <span>Omega-3 Rich Grade</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 56: SEEDS (Pumpkin Seeds / Kaddu Beej) -->
      <article class="gallery-card" data-category="seeds"
               data-title="Raw Green Pumpkin Seeds (Kaddu Beej Kernels)"
               data-origin="Agro Seed Farms, North India"
               data-tag="Vegetable Seeds"
               data-desc="Hulled, dark-green pumpkin seed kernels loaded with zinc, magnesium, and plant-based protein, cleaned for ready consumption."
               data-fullimg="assets/images/v3.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/v3.jpg" onerror="this.onerror=null;this.src='assets/images/g7.jpg';"
               alt="Raw Green Pumpkin Seeds" loading="lazy">
          <span class="card-cat-badge">Seeds</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Vegetable Seeds</span>
          <h3 class="gallery-card-title">Raw Green Pumpkin Seeds (Kaddu)</h3>
          <p class="gallery-card-desc">Large Flat Oval Green Kernels Naturally Dried and Unroasted, Delivering a Mild Nutty Flavor and Superior Dietary Nutrient Profile.</p>
          <div class="gallery-card-footer">
            <span>AAA Grade Kernels</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 57: SEEDS (Watermelon Seeds / Tarbooj Magaz) -->
      <article class="gallery-card" data-category="seeds"
               data-title="Cleaned Watermelon Seeds (Tarbooj Magaz Kernels)"
               data-origin="Western &amp; Northern Farming Belts"
               data-tag="Vegetable Seeds"
               data-desc="Pure white hulled watermelon kernels, mechanically winnowed and cleaned for traditional sweets, rich gravies, and nutrition bars."
               data-fullimg="assets/images/w1.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/w1.jpg" onerror="this.onerror=null;this.src='assets/images/g7.jpg';"
               alt="Hulled Watermelon Magaz" loading="lazy">
          <span class="card-cat-badge">Seeds</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Vegetable Seeds</span>
          <h3 class="gallery-card-title">Watermelon seeds (Tarbooj Beej)</h3>
          <p class="gallery-card-desc">Hulled Snow-White Kernels Sorted for Uniform size without Black Seed Husks, Rich in Healthy Essential Fatty Acids and Amino Proteins.</p>
          <div class="gallery-card-footer">
            <span>Hulled White Kernels</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>



      <!-- ITEM 59: SEEDS (Kalongi / Nigella Sativa) -->
      <article class="gallery-card" data-category="seeds"
               data-title="Pure Black Kalongi Seeds (Nigella Sativa / Black Cumin)"
               data-origin="Madhya Pradesh &amp; Rajasthan Belts"
               data-tag="Vegetable Seeds"
               data-desc="Jet-black triangular seeds rich in thymoquinone and essential fatty acids, celebrated in traditional wellness as a panacea."
               data-fullimg="assets/images/v4.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/v4.jpg" onerror="this.onerror=null;this.src='assets/images/g7.jpg';"
               alt="Jet-Black Kalongi Seeds" loading="lazy">
          <span class="card-cat-badge">Seeds</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Vegetable Seeds</span>
          <h3 class="gallery-card-title">Jet-Black Kalongi (Nigella Sativa)</h3>
          <p class="gallery-card-desc">Glossy Deep-Black Seeds Machine-Cleaned to 99.8% Purity, Providing Intense Warm Peppery-Oregano Aroma for Seasonings and Herbal Oils.</p>
          <div class="gallery-card-footer">
            <span>99.8% Machine Clean</span>
            <span class="card-action-link">View Fullscreen &rarr;</span>
          </div>
        </div>
      </article>

      <!-- ITEM 60: SEEDS (Halim / Asaliya Seeds) -->
      <article class="gallery-card" data-category="seeds"
               data-title="Authentic Halim Seeds (Garden Cress / Asaliya)"
               data-origin="Rajasthan &amp; Gujarat Farming Tracts"
               data-tag="Vegetable Seeds"
               data-desc="Tiny reddish-brown Lepidium sativum seeds famous for high bio-available iron, calcium, and mucilaginous postnatal nutrition."
               data-fullimg="assets/images/v5.jpg">
        <div class="gallery-media-wrapper">
          <img class="gallery-card-img" 
               src="assets/images/v5.jpg" onerror="this.onerror=null;this.src='assets/images/g7.jpg';"
               alt="Red Halim Asaliya Seeds" loading="lazy">
          <span class="card-cat-badge">Seeds</span>
          <div class="gallery-hover-overlay"><div class="zoom-btn">🔍</div></div>
        </div>
        <div class="gallery-card-body">
          <span class="gallery-card-tag">Vegetable Seeds</span>
          <h3 class="gallery-card-title">Lepidium sativum (Garden Cress)</h3>
          <p class="gallery-card-desc">Pristine Oval Reddish Seeds Cleaned of Sand and Weeds, Universally Valued for Boosting Hemoglobin, Bone Vitality, and Stamina.</p>
          <div class="gallery-card-footer">
            <span>Cleaned Reddish Seeds</span>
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
        <div class="trust-card-sub">Medicinal Roots, Herbs &amp; Seeds</div>
      </div>
      <div class="trust-banner-card">
        <div class="trust-card-icon">📍</div>
        <div class="trust-card-number">Delhi Hub</div>
        <div class="trust-card-title">Gandhi Gali, Fatehpuri</div>
        <div class="trust-card-sub">Historic Center for Spice Trade</div>
      </div>
      <div class="trust-banner-card">
        <div class="trust-card-icon">☀️</div>
        <div class="trust-card-number">100%</div>
        <div class="trust-card-title">Natural Curing</div>
        <div class="trust-card-sub">Zero Synthetic Polish or Additives</div>
      </div>
      <div class="trust-banner-card">
        <div class="trust-card-icon">🚚</div>
        <div class="trust-card-number">Pan-India</div>
        <div class="trust-card-title">Reliable Delivery</div>
        <div class="trust-card-sub">Commercial &amp; Bulk Supply</div>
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
        Whether you require Bulk Medicinal Roots, Pure Single-Estate Spices, or Premium Dry Fruits for your Brand or Retail, our Delhi trade desk is here to serve you.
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
        <div class="lightbox-counter-badge" id="lightboxCounter">Photo 1 of 60</div>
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
      const galleryGrid = document.getElementById('galleryGrid');

      if (window.matchMedia('(max-width: 768px)').matches) {
        filterButtons.forEach(button => button.classList.remove('active'));
      }

      filterButtons.forEach(button => {
        button.addEventListener('click', function() {
          const selectedFilter = this.getAttribute('data-filter');

          galleryGrid.classList.add('has-filter-selection');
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

      if (window.matchMedia('(min-width: 769px)').matches) {
        const herbsFilter = Array.from(filterButtons).find(button => button.getAttribute('data-filter') === 'herbs');
        if (herbsFilter) herbsFilter.click();
      }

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
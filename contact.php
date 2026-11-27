<?php
// Prevent Hostinger CDN & browser caching so latest changes load immediately
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

/**
 * ==========================================================================
 * R.S. International - Master Contact & Global Trade Desk (contact.php)
 * Premium Botanical Exporter Corporate Experience
 * Warm Linen & Sand Palette | Playfair Display & Hind Typography
 * High-performance 60FPS CSS & Vanilla JS Animations
 * ==========================================================================
 */

$page_title = "Contact Us & Global Trade Desk - R.S. International";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Global Trade Desk &amp; Bulk Herb Inquiries | R.S. International</title>
    <meta name="description" content="Contact R.S. International's botanical export desk in Khari Baoli, Delhi for bulk quotes, custom specifications, COA requests &amp; worldwide freight logistics.">
    <meta name="keywords" content="contact R.S. International, bulk herbs inquiry, botanical exporters trade desk, wholesale spice quotes Delhi, herbs export supplier India">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="R.S. International">
    <link rel="canonical" href="https://rsinternational.com/contact.php">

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
    <meta property="og:title" content="Contact Global Trade Desk &amp; Bulk Herb Inquiries | R.S. International">
    <meta property="og:description" content="Contact R.S. International's botanical export desk in Khari Baoli, Delhi for bulk quotes, custom specifications, COA requests &amp; worldwide freight logistics.">
    <meta property="og:url" content="https://rsinternational.com/contact.php">
    <meta property="og:image" content="https://rsinternational.com/assets/images/hero.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="R.S. International Global Trade Desk">
    <meta name="theme-color" content="#1e3827">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Contact Global Trade Desk &amp; Bulk Herb Inquiries | R.S. International">
    <meta name="twitter:description" content="Connect with R.S. International's botanical export specialists for bulk quotes, COA requests, and global logistics.">
    <meta name="twitter:image" content="https://rsinternational.com/assets/images/hero.png">
    <meta name="twitter:image:alt" content="R.S. International Global Trade Desk">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "ContactPage",
          "@id": "https://rsinternational.com/contact.php#webpage",
          "url": "https://rsinternational.com/contact.php",
          "name": "Contact Global Trade Desk | R.S. International",
          "description": "Connect with R.S. International's botanical export specialists for bulk quotes, custom specifications, COA requests, and international freight logistics."
        },
        {
          "@type": "BreadcrumbList",
          "@id": "https://rsinternational.com/contact.php#breadcrumb",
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
              "name": "Contact Us",
              "item": "https://rsinternational.com/contact.php"
            }
          ]
        },
        {
          "@type": "Organization",
          "@id": "https://rsinternational.com/#organization",
          "name": "R.S. International",
          "url": "https://rsinternational.com/",
          "logo": "https://rsinternational.com/assets/images/logo.png",
          "email": "rsinternational2011@gmail.com",
          "telephone": "+91-9810977161",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "1071-72, Gandhi Gali, Fatehpuri",
            "addressLocality": "Delhi",
            "postalCode": "110006",
            "addressCountry": "IN"
          },
          "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+91-9810977161",
            "contactType": "sales",
            "availableLanguage": ["English", "Hindi"]
          }
        }
      ]
    }
    </script>

    <!-- Typography: Google Fonts for Playfair Display, Hind & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ========================================================= */
        /* 🌿 1. BOTANICAL LUXURY DESIGN TOKENS & RESETS             */
        /* ========================================================= */
        :root {
            --color-primary: #1e3827;
            --color-primary-dark: #122418;
            --color-primary-light: #2d553b;
            --color-accent-gold: #8c7348;
            --color-accent-gold-light: #ab8e5d;
            --color-accent-soft: #f1ebd8;
            --color-accent-mint: #e4efe7;
            --color-bg-linen: #f8f6f0;
            --color-bg-sand: #f4efe6;
            --color-bg-card: #ffffff;
            --color-text-dark: #1e2822;
            --color-text-body: #4b5e51;
            --color-text-muted: #64776b;
            --color-border: #eae5db;
            --color-border-dark: #ded5c5;
            
            --font-serif: 'Playfair Display', Georgia, serif;
            --font-body: 'Hind', sans-serif;
            --font-ui: 'Plus Jakarta Sans', sans-serif;

            --shadow-subtle: 0 4px 16px rgba(30, 56, 39, 0.04);
            --shadow-card: 0 10px 30px rgba(30, 56, 39, 0.06);
            --shadow-hover: 0 18px 42px rgba(30, 56, 39, 0.10);
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --radius-xl: 28px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--color-bg-linen);
            color: var(--color-text-body);
            font-family: var(--font-body);
            line-height: 1.65;
            overflow-x: hidden;
            font-size: 16px;
            -webkit-font-smoothing: antialiased;
        }

        /* Strict Typography Rules */
        h1, h2, h3, h4, .serif-heading {
            font-family: var(--font-serif);
            font-weight: 600;
            color: var(--color-primary);
            letter-spacing: -0.3px;
        }

        p, span, li, a, label, input, select, textarea, button {
            font-family: var(--font-body);
        }

        .eyebrow-badge {
            font-family: var(--font-ui);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: var(--color-accent-gold);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--color-accent-soft);
            padding: 6px 14px;
            border-radius: 50px;
            margin-bottom: 14px;
            border: 1px solid rgba(140, 115, 72, 0.2);
        }

        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ========================================================= */
        /* 🍃 2. HERO SECTION & INTRO BANNER                         */
        /* ========================================================= */
        .contact-hero {
            position: relative;
            padding: 130px 0 65px;
            background: linear-gradient(180deg, #f3ede2 0%, var(--color-bg-linen) 100%);
            border-bottom: 1px solid var(--color-border);
            text-align: center;
            overflow: hidden;
        }

        .contact-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 900px;
            height: 380px;
            background: radial-gradient(circle, rgba(228, 239, 231, 0.7) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .contact-hero .container {
            position: relative;
            z-index: 1;
        }

        .hero-breadcrumb {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14px;
            color: var(--color-text-muted);
            margin-bottom: 16px;
            font-family: var(--font-ui);
        }

        .hero-breadcrumb a {
            color: var(--color-primary);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .hero-breadcrumb a:hover {
            color: var(--color-accent-gold);
        }

        .contact-hero h1 {
            font-size: clamp(32px, 4.5vw, 48px);
            line-height: 1.22;
            margin-bottom: 18px;
            color: var(--color-primary-dark);
            max-width: 820px;
            margin-left: auto;
            margin-right: auto;
        }

        .contact-hero p.hero-subtitle {
            font-size: 17px;
            color: var(--color-text-muted);
            max-width: 720px;
            margin: 0 auto 36px;
            line-height: 1.65;
        }

        /* ========================================================= */
        /* 📞 3. FOUR METRIC QUICK CONTACT CARDS                     */
        /* ========================================================= */
        .contact-metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 10px;
        }

        .metric-card {
            background: var(--color-bg-card);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: 24px 20px;
            text-align: left;
            box-shadow: var(--shadow-subtle);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            position: relative;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .metric-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-card);
            border-color: var(--color-accent-gold-light);
        }

        .metric-icon-wrap {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--color-accent-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            color: var(--color-accent-gold);
            font-size: 20px;
            border: 1px solid rgba(140, 115, 72, 0.15);
        }

        .metric-label {
            font-family: var(--font-ui);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--color-text-muted);
            margin-bottom: 6px;
        }

        .metric-value {
            font-family: var(--font-serif);
            font-size: 17px;
            font-weight: 600;
            color: var(--color-primary-dark);
            line-height: 1.35;
            margin-bottom: 4px;
            word-break: break-word;
        }

        .metric-note {
            font-size: 13px;
            color: var(--color-text-muted);
            line-height: 1.4;
        }

        /* ========================================================= */
        /* 🏛️ 4. MAIN INTERACTIVE SPLIT SECTION                      */
        /* ========================================================= */
        .contact-main-section {
            padding: 70px 0 90px;
            position: relative;
        }

        .contact-layout-grid {
            display: grid;
            grid-template-columns: 1.05fr 1.35fr;
            gap: 40px;
            align-items: start;
        }

        /* LEFT COLUMN: DIRECT CREDENTIALS & CORPORATE DETAILS */
        .contact-info-panel {
            display: flex;
            flex-direction: column;
            gap: 26px;
        }

        .info-card {
            background: var(--color-bg-card);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-lg);
            padding: 34px 30px;
            box-shadow: var(--shadow-subtle);
        }

        .info-card h3 {
            font-size: 24px;
            margin-bottom: 14px;
            line-height: 1.3;
        }

        .info-card p.intro {
            font-size: 15px;
            color: var(--color-text-muted);
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .department-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
            border-top: 1px solid var(--color-border);
            padding-top: 20px;
        }

        .department-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 12px 14px;
            border-radius: var(--radius-sm);
            background: var(--color-bg-linen);
            border: 1px solid var(--color-border);
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .department-item:hover {
            background: #ffffff;
            border-color: var(--color-accent-gold);
        }

        .dept-icon {
            font-size: 22px;
            line-height: 1;
            margin-top: 2px;
        }

        .dept-content h4 {
            font-size: 16px;
            margin-bottom: 2px;
            color: var(--color-primary);
        }

        .dept-content a {
            color: var(--color-accent-gold);
            font-size: 14px;
            text-decoration: none;
            font-weight: 500;
        }

        .dept-content a:hover {
            text-decoration: underline;
        }

        .dept-content span.sub {
            display: block;
            font-size: 12px;
            color: var(--color-text-muted);
            margin-top: 2px;
        }

        /* Export Credentials Badge List */
        .compliance-box {
            background: #ffffff;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: 24px 26px;
            box-shadow: var(--shadow-subtle);
        }

        .compliance-box h4 {
            font-size: 18px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .compliance-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .cert-tag {
            font-family: var(--font-ui);
            font-size: 12px;
            font-weight: 600;
            color: var(--color-primary-dark);
            background: var(--color-accent-mint);
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid rgba(45, 85, 59, 0.15);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* Technical Desk Callout */
        .urgent-desk-box {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
            color: #ffffff;
            border-radius: var(--radius-md);
            padding: 24px 26px;
            position: relative;
            overflow: hidden;
        }

        .urgent-desk-box::after {
            content: '🌿';
            position: absolute;
            right: 15px;
            bottom: -5px;
            font-size: 65px;
            opacity: 0.12;
            pointer-events: none;
        }

        .urgent-desk-box h4 {
            color: #ffffff;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .urgent-desk-box p {
            font-size: 14px;
            color: #d1ded6;
            margin-bottom: 14px;
            line-height: 1.5;
        }

        .urgent-desk-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--color-accent-gold);
            color: #ffffff;
            padding: 10px 18px;
            border-radius: 8px;
            font-family: var(--font-ui);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.25s ease;
        }

        .urgent-desk-btn:hover {
            background: #9d8253;
        }

        /* RIGHT COLUMN: HIGH-CONVERSION INQUIRY FORM */
        .inquiry-form-card {
            background: var(--color-bg-card);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-lg);
            padding: 42px 40px;
            box-shadow: var(--shadow-card);
            position: relative;
        }

        .form-header {
            margin-bottom: 28px;
        }

        .form-header h2 {
            font-size: 28px;
            line-height: 1.25;
            margin-bottom: 8px;
            color: var(--color-primary-dark);
        }

        .form-header p {
            font-size: 15px;
            color: var(--color-text-muted);
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 18px;
        }

        .form-label {
            font-family: var(--font-ui);
            font-size: 13px;
            font-weight: 600;
            color: var(--color-primary);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .form-label .req {
            color: #c94a29;
            margin-left: 2px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--color-border);
            background: #fdfcf9;
            border-radius: 8px;
            font-size: 15px;
            color: var(--color-text-dark);
            font-family: var(--font-body);
            transition: all 0.25s ease;
            outline: none;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: var(--color-accent-gold);
            box-shadow: 0 0 0 3px rgba(140, 115, 72, 0.15);
        }

        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%231e3827' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 38px;
            cursor: pointer;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 110px;
        }

        .form-check-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 24px;
            padding: 14px 16px;
            background: var(--color-bg-linen);
            border-radius: 8px;
            border: 1px solid var(--color-border);
        }

        .form-check {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            cursor: pointer;
        }

        .form-check input[type="checkbox"] {
            margin-top: 4px;
            accent-color: var(--color-primary);
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .form-check label {
            font-size: 13.5px;
            color: var(--color-text-body);
            cursor: pointer;
            line-height: 1.45;
        }

        .submit-btn {
            width: 100%;
            padding: 16px 24px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-family: var(--font-ui);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 6px 18px rgba(30, 56, 39, 0.2);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(30, 56, 39, 0.28);
            background: linear-gradient(135deg, #254731 0%, #162d1e 100%);
        }

        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        /* Success / Status Message */
        .form-alert {
            display: none;
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.5;
        }

        .form-alert.success {
            display: block;
            background: #eef7f2;
            color: #1b4b2e;
            border: 1px solid #c2e2cf;
        }

        .form-alert.error {
            display: block;
            background: #fdf2f2;
            color: #9b2c2c;
            border: 1px solid #fecaca;
        }

        /* ========================================================= */
        /* 🚢 5. LOGISTICS & GLOBAL SUPPLY INFRASTRUCTURE           */
        /* ========================================================= */
        .logistics-section {
            padding: 70px 0;
            background: var(--color-bg-sand);
            border-top: 1px solid var(--color-border);
            border-bottom: 1px solid var(--color-border);
        }

        .section-intro-center {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 46px;
        }

        .section-intro-center h2 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .section-intro-center p {
            font-size: 16px;
            color: var(--color-text-muted);
        }

        .logistics-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .logistics-card {
            background: #ffffff;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            padding: 32px 28px;
            box-shadow: var(--shadow-subtle);
            display: flex;
            flex-direction: column;
            gap: 14px;
            position: relative;
        }

        .logistics-icon {
            font-size: 32px;
            line-height: 1;
        }

        .logistics-card h3 {
            font-size: 20px;
            color: var(--color-primary);
        }

        .logistics-card p {
            font-size: 14.5px;
            color: var(--color-text-body);
            line-height: 1.6;
        }

        .logistics-badge {
            font-family: var(--font-ui);
            font-size: 12px;
            font-weight: 600;
            color: var(--color-accent-gold);
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ========================================================= */
        /* 🗺️ 6. MUSEUM-FRAMED MAP & CORPORATE ADDRESS              */
        /* ========================================================= */
        .map-section {
            padding: 80px 0;
            background: var(--color-bg-linen);
        }

        .map-frame-wrapper {
            background: #ffffff;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-xl);
            padding: 16px;
            box-shadow: var(--shadow-card);
            display: grid;
            grid-template-columns: 1.8fr 1.15fr;
            gap: 28px;
            align-items: center;
        }

        .map-container {
            width: 100%;
            height: 440px;
            border-radius: var(--radius-lg);
            overflow: hidden;
            border: 1px solid var(--color-border);
            background: #eae5db;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }

        .facility-details-card {
            padding: 24px 20px;
        }

        .facility-details-card h3 {
            font-size: 27px;
            margin-bottom: 12px;
            line-height: 1.25;
        }

        .facility-details-card p.desc {
            font-size: 16.5px;
            color: var(--color-text-muted);
            margin-bottom: 20px;
            line-height: 1.55;
        }

        .facility-meta {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 24px;
        }

        .facility-meta-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 16.5px;
        }

        .facility-meta-item .icon {
            color: var(--color-accent-gold);
            font-size: 18px;
            margin-top: 1px;
            flex-shrink: 0;
        }

        .facility-meta-item a {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .facility-meta-item a:hover {
            color: var(--color-accent-gold);
            text-decoration: underline;
        }

        .coords-badge {
            display: inline-block;
            margin-top: 5px;
            padding: 3px 8px;
            background: var(--color-accent-soft);
            color: var(--color-accent-gold);
            font-family: var(--font-ui);
            font-size: 11.5px;
            font-weight: 700;
            border-radius: 4px;
            letter-spacing: 0.5px;
        }

        .facility-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-direction {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 8px;
            background: var(--color-primary);
            color: #ffffff;
            font-family: var(--font-ui);
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.25s ease;
        }

        .btn-direction:hover {
            background: var(--color-primary-dark);
        }

        /* ========================================================= */
        /* ❓ 7. EXPORT FAQ ACCORDION                                */
        /* ========================================================= */
        .faq-section {
            padding: 70px 0 90px;
            background: #ffffff;
            border-top: 1px solid var(--color-border);
        }

        .faq-accordion {
            max-width: 860px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .faq-item {
            background: var(--color-bg-linen);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            overflow: hidden;
            transition: border-color 0.25s ease, background-color 0.25s ease;
        }

        .faq-item.active {
            border-color: var(--color-accent-gold);
            background: #ffffff;
        }

        .faq-question {
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            user-select: none;
            gap: 16px;
        }

        .faq-question h4 {
            font-size: 17px;
            font-family: var(--font-ui);
            font-weight: 700;
            color: var(--color-primary-dark);
            margin: 0;
            line-height: 1.4;
        }

        .faq-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--color-accent-soft);
            color: var(--color-accent-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-icon {
            transform: rotate(45deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s ease, padding 0.35s ease;
            padding: 0 24px;
        }

        .faq-item.active .faq-answer {
            max-height: 300px;
            padding: 0 24px 22px 24px;
        }

        .faq-answer p {
            font-size: 15px;
            color: var(--color-text-body);
            line-height: 1.65;
            margin: 0;
        }

        /* ========================================================= */
        /* 💬 8. FLOATING WIDGETS (WHATSAPP & BACK TO TOP)           */
        /* ========================================================= */
        .floating-widgets {
            position: fixed;
            bottom: 28px;
            right: 28px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 999;
        }

        .float-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.16);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .float-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.24);
        }

        .whatsapp-float {
            background-color: #25D366;
            color: #ffffff;
        }

        .back-to-top {
            background: var(--color-primary);
            color: #ffffff;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease, transform 0.25s ease;
        }

        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }

        /* ========================================================= */
        /* 📱 9. FULL RESPONSIVE DESIGN (TABLET & MOBILE)           */
        /* ========================================================= */
        @media (max-width: 1024px) {
            .contact-metrics-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .contact-layout-grid {
                grid-template-columns: 1fr;
            }

            .logistics-grid {
                grid-template-columns: 1fr;
            }

            .map-frame-wrapper {
                grid-template-columns: 1fr;
            }

            .map-container {
                height: 340px;
            }
        }

        @media (max-width: 768px) {
            .contact-hero {
                padding: 105px 0 50px;
            }

            .contact-metrics-grid {
                grid-template-columns: 1fr;
            }

            .form-grid-2 {
                grid-template-columns: 1fr;
            }

            .inquiry-form-card {
                padding: 28px 20px;
            }

            .info-card {
                padding: 26px 20px;
            }

            .facility-details-card {
                padding: 16px 8px;
            }

            .floating-widgets {
                bottom: 20px;
                right: 20px;
            }

            .float-btn {
                width: 44px;
                height: 44px;
            }
        }
    </style>
</head>
<body>

    <!-- ========================================================= -->
    <!-- 🧭 1. REUSABLE STICKY NAVBAR                             -->
    <!-- ========================================================= -->
    <?php if (file_exists('includes/navbar.php')) include 'includes/navbar.php'; ?>

    <!-- ========================================================= -->
    <!-- 🌿 2. HERO SECTION                                        -->
    <!-- ========================================================= -->
    <header class="contact-hero">
        <div class="container">
           

            <span class="eyebrow-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                BUSINESS ENQUIRIES  &amp;  SUPPORT
            </span>

            <h1>Connect With Our Team </h1>
            <p class="hero-subtitle">
               We provide a range of <b>Herbal Products and Natural Ingredients</b> for Bulk Buyers in India and International Markets. Contact <strong>R.S. International</strong> for Product Details, Availability, and Export Inquiries
            </p>

            <!-- 4 Metric Cards -->
            <div class="contact-metrics-grid">
                <!-- Metric 1: Direct Phone / Mobile -->
                <a href="tel:+919810977161" class="metric-card">
                    <div class="metric-icon-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </div>
                    <div>
                        <div class="metric-label">Direct Trade Lines</div>
                        <div  style="font-size: 18px;"><b>+91 98109 77161</b></div>
                        <div class="metric-note">(WhatsApp)</div>
                    </div>
                </a>

                <!-- Metric 2: Email Desk -->
                <a href="mailto:rsinternational2011@gmail.com" class="metric-card">
                    <div class="metric-icon-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div>
                        <div class="metric-label">Official Trade Desk</div>
                        <div  style="font-size: 18px;"><b>rsinternational2011@gmail.com</b></div>
                        <div class="metric-note"> For Bulk quotes &amp; Bulk orders</div>
                    </div>
                </a>

                <!-- Metric 3: Head Office / Delhi Address -->
                <a href="#map-section" class="metric-card">
                    <div class="metric-icon-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div>
                        <div class="metric-label"> Correspondence Office</div>
                        <div  style="font-size: 18px;"><b> Delhi 110006 (INDIA)</b></div>
                        <div class="metric-note">1071-72, II floor Gandhi Gali,  Fatehpuri, Delhi - 110006 , India</div>
                    </div>
                </a>

                <!-- Metric 4: Global Reach -->
                <a href="#inquiry-form" class="metric-card">
                    <div class="metric-icon-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    </div>
                    <div>
                        <div class="metric-label"> Domestic and Global Hub</div>
                        <div  style="font-size: 18px;"><b>Pan-India &amp; Exports</b></div>
                        <div class="metric-note">Delhi Airport  &amp; Major Seaports</div>
                    </div>
                </a>
            </div>
        </div>
    </header>

    <!-- ========================================================= -->
    <!-- 🏛️ 3. MAIN SECTION: DUAL COLUMN LAYOUT                    -->
    <!-- ========================================================= -->
    <main class="contact-main-section">
        <div class="container">
            <div class="contact-layout-grid">

                <!-- LEFT COLUMN: CORPORATE CONTACT CREDENTIALS -->
                <div class="contact-info-panel">

                    <div class="info-card">
                        <h3>Why Choose <strong>R.S. International</strong></h3>

                        <p class="intro">
                            <strong>R.S. International</strong> deals in a range of <b>Medicinal Herbs,
                            Spices, Edible Seeds, Herbal Extracts, Dry Fruits and Natural Resins</b>
                            for customers in India and International markets.
                            contact us for product details, availability, and pricing.
                        </p>

                        <!-- Product Department Contacts -->
                        <div class="department-list">

                            <div class="department-item">
                                <div class="dept-icon">🌿</div>

                                <div class="dept-content">
                                    <h4>Medicinal Herbs &amp; Roots</h4>
                                    <a href="mailto:rsinternational2011@gmail.com">
                                        rsinternational2011@gmail.com
                                    </a>
                                    <span class="sub">
                                        Medicinal Herbs, Roots, Leaves, and Barks
                                    </span>
                                </div>
                            </div>

                            <div class="department-item">
                                <div class="dept-icon">🌶️</div>

                                <div class="dept-content">
                                    <h4>Spices &amp; Edible Seeds</h4>
                                    <a href="mailto:rsinternational2011@gmail.com">
                                        rsinternational2011@gmail.com
                                    </a>
                                    <span class="sub">
                                        A range of Whole Spices and Edible Seeds
                                    </span>
                                </div>
                            </div>

                            <div class="department-item">
                                <div class="dept-icon">🧪</div>

                                <div class="dept-content">
                                    <h4>Herbal Extracts &amp; Natural Resins</h4>
                                    <a href="mailto:rsinternational2011@gmail.com">
                                        rsinternational2011@gmail.com
                                    </a>
                                    <span class="sub">
                                        Herbal Extracts, Natural Gums, and Resins
                                    </span>
                                </div>
                            </div>

                            <div class="department-item">
                                <div class="dept-icon">🥜</div>

                                <div class="dept-content">
                                    <h4>Dry Fruits &amp; Nuts</h4>
                                    <a href="mailto:rsinternational2011@gmail.com">
                                        rsinternational2011@gmail.com
                                    </a>
                                    <span class="sub">
                                        Premium Dry Fruits, Nuts.
                                    </span>
                                </div>
                            </div>
        
                        </div>
                    </div>

                    <!-- Urgent Procurement Hotline -->
                    <div class="urgent-desk-box">
                        <h4>Want to place a bulk order?</h4>
                        <p>
                            Click here to chat with our team on WhatsApp for support.
                        </p>
                        <a href="https://wa.me/919810977161?text=Hello%20R.S.%20International,%20I%20have%20an%20urgent%20botanical%20procurement%20requirement." target="_blank" class="urgent-desk-btn">
                            WhatsApp Trade Desk (+91 98109 77161) →
                        </a>
                    </div>

                </div>

                <!-- RIGHT COLUMN: INTERACTIVE BULK INQUIRY / RFP FORM -->
                <div class="inquiry-form-card" id="inquiry-form">
                    <div class="form-header">
                        <span class="eyebrow-badge">REQUEST FOR PROPOSAL</span>
                        <h2>Request a Bulk Buyer </h2>
                        <p>Fill in your details, select your Products and Quantity, and our team will reply with the price within 24 hours.</p>
                    </div>

                    <div id="formAlert" class="form-alert"></div>

                    <form id="interactiveContactForm" method="POST" action="api/contact.php">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="contactName">Buyer Representative Name <span class="req">*</span></label>
                                <input type="text" id="contactName" name="name" class="form-control" placeholder="e.g. name" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="contactEmail">Official Business Email <span class="req">*</span></label>
                                <input type="email" id="contactEmail" name="email" class="form-control" placeholder="buyer@company.com" required>
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="contactPhone">Phone / WhatsApp (with country code) <span class="req">*</span></label>
                                <input type="tel" id="contactPhone" name="phone" class="form-control" placeholder="+91 xxxxx xxxxx" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="contactCompany">Company Name &amp; Destination Country <span class="req">*</span></label>
                                <input type="text" id="contactCompany" name="company" class="form-control" placeholder="e.g. BioHerb Ltd, Delhi / Global" required>
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="productCategory">Botanical Category <span class="req">*</span></label>
                                <select id="productCategory" name="category" class="form-control" required>
                                    <option value="" disabled selected>Select Primary Category</option>
                                    <option value="Medicinal Herbs">MEDICINAL HERBS</option>
                                    <option value="Pure Spices">PURE  &amp;  SPICES</option>
                                    <option value="Standardized Herbal Extracts"> HERBAL EXTRACTS </option>
                                    <option value="Herbal Gums & Resins"> GUMS &amp; NATURAL RESINS </option>
                                    <option value="Vegetable Seeds">VEGETABLE SEEDS</option>
                                    <option value="Dry Fruits & Nuts">DRY FRUITS &amp; NUTS</option>
                                    <option value="Contract Sourcing">Custom Contract Sourcing / Private Label</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="volumeRequired">Estimated Requirement Volume <span class="req">*</span></label>
                                <select id="volumeRequired" name="volume" class="form-control" required>
                                    <option value="" disabled selected>Select Estimated Volume</option>
                                   
                                    <option value="(50kg – 100kg)">(50kg – 100kg)</option>
                                    <option value="100kg - 200kg">100kg - 200kg</option>
                                    <option value="200kg - 400kg">200kg - 400kg</option>
                                    <option value="Custom">Custom</option>
                                </select>
                                <div id="customVolumeBox" style="display: none; margin-top: 10px;">
                                    <input type="text" id="customVolumeInput" name="custom_volume" class="form-control" placeholder="Enter Estimated Requirement Volume (e.g. 500kg, 2 Tons, etc.)">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="contactMessage"> Estimate Quantity   &amp; Quality Specifications <span class="req">*</span></label>
                            <textarea id="contactMessage" name="message" class="form-control" placeholder="type your message here..." required></textarea>
                        </div>

                        <button type="submit" class="submit-btn" id="contactSubmitBtn">
                            <span>Submit</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </main>

    <!-- ========================================================= -->
    <!-- 🗺️ 5. MUSEUM-FRAMED MAP & CORPORATE ADDRESS (EXACT PIN)   -->
    <!-- ========================================================= -->
    <section class="map-section" id="map-section">
        <div class="container">
            <div class="map-frame-wrapper">
                <div class="map-container">
                    <!-- Google Maps Live Embed for Exact Location: 28°39'30.5"N 77°13'20.5"E (Gandhi Gali, Fatehpuri, Delhi) -->
                    <iframe 
                        title="R.S. International Delhi Office Location"
                        src="https://maps.google.com/maps?q=28.658472,77.222361&amp;hl=en&amp;z=18&amp;output=embed" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <div class="facility-details-card">
                    <span class="eyebrow-badge">OFFICE &amp; CORRESPONDENCE</span>
                    <h3>Visit Our Correspondence Office</h3>
                    <p class="desc">
                       <strong>R.S. International</strong> welcomes business inquiries from buyers, traders, and business partners in India and International markets. Contact us to discuss product details, bulk orders, .
                    </p>

                    <div class="facility-meta">
                        <!-- Address -->
                        <div class="facility-meta-item">
                            <span class="icon">📍</span>
                            <div>
                                <strong>Correspondence Address:</strong><br>
                                1071-72, II floor Gandhi Gali, Fatehpuri,<br>
                                Delhi – 110006, India<br>
                                <span class="coords-badge">GPS: 28°39'30.5"N 77°13'20.5"E</span>
                            </div>
                        </div>

                        <!-- Phone / Mobile -->
                        <div class="facility-meta-item">
                            <span class="icon">📞</span>
                            <div>
                                <strong>Telephone &amp; Mobile:</strong><br>
                                Landline: <a href="tel:01141023511"> +91 011-41023511</a><br>
                                WhatsApp: <a href="tel:+919810977161">+91 98109 77161</a> <br>
                                Office: <a herf="tel:+91 9212266161">+91 9212266161 </a>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="facility-meta-item">
                            <span class="icon">✉️</span>
                            <div>
                                <strong>Email Desk:</strong><br>
                                <a href="mailto:rsinternational2011@gmail.com">rsinternational2011@gmail.com</a>
                            </div>
                        </div>

                        <!-- Timings -->
                        <div class="facility-meta-item">
                            <span class="icon">⏰</span>
                            <div>
                                <strong>Operational Timings:</strong><br>
                                Monday – Saturday: 10:00 AM – 7:00 PM (IST)
                            </div>
                        </div>
                    </div>

                    <div class="facility-actions">
                        <a href="https://maps.google.com/?q=28.658472,77.222361" target="_blank" rel="noopener noreferrer" class="btn-direction">
                            <span>Open in Google Maps</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- ❓ 6. EXPORT FAQ ACCORDION                                -->
    <!-- ========================================================= -->
    <section class="faq-section">
        <div class="container">
            <div class="section-intro-center">
                <span class="eyebrow-badge">FAQ</span>
                <h2>Frequently Asked Questions</h2>
                <p>Find answers to common questions about our Wholesale & Bulk  Medicinal Herbs, Spices, Gums, Dry Fruits, Vegetable Seeds and Herbal Extracts.</p>
            </div>

            <div class="faq-accordion">
                <!-- FAQ 1 -->
                <div class="faq-item active">
                    <div class="faq-question">
                        <h4>What products does R.S. International Offer as a Supplier ?</h4>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p><strong>R.S. International</strong> is a trusted Wholesale & bulk supplier and Exporter based in Fatehpuri, Delhi. we offer natural <strong>Medicinal Herbs, Spices, Gums, Dry Fruits, Vegetable Seeds and Herbal Extracts</strong>. Contact us to check what Stock is Currently Available.</p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How can I check Wholesale & Bulk prices and Stock Availability?</h4>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Just message or Email us the Name of the Herb or Spice and how much Quantity you Need. Our Delhi Office team will send you the Wholesale & Bulk Prices and Stock Details Quickly.</p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can I buy Medicinal Herbs and Spices, Gums, Dry Fruits, Vegetable Seeds and Herbal Extracts in Bulk Quantities?</h4>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We deal in Wholesale and Bulk Export Quantities from our Delhi Warehouse. Tell us your Required Quantity, and we will let you know the Minimum Order Limit for that Specific Product.</p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How do you Pack the Goods for Shipping?</h4>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>We use Strong Export-Quality Packing (such as Bags, Sacks, or Boxes) to keep the Herbs and Spices Safe During Shipping. You can also tell us if you have any Special Packing Requirements.</p>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Do you Export Herbs and Spices to other Countries from India?</h4>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Yes. As an Export House from India, we Handle International Orders. Please Share your Product List, Required Quantity, and Destination country so we can Discuss Shipping Options with you.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- ⚓ 8. REUSABLE MODERN FOOTER                              -->
    <!-- ========================================================= -->
    <?php if (file_exists('includes/footer.php')) include 'includes/footer.php'; ?>

    <!-- ========================================================= -->
    <!-- 💬 9. FLOATING WIDGETS (WHATSAPP & BACK TO TOP)           -->
    <!-- ========================================================= -->
    <div class="floating-widgets">
        <!-- WhatsApp Floating Button with 9810977161 -->
        <a href="https://wa.me/919810977161?text=Hello%20R.S.%20International,%20I%20would%20like%20to%20inquire%20about%20botanical%20exports." target="_blank" rel="noopener noreferrer" class="float-btn whatsapp-float" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.974.551 1.83.813 2.796.813h.005c3.179 0 5.767-2.587 5.767-5.766.001-3.181-2.586-5.768-5.772-5.8zm3.393 8.245c-.144.405-.837.774-1.17.824-.312.045-.634.07-1.782-.406-1.464-.608-2.42-2.094-2.493-2.191-.073-.098-.592-.787-.592-1.5 0-.713.375-1.063.509-1.208.134-.144.293-.18.39-.18.098 0 .195.002.281.006.09.005.21-.034.328.25.122.293.418 1.02.454 1.094.036.073.06.16.012.257-.048.097-.073.16-.145.244-.073.085-.153.189-.219.254-.073.073-.15.152-.064.299.085.146.38 6.27.818 1.015.564.499 1.039.654 1.186.727.146.073.232.061.317-.037.085-.098.366-.427.464-.573.097-.146.195-.122.329-.073.134.049.853.402 1 .475.146.073.244.11.28.171.036.061.036.353-.108.758z"/>
            </svg>
        </a>

        <!-- Back to Top Button -->
        <button id="backToTopBtn" class="float-btn back-to-top" aria-label="Back to top" title="Scroll to top">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="18 15 12 9 6 15"/>
            </svg>
        </button>
    </div>

    <!-- ========================================================= -->
    <!-- 🚀 10. CLIENT-SIDE CONTROLLERS & INTERACTION JS           -->
    <!-- ========================================================= -->
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. FAQ Accordion Toggle
        const faqItems = document.querySelectorAll('.faq-item');
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            question.addEventListener('click', () => {
                const isActive = item.classList.contains('active');
                faqItems.forEach(otherItem => otherItem.classList.remove('active'));
                if (!isActive) {
                    item.classList.add('active');
                }
            });
        });

        // 2. Back-to-Top Button Smooth Scroll
        const backToTopBtn = document.getElementById('backToTopBtn');
        window.addEventListener('scroll', function() {
            if (backToTopBtn) {
                if (window.scrollY > 350) {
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

        // 3. Interactive Contact Form Submission to WhatsApp & Custom Volume Toggle
        const contactForm = document.getElementById('interactiveContactForm');
        const formAlert = document.getElementById('formAlert');
        const submitBtn = document.getElementById('contactSubmitBtn');
        const volumeSelect = document.getElementById('volumeRequired');
        const customVolumeBox = document.getElementById('customVolumeBox');
        const customVolumeInput = document.getElementById('customVolumeInput');

        // Toggle custom volume input field when 'Custom' is selected
        if (volumeSelect && customVolumeBox && customVolumeInput) {
            volumeSelect.addEventListener('change', function() {
                if (this.value === 'Custom') {
                    customVolumeBox.style.display = 'block';
                    customVolumeInput.required = true;
                    customVolumeInput.focus();
                } else {
                    customVolumeBox.style.display = 'none';
                    customVolumeInput.required = false;
                    customVolumeInput.value = '';
                }
            });
        }

        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // Form se saari details fetch karna
                const name = document.getElementById('contactName').value.trim();
                const email = document.getElementById('contactEmail').value.trim();
                const phone = document.getElementById('contactPhone').value.trim();
                const company = document.getElementById('contactCompany').value.trim();
                const category = document.getElementById('productCategory').value;
                let volume = volumeSelect ? volumeSelect.value : '';
                const message = document.getElementById('contactMessage').value.trim();

                // Custom volume value handle karna
                if (volume === 'Custom') {
                    const customVal = customVolumeInput ? customVolumeInput.value.trim() : '';
                    if (!customVal) {
                        if (customVolumeInput) {
                            customVolumeInput.focus();
                        }
                        return;
                    }
                    volume = `Custom (${customVal})`;
                }

                // Target WhatsApp Number (+91 98109 77161)
                const whatsappNumber = "919810977161";

                // Clean aur professional WhatsApp message structure
                const whatsappMessage = 
`*New Bulk Export Inquiry - R.S. International*
━━━━━━━━━━━━━━━━━━━━━━━━━━
👤 *Buyer Name:* ${name}
📧 *Email:* ${email}
📞 *Phone / WhatsApp:* ${phone}
🏢 *Company & Country:* ${company}
🌿 *Botanical Category:* ${category}
📦 *Requirement Volume:* ${volume}
📝 *Specifications / Message:*
${message}
━━━━━━━━━━━━━━━━━━━━━━━━━━`;

                // WhatsApp URL encode karna (api.whatsapp.com / wa.me compatible)
                const whatsappUrl = `https://api.whatsapp.com/send?phone=${whatsappNumber}&text=${encodeURIComponent(whatsappMessage)}`;

                // Background me api/contact.php ko data forward karna (agar backend endpoint active ho)
                try {
                    fetch('api/contact.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ name, email, phone, company, category, volume, message })
                    }).catch(() => {});
                } catch (err) {}

                // Form alert display karna
                if (formAlert) {
                    formAlert.className = 'form-alert success';
                    formAlert.innerHTML = `<strong>Inquiry Received!</strong> Opening WhatsApp to send your specifications directly to R.S. International Trade Desk (+91 98109 77161)...`;
                    formAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }

                // Form reset karna
                contactForm.reset();
                if (customVolumeBox) {
                    customVolumeBox.style.display = 'none';
                }
                if (customVolumeInput) {
                    customVolumeInput.required = false;
                }

                // WhatsApp open karna (Mobile par App open hoga, Desktop par WhatsApp Web)
                const win = window.open(whatsappUrl, '_blank');
                if (!win || win.closed || typeof win.closed === 'undefined') {
                    window.location.href = whatsappUrl;
                }
            });
        }
    });
    </script>
    <style>
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    </style>
</body>
</html>
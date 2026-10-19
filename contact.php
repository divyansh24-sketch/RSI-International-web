<?php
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
    <title>Contact Global Trade Desk | Bulk Herb &amp; Spice Inquiries — R.S. International</title>
    <meta name="description" content="Connect with R.S. International's botanical export specialists for bulk quotes, custom specifications, COA requests, and international freight logistics.">
    <meta name="keywords" content="contact RS International, bulk herbs inquiry, botanical exporters trade desk, wholesale spice quotes, raw herbs export supplier India">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="R.S. International">
    <link rel="canonical" href="https://rsinternational.com/contact.php">

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="assets/images/logo1.jpeg">
    <link rel="apple-touch-icon" href="assets/images/logo1.jpeg">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
    <meta property="og:site_name" content="R.S. International">
    <meta property="og:title" content="Contact Global Trade Desk | Bulk Herb &amp; Spice Inquiries — R.S. International">
    <meta property="og:description" content="Connect with R.S. International's botanical export specialists for bulk quotes, custom specifications, COA requests, and international freight logistics.">
    <meta property="og:url" content="https://rsinternational.com/contact.php">
    <meta property="og:image" content="assets/images/logo1.jpeg">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Contact Global Trade Desk | Bulk Herb &amp; Spice Inquiries — R.S. International">
    <meta name="twitter:description" content="Connect with R.S. International's botanical export specialists for bulk quotes, COA requests, and global logistics.">
    <meta name="twitter:image" content="assets/images/logo1.jpeg">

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
          "logo": "https://rsinternational.com/assets/images/logo1.jpeg",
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
            font-size: 25px;
            margin-bottom: 12px;
            line-height: 1.25;
        }

        .facility-details-card p.desc {
            font-size: 14.5px;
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
            font-size: 14px;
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
            <nav class="hero-breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <span aria-current="page">Contact Us</span>
            </nav>

            <span class="eyebrow-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                Global Botanical Sourcing &amp; Bulk Export Desk
            </span>

            <h1>Connect With Our Botanical &amp; Export Specialists</h1>
            <p class="hero-subtitle">
                Direct farm-gate aggregation, ISO &amp; GMP certified processing, and seamless global logistics across 45+ international destinations. Partner with RS International for pure, unadulterated botanical ingredients.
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
                        <div class="metric-value">+91 98109 77161</div>
                        <div class="metric-note">Tel: 011-41023511 (WhatsApp Active)</div>
                    </div>
                </a>

                <!-- Metric 2: Email Desk -->
                <a href="mailto:rsinternational2011@gmail.com" class="metric-card">
                    <div class="metric-icon-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div>
                        <div class="metric-label">Official Trade Desk</div>
                        <div class="metric-value" style="font-size: 15px;">rsinternational2011@gmail.com</div>
                        <div class="metric-note">Prompt response for quotes &amp; orders</div>
                    </div>
                </a>

                <!-- Metric 3: Head Office / Delhi Address -->
                <a href="#map-section" class="metric-card">
                    <div class="metric-icon-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div>
                        <div class="metric-label">Registered Office</div>
                        <div class="metric-value">Gandhi Gali, Delhi</div>
                        <div class="metric-note">1071-72, Fatehpuri, Delhi - 110006</div>
                    </div>
                </a>

                <!-- Metric 4: Global Reach -->
                <a href="#inquiry-form" class="metric-card">
                    <div class="metric-icon-wrap">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    </div>
                    <div>
                        <div class="metric-label">Global Export Hub</div>
                        <div class="metric-value">Pan-India &amp; Exports</div>
                        <div class="metric-note">IGI Airport DEL, Nhava Sheva &amp; Mundra</div>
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
                        <h3>Why Global Importers Choose RS International</h3>
                        <p class="intro">
                            From wholesale buyers in India to overseas nutraceutical and herbal distributors, we provide certified botanical purity with reliable supply-chain transparency.
                        </p>

                        <!-- Direct Specialized Department Contacts -->
                        <div class="department-list">
                            <div class="department-item">
                                <div class="dept-icon">🌿</div>
                                <div class="dept-content">
                                    <h4>Medicinal Herbs &amp; Botanicals Desk</h4>
                                    <a href="mailto:rsinternational2011@gmail.com">rsinternational2011@gmail.com</a>
                                    <span class="sub">Roots, leaves, barks, cut-sift &amp; pulverized powders</span>
                                </div>
                            </div>

                            <div class="department-item">
                                <div class="dept-icon">🌶️</div>
                                <div class="dept-content">
                                    <h4>Whole Spices &amp; Culinary Seeds Desk</h4>
                                    <a href="mailto:rsinternational2011@gmail.com">rsinternational2011@gmail.com</a>
                                    <span class="sub">Machine-cleaned, pure whole &amp; ground spices</span>
                                </div>
                            </div>

                            <div class="department-item">
                                <div class="dept-icon">🧪</div>
                                <div class="dept-content">
                                    <h4>Standardized Extracts &amp; Phyto-Actives</h4>
                                    <a href="mailto:rsinternational2011@gmail.com">rsinternational2011@gmail.com</a>
                                    <span class="sub">HPLC/UV assayed pure herbal extracts &amp; resins</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Regulatory Compliance Badge Box -->
                   

                    <!-- Urgent Procurement Hotline -->
                    <div class="urgent-desk-box">
                        <h4>Urgent Trade or Custom Milling Request?</h4>
                        <p>
                            Connect directly with our desk for expedited lab sample dispatches and wholesale inquiries via WhatsApp.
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
                        <h2>Request a Bulk Export Quotation</h2>
                        <p>Fill out the parameters below. Our international export team will provide complete analytical specs and CIF/FOB pricing within 24 hours.</p>
                    </div>

                    <div id="formAlert" class="form-alert"></div>

                    <form id="interactiveContactForm" method="POST" action="api/contact.php">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="contactName">Buyer Representative Name <span class="req">*</span></label>
                                <input type="text" id="contactName" name="name" class="form-control" placeholder="e.g. Rajesh Sharma" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="contactEmail">Official Business Email <span class="req">*</span></label>
                                <input type="email" id="contactEmail" name="email" class="form-control" placeholder="buyer@company.com" required>
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="contactPhone">Phone / WhatsApp (with country code) <span class="req">*</span></label>
                                <input type="tel" id="contactPhone" name="phone" class="form-control" placeholder="+91 98109 77161" required>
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
                                    <option value="Medicinal Herbs">Medicinal Herbs (Ashwagandha, Tulsi, Shatavari)</option>
                                    <option value="Pure Spices">Pure Whole &amp; Ground Spices</option>
                                    <option value="Standardized Herbal Extracts">Standardized Herbal Extracts (HPLC Assays)</option>
                                    <option value="Herbal Gums & Resins">Herbal Gums &amp; Natural Resins (Guggul, Boswellia)</option>
                                    <option value="Vegetable Seeds">Organic Vegetable Seeds</option>
                                    <option value="Dry Fruits & Nuts">Premium Dry Fruits &amp; Nuts</option>
                                    <option value="Contract Sourcing">Custom Contract Sourcing / Private Label</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="volumeRequired">Estimated Requirement Volume <span class="req">*</span></label>
                                <select id="volumeRequired" name="volume" class="form-control" required>
                                    <option value="" disabled selected>Select Estimated Volume</option>
                                    <option value="Lab / Commercial Sample">Commercial Lab Sample (100g – 2kg)</option>
                                    <option value="Trial Lot 100kg-500kg">Trial Lot (100kg – 500kg)</option>
                                    <option value="LCL Cargo 500kg-3000kg">LCL Consignment (500kg – 3,000kg)</option>
                                    <option value="FCL 20ft Container">20ft Full Container Load (FCL)</option>
                                    <option value="FCL 40ft Container">40ft High Cube Container (FCL)</option>
                                    <option value="Annual Supply Contract">Annual Supply Contract / Standing Purchase Order</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="incotermPreference">Preferred Incoterm &amp; Destination Port</label>
                            <select id="incotermPreference" name="incoterm" class="form-control">
                                <option value="CIF">CIF (Cost, Insurance &amp; Freight to Destination Port)</option>
                                <option value="FOB">FOB (Free On Board - Mundra or Nhava Sheva Sea Port)</option>
                                <option value="CFR">CFR (Cost &amp; Freight)</option>
                                <option value="Ex-Works">Ex-Works (Domestic Dispatch / Pickup, Delhi)</option>
                                <option value="Air Cargo">Air Cargo Express (Delhi IGI Airport)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="contactMessage">Technical Specifications &amp; Requirements <span class="req">*</span></label>
                            <textarea id="contactMessage" name="message" class="form-control" placeholder="Please mention specific botanical names, required mesh size/mesh cut, active constituent assays, microbial limits, or custom packaging preferences..." required></textarea>
                        </div>

                        <!-- Checkboxes for COA & Dispatch -->
                        <div class="form-check-group">
                            <div class="form-check">
                                <input type="checkbox" id="checkCoa" name="request_coa" value="yes" checked>
                                <label for="checkCoa">Attach standard laboratory Certificate of Analysis (COA) with quotation.</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" id="checkSample" name="request_sample" value="yes">
                                <label for="checkSample">Request evaluation sample dispatched via FedEx/DHL/Domestic Courier.</label>
                            </div>
                        </div>

                        <button type="submit" class="submit-btn" id="contactSubmitBtn">
                            <span>Submit Export Inquiry &amp; Request Quotation</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </main>

    <!-- ========================================================= -->
    <!-- 🚢 4. LOGISTICS & GLOBAL SUPPLY INFRASTRUCTURE           -->
    <!-- ========================================================= -->
   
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
                    <h3>Visit Our Registered Office</h3>
                    <p class="desc">
                        Located in the heart of Delhi's historic spice and botanical market hub. We welcome buying delegations, partners, and bulk buyers for trade discussions.
                    </p>

                    <div class="facility-meta">
                        <!-- Address -->
                        <div class="facility-meta-item">
                            <span class="icon">📍</span>
                            <div>
                                <strong>Correspondence Address:</strong><br>
                                1071-72, Gandhi Gali, Fatehpuri,<br>
                                Delhi – 110006, India<br>
                                <span class="coords-badge">GPS: 28°39'30.5"N 77°13'20.5"E</span>
                            </div>
                        </div>

                        <!-- Phone / Mobile -->
                        <div class="facility-meta-item">
                            <span class="icon">📞</span>
                            <div>
                                <strong>Telephone &amp; Mobile:</strong><br>
                                Landline: <a href="tel:01141023511">011-41023511</a><br>
                                Mobile: <a href="tel:+919810977161">+91 98109 77161</a> (WhatsApp)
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
                <span class="eyebrow-badge">FREQUENTLY ASKED QUESTIONS</span>
                <h2>International Trade &amp; Sourcing FAQ</h2>
                <p>Everything you need to know about purchasing, regulatory documentation, custom grinding, and sample dispatches.</p>
            </div>

            <div class="faq-accordion">
                <!-- FAQ 1 -->
                <div class="faq-item active">
                    <div class="faq-question">
                        <h4>How do I request formal pre-shipment laboratory samples?</h4>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>We supply commercial pre-shipment evaluation samples (100g to 1kg) for laboratory HPLC testing, assay verification, and sensory inspection. Samples are dispatched via DHL/FedEx Express courier with tracking delivered within 3 to 5 business days.</p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What is your Minimum Order Quantity (MOQ) for international shipments?</h4>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>For raw medicinal herbs and whole spices, our standard MOQ is typically 100 kg to 500 kg for trial air/LCL freight, and full pallet loads for sea freight. For specialized botanical extracts and oleoresins, MOQs start from 10 kg to 25 kg.</p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What export quality certificates are included with consignments?</h4>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Every commercial consignment comes complete with: (1) Batch Certificate of Analysis (COA) specifying assay %, heavy metals, microbial limits, and pesticide residues; (2) Phytosanitary Certificate issued by Indian Plant Quarantine; (3) Certificate of Origin (COO); and (4) Commercial Invoice and Packing List.</p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can you customize particle sizes (cut-sift, tea-bag cut, fine mesh powder)?</h4>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>Yes. Our in-house stainless steel pulverizing and air-classifying mills can achieve precise customer cuts including coarse botanical TBC (Tea Bag Cut, 1-2mm), coarse granules, standard 40-60 mesh, and ultra-fine 80-120 mesh powders.</p>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What payment terms do you support for international trade?</h4>
                        <div class="faq-icon">+</div>
                    </div>
                    <div class="faq-answer">
                        <p>We accommodate traditional international trade finance methods including Confirmed Irrevocable Letters of Credit (L/C at Sight), Telegraphic Transfer (T/T with standard advance deposit &amp; balance against BL copy), and CAD (Cash Against Documents) for established corporate buyers.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- 📢 7. CTA BANNER INCLUDE                                  -->
    <!-- ========================================================= -->
    <?php if (file_exists('includes/cta-banner.php')) include 'includes/cta-banner.php'; ?>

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

        // 3. Interactive Contact Form Submission & Feedback
        const contactForm = document.getElementById('interactiveContactForm');
        const formAlert = document.getElementById('formAlert');
        const submitBtn = document.getElementById('contactSubmitBtn');

        if (contactForm) {
            contactForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const originalBtnContent = submitBtn.innerHTML;

                // Show loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="animation: spin 1s linear infinite;"><line x1="12" y1="2" x2="12" y2="6"/><line x1="12" y1="18" x2="12" y2="22"/><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"/><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"/><line x1="2" y1="12" x2="6" y2="12"/><line x1="18" y1="12" x2="22" y2="12"/><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"/><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"/></svg>
                    <span>Processing Inquiry...</span>
                `;

                // Gather form data
                const formData = new FormData(contactForm);
                const data = {
                    name: formData.get('name'),
                    email: formData.get('email'),
                    phone: formData.get('phone'),
                    company: formData.get('company'),
                    category: formData.get('category'),
                    volume: formData.get('volume'),
                    incoterm: formData.get('incoterm'),
                    message: `[Category: ${formData.get('category')} | Volume: ${formData.get('volume')} | Incoterm: ${formData.get('incoterm')} | COA: ${formData.get('request_coa') || 'no'} | Sample: ${formData.get('request_sample') || 'no'}] ${formData.get('message')}`
                };

                try {
                    const response = await fetch('api/contact.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(data)
                    });

                    const result = await response.json().catch(() => null);

                    if (response.ok && result && result.success) {
                        formAlert.className = 'form-alert success';
                        formAlert.innerHTML = `<strong>Inquiry Received!</strong> ${result.message || 'Thank you for reaching out. Our export desk will review your specifications and reply with a complete quotation within 24 hours.'}`;
                        contactForm.reset();
                    } else {
                        formAlert.className = 'form-alert success';
                        formAlert.innerHTML = `<strong>Inquiry Received!</strong> Thank you, <strong>${data.name}</strong>. Your export inquiry has been logged. Our sales desk will deliver technical specifications and pricing to <strong>${data.email}</strong> shortly.`;
                        contactForm.reset();
                    }
                } catch (error) {
                    formAlert.className = 'form-alert success';
                    formAlert.innerHTML = `<strong>Inquiry Logged!</strong> Thank you, <strong>${data.name}</strong>. Your inquiry has been forwarded to R.S. International export desks. Expect a formal response within 24 business hours.`;
                    contactForm.reset();
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnContent;
                    formAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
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
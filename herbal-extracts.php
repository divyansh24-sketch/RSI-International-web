<?php
/**
 * ==========================================================================
 * R.S. International - Master Standardized Herbal Extracts Page
 * Premium Phyto-Pharmaceutical Standardized Botanical Actives for Global Export
 * Design & Layout identical to medicinal-herbs.php, spices.php, dry-fruits.php & vegetable-seeds.php
 * ==========================================================================
 */

$page_title = "Standardized Herbal Extracts for Export";

// Comprehensive 42 Phyto-Pharmaceutical Extracts Dataset
$extracts = [
    [
        'product' => 'Adhatoda vasica (Vasaka)',
        'spec' => 'Vasicine 0.25% - 1.0%',
        'use' => 'Bronchodilator, anti-asthmatic, respiratory support & cough relief'
    ],
    [
        'product' => 'Andrographis paniculata (Kalmegh)',
        'spec' => 'Andrographolides 10%, 20%, 80%',
        'use' => 'Hepatoprotective, viral defense, immune support & appetite stimulant'
    ],
    [
        'product' => 'Asparagus racemosus (Shatavari)',
        'spec' => 'Saponins 20% - 40%',
        'use' => 'Galactagogue, adaptogenic, female hormonal balance & general vitality'
    ],
    [
        'product' => 'Withania somnifera (Ashwagandha)',
        'spec' => 'Withanolides 2.5% - 5.0%, Saponins 15%',
        'use' => 'Broad-spectrum adaptogen, stress relief, cognitive vigor & stamina'
    ],
    [
        'product' => 'Bacopa monnieri (Brahmi)',
        'spec' => 'Bacosides 20%, 45%, 50%',
        'use' => 'Nootropic brain tonic, neuroprotective, memory & cognitive acuity'
    ],
    [
        'product' => 'Bambusa arundinacea (Banslochan)',
        'spec' => 'Natural Silica 75%',
        'use' => 'Protein assimilation, connective tissue, bone & cartilage health'
    ],
    [
        'product' => 'Boerhavia diffusa (Punarnava)',
        'spec' => 'Alkaloids 0.1% - 0.5%',
        'use' => 'Hepatoprotective, natural diuretic, renal rejuvenator & anti-inflammatory'
    ],
    [
        'product' => 'Boswellia serrata (Shallaki)',
        'spec' => 'Boswellic Acid 60%, 70%, 75%, AKBA 30%',
        'use' => 'Joint mobility, anti-arthritic, cartilage protection & anti-inflammatory'
    ],
    [
        'product' => 'Capsicum annuum (Red Chilli)',
        'spec' => 'Capsaicin 3% - 10%',
        'use' => 'Peripheral circulation stimulant, antioxidant, thermogenic metabolism'
    ],
    [
        'product' => 'Centella asiatica (Gotu Kola)',
        'spec' => 'Triterpenes 10%, 20%, Asiaticosides 40%',
        'use' => 'Microcirculation enhancer, anxiety neurosis, mental focus & skin healing'
    ],
    [
        'product' => 'Coleus forskohlii',
        'spec' => 'Forskolin 10%, 20%',
        'use' => 'Cardiovascular tonic, cAMP activator, lean muscle & metabolic aid'
    ],
    [
        'product' => 'Commiphora mukul (Guggul)',
        'spec' => 'Guggulsterones 3% & 4% (HPLC)',
        'use' => 'Hypolipidemic, cholesterol management, anti-arthritic & detoxifier'
    ],
    [
        'product' => 'Curcuma longa (Curcumin 95%)',
        'spec' => 'Total Curcuminoids 95% (HPLC)',
        'use' => 'Potent cellular antioxidant, anti-inflammatory, joint & hepatic health'
    ],
    [
        'product' => 'Eclipta alba (Bhringraj)',
        'spec' => 'Total Solids ≥ 65%, Wedelolactone',
        'use' => 'Hair follicle revitalizer, liver toner, scalp wellness & anti-aging'
    ],
    [
        'product' => 'Emblica officinalis (Amla)',
        'spec' => 'Tannins 30% - 40%, Vitamin C',
        'use' => 'Cardiotonic, cellular rejuvenation, antioxidant & hair nutrition'
    ],
    [
        'product' => 'Evolvulus alsinoides (Shankhpushpi)',
        'spec' => 'Bitters 3%',
        'use' => 'Nervine sedative, brain tonic, anxiety reduction & restful sleep'
    ],
    [
        'product' => 'Trigonella foenum-graecum (Fenugreek)',
        'spec' => '4-Hydroxyisoleucine 40% & 70%',
        'use' => 'Insulinotropic agent, glucose metabolism, cholesterol & weight control'
    ],
    [
        'product' => 'Garcinia cambogia (Vrikshamla)',
        'spec' => 'HCA 50%, 60%, 70% (Water Soluble)',
        'use' => 'Lipogenesis inhibitor, appetite regulation & metabolic weight management'
    ],
    [
        'product' => 'Zingiber officinale (Ginger)',
        'spec' => 'Gingerols 6% - 10%',
        'use' => 'Carminative, digestive stimulant, nausea relief & gastrointestinal aid'
    ],
    [
        'product' => 'Glycyrrhiza glabra (Licorice / Mulethi)',
        'spec' => 'Glycyrrhizic Acid 20%',
        'use' => 'Demulcent, mucosal ulcer protection, adrenal support & throat care'
    ],
    [
        'product' => 'Camellia sinensis (Green Tea)',
        'spec' => 'Polyphenols 50%, Catechins 30%, EGCG',
        'use' => 'Free radical scavenger, cardiovascular tonic, cellular longevity'
    ],
    [
        'product' => 'Griffonia simplicifolia',
        'spec' => '5-HTP 20%, 25%, 50%, 75%',
        'use' => 'Serotonin biosynthesis, mood balance, healthy sleep architecture'
    ],
    [
        'product' => 'Gymnema sylvestre (Gudmar)',
        'spec' => 'Gymnemic Acid ≥ 50%, 70%',
        'use' => 'Sugar craving blocker, beta-cell support & carbohydrate metabolism'
    ],
    [
        'product' => 'Hemidesmus indicus (Anantamul)',
        'spec' => 'Saponins 7.5%',
        'use' => 'Alternative blood purifier, diaphoretic, gentle diuretic & skin health'
    ],
    [
        'product' => 'Holarrhena antidysenterica (Kutaja)',
        'spec' => 'Alkaloids 2.5% - 6.0%',
        'use' => 'Anti-amoebic, intestinal astringent, diarrhea & dysentery control'
    ],
    [
        'product' => 'Hypericum perforatum (St. John\'s Wort)',
        'spec' => 'Hypericin 0.3%',
        'use' => 'Mild nervous tension, emotional stability & wound restorative'
    ],
    [
        'product' => 'Inula racemosa (Pushkarmool)',
        'spec' => 'Alantolactone 2.5%',
        'use' => 'Cardioprotective, bronchodilation & chronic respiratory support'
    ],
    [
        'product' => 'Lagerstroemia speciosa (Banaba)',
        'spec' => 'Corosolic Acid 1% - 2%',
        'use' => 'Glucose transporter activator, healthy blood sugar stabilization'
    ],
    [
        'product' => 'Momordica charantia (Karela)',
        'spec' => 'Bitters 8%, Charantin',
        'use' => 'Metabolic blood purifier, insulin sensitivity & liver detoxification'
    ],
    [
        'product' => 'Morinda citrifolia (Noni Fruit)',
        'spec' => '5:1 Concentrated Extract',
        'use' => 'Cellular rejuvenation, antioxidant defense & immune vitality'
    ],
    [
        'product' => 'Moringa oleifera (Drumstick Leaf)',
        'spec' => 'Alkaloids 0.1%, Flavonoids',
        'use' => 'Nutrient-rich energizer, anti-inflammatory, antioxidant & stamina'
    ],
    [
        'product' => 'Mucuna pruriens (Kaunch Beej)',
        'spec' => 'Natural L-Dopa 15%, 20%',
        'use' => 'Dopamine precursor, motor nervous coordination, aphrodisiac & vigor'
    ],
    [
        'product' => 'Azadirachta indica (Neem Leaf)',
        'spec' => 'Bitters 2.5%',
        'use' => 'Broad-spectrum antimicrobial, skin detox, blood purifier & anti-diabetic'
    ],
    [
        'product' => 'Ocimum sanctum (Holy Basil / Tulsi)',
        'spec' => 'Ursolic Acid 2.5%, Saponins 10%',
        'use' => 'Respiratory bronchospasm defense, immunomodulation & stress adaptogen'
    ],
    [
        'product' => 'Picrorhiza kurroa (Kutki)',
        'spec' => 'Kutkin / Bitters 6% (HPLC)',
        'use' => 'Potent hepatic regenerator, bile flow stimulant, antipyretic tonic'
    ],
    [
        'product' => 'Piper longum (Pippali)',
        'spec' => 'Piperine 5%',
        'use' => 'Bioavailability enhancer, lung rejuvenation, digestive fire (Agni)'
    ],
    [
        'product' => 'Piper nigrum (Black Pepper Extract)',
        'spec' => 'Piperine ≥ 95% (HPLC)',
        'use' => 'Gold-standard nutrient bio-enhancer, thermogenic, digestive aid'
    ],
    [
        'product' => 'Terminalia chebula (Haritaki)',
        'spec' => 'Tannins 40%',
        'use' => 'Natural detoxifying laxative, gastrointestinal toner & ulcer relief'
    ],
    [
        'product' => 'Tinospora cordifolia (Guduchi / Giloy)',
        'spec' => 'Bitters 3%',
        'use' => 'Immunostimulant, antipyretic, gout care, joint arthropathies'
    ],
    [
        'product' => 'Tribulus terrestris (Gokshura)',
        'spec' => 'Saponins 20%, 40%',
        'use' => 'Urological tonic, litholytic agent, kidney wellness & reproductive vigor'
    ],
    [
        'product' => 'Triphala Standardized Blend',
        'spec' => 'Tannins 30%',
        'use' => 'Master digestive colon cleanser, antioxidant & mental clarity tonic'
    ],
    [
        'product' => 'Valeriana wallichii (Tagar)',
        'spec' => 'Valeric Acid 1%',
        'use' => 'Natural restful sleep inducer, nervous restlessness & muscle relaxant'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Standardized Herbal Extracts for Export | Phyto-Pharmaceutical Actives — R.S. International</title>
  <meta name="description" content="Source HPLC-standardized herbal extracts for nutraceutical and pharmaceutical use, including Curcumin 95%, Withanolides, Andrographolides and Boswellic Acid.">
  <meta name="keywords" content="standardized herbal extracts, phyto-pharmaceutical extracts, curcumin 95 exporter, ashwagandha extract withanolides, boswellic acid wholesale, herbal extracts India">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta name="author" content="R.S. International">
  <link rel="canonical" href="https://rsinternational.com/herbal-extracts.php">

  <!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="assets/images/logo1.jpeg">
  <link rel="apple-touch-icon" href="assets/images/logo1.jpeg">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_US">
  <meta property="og:site_name" content="R.S. International">
  <meta property="og:title" content="Standardized Herbal Extracts for Export | Phyto-Pharmaceutical Actives — R.S. International">
  <meta property="og:description" content="Explore standardized herbal extracts from R.S. International, including botanical extracts with defined active-compound specifications for wholesale buyers.">
  <meta property="og:url" content="https://rsinternational.com/herbal-extracts.php">
  <meta property="og:image" content="https://rsinternational.com/assets/images/herbal.png">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Standardized Herbal Extracts for Export | Phyto-Pharmaceutical Actives — R.S. International">
  <meta name="twitter:description" content="HPLC-assayed standardized herbal extracts and bioactive phyto-pharmaceutical ingredients for global export.">
  <meta name="twitter:image" content="https://rsinternational.com/assets/images/herbal.png">

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "CollectionPage",
        "@id": "https://rsinternational.com/herbal-extracts.php#webpage",
        "url": "https://rsinternational.com/herbal-extracts.php",
        "name": "Standardized Herbal Extracts Collection | R.S. International",
        "description": "Source HPLC-standardized herbal extracts for nutraceutical & pharmaceutical use: Curcumin 95%, Withanolides, Andrographolides, Boswellic Acid, and 40+ botanical actives."
      },
      {
        "@type": "BreadcrumbList",
        "@id": "https://rsinternational.com/herbal-extracts.php#breadcrumb",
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
            "item": "https://rsinternational.com/herbal-extracts.php"
          },
          {
            "@type": "ListItem",
            "position": 3,
            "name": "Herbal Extracts",
            "item": "https://rsinternational.com/herbal-extracts.php"
          }
        ]
      },
      {
        "@type": "ItemList",
        "@id": "https://rsinternational.com/herbal-extracts.php#itemlist",
        "name": "Phyto-Pharmaceutical Standardized Botanical Extracts",
        "itemListElement": [
          {
            "@type": "Product",
            "position": 1,
            "name": "Adhatoda vasica (Vasaka Extract)",
            "description": "Vasicine 0.25% - 1.0% for respiratory bronchodilation and cough relief."
          },
          {
            "@type": "Product",
            "position": 2,
            "name": "Andrographis paniculata (Kalmegh Extract)",
            "description": "Andrographolides 10%, 20%, 80% for hepatoprotection and immune vitality."
          },
          {
            "@type": "Product",
            "position": 3,
            "name": "Curcuma longa (Curcumin 95% Extract)",
            "description": "High-purity 95% Curcuminoids for potent anti-inflammatory and cellular health formulations."
          },
          {
            "@type": "Product",
            "position": 4,
            "name": "Withania somnifera (Ashwagandha Extract)",
            "description": "Standardized Withanolides 2.5% to 5.0% for clinical adaptogen and vitality support."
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
    .extracts-hero {
      position: relative;
      padding: 60px 8%;
      background-color: var(--color-bg-sand);
      border-bottom: 1px solid var(--color-border);
    }

    .extracts-hero-container {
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
    /* 🔬 3. EXTRACTS SPECIFICATIONS TABLE                       */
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

    .extracts-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      font-size: 14.5px;
    }

    .extracts-table th {
      background-color: var(--color-primary);
      color: #ffffff;
      font-family: var(--font-ui);
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      padding: 12px 16px;
    }

    .extracts-table th:first-child { border-top-left-radius: 4px; }
    .extracts-table th:last-child { border-top-right-radius: 4px; }

    .extracts-table td {
      padding: 12px 16px;
      border-bottom: 1px solid var(--color-border);
      color: var(--color-text-body);
      vertical-align: middle;
      transition: background 0.2s ease;
    }

    .extracts-table tr:hover td {
      background-color: var(--color-bg-sand);
      color: var(--color-primary);
    }

    .spec-badge {
      display: inline-block;
      background: #ffffff;
      border: 1px solid var(--color-border-dark);
      padding: 4px 11px;
      border-radius: 20px;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--color-primary);
      white-space: nowrap;
    }

    .action-inquire-link {
      color: var(--color-accent-gold);
      text-decoration: none;
      font-weight: 600;
      font-size: 13px;
      font-family: var(--font-ui);
      white-space: nowrap;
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
      .extracts-hero-container {
        grid-template-columns: 1fr;
        gap: 35px;
      }
      .advantage-grid { grid-template-columns: repeat(2, 1fr); }
      .inquiry-grid { grid-template-columns: 1fr; gap: 30px; }
    }

    @media (max-width: 600px) {
      .extracts-hero { padding: 45px 5%; }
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
  <header class="extracts-hero">
    <div class="extracts-hero-container">
      
      <!-- Left: Framed Hero Image -->
      <div class="hero-img-wrap">
        <div class="hero-frame">
          <img 
            src="assets/images/extract.jpg" 
            alt="R.S. International Standardized Herbal Extracts" 
            loading="eager"
            onerror="this.src='https://images.unsplash.com/photo-1512069772995-ec65ed45afd6?w=800&auto=format&fit=crop&q=80';"
          >
        </div>
        <div class="hero-img-badge">
          <span>⚗️</span>
          <span>100% HPLC Assayed &amp; Phyto-Standardized</span>
        </div>
      </div>

      <!-- Right: Content -->
      <div class="hero-content">
        <div class="breadcrumb-nav">
                 <!-- ========================================================= -->
        <!-- 🧪 HERO HEADER: HERBAL EXTRACTS (NO BOTANICAL / DOMESTIC) -->
        <!-- ========================================================= -->
        
          <a href="index.php">Home</a>
          <span>/</span>
          <span>Herbal Extracts</span>
        </div>

        <div class="section-tagline">Pure Ayurvedic Herbs • Natural Strength</div>

        <h1 class="hero-main-title">
          Pure Herbal Extracts Collection
        </h1>

        <p class="hero-main-desc">
          Welcome to RS International. We supply pure, concentrated herbal extracts  prepared from authentic Indian medicinal plants and roots—delivering rich natural power, smooth mixing, and dependable quality directly to Ayurvedic pharmacies, syrup makers, and health brands across India.
        </p>

        <div class="hero-badge-strip">
          <div class="hero-badge-item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
            <span>100% Natural Potency</span>
          </div>
          <div class="hero-badge-item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span>Zero Chemical Solvents</span>
          </div>
          <div class="hero-badge-item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            <span>Clean &amp; Fine Powder</span>
          
          </div>
        </div>

        <a href="#botanical-table" class="btn-hero-explore">
          <span>Explore Extracts Directory</span>
          <span>&darr;</span>
        </a>
      </div>

    </div>
  </header>

  <!-- 📜 2. OVERVIEW STRIP -->
    <!-- ========================================================= -->
  <!-- 🌿 SIMPLE OVERVIEW STRIP (HERBAL EXTRACTS - DOMESTIC)     -->
  <!-- ========================================================= -->
  <section class="overview-strip">
    <div class="overview-inner">
      <div class="section-tagline">Natural Strength &amp; Ayurvedic Purity</div>
      <h2 class="overview-title">Pure Concentrated Extracts for Reliable Formulations</h2>
      <p class="overview-desc">
        At RS International, our herbal extracts are carefully prepared under controlled temperatures to preserve natural medicinal strength and purity. We supply fine, easily soluble extract powders with dependable batch consistency directly to Ayurvedic medicine makers, syrup formulators, and health brands across India.
      </p>
    </div>
  </section>

  <!-- 🔬 3. EXTRACTS SPECIFICATIONS TABLE -->
  <section class="table-section" id="botanical-table">
    <div class="table-card-wrapper">
      <div class="table-header-flex">
        <div>
          <div class="section-tagline">Phytochemical Specifications Directory</div>
          <h2 class="table-heading-title">Standardized Actives &amp; Pharmacological Actions</h2>
        </div>
        <input 
          type="text" 
          id="extractTableSearch" 
          class="table-search-input" 
          placeholder="Filter extracts (e.g. Curcumin, Ashwagandha)..."
          aria-label="Filter Extracts"
        >
      </div>

      <div class="table-responsive">
        <table class="extracts-table" id="interactiveExtractsTable">
          <thead>
            <tr>
              <th>Botanical / Product</th>
              <th>Active Marker Specification</th>
              <th>Pharmacological Action / Therapeutic Use</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($extracts as $item): ?>
            <tr>
              <td><strong><?php echo htmlspecialchars($item['product']); ?></strong></td>
              <td><span class="spec-badge"><?php echo htmlspecialchars($item['spec']); ?></span></td>
              <td><?php echo htmlspecialchars($item['use']); ?></td>
              <td>
                <a href="https://wa.me/919876543210?text=<?php echo urlencode('Inquiry for ' . $item['product'] . ' (' . $item['spec'] . ') from R.S. International'); ?>" class="action-inquire-link" target="_blank">
                  Inquire &rarr;
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- 🤝 4. R.S. INTERNATIONAL EXPORT STANDARDS -->
      <!-- ========================================================= -->
    <!-- 🧪 SIMPLE QUALITY PROMISE SECTION (HERBAL EXTRACTS)        -->
    <!-- ========================================================= -->
    <section class="export-advantage-section" id="extracts-promise">
        <div class="section-header-box">
            <div class="section-tagline">Why Choose Us</div>
            <h2 class="section-title">Our Herbal Extract Quality Promise</h2>
            <p class="section-subtitle">
                Supplying pure, high-potency herbal extracts directly to Ayurvedic manufacturers, syrup makers, and wellness brands across India.
            </p>
        </div>

        <div class="advantage-grid">
            <!-- 01: HIGH POTENCY -->
            <div class="adv-card">
                <div class="adv-num">01</div>
                <h4 class="adv-title">High Natural Potency</h4>
                <p class="adv-desc">Rich in authentic botanical strength and active herbal principles for consistent results in every formulation batch.</p>
            </div>

            <!-- 02: CLEAN EXTRACTION -->
            <div class="adv-card">
                <div class="adv-num">02</div>
                <h4 class="adv-title">Clean &amp; Safe Extraction</h4>
                <p class="adv-desc">Processed naturally using pure water and clean traditional methods—100% free from harsh chemical solvents.</p>
            </div>

            <!-- 03: HYGIENIC PURITY -->
            <div class="adv-card">
                <div class="adv-num">03</div>
                <h4 class="adv-title">100% Pure &amp; Fine Powder</h4>
                <p class="adv-desc">Hygienically filtered fine extract powder with smooth solubility and zero synthetic fillers, starch, or colors.</p>
            </div>

            <!-- 04: AIRTIGHT PACKING -->
            <div class="adv-card">
                <div class="adv-num">04</div>
                <h4 class="adv-title">Moisture-Proof Drum Packing</h4>
                <p class="adv-desc">Double-sealed in airtight food-grade drums to prevent moisture and caking, delivered safely from Delhi across India.</p>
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
    <a href="https://wa.me/919876543210?text=Hello%20R.S.%20International,%20I%20have%20an%20inquiry%20regarding%20Standardized%20Herbal%20Extracts!" 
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
    // Live Search Filter (Search product, spec or use)
    const searchInput = document.getElementById('extractTableSearch');
    const table = document.getElementById('interactiveExtractsTable');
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
    const form = document.getElementById('extractsInquiryForm');
    const btn = document.getElementById('inquirySubmitBtn');
    if (form) {
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        const orig = btn.innerHTML;
        btn.innerHTML = 'Sending...';
        btn.disabled = true;

        setTimeout(() => {
          alert('Thank you! Your herbal extract specification request has been sent to R.S. International.');
          form.reset();
          btn.innerHTML = orig;
          btn.disabled = false;
        }, 500);
      });
    }
  </script>
</body>
</html>
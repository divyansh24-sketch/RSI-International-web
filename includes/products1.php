<!-- ========================================================= -->
<!-- 🔍 ON-PAGE SEO: STRUCTURED DATA (JSON-LD ITEMLIST SCHEMA) -->
<!-- ========================================================= -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "R.S. International Botanical & Herbal Product Collections",
  "description": "Export-grade organic medicinal herbs, standardized phyto-extracts, authentic Indian spices, sun-dried dry fruits, natural resins, and heirloom seeds.",
  "numberOfItems": 7,
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Medicinal Herbs",
      "description": "Certified organic Ashwagandha, Krishna Tulsi, Giloy, Shatavari and Himalayan whole herbs.",
      "url": "https://www.rsinternational.com/medicinal-herbs.php",
      "image": "assets/images/herbs.jpg"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Standardized Herbal Extracts",
      "description": "HPLC and UV assayed phyto-pharmaceutical active extracts, bio-compounds, and natural distillates.",
      "url": "https://www.rsinternational.com/herbal-extracts.php",
      "image": "assets/images/herbal copy.jpg"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Pure Indian Spices",
      "description": "Sun-dried Lakadong turmeric, Alleppey green cardamom, Malabar black pepper, and whole ground spices.",
      "url": "https://www.rsinternational.com/spices.php",
      "image": "assets/images/spices.jpg"
    },
    {
      "@type": "ListItem",
      "position": 4,
      "name": "Premium Dry Fruits & Nuts",
      "description": "High-grade Kashmiri walnuts, Mamra almonds, organic raisins, pistachios, and dried berries.",
      "url": "https://www.rsinternational.com/dry-fruits.php",
      "image": "assets/images/dry-fruits.jpg"
    },
    {
      "@type": "ListItem",
      "position": 5,
      "name": "Herbal Gums & Natural Resins",
      "description": "Purified pharmaceutical-grade Shuddh Guggul, Boswellia serrata, Gum Acacia, and tragacanth.",
      "url": "https://www.rsinternational.com/herbal-gums.php",
      "image": "assets/images/gums.jpg"
    },
    {
      "@type": "ListItem",
      "position": 6,
      "name": "Organic Vegetable Seeds",
      "description": "Non-GMO certified heirloom vegetable seeds, microgreen varieties, and high-yield open-pollinated cultivars.",
      "url": "https://www.rsinternational.com/vegetable-seeds.php",
      "image": "assets/images/vegetable.jpg"
    },
    {
      "@type": "ListItem",
      "position": 7,
      "name": "Pure Essential Oils",
      "description": "100% pure therapeutic grade steam-distilled essential oils and botanical aromatic extracts.",
      "url": "https://www.rsinternational.com/essential-oils.php",
      "image": "assets/images/essential-oils.jpg"
    }
  ]
}
</script>

<style>
    /* ========================================================= */
    /* 🌿 1. COMPACT PRODUCT COLLECTION SECTION                  */
    /* ========================================================= */
    .product-collection-section {
        background-color: #f8f6f0;
        padding: 56px 6%;
        text-align: center;
        position: relative;
        border-top: 1px solid #eae5db;
        border-bottom: 1px solid #eae5db;
    }

    /* ========================================================= */
    /* ✍️ 2. COMPACT & SEO-OPTIMIZED HEADER                      */
    /* ========================================================= */
    .prod-header-box {
        max-width: 760px;
        margin: 0 auto 34px auto;
    }

    .prod-tagline {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 11.5px;
        letter-spacing: 2.5px;
        color: #8c7348;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 8px;
    }
    .prod-tagline::before,
    .prod-tagline::after {
        content: '';
        display: inline-block;
        width: 26px;
        height: 1px;
        background: #8c7348;
        opacity: 0.8;
    }

    .prod-heading {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(28px, 3.2vw, 40px);
        color: #1e3827;
        margin-bottom: 10px;
        font-weight: 600;
        letter-spacing: -0.4px;
        line-height: 1.25;
        text-transform: none !important;
    }

    .prod-desc {
        font-family: 'Hind', sans-serif;
        font-size: 16px;
        color: #4f6354;
        margin: 0 auto;
        font-weight: 400;
        line-height: 1.6;
    }

    /* ========================================================= */
    /* 🎴 3. 3-CARDS PER ROW GRID (1 LINE MEIN 3 CARDS)          */
    /* ========================================================= */
    .prod-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr); /* Exactly 3 cards per row */
        gap: 24px;
        max-width: 1240px;
        margin: 0 auto;
    }

    .prod-card {
        display: flex;
        flex-direction: column;
        background: #faf8f3;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #eae5db;
        box-shadow: 0 4px 14px rgba(30, 56, 39, 0.04);
        text-align: left;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease, background 0.3s ease;
        position: relative;
    }

    .prod-card-link {
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        height: 100%;
        width: 100%;
    }

    .prod-card:hover {
        transform: translateY(-5px);
        border-color: #d6ccbe;
        box-shadow: 0 12px 28px rgba(30, 56, 39, 0.09);
        background: #ffffff;
    }

    /* 📸 Responsive Image Container with Zero Cumulative Layout Shift (CLS) */
    .prod-img-box {
        position: relative;
        width: 100%;
        height: 205px;
        overflow: hidden;
        background-color: #ede8df;
    }

    .prod-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .prod-card:hover .prod-img {
        transform: scale(1.05);
    }

    /* Minimal Botanical Category Badge */
    .card-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(248, 246, 240, 0.95);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        color: #8c7348;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.6px;
        padding: 4px 10px;
        border-radius: 4px;
        border: 1px solid rgba(140, 115, 72, 0.25);
        text-transform: uppercase;
        z-index: 2;
    }

    /* Card Text & Meta Details */
    .prod-details {
        padding: 20px 20px 22px 20px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .prod-card h3 {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 20px;
        color: #1e3827;
        font-weight: 600;
        margin-bottom: 6px;
        transition: color 0.25s ease;
        text-transform: none !important;
        line-height: 1.3;
    }

    .prod-card:hover h3 {
        color: #8c7348;
    }

    .prod-card p {
        font-family: 'Hind', sans-serif;
        font-size: 14px;
        color: #55685a;
        line-height: 1.5;
        margin-bottom: 14px;
        flex-grow: 1;
    }

    /* On-Page SEO Accessible CTA Anchor Link */
    .prod-view-link {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        font-weight: 700;
        color: #8c7348;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: gap 0.25s ease, color 0.25s ease;
        margin-top: auto;
    }

    .prod-card:hover .prod-view-link {
        gap: 10px;
        color: #1e3827;
    }

    /* ========================================================= */
    /* 📱 RESPONSIVE BREAKPOINTS (TABLET & MOBILE)               */
    /* ========================================================= */
    @media (max-width: 1024px) {
        .prod-grid {
            grid-template-columns: repeat(2, 1fr); /* Tablets: 2 cards per row */
            gap: 20px;
        }
        .product-collection-section {
            padding: 45px 5%;
        }
    }

    @media (max-width: 640px) {
        .prod-grid {
            grid-template-columns: 1fr; /* Mobile: 1 card per row */
            gap: 18px;
        }
        .product-collection-section {
            padding: 38px 16px;
        }
        .prod-img-box {
            height: 190px;
        }
        .prod-heading {
            font-size: 27px;
        }
        .prod-desc {
            font-size: 15px;
        }
    }
</style>

<!-- ========================================================= -->
<!-- 🌿 SEMANTIC HTML5 PRODUCT COLLECTION (MICRODATA ENABLED)  -->
<!-- ========================================================= -->
<section class="product-collection-section" id="prodCollectionSec" aria-labelledby="prodCollectionHeading" itemscope itemtype="https://schema.org/ItemList">
    
    <!-- Header SEO Area -->
    <div class="prod-header-box">
        <span class="prod-tagline">PURE HERBAL HARVEST</span>
        <h2 class="prod-heading" id="prodCollectionHeading" itemprop="name">Pure Medicinal Herbs, Spices &amp; Dry Fruits</h2>
       <p class="prod-desc" itemprop="description">
    Explore RS International's quality product range: pure Ayurvedic herbs, natural extracts, authentic spices, sun-dried dry fruits, and rare natural resins.
</p>
    </div>

    <!-- 3-Cards Per Row Grid -->
    <div class="prod-grid">
        
        <!-- ================= CARD 1: MEDICINAL HERBS ================= -->
        <article class="prod-card" itemprop="itemListElement" itemscope itemtype="https://schema.org/Product">
            <a href="medicinal-herbs.php" class="prod-card-link" aria-label="Explore pure organic medicinal herbs collection including Ashwagandha, Tulsi and Giloy">
                <div class="prod-img-box">
                    <img 
                        src="assets/images/herbs.jpg" 
                        alt="Bulk Organic Medicinal Herbs - Ashwagandha, Tulsi, Giloy and Ayurvedic Roots" 
                        class="prod-img" 
                        loading="lazy" 
                        decoding="async"
                        width="400" 
                        height="205"
                        itemprop="image"
                        onerror="this.src='https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&auto=format&fit=crop&q=80'"
                    >
                    <span class="card-badge">Wild Harvest</span>
                </div>
                <div class="prod-details">
                    <h3 itemprop="name">Medicinal Herbs</h3>
                    <p itemprop="description">Nagori Ashwagandha, Krishna Tulsi, Neem-grown Giloy, Shatavari roots &amp; whole raw botanicals.</p>
                    <span class="prod-view-link">Explore Collection <span aria-hidden="true">→</span></span>
                </div>
            </a>
        </article>

        <!-- ================= CARD 2: STANDARDIZED HERBAL EXTRACTS ================= -->
        <article class="prod-card" itemprop="itemListElement" itemscope itemtype="https://schema.org/Product">
            <a href="herbal-extracts.php" class="prod-card-link" aria-label="Explore standardized herbal extracts and phytochemical active concentrates">
                <div class="prod-img-box">
                    <img 
                        src="assets/images/herbal1.png" 
                        alt="Standardized Herbal Extracts and Phyto-Pharmaceutical Concentrates" 
                        class="prod-img" 
                        loading="lazy" 
                        decoding="async"
                        width="400" 
                        height="205"
                        itemprop="image"
                        onerror="this.src='https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=700&auto=format&fit=crop&q=80'"
                    >
                    <span class="card-badge">Concentrates</span>
                </div>
                <div class="prod-details">
                    <h3 itemprop="name">Herbal Extracts</h3>
                    <p itemprop="description">Pure and natural herbal extracts in powder form, made for wellness and daily use.</p>
                    <span class="prod-view-link">Explore Collection <span aria-hidden="true">→</span></span>
                </div>
            </a>
        </article>

        <!-- ================= CARD 3: PURE SPICES ================= -->
        <article class="prod-card" itemprop="itemListElement" itemscope itemtype="https://schema.org/Product">
            <a href="spices.php" class="prod-card-link" aria-label="Explore authentic export-grade Indian whole and ground spices">
                <div class="prod-img-box">
                    <img 
                        src="assets/images/spices.jpg" 
                        alt="Wholesale Indian Whole Spices - Lakadong Turmeric, Cardamom, Cloves and Cumin" 
                        class="prod-img" 
                        loading="lazy" 
                        decoding="async"
                        width="400" 
                        height="205"
                        itemprop="image"
                        onerror="this.src='https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=700&auto=format&fit=crop&q=80'"
                    >
                    <span class="card-badge">Aromatic</span>
                </div>
                <div class="prod-details">
                    <h3 itemprop="name">Pure Spices</h3>
                    <p itemprop="description">High-curcumin Lakadong turmeric, Alleppey green cardamom, cloves &amp; machine-cleaned seeds.</p>
                    <span class="prod-view-link">Explore Collection <span aria-hidden="true">→</span></span>
                </div>
            </a>
        </article>

        <!-- ================= CARD 4: PREMIUM DRY FRUITS & NUTS (ADDED) ================= -->
        <article class="prod-card" itemprop="itemListElement" itemscope itemtype="https://schema.org/Product">
            <a href="dry-fruits.php" class="prod-card-link" aria-label="Explore premium dry fruits, Kashmiri walnuts, Mamra almonds and natural dates">
                <div class="prod-img-box">
                    <img 
                        src="assets/images/dry.jpeg" 
                        alt="Wholesale Premium Dry Fruits and Nuts - Kashmiri Walnuts, Mamra Almonds and Cashews" 
                        class="prod-img" 
                        loading="lazy" 
                        decoding="async"
                        width="400" 
                        height="205"
                        itemprop="image"
                        onerror="this.src='https://images.unsplash.com/photo-1596040033282-9c1a5b8229b1?w=700&auto=format&fit=crop&q=80'"
                    >
                    <span class="card-badge">Sun-Dried</span>
                </div>
                <div class="prod-details">
                    <h3 itemprop="name">Dry Fruits &amp; Nuts</h3>
                    <p itemprop="description">Premium quality dry fruits, nuts, and naturally delicious dried fruits.</p>
                    <span class="prod-view-link">Explore Collection <span aria-hidden="true">→</span></span>
                </div>
            </a>
        </article>

        <!-- ================= CARD 5: HERBAL GUMS & RESINS (ADDED) ================= -->
        <article class="prod-card" itemprop="itemListElement" itemscope itemtype="https://schema.org/Product">
            <a href="herbal-gums.php" class="prod-card-link" aria-label="Explore pure herbal gums, natural resins, Shuddh Guggul and Boswellia serrata">
                <div class="prod-img-box">
                    <img 
                        src="assets/images/gum.jpg" 
                        alt="Pure Natural Herbal Gums and Ayurvedic Resins - Guggul, Frankincense and Gum Acacia" 
                        class="prod-img" 
                        loading="lazy" 
                        decoding="async"
                        width="400" 
                        height="205"
                        itemprop="image"
                        onerror="this.src='https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=700&auto=format&fit=crop&q=80'"
                    >
                    <span class="card-badge">Natural Resins</span>
                </div>
                <div class="prod-details">
                    <h3 itemprop="name">Herbal Gums</h3>
                    <p itemprop="description">Natural plant gums, Gond Katira, Gum Acacia, Guggul, and traditional herbal resins</p>
                    <span class="prod-view-link">Explore Collection <span aria-hidden="true">→</span></span>
                </div>
            </a>
        </article>

        <!-- ================= CARD 6: ORGANIC VEGETABLE SEEDS ================= -->
        <article class="prod-card" itemprop="itemListElement" itemscope itemtype="https://schema.org/Product">
            <a href="vegetable-seeds.php" class="prod-card-link" aria-label="Explore certified non-GMO organic vegetable seeds and heirloom farming varieties">
                <div class="prod-img-box">
                    <img 
                        src="assets/images/vegetable.jpg" 
                        alt="Organic Non-GMO Vegetable Seeds and Heirloom Farming Cultivars" 
                        class="prod-img" 
                        loading="lazy" 
                        decoding="async"
                        width="400" 
                        height="205"
                        itemprop="image"
                        onerror="this.src='https://images.unsplash.com/photo-1586201375761-83865001e31c?w=700&auto=format&fit=crop&q=80'"
                    >
                    <span class="card-badge">Heirloom</span>
                </div>
                <div class="prod-details">
                    <h3 itemprop="name">Vegetable Seeds</h3>
                    <p itemprop="description">Nutritious pumpkin, sunflower, chia, flax, sesame, and vegetable seeds</p>
                    <span class="prod-view-link">Explore Collection <span aria-hidden="true">→</span></span>
                </div>
            </a>
        </article>

        <!-- ================= CARD 7: PURE ESSENTIAL OILS (ADDED) ================= -->
       

    </div>
</section>
<style>
    /* ========================================================= */
    /* 🌿 1. COMPACT & CLASSIC FEATURED PRODUCTS SECTION         */
    /* ========================================================= */
    .products-section {
        background-color: #f8f6f0;
        padding: 42px 6%; /* 85px se ghata kar 42px kiya */
        text-align: center;
        position: relative;
        border-top: 1px solid #eae5db;
        border-bottom: 1px solid #eae5db;
    }

    /* ========================================================= */
    /* ✍️ 2. COMPACT HEADER TYPOGRAPHY                           */
    /* ========================================================= */
    .prod-section-header {
        max-width: 680px;
        margin: 0 auto 28px auto; /* 50px se ghata kar 28px kiya */
    }

    .prod-badge-tag {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 11.5px;
        letter-spacing: 2.5px;
        color: #8c7348;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 8px; /* Margin kam kiya */
    }
    .prod-badge-tag::before,
    .prod-badge-tag::after {
        content: '';
        display: inline-block;
        width: 26px;
        height: 1px;
        background: #8c7348;
        opacity: 0.8;
    }

    .section-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(28px, 3.4vw, 38px);
        color: #1e3827;
        margin-bottom: 8px; /* Margin kam kiya */
        font-weight: 600;
        letter-spacing: -0.4px;
        line-height: 1.25;
        text-transform: none !important;
    }

    .section-desc {
        font-family: 'Hind', sans-serif;
        font-size: 15.5px;
        color: #4f6354;
        margin: 0 auto;
        font-weight: 400;
        line-height: 1.55;
    }

    /* ========================================================= */
    /* 🎴 3. COMPACT 3-CARD GRID                                 */
    /* ========================================================= */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px; /* 30px se ghata kar 22px kiya */
        max-width: 1140px;
        margin: 0 auto;
    }

    .product-card {
        background: #faf8f3;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #eae5db;
        box-shadow: 0 4px 14px rgba(30, 56, 39, 0.04);
        text-align: left;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease, background 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-4px);
        border-color: #d6ccbe;
        box-shadow: 0 10px 24px rgba(30, 56, 39, 0.08);
        background: #ffffff;
    }

    /* Image Box */
    .product-img-wrap {
        position: relative;
        width: 100%;
        height: 195px; /* 230px se ghata kar 195px kiya */
        overflow: hidden;
        background-color: #ede8df;
    }

    .product-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.45s ease;
    }

    .product-card:hover .product-img-wrap img {
        transform: scale(1.04);
    }

    /* Minimal Category Tag */
    .badge-float {
        position: absolute;
        top: 10px;
        left: 10px;
        background: rgba(248, 246, 240, 0.94);
        color: #8c7348;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: 0.6px;
        padding: 3px 8px;
        border-radius: 4px;
        border: 1px solid rgba(140, 115, 72, 0.2);
        text-transform: uppercase;
    }

    /* Content Details */
    .product-card-body {
        padding: 16px 18px 18px 18px; /* 24px se ghata kar 18px kiya */
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .product-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 20px;
        color: #1e3827;
        font-weight: 600;
        margin-bottom: 3px;
        transition: color 0.2s ease;
    }

    .product-card:hover .product-title {
        color: #8c7348;
    }

    .botanical-name {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 13px;
        color: #7b8e81;
        font-style: italic;
        margin-bottom: 8px; /* 12px se ghata kar 8px kiya */
    }

    .product-benefit {
        font-family: 'Hind', sans-serif;
        font-size: 14px;
        color: #55685a;
        line-height: 1.5;
        margin-bottom: 14px; /* 22px se ghata kar 14px kiya */
        flex-grow: 1;
    }

    /* Action Row */
    .price-action-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 12px; /* 16px se ghata kar 12px kiya */
        border-top: 1px solid #eae5db;
    }

    .review-count {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 12px;
        color: #7d8f82;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }

    /* Classic Outline Link */
    .add-to-cart {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #8c7348;
        text-decoration: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.2px;
        transition: gap 0.2s ease, color 0.2s ease;
    }

    .add-to-cart span {
        transition: transform 0.2s ease;
        display: inline-block;
    }

    .product-card:hover .add-to-cart {
        color: #1e3827;
        gap: 8px;
    }

    .product-card:hover .add-to-cart span {
        transform: translateX(3px);
    }

    /* ========================================================= */
    /* 📱 RESPONSIVE DESIGN                                      */
    /* ========================================================= */
    @media (max-width: 992px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }
        .products-section {
            padding: 35px 5%;
        }
    }

    @media (max-width: 650px) {
        .product-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }
        .products-section {
            padding: 30px 16px;
        }
        .section-title {
            font-size: 26px;
        }
        .product-img-wrap {
            height: 180px;
        }
    }
</style>

<section class="products-section" id="bestSellersSec">
    
    <!-- Header Text -->
    <div class="prod-section-header">
        <span class="prod-badge-tag">India's Herbal Heritage</span>
        <h2 class="section-title">Discover India's Famous Herbs</h2>
        <p class="section-desc">Explore celebrated Indian botanicals, thoughtfully selected and presented with care for their natural character and traditional place in everyday life.</p>
    </div>
    
    <!-- Classic Compact Product Grid -->
    <div class="product-grid">
        
        <!-- Herb 1: Ashwagandha -->
        <div class="product-card">
            <div class="product-img-wrap">
                <span class="badge-float">Ayurvedic Classic</span>
                <img src="assets/images/ab.png" alt="Ashwagandha root and botanical" loading="lazy">
            </div>
            <div class="product-card-body">
                <h3 class="product-title">Ashwagandha</h3>
                <p class="botanical-name">Withania somnifera</p>
                <p class="product-benefit">One of India's best-known Ayurvedic roots, valued for its long-standing place in traditional herbal preparations.</p>
                
                <div class="price-action-row">
                    <span class="review-count">Indian botanical</span>
                    <a class="add-to-cart" href="#prodCollectionSec">Explore Herbs <span>→</span></a>
                </div>
            </div>
        </div>

        <!-- Herb 2: Tulsi -->
        <div class="product-card">
            <div class="product-img-wrap">
                <span class="badge-float">Beloved Indian Herb</span>
                <img src="assets/images/t1.png" alt="Tulsi (Holy Basil)" loading="lazy">
            </div>
            <div class="product-card-body">
                <h3 class="product-title">Tulsi (Holy Basil)</h3>
                <p class="botanical-name">Ocimum tenuiflorum</p>
                <p class="product-benefit">A fragrant Indian basil cherished in traditional home gardens and often enjoyed in aromatic herbal infusions.</p>
                
                <div class="price-action-row">
                    <span class="review-count">Indian botanical</span>
                    <a class="add-to-cart" href="#prodCollectionSec">Explore Herbs <span>→</span></a>
                </div>
            </div>
        </div>

        <!-- Herb 3: Brahmi -->
        <div class="product-card">
            <div class="product-img-wrap">
                <span class="badge-float">Traditional Botanical</span>
                <img src="assets/images/b1.png" alt="Brahmi botanicals" loading="lazy">
            </div>
            <div class="product-card-body">
                <h3 class="product-title">Brahmi</h3>
                <p class="botanical-name">Bacopa monnieri</p>
                <p class="product-benefit">A familiar Indian Ayurvedic herb, traditionally valued and commonly grown in moist, shaded regions.</p>
                
                <div class="price-action-row">
                    <span class="review-count">Indian botanical</span>
                    <a class="add-to-cart" href="#prodCollectionSec">Explore Herbs <span>→</span></a>
                </div>
            </div>
        </div>

    </div>
</section>
<style>
    /* ========================================================= */
    /* 🌿 1. COMPACT & CLASSIC FEATURED PRODUCTS SECTION         */
    /* ========================================================= */
    .products-section {
        background-color: #f8f6f0;
        padding: 42px 6%;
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
        margin: 0 auto 28px auto;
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
        margin-bottom: 8px;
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
        margin-bottom: 8px;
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
        gap: 22px;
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
        height: 195px;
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
        padding: 16px 18px 18px 18px;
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
        margin-bottom: 8px;
    }

    .product-benefit {
        font-family: 'Hind', sans-serif;
        font-size: 14px;
        color: #55685a;
        line-height: 1.5;
        margin-bottom: 14px;
        flex-grow: 1;
    }

    /* Action Row */
    .price-action-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 12px;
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
        <p class="section-desc">Explore celebrated Indian Botanicals, thoughtfully selected and presented with care for their Natural character and Traditional place in everyday life.</p>
    </div>
    
    <!-- Classic Compact Product Grid (Total 9 Cards) -->
    <div class="product-grid">
        
        <!-- Herb 1: Ashwagandha -->
        <div class="product-card">
            <div class="product-img-wrap">
                <span class="badge-float">Ayurvedic Classic</span>
                <img src="assets/images/m1.jpg" alt="Ashwagandha root and botanical" loading="lazy">
            </div>
            <div class="product-card-body">
                <h3 class="product-title">Ashwagandha</h3>
                <p class="botanical-name">Withania Somnifera</p>
                <p class="product-benefit">One of India's best-known Ayurvedic Roots, valued for its long-standing place in Traditional Herbal preparations.</p>
                
                <div class="price-action-row">
                    <span class="review-count">Indian Botanical</span>
                    <a class="add-to-cart" href="medicinal-herbs.php">Explore Herbs <span>→</span></a>
                </div>
            </div>
        </div>

        <!-- Herb 2: Tulsi -->
        <div class="product-card">
            <div class="product-img-wrap">
                <span class="badge-float">Beloved Indian Herb</span>
                <img src="assets/images/dt.jpg" alt="Tulsi (Holy Basil)" loading="lazy">
            </div>
            <div class="product-card-body">
                <h3 class="product-title">Tulsi (Holy Basil)</h3>
                <p class="botanical-name">Ocimum tenuiflorum</p>
                <p class="product-benefit">A fragrant Indian Basil Cherished in Traditional Home Gardens and often enjoyed in Aromatic Herbal Infusions.</p>
                
                <div class="price-action-row">
                    <span class="review-count">Indian Botanical</span>
                    <a class="add-to-cart" href="medicinal-herbs.php">Explore Herbs <span>→</span></a>
                </div>
            </div>
        </div>

        <!-- Herb 3: Brahmi -->
        <div class="product-card">
            <div class="product-img-wrap">
                <span class="badge-float">Traditional Botanical</span>
                <img src="assets/images/m7.jpg" alt="Brahmi botanical" loading="lazy">
            </div>
            <div class="product-card-body">
                <h3 class="product-title">Brahmi</h3>
                <p class="botanical-name">Bacopa monnieri</p>
                <p class="product-benefit">A familiar Indian Ayurvedic Herb, Traditionally valued and commonly grown in moist, shaded regions.</p>
                
                <div class="price-action-row">
                    <span class="review-count">Indian Botanical</span>
                    <a class="add-to-cart" href="medicinal-herbs.php">Explore Herbs <span>→</span></a>
                </div>
            </div>
        </div>

        <!-- Herb 4: Vidarikand -->
        <div class="product-card">
            <div class="product-img-wrap">
                <span class="badge-float">Ayurvedic Root</span>
                <img src="assets/images/vidarikand.jpg"
                     onerror="this.onerror=null;this.src='assets/images/ab.jpg';"
                     alt="Vidarikand root"
                     loading="lazy">
            </div>
            <div class="product-card-body">
                <h3 class="product-title">Vidarikand</h3>
                <p class="botanical-name">Pueraria tuberosa</p>
                <p class="product-benefit">A Traditional Ayurvedic Root valued for its nourishing properties and long-standing use in Herbal Wellness.</p>

                <div class="price-action-row">
                    <span class="review-count">Indian Botanical</span>
                    <a class="add-to-cart" href="medicinal-herbs.php">Explore Herbs <span>→</span></a>
                </div>
            </div>
        </div>

        <!-- Herb 5: Gurvach / Vacha -->
        <div class="product-card">
            <div class="product-img-wrap">
                <span class="badge-float">Aromatic Rhizome</span>
                <img src="assets/images/m2.jpg" onerror="this.onerror=null;this.src='assets/images/t1.png';" alt="Gurvach / Vacha rhizome" loading="lazy">
            </div>
            <div class="product-card-body">
                <h3 class="product-title">Gurvach / Vacha</h3>
                <p class="botanical-name">Acorus calamus</p>
                <p class="product-benefit">Known for its distinct Natural Aroma and long-standing role in Traditional Herbal decoctions and cognitive support preparations.</p>
                
                <div class="price-action-row">
                    <span class="review-count">Indian Botanical</span>
                    <a class="add-to-cart" href="medicinal-herbs.php">Explore Herbs <span>→</span></a>
                </div>
            </div>
        </div>

        <!-- Herb 6: Vasaka -->
        <div class="product-card">
            <div class="product-img-wrap">
                <span class="badge-float">Respiratory Care</span>
                <img src="assets/images/m4.jpg" onerror="this.onerror=null;this.src='assets/images/b1.png';" alt="Vasaka (Adhatoda) leaves" loading="lazy">
            </div>
            <div class="product-card-body">
                <h3 class="product-title">Vasaka (Adhatoda)</h3>
                <p class="botanical-name">Adhatoda vasica</p>
                <p class="product-benefit">A celebrated Indian Botanical renowned for its soothing leaves, Traditionally used to support clear and easy breathing.</p>
                
                <div class="price-action-row">
                    <span class="review-count">Indian Botanical</span>
                    <a class="add-to-cart" href="medicinal-herbs.php">Explore Herbs <span>→</span></a>
                </div>
            </div>
        </div>

        <!-- Herb 7: Hansraj -->
        <div class="product-card">
            <div class="product-img-wrap">
                <span class="badge-float">Forest Fern Botanical</span>
                <img src="assets/images/p7.jpg" onerror="this.onerror=null;this.src='assets/images/ab.png';" alt="Hansraj Maidenhair fern" loading="lazy">
            </div>
            <div class="product-card-body">
                <h3 class="product-title">Hansraj</h3>
                <p class="botanical-name">Adiantum capillus-veneris</p>
                <p class="product-benefit">A delicate wild fern Botanical Harvested from Shady Rock Crevices, Traditionally valued for Hair Vitality and Respiratory Tonics.</p>
                
                <div class="price-action-row">
                    <span class="review-count">Indian Botanical</span>
                    <a class="add-to-cart" href="medicinal-herbs.php">Explore Herbs <span>→</span></a>
                </div>
            </div>
        </div>

        <!-- Herb 8: Bilva / Bael -->
       <div class="product-card">
    <div class="product-img-wrap">
        <span class="badge-float">Sacred Ayurvedic Fruit</span>
        <img src="assets/images/amla.jpg" onerror="this.onerror=null;this.src='assets/images/amla.png';" alt="Amla / Indian Gooseberry botanical" loading="lazy">
    </div>
    <div class="product-card-body">
        <h3 class="product-title">Amla </h3>
        <p class="botanical-name">Phyllanthus emblica</p>
        <p class="product-benefit">A Highly Valued Ayurvedic Fruit, Rich in Natural Antioxidants and Traditionally Celebrated for Supporting Immunity, Digestion, and Overall Wellness.</p>

        <div class="price-action-row">
            <span class="review-count">Indian Botanical</span>
            <a class="add-to-cart" href="medicinal-herbs.php">Explore Herbs <span>→</span></a>
        </div>
    </div>
</div>

        <!-- Herb 9: Kulanjan -->
        <div class="product-card">
            <div class="product-img-wrap">
                <span class="badge-float">Greater Galangal</span>
                <img src="assets/images/p9.jpg" onerror="this.onerror=null;this.src='assets/images/b1.png';" alt="Kulanjan root" loading="lazy">
            </div>
            <div class="product-card-body">
                <h3 class="product-title">Kulanjan</h3>
                <p class="botanical-name">Alpinia galanga</p>
                <p class="product-benefit">A Spicy, Aromatic Rhizome Root Widely appreciated in Traditional Herbal Systems for its Warming Character and Digestive Vitality.</p>
                
                <div class="price-action-row">
                    <span class="review-count">Indian Botanical</span>
                    <a class="add-to-cart" href="medicinal-herbs.php">Explore Herbs <span>→</span></a>
                </div>
            </div>
        </div>

    </div>
</section>
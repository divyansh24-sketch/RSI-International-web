<style>
    /* ========================================================= */
    /* 🌿 COMPACT ABOUT PREVIEW SECTION                          */
    /* ========================================================= */
    .about-preview-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 42px 7%;
        background-color: #f8f6f0; 
        gap: 45px;
        position: relative;
        overflow: hidden;
        border-top: 1px solid #eae5db;
        border-bottom: 1px solid #eae5db;
    }

    /* 🍃 Botanical Branch Line Art on Right Side */
    .about-corner-leaf {
        position: absolute;
        top: 50%;
        right: -15px;
        transform: translateY(-50%);
        width: 120px;
        opacity: 0.65;
        pointer-events: none;
        z-index: 1;
    }
    .about-corner-leaf svg {
        width: 100%;
        height: auto;
    }

    /* ========================================================= */
    /* 🖼️ ELEGANT DOUBLE-BORDER FRAMED IMAGE                     */
    /* ========================================================= */
    .about-preview-image {
        flex: 0 0 420px;
        max-width: 440px;
        position: relative;
        z-index: 2;
    }

    /* Thin Museum Outline Frame */
    .about-img-frame {
        position: relative;
        padding: 12px;
        border: 1px solid #d5cbbe;
        background: transparent;
        border-radius: 2px;
        box-sizing: border-box;
    }

    /* Corner Leaf Line-Art Sketch at Bottom-Left */
    .about-img-frame::before {
        content: '';
        position: absolute;
        bottom: -15px;
        left: -15px;
        width: 42px;
        height: 42px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 60 60' fill='none' stroke='%239e8354' stroke-width='1.5'%3E%3Cpath d='M8 52 C 16 34, 30 20, 52 8' stroke-linecap='round'/%3E%3Cpath d='M20 40 C 14 30, 24 22, 32 28 C 36 34, 28 44, 20 40 Z'/%3E%3Cpath d='M34 26 C 30 18, 40 12, 46 18 C 50 24, 42 32, 34 26 Z'/%3E%3C/svg%3E");
        background-size: contain;
        background-repeat: no-repeat;
        pointer-events: none;
        z-index: 3;
    }

    .about-preview-image img {
        width: 100%;
        height: 330px;
        object-fit: cover;
        display: block;
        border-radius: 0;
        box-shadow: 0 6px 20px rgba(36, 58, 44, 0.05);
        background-color: #e8efe9;
        transition: transform 0.4s ease;
    }

    .about-preview-image:hover img {
        transform: scale(1.015);
    }

    .about-image-seal {
        display: none;
    }

    /* ========================================================= */
    /* 📝 TEXT CONTENT & OUTLINE STORY BUTTON                    */
    /* ========================================================= */
    .about-preview-content {
        flex: 1;
        max-width: 580px;
        position: relative;
        z-index: 2;
    }

    /* Tagline with Horizontal Line */
    .about-tagline {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 12px;
        letter-spacing: 2.5px;
        color: #8c7348;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 8px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    .about-tagline::after {
        content: '';
        display: inline-block;
        width: 30px;
        height: 1.5px;
        background: #8c7348;
    }

    /* Serif Heading (Title Case) */
    .about-heading {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(30px, 3.5vw, 38px);
        color: #1e3827;
        line-height: 1.2;
        margin-bottom: 14px;
        font-weight: 600;
        letter-spacing: -0.4px;
    }

    /* Clean Description */
    .about-desc {
        font-family: 'Hind', sans-serif;
        font-size: 15.5px;
        color: #4b5e51;
        line-height: 1.65;
        margin-bottom: 22px;
        font-weight: 400;
    }

    .about-desc p {
        margin-bottom: 10px;
    }

    .about-features {
        display: none;
    }

    /* 🔘 Outline Story Button */
    .btn-story {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        color: #8c7348;
        border: 1.5px solid #a38959;
        padding: 10px 24px;
        border-radius: 6px;
        text-decoration: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.3px;
        transition: all 0.25s ease;
    }

    .btn-story span {
        transition: transform 0.2s ease;
        display: inline-block;
    }

    .btn-story:hover {
        background: #8c7348;
        color: #ffffff;
        border-color: #8c7348;
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(140, 115, 72, 0.2);
    }

    .btn-story:hover span {
        transform: translateX(4px);
    }

    /* ========================================================= */
    /* 📱 RESPONSIVE DESIGN                                      */
    /* ========================================================= */
    @media (max-width: 991px) {
        .about-preview-section {
            flex-direction: column;
            padding: 40px 6%;
            gap: 32px;
            text-align: left;
        }
        .about-preview-image {
            flex: 0 0 auto;
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
        }
        .about-preview-image img {
            height: 280px;
        }
        .about-preview-content {
            max-width: 100%;
        }
        .about-corner-leaf {
            opacity: 0.3;
            right: -30px;
        }
    }

    @media (max-width: 600px) {
        .about-preview-section {
            padding: 32px 18px;
        }
        .about-heading {
            font-size: 26px;
        }
        .about-desc {
            font-size: 14.5px;
        }
        .about-img-frame {
            padding: 8px;
        }
        .about-preview-image img {
            height: 220px;
        }
    }
</style>

<section class="about-preview-section" id="about-preview">
    
    <!-- 🖼️ Image Wrapper with Gallery Frame -->
    <div class="about-preview-image">
        <div class="about-img-frame">
            <img 
                src="assets/images/a3.png" 
                alt="R.S. International Pure Natural Botanicals" 
                loading="lazy"
                onerror="this.src='https://images.unsplash.com/photo-1540420773420-3366772f4999?w=600&auto=format&fit=crop&q=80';"
            >
            <div class="about-image-seal">
                <div class="seal-icon-svg">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                    </svg>
                </div>
                <div>
                    <div class="seal-num">100%</div>
                    <div class="seal-txt">Organic Purity</div>
                </div>
            </div>
        </div>
    </div>
    
   <!-- 📝 Content Column: R.S. International -->
    <div class="about-preview-content">
        <div class="about-tagline">About RS International</div>
        <h2 class="about-heading">Welcome to RS International</h2>
        <div class="about-desc">
           <p>
    At RS International, we are committed to delivering the purest gifts of nature across the globe and within the domestic market. As a trusted source for authentic medicinal herbs, premium extracts, aromatic spices, and edible seeds, we uphold the highest standards of quality and purity.
</p>
<p>
    Sourced directly from trusted farmers and sustainable forest reserves, our natural products undergo careful grading and hygienic processing to preserve their natural aroma, original strength, and holistic healing benefits for all our clients.
</p>
        </div>

        <a href="about.php" class="btn-story">Our Story <span>→</span></a>
    </div>

    <!-- 🍃 Botanical Corner Leaf Decoration -->
    <div class="about-corner-leaf" aria-hidden="true">
        <svg viewBox="0 0 160 320" fill="none" stroke="#5d7563" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M130 10 Q 70 120 40 310"/>
            <path d="M115 45 C 90 35 80 50 95 65 C 105 70 115 55 115 45 Z"/>
            <path d="M120 75 C 145 65 155 80 140 95 C 130 100 120 85 120 75 Z"/>
            <path d="M90 120 C 60 110 50 130 70 145 C 80 150 95 135 90 120 Z"/>
            <path d="M85 160 C 115 150 125 170 105 185 C 95 190 85 175 85 160 Z"/>
            <path d="M65 210 C 35 200 25 220 45 235 C 55 240 70 225 65 210 Z"/>
            <path d="M55 250 C 85 240 95 260 75 275 C 65 280 55 265 55 250 Z"/>
        </svg>
    </div>

</section>
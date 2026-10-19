<style>
    /* ========================================================= */
    /* 🌾 1. COMPACT & STATIC PROCESS SECTION                    */
    /* ========================================================= */
    .process-section {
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
    .proc-header-box {
        max-width: 680px;
        margin: 0 auto 28px auto; /* 55px se ghata kar 28px kiya */
    }

    .process-tagline {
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
    .process-tagline::before,
    .process-tagline::after {
        content: '';
        display: inline-block;
        width: 26px;
        height: 1px;
        background: #8c7348;
        opacity: 0.8;
    }

    .process-heading {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(28px, 3.4vw, 38px);
        color: #1e3827;
        margin-bottom: 8px; /* Margin kam kiya */
        font-weight: 600;
        letter-spacing: -0.4px;
        line-height: 1.25;
        text-transform: none !important;
    }

    .process-desc {
        font-family: 'Hind', sans-serif;
        font-size: 15.5px;
        color: #4f6354;
        margin: 0 auto;
        font-weight: 400;
        line-height: 1.5;
    }

    /* ========================================================= */
    /* 🔄 3. COMPACT TIMELINE STEPS                              */
    /* ========================================================= */
    .process-timeline {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        max-width: 1140px;
        margin: 0 auto;
        position: relative;
    }

    .process-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 175px;
        text-align: center;
        position: relative;
    }

    /* Clean Static Icon Circle */
    .process-icon-wrap {
        width: 68px; /* Thoda compact kiya */
        height: 68px;
        background: #faf8f3;
        border: 1px solid #dcd4c5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px; /* 18px se ghata kar 12px kiya */
        color: #1e3827;
        position: relative;
        box-shadow: 0 3px 10px rgba(30, 56, 39, 0.04);
    }

    /* Static Step Number Badge */
    .process-num-badge {
        position: absolute;
        top: -3px;
        right: -3px;
        background: #8c7348;
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #f8f6f0;
    }

    .process-step h3 {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 17px;
        color: #1e3827;
        font-weight: 600;
        margin-bottom: 4px; /* Margin kam kiya */
    }

    .process-step p {
        font-family: 'Hind', sans-serif;
        font-size: 13.5px;
        color: #55685a;
        line-height: 1.45;
    }

    /* Static Arrow Connector */
    .process-arrow {
        color: #b5a489;
        margin-top: 22px; /* Vertically centered with circle */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* ========================================================= */
    /* 📱 RESPONSIVE DESIGN                                      */
    /* ========================================================= */
    @media (max-width: 992px) {
        .process-section {
            padding: 35px 5%;
        }
        .process-timeline {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            justify-items: center;
        }
        .process-arrow {
            display: none;
        }
        .process-step {
            width: 100%;
            max-width: 200px;
        }
    }

    @media (max-width: 600px) {
        .process-section {
            padding: 32px 18px;
        }
        .proc-header-box {
            margin-bottom: 22px;
        }
        .process-timeline {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        .process-heading {
            font-size: 26px;
        }
        .process-desc {
            font-size: 14.5px;
        }
    }
</style>

<section class="process-section" id="processSection">
    
    <!-- Header Text -->
    <div class="proc-header-box">
        <div class="process-tagline">Our Processes</div>
        <h2 class="process-heading">From Nature to You</h2>
        <p class="process-desc">We follow a simple and careful process to ensure you get the best quality, purity and freshness in every product.</p>
    </div>

    <!-- 100% Static Compact Timeline Steps -->
    <div class="process-timeline">
        
        <!-- STEP 01: SOURCING -->
        <div class="process-step">
            <div class="process-icon-wrap" title="Farm Sourcing">
                <span class="process-num-badge">01</span>
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 11l1.5 8.5A2 2 0 0 0 6.5 21h11a2 2 0 0 0 2-1.5L21 11H3z"></path>
                    <path d="M12 2a4 4 0 0 0-4 4c0 3 4 5 4 5s4-2 4-5a4 4 0 0 0-4-4z"></path>
                    <path d="M8 11V8"></path>
                    <path d="M16 11V8"></path>
                </svg>
            </div>
            <h3>Sourcing</h3>
            <p>We select the best farms and natural sources.</p>
        </div>

        <!-- Static Arrow 1 -->
        <div class="process-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
        </div>

        <!-- STEP 02: CLEANING -->
        <div class="process-step">
            <div class="process-icon-wrap" title="Natural Cleaning">
                <span class="process-num-badge">02</span>
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                    <path d="M10 13c0 1.5 1 2.5 2.5 2.5"></path>
                    <path d="M19 4l1 2 2 1-2 1-1 2-1-2-2-1 2-1z" fill="currentColor"></path>
                </svg>
            </div>
            <h3>Cleaning</h3>
            <p>Careful cleaning for pure and fresh produce.</p>
        </div>

        <!-- Static Arrow 2 -->
        <div class="process-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
        </div>

        <!-- STEP 03: PROCESSING -->
        <div class="process-step">
            <div class="process-icon-wrap" title="Ayurvedic Processing">
                <span class="process-num-badge">03</span>
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 13a9 9 0 0 0 18 0H3z"></path>
                    <path d="M18 4l-4.5 9"></path>
                    <path d="M5 21h14"></path>
                    <circle cx="18" cy="4" r="1.5" fill="currentColor"></circle>
                </svg>
            </div>
            <h3>Processing</h3>
            <p>Traditional and hygienic processing methods.</p>
        </div>

        <!-- Static Arrow 3 -->
        <div class="process-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
        </div>

        <!-- STEP 04: PACKAGING -->
        <div class="process-step">
            <div class="process-icon-wrap" title="Eco-Friendly Packaging">
                <span class="process-num-badge">04</span>
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="6" width="16" height="15" rx="3"></rect>
                    <line x1="8" y1="2" x2="16" y2="2"></line>
                    <line x1="12" y1="2" x2="12" y2="6"></line>
                    <path d="M9 14a3 3 0 0 0 6 0"></path>
                    <path d="M12 11v3"></path>
                </svg>
            </div>
            <h3>Packaging</h3>
            <p>Eco-friendly and airtight packaging.</p>
        </div>

        <!-- Static Arrow 4 -->
        <div class="process-arrow">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
        </div>

        <!-- STEP 05: DELIVERY -->
        <div class="process-step">
            <div class="process-icon-wrap" title="Doorstep Delivery">
                <span class="process-num-badge">05</span>
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="14" height="12" rx="1"></rect>
                    <polygon points="15 8 19 8 22 11 22 16 15 16 15 8"></polygon>
                    <circle cx="5" cy="18" r="2.5"></circle>
                    <circle cx="18" cy="18" r="2.5"></circle>
                    <line x1="1" y1="9" x2="4" y2="9"></line>
                </svg>
            </div>
            <h3>Delivery</h3>
            <p>Freshness delivered to your doorstep.</p>
        </div>

    </div>
</section>
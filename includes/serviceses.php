<style>
    /* ========================================================= */
    /* 🖼️ 1. CLEAR BACKGROUND & MOTION GRAPHICS CANVAS           */
    /* ========================================================= */
    .our-services-section {
        /* Background image ab bilkul saaf aur visible dikhegi */
        background: linear-gradient(rgba(248, 251, 246, 0.72), rgba(243, 247, 240, 0.78)),
                    url('assets/images/bg2.png') no-repeat center center / cover;
        background-color: #f4f7f0;
        background-attachment: scroll;
        
        padding: 55px 7%;
        text-align: center;
        position: relative;
        overflow: hidden;
        perspective: 1200px;
    }

    /* Ambient Subtle Natural Aura */
    .our-services-section::before {
        content: '';
        position: absolute;
        top: 25%;
        left: 50%;
        transform: translateX(-50%);
        width: 75%;
        height: 60%;
        background: radial-gradient(circle, rgba(82, 183, 136, 0.12) 0%, rgba(212, 163, 115, 0.05) 50%, transparent 70%);
        pointer-events: none;
        z-index: 1;
        animation: serviceAmbient 9s ease-in-out infinite alternate;
    }

    /* 🍃 Motion Graphics: Living Corner Leaves */
    .bg-leaf-left, .bg-leaf-right {
        position: absolute;
        top: 0;
        opacity: 0.38;
        width: 220px;
        z-index: 2;
        pointer-events: none;
        filter: drop-shadow(0 12px 20px rgba(26, 54, 34, 0.12));
    }
    .bg-leaf-left { 
        left: -20px; 
        animation: serviceLeafSwayL 8s ease-in-out infinite alternate;
    }
    .bg-leaf-right { 
        right: -20px; 
        transform: scaleX(-1); 
        animation: serviceLeafSwayR 9s ease-in-out infinite alternate;
    }

    /* ========================================================= */
    /* ✍️ 2. HEADER TYPOGRAPHY                                    */
    /* ========================================================= */
    .services-header-box {
        position: relative;
        z-index: 3;
        margin-bottom: 32px;
    }

    .services-tagline {
        display: inline-block;
        font-family: 'Poppins', sans-serif;
        font-size: 11.5px;
        letter-spacing: 4px;
        color: #c28b50;
        font-weight: 700;
        margin-bottom: 6px;
        text-transform: uppercase;
        padding: 3px 14px;
        background: rgba(194, 139, 80, 0.12);
        border-radius: 20px;
        border: 1px solid rgba(194, 139, 80, 0.22);
    }

    .services-heading {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 36px;
        color: #1a3622;
        margin-bottom: 8px;
        font-weight: 800;
        letter-spacing: -0.5px;
        text-shadow: 1px 1px 12px rgba(255, 255, 255, 0.9);
    }

    .services-desc {
        font-family: 'Hind', sans-serif;
        font-size: 15.5px;
        color: #556b5e;
        max-width: 620px;
        margin: 0 auto;
        line-height: 1.55;
    }

    /* ========================================================= */
    /* 🎴 3. CARDS GRID & MOUSE SPOTLIGHT / 3D HOVER EFFECT     */
    /* ========================================================= */
    .services-grid {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
        position: relative;
        z-index: 3;
        max-width: 1200px;
        margin: 0 auto;
    }

    .service-card {
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 20px;
        padding: 32px 20px 28px 20px;
        width: 22.5%;
        min-width: 250px;
        box-shadow: 0 10px 30px rgba(26, 54, 34, 0.06);
        border: 1.5px solid rgba(255, 255, 255, 0.95);
        position: relative;
        overflow: hidden;
        cursor: pointer;
        transform-style: preserve-3d;
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), 
                    box-shadow 0.4s ease, 
                    border-color 0.4s ease;
    }

    /* 🟢 Card Top Glowing Accent Line */
    .service-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3.5px;
        background: transparent;
        transition: background 0.35s ease;
    }

    /* 🖱️ Interactive Light Spotlight Aura (Follows Cursor) */
    .service-card::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: radial-gradient(280px circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(82, 183, 136, 0.18), transparent 75%);
        opacity: 0;
        transition: opacity 0.35s ease;
        pointer-events: none;
        z-index: 1;
    }

    /* 🌟 MOUSE HOVER FEEDBACK */
    .service-card:hover {
        transform: translateY(-9px);
        box-shadow: 0 18px 40px rgba(26, 54, 34, 0.14);
        border-color: rgba(82, 183, 136, 0.45);
    }

    .service-card:hover::before {
        background: linear-gradient(90deg, #52b788, #c28b50);
    }

    .service-card:hover::after {
        opacity: 1;
    }

    /* ========================================================= */
    /* 🍃 4. ANIMATED ICON CIRCLE & MEANINGFUL ICONS             */
    /* ========================================================= */
    .service-icon-wrap {
        width: 72px;
        height: 72px;
        background: #eef5eb; 
        border: 2px solid #ddebd8;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px auto;
        color: #1a3622;
        position: relative;
        z-index: 2;
        box-shadow: 0 6px 16px rgba(26, 54, 34, 0.06);
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    /* Icon Box Hover Transformation */
    .service-card:hover .service-icon-wrap {
        background: #1a3622;
        color: #ffffff;
        border-color: #52b788;
        transform: scale(1.14) rotate(6deg);
        box-shadow: 0 12px 25px rgba(26, 54, 34, 0.22),
                    0 0 18px rgba(82, 183, 136, 0.35);
    }

    .service-icon-wrap svg {
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .service-card:hover .service-icon-wrap svg {
        transform: scale(1.12);
    }

    .service-card h3 {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 17.5px;
        color: #1a3622;
        font-weight: 800;
        margin-bottom: 8px;
        position: relative;
        z-index: 2;
        transition: color 0.3s ease;
    }

    .service-card:hover h3 {
        color: #2d6a4f;
    }

    .service-card p {
        font-family: 'Hind', sans-serif;
        font-size: 14px;
        color: #5e6f64;
        line-height: 1.5;
        position: relative;
        z-index: 2;
    }

    /* ========================================================= */
    /* 🎬 5. ANIMATIONS & SCROLL STAGGER REVEAL                  */
    /* ========================================================= */
    @keyframes serviceAmbient {
        0% { transform: translateX(-50%) scale(0.92); opacity: 0.6; }
        100% { transform: translateX(-50%) scale(1.08); opacity: 0.95; }
    }

    @keyframes serviceLeafSwayL {
        0% { transform: rotate(0deg) translate(0, 0); }
        100% { transform: rotate(4deg) translate(6px, 10px); }
    }

    @keyframes serviceLeafSwayR {
        0% { transform: scaleX(-1) rotate(0deg) translate(0, 0); }
        100% { transform: scaleX(-1) rotate(-4deg) translate(-6px, 10px); }
    }

    /* Staggered Entrance */
    .scroll-animate .serv-anim {
        opacity: 0;
        transform: translateY(35px);
        transition: opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1), transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .scroll-animate.show .serv-anim:nth-child(1) { transition-delay: 0.08s; }
    .scroll-animate.show .serv-anim:nth-child(2) { transition-delay: 0.20s; }
    .scroll-animate.show .serv-anim:nth-child(3) { transition-delay: 0.32s; }
    .scroll-animate.show .serv-anim:nth-child(4) { transition-delay: 0.44s; }

    .scroll-animate.show .serv-anim {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 992px) {
        .service-card { width: 46%; }
        .services-heading { font-size: 30px; }
    }
    @media (max-width: 600px) {
        .our-services-section { padding: 40px 5%; }
        .service-card { width: 100%; min-width: unset; }
        .bg-leaf-left, .bg-leaf-right { display: none; }
    }
</style>

<section class="our-services-section scroll-animate" id="servicesSection">
    
    <!-- 🍃 Motion Graphics Corner Foliage -->
    <svg class="bg-leaf-left" viewBox="0 0 100 150" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M-10,0 Q40,60 10,140 Q-40,80 -10,0" fill="#2d6a4f" opacity="0.15"/>
        <path d="M-5,15 Q30,55 5,120" stroke="#52b788" stroke-width="2" fill="none"/>
        <circle cx="20" cy="70" r="3" fill="#c28b50"/>
        <circle cx="10" cy="100" r="4" fill="#52b788"/>
    </svg>
    <svg class="bg-leaf-right" viewBox="0 0 100 150" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M-10,0 Q40,60 10,140 Q-40,80 -10,0" fill="#2d6a4f" opacity="0.15"/>
        <path d="M-5,15 Q30,55 5,120" stroke="#52b788" stroke-width="2" fill="none"/>
        <circle cx="20" cy="70" r="3" fill="#c28b50"/>
        <circle cx="10" cy="100" r="4" fill="#52b788"/>
    </svg>

    <!-- Header Text with Animation -->
    <div class="services-header-box serv-anim">
        <div class="services-tagline">Our Services</div>
        <h2 class="services-heading">What We Offer</h2>
        <p class="services-desc">From farm to your home, we ensure the purest quality and the best value in every product.</p>
    </div>

    <!-- 4 Cards Grid with Meaningful Custom Icons -->
    <div class="services-grid">
        
        <!-- CARD 1: PREMIUM QUALITY (Certified Organic Quality Rosette & Leaf) -->
        <div class="service-card serv-anim">
            <div class="service-icon-wrap" title="Premium Quality Guarantee">
                <!-- Quality Badge & Leaf SVG -->
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 7l1.5 3.5 3.5.5-2.5 2.5.5 3.5-3-1.8-3 1.8.5-3.5-2.5-2.5 3.5-.5L12 7z" fill="currentColor" opacity="0.25"></path>
                    <path d="M12 7l1.5 3.5 3.5.5-2.5 2.5.5 3.5-3-1.8-3 1.8.5-3.5-2.5-2.5 3.5-.5L12 7z"></path>
                </svg>
            </div>
            <h3>Premium Quality</h3>
            <p>Handpicked and carefully processed for maximum nutrition and freshness.</p>
        </div>

        <!-- CARD 2: NATURAL & ORGANIC (Pure Sprout & Growing Organic Leaves) -->
        <div class="service-card serv-anim">
            <div class="service-icon-wrap" title="100% Natural & Organic">
                <!-- Growing Organic Sprout SVG -->
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22V10"></path>
                    <path d="M12 10c0-4.5 3.5-8 8-8 0 4.5-3.5 8-8 8z" fill="currentColor" opacity="0.25"></path>
                    <path d="M12 10c0-4.5 3.5-8 8-8 0 4.5-3.5 8-8 8z"></path>
                    <path d="M12 14c0-3.5-3-6-7-6 0 3.5 3 6 7 6z"></path>
                    <path d="M5 22h14"></path>
                </svg>
            </div>
            <h3>Natural &amp; Organic</h3>
            <p>100% natural, chemical-free and safe for your family.</p>
        </div>

        <!-- CARD 3: FAST & RELIABLE DELIVERY (Speed Eco Van with Freshness Trail) -->
        <div class="service-card serv-anim">
            <div class="service-icon-wrap" title="Fast Express Delivery">
                <!-- Express Doorstep Delivery Van SVG -->
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="13" height="11" rx="2"></rect>
                    <polygon points="15 8 19 8 22 11 22 16 15 16 15 8"></polygon>
                    <circle cx="6" cy="18" r="2.5"></circle>
                    <circle cx="18" cy="18" r="2.5"></circle>
                    <line x1="1" y1="9" x2="3" y2="9"></line>
                    <line x1="1" y1="12" x2="4" y2="12"></line>
                </svg>
            </div>
            <h3>Fast &amp; Reliable Delivery</h3>
            <p>Freshness delivered right to your doorstep in airtight packs.</p>
        </div>

        <!-- CARD 4: WELLNESS SUPPORT (Herbal Wellness Heart with Vitality Leaf) -->
        <div class="service-card serv-anim">
            <div class="service-icon-wrap" title="Ayurvedic Wellness Support">
                <!-- Holistic Wellness Heart & Leaf SVG -->
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" fill="currentColor" opacity="0.2"></path>
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    <path d="M12 9v5"></path>
                    <path d="M9.5 11.5h5"></path>
                </svg>
            </div>
            <h3>Wellness Support</h3>
            <p>Helping you live a healthier and more energetic life with expert natural advice.</p>
        </div>

    </div>
</section>

<!-- ========================================================= -->
<!-- ⚙️ JAVASCRIPT: MOUSE SPOTLIGHT & SCROLL TRIGGER           -->
<!-- ========================================================= -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    
    // 1. Mouse Spotlight Tracking
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            card.style.setProperty('--mouse-x', `${x}px`);
            card.style.setProperty('--mouse-y', `${y}px`);
        });
    });

    // 2. Scroll Trigger (IntersectionObserver)
    const servicesSection = document.getElementById('servicesSection');
    if (servicesSection) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    servicesSection.classList.add('show');
                }
            });
        }, { threshold: 0.15 });
        observer.observe(servicesSection);
    }
});
</script>
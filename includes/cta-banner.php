<style>
    /* ========================================================= */
    /* 🌾 1. CTA SECTION CONTAINER & MOTION GRAPHICS CANVAS       */
    /* ========================================================= */
    .cta-banner-section {
        padding: 50px 8%;
        background-color: #fbf9f4;
        display: flex;
        justify-content: center;
        position: relative;
        overflow: hidden;
        perspective: 1200px; /* 3D tilt ke liye */
    }

    /* Ambient Subtle Background Glow */
    .cta-banner-section::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 85%;
        height: 70%;
        background: radial-gradient(circle, rgba(82, 183, 136, 0.15) 0%, rgba(212, 163, 115, 0.06) 50%, transparent 70%);
        pointer-events: none;
        z-index: 1;
        animation: ctaAmbientBreathe 8s ease-in-out infinite alternate;
    }

    /* Floating Golden/Green Nature Particles */
    .cta-particle {
        position: absolute;
        border-radius: 50%;
        background: rgba(82, 183, 136, 0.5);
        box-shadow: 0 0 10px rgba(82, 183, 136, 0.6);
        pointer-events: none;
        z-index: 2;
        animation: ctaDriftParticle 10s linear infinite;
    }
    .cp-1 { width: 8px; height: 8px; left: 12%; top: 25%; animation-duration: 9s; }
    .cp-2 { width: 10px; height: 10px; right: 15%; bottom: 20%; animation-duration: 11s; animation-delay: 2s; }

    /* ========================================================= */
    /* 🎴 2. CTA CARD WITH GLASS SHINE & HOVER LIFT             */
    /* ========================================================= */
    .cta-card {
        width: 100%;
        max-width: 1120px;
        /* Rich organic herbal gradient */
        background: linear-gradient(135deg, rgba(247, 252, 245, 0.95) 0%, rgba(220, 242, 215, 0.95) 50%, rgba(240, 248, 238, 0.95) 100%);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-radius: 26px;
        padding: 42px 55px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 35px;
        box-shadow: 0 15px 35px rgba(26, 54, 34, 0.08);
        border: 2px solid rgba(255, 255, 255, 0.9);
        position: relative;
        overflow: hidden;
        cursor: pointer;
        transform-style: preserve-3d;
        /* Smooth upward lift & 3D transition */
        transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1), 
                    box-shadow 0.45s ease, 
                    border-color 0.4s ease;
        z-index: 3;
    }

    /* ✨ 3. LUXURY GLASS SHINE EFFECT (Cursor aane par light streak) */
    .cta-card::after {
        content: '';
        position: absolute;
        top: -60%;
        left: -130%;
        width: 70%;
        height: 220%;
        background: linear-gradient(
            60deg, 
            transparent 20%, 
            rgba(255, 255, 255, 0.65) 50%, 
            transparent 80%
        );
        transform: rotate(25deg);
        pointer-events: none;
        transition: left 0.85s cubic-bezier(0.16, 1, 0.3, 1);
        z-index: 4;
    }

    /* 🚀 MOUSE HOVER: Card Upar Uthna (Lift Up) & Glass Shine Sweep */
    .cta-card:hover {
        transform: translateY(-12px) scale(1.015); /* Thora upar uthna */
        box-shadow: 0 28px 55px rgba(26, 54, 34, 0.18),
                    0 0 25px rgba(82, 183, 136, 0.25);
        border-color: rgba(82, 183, 136, 0.5);
    }

    .cta-card:hover::after {
        left: 170%; /* Glass shine poore card par sweep karegi */
    }

    /* ========================================================= */
    /* 🍃 4. INSIDE BOTANICAL SPRIG & TEXT CONTENT              */
    /* ========================================================= */
    /* Decorative Leaf Branch in Card Corner */
    .cta-inner-leaf {
        position: absolute;
        right: -25px;
        bottom: -35px;
        width: 170px;
        opacity: 0.18;
        pointer-events: none;
        z-index: 1;
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s;
    }

    .cta-card:hover .cta-inner-leaf {
        transform: scale(1.15) rotate(-6deg);
        opacity: 0.35;
    }

    .cta-content {
        max-width: 660px;
        position: relative;
        z-index: 3;
    }

    /* Little Certified Organic Badge */
    .cta-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'Poppins', sans-serif;
        font-size: 11.5px;
        letter-spacing: 2.5px;
        color: #c28b50;
        font-weight: 700;
        margin-bottom: 10px;
        text-transform: uppercase;
        padding: 4px 14px;
        background: rgba(194, 139, 80, 0.12);
        border-radius: 20px;
        border: 1px solid rgba(194, 139, 80, 0.25);
        animation: badgeGlowPulse 3s ease-in-out infinite;
    }

    .cta-title {
        font-family: 'Playfair Display', serif;
        font-size: 32px;
        color: #1a3622;
        font-weight: 700;
        margin-bottom: 10px;
        line-height: 1.25;
        letter-spacing: -0.3px;
        transition: color 0.3s ease;
    }

    .cta-card:hover .cta-title {
        color: #112d1b;
    }

    .cta-desc {
        font-family: 'Poppins', sans-serif;
        font-size: 14.5px;
        color: #435e4b;
        font-weight: 400;
        line-height: 1.55;
    }

    /* ========================================================= */
    /* 🔘 5. CTA BUTTON MICRO-MOTION                             */
    /* ========================================================= */
    .cta-action {
        position: relative;
        z-index: 3;
    }

    .cta-btn {
        background: #1a3622;
        color: #ffffff;
        text-decoration: none;
        padding: 14px 34px;
        border-radius: 50px;
        font-family: 'Poppins', sans-serif;
        font-size: 14.5px;
        font-weight: 600;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 8px 22px rgba(26, 54, 34, 0.22);
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
    }

    .cta-btn span.btn-arrow {
        transition: transform 0.3s ease;
        display: inline-block;
    }

    .cta-btn:hover {
        background: #2d6a4f;
        transform: scale(1.06);
        box-shadow: 0 12px 28px rgba(45, 106, 79, 0.35);
    }

    .cta-btn:hover span.btn-arrow {
        transform: translateX(5px);
    }

    /* ========================================================= */
    /* 🎬 6. ANIMATION KEYFRAMES & SCROLL REVEAL                 */
    /* ========================================================= */
    @keyframes ctaAmbientBreathe {
        0% { transform: translate(-50%, -50%) scale(0.92); opacity: 0.6; }
        100% { transform: translate(-50%, -50%) scale(1.08); opacity: 0.95; }
    }

    @keyframes ctaDriftParticle {
        0% { transform: translateY(0) translateX(0); opacity: 0.3; }
        50% { transform: translateY(-40px) translateX(25px); opacity: 0.9; }
        100% { transform: translateY(0) translateX(0); opacity: 0.3; }
    }

    @keyframes badgeGlowPulse {
        0%, 100% { box-shadow: 0 0 0 rgba(194, 139, 80, 0); }
        50% { box-shadow: 0 0 12px rgba(194, 139, 80, 0.35); }
    }

    /* Scroll Animation Reveal */
    .cta-banner-section.scroll-animate .anim-item {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .cta-banner-section.scroll-animate.show .anim-item {
        opacity: 1;
        transform: translateY(0);
    }

    /* Mobile Responsive */
    @media (max-width: 850px) {
        .cta-banner-section { padding: 35px 5%; }
        .cta-card {
            flex-direction: column;
            text-align: center;
            padding: 35px 25px;
            gap: 24px;
        }
        .cta-content { max-width: 100%; }
        .cta-title { font-size: 26px; }
    }
</style>

<!-- Scroll Animation Wrapper -->
<section class="cta-banner-section scroll-animate" id="ctaBannerSec">
    
    <!-- ✨ Floating Motion Light Particles -->
    <div class="cta-particle cp-1"></div>
    <div class="cta-particle cp-2"></div>

    <!-- 🎴 CTA Card with 3D Tilt & Glass Shine -->
    <div class="cta-card anim-item" id="interactiveCtaCard">
        
        <!-- Decorative Corner Leaf SVG -->
        <svg class="cta-inner-leaf" viewBox="0 0 150 150" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M140 140 C100 120 70 80 80 20 C100 50 130 90 140 140 Z" fill="#2d6a4f"/>
            <path d="M140 140 C110 100 80 50 20 40 C60 70 100 110 140 140 Z" fill="#52b788"/>
            <path d="M140 140 Q90 90 20 40" stroke="#74c69d" stroke-width="2.5"/>
        </svg>

        <div class="cta-content">
            <!-- Pulsing Badge -->
            <div class="cta-badge">
                <span>🌿</span> 100% Certified Organic Harvest
            </div>

            <h2 class="cta-title">Transform Your Health with 100% Pure &amp; Organic Goodness</h2>
            <p class="cta-desc">Discover nature's finest dry fruits and rare wellness herbs, handpicked and delivered straight to your home.</p>
        </div>

        <!-- Animated Button -->
        <div class="cta-action">
            <a href="products.php" class="cta-btn">
                <span>Explore Now</span>
                <span class="btn-arrow">&rarr;</span>
            </a>
        </div>

    </div>
</section>

<!-- ========================================================= -->
<!-- ⚙️ JAVASCRIPT: MOUSE 3D TILT & SCROLL TRIGGER             -->
<!-- ========================================================= -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    
    // 1. Interactive 3D Subtle Tilt on Mouse Move
    const ctaCard = document.getElementById('interactiveCtaCard');
    if (ctaCard) {
        ctaCard.addEventListener('mousemove', function(e) {
            const rect = ctaCard.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            // Subtle 3D tilt angles
            const rotateX = ((y - centerY) / centerY) * -5;
            const rotateY = ((x - centerX) / centerX) * 5;

            // Lift up (translateY -12px) ke sath 3D rotate
            ctaCard.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-12px) scale(1.015)`;
        });

        ctaCard.addEventListener('mouseleave', function() {
            ctaCard.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0) scale(1)`;
        });
    }

    // 2. Scroll Trigger (IntersectionObserver)
    const ctaSec = document.getElementById('ctaBannerSec');
    if (ctaSec) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    ctaSec.classList.add('show');
                }
            });
        }, { threshold: 0.2 });
        observer.observe(ctaSec);
    }
});
</script>
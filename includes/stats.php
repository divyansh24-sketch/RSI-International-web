<style>
    /* ========================================================= */
    /* 🌿 1. BASIC & CLASSIC STATS SECTION                       */
    /* ========================================================= */
    .stats-section {
        background-color: #f4efe6;
        padding: 60px 8%;
        border-top: 1px solid #eae3d5;
        border-bottom: 1px solid #eae3d5;
        position: relative;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        max-width: 1200px;
        margin: 0 auto;
    }

    .stat-item {
        text-align: center;
        padding: 20px 24px;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Subtle vertical divider line between columns on desktop */
    .stat-item:not(:last-child)::after {
        content: '';
        position: absolute;
        right: 0;
        top: 20%;
        height: 60%;
        width: 1px;
        background: #ded5c5;
    }

    /* Clean Minimal Icon */
    .stat-icon {
        width: 44px;
        height: 44px;
        margin-bottom: 14px;
        color: #8c7348;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease, color 0.3s ease;
    }

    .stat-item:hover .stat-icon {
        transform: translateY(-3px);
        color: #1e3827;
    }

    /* Classic Serif Number */
    .stat-number {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(38px, 4vw, 48px);
        font-weight: 600;
        color: #1e3827;
        line-height: 1.1;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    /* Clean Label */
    .stat-text {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: #637667;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    /* ========================================================= */
    /* 📱 RESPONSIVE DESIGN                                      */
    /* ========================================================= */
    @media (max-width: 992px) {
        .stats-container {
            grid-template-columns: repeat(2, 1fr);
            row-gap: 36px;
        }
        .stat-item:nth-child(2)::after {
            display: none;
        }
        .stats-section {
            padding: 50px 6%;
        }
    }

    @media (max-width: 580px) {
        .stats-container {
            grid-template-columns: 1fr;
            row-gap: 28px;
        }
        .stat-item::after {
            display: none !important;
        }
        .stats-section {
            padding: 40px 20px;
        }
        .stat-number {
            font-size: 36px;
        }
    }
</style>

<section class="stats-section" id="statsSection">
    <div class="stats-container">
        
        <!-- Stat 1: Happy Customers -->
        <div class="stat-item">
            <div class="stat-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div class="stat-number" data-target="15000" data-suffix="K+">0</div>
            <div class="stat-text">Happy Customers</div>
        </div>

        <!-- Stat 2: Natural Products -->
        <div class="stat-item">
            <div class="stat-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                </svg>
            </div>
            <div class="stat-number" data-target="120" data-suffix="+">0</div>
            <div class="stat-text">Natural Products</div>
        </div>

        <!-- Stat 3: Years Experience -->
        <div class="stat-item">
            <div class="stat-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="7"></circle>
                    <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                </svg>
            </div>
            <div class="stat-number" data-target="25" data-suffix="+">0</div>
            <div class="stat-text">Years Experience</div>
        </div>

        <!-- Stat 4: % Organic -->
        <div class="stat-item">
            <div class="stat-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <polyline points="9 12 11 14 15 10"></polyline>
                </svg>
            </div>
            <div class="stat-number" data-target="100" data-suffix="%">0</div>
            <div class="stat-text">% Organic Certified</div>
        </div>

    </div>
</section>

<!-- Smooth & Lightweight Number Counter Script -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const statsSection = document.getElementById('statsSection');
    const statNumbers = document.querySelectorAll('.stat-number');
    let hasAnimated = false;

    function runCounters() {
        statNumbers.forEach(elem => {
            const rawTarget = parseFloat(elem.getAttribute('data-target'));
            const suffix = elem.getAttribute('data-suffix') || '';
            const duration = 2000;
            const startTimestamp = performance.now();

            function updateCounter(currentTimestamp) {
                const elapsed = currentTimestamp - startTimestamp;
                const progress = Math.min(elapsed / duration, 1);
                const easeOutProgress = 1 - Math.pow(1 - progress, 3);
                let currentValue = rawTarget * easeOutProgress;

                if (suffix === 'K+') {
                    const kValue = Math.floor(currentValue / 1000);
                    elem.textContent = kValue + suffix;
                } else {
                    elem.textContent = Math.floor(currentValue) + suffix;
                }

                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                } else {
                    if (suffix === 'K+') {
                        elem.textContent = Math.floor(rawTarget / 1000) + suffix;
                    } else {
                        elem.textContent = rawTarget + suffix;
                    }
                }
            }
            requestAnimationFrame(updateCounter);
        });
    }

    if (statsSection) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !hasAnimated) {
                    hasAnimated = true;
                    runCounters();
                }
            });
        }, { threshold: 0.2 });
        observer.observe(statsSection);
    }
});
</script>
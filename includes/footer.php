<style>
    /* ========================================================= */
    /* 🌿 1. COMPACT & CLASSIC BOTANICAL FOOTER                  */
    /* ========================================================= */
    .site-footer {
        background-color: #f4efe6;
        border-top: 1px solid #eae2d4;
        color: #4b5e51;
        padding: 42px 7% 20px 7%; /* Compact padding */
        font-family: 'Hind', sans-serif;
        position: relative;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.3fr 1.8fr 1.1fr; /* Brand | Side-by-side Links | Contact */
        gap: 40px;
        padding-bottom: 26px;
        border-bottom: 1px solid #ded5c5;
        align-items: start;
    }

    /* Brand Column */
    .footer-brand {
        display: flex;
        flex-direction: column;
    }

    .footer-logo {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        margin-bottom: 14px;
        transition: transform 0.25s ease;
    }

    .footer-logo:hover {
        transform: translateY(-1px);
    }

    /* Circular Emblem Logo Wrapper */
    .footer-logo-wrap {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        overflow: hidden;
        background: #ffffff;
        border: 1.5px solid #ded5c5;
        box-shadow: 0 2px 8px rgba(30, 56, 39, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.25s ease;
    }

    .footer-logo:hover .footer-logo-wrap {
        transform: scale(1.06);
    }

    .footer-logo-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        mix-blend-mode: multiply;
    }

    .footer-brand-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 21px;
        font-weight: 700;
        color: #1e3827;
        letter-spacing: -0.2px;
        line-height: 1.2;
    }

    .footer-bio {
        font-size: 14px;
        line-height: 1.62;
        color: #55685a;
        max-width: 320px;
        margin-bottom: 14px;
    }

    /* 🌾 Side-by-Side Links Group (Quick Links & Our Collections saath me) */
    .footer-links-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 32px;
    }

    /* Column Headings */
    .footer-col h4 {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 16.5px;
        color: #1e3827;
        font-weight: 600;
        margin-bottom: 14px;
        position: relative;
    }

    .footer-col h4::after {
        content: '';
        display: block;
        width: 24px;
        height: 1.5px;
        background: #8c7348;
        margin-top: 5px;
    }

    /* Footer Links List */
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .footer-links li a {
        text-decoration: none;
        color: #55685a;
        font-size: 14px;
        font-family: 'Hind', sans-serif;
        transition: color 0.2s ease, transform 0.2s ease;
        display: inline-block;
    }

    .footer-links li a:hover {
        color: #1e3827;
        transform: translateX(3px);
    }

    /* Contact Details */
    .footer-contact-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 11px;
        font-size: 14px;
        color: #55685a;
    }

    .footer-contact-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        line-height: 1.5;
    }

    .footer-contact-list li svg {
        color: #8c7348;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .footer-contact-list a {
        color: #55685a;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .footer-contact-list a:hover {
        color: #1e3827;
    }

    /* ========================================================= */
    /* 📜 2. BOTTOM COPYRIGHT BAR                                */
    /* ========================================================= */
    .footer-bottom {
        max-width: 1200px;
        margin: 0 auto;
        padding-top: 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        color: #728475;
    }

    .footer-bottom-links {
        display: flex;
        gap: 18px;
    }

    .footer-bottom-links a {
        color: #728475;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .footer-bottom-links a:hover {
        color: #1e3827;
    }

    /* ========================================================= */
    /* 📱 RESPONSIVE DESIGN                                      */
    /* ========================================================= */
    @media (max-width: 992px) {
        .site-footer {
            padding: 38px 6% 20px 6%;
        }
        .footer-container {
            grid-template-columns: 1fr 1fr;
            gap: 32px;
        }
        .footer-brand {
            grid-column: 1 / -1;
        }
        .footer-links-group {
            grid-column: 1 / 2;
        }
        .footer-contact-col {
            grid-column: 2 / 3;
        }
    }

    @media (max-width: 600px) {
        .site-footer {
            padding: 32px 18px 18px 18px;
        }
        .footer-container {
            grid-template-columns: 1fr;
            gap: 24px;
        }
        .footer-brand {
            grid-column: auto;
        }
        /* Mobile par bhi Quick Links aur Our Collections side-by-side rahenge */
        .footer-links-group {
            grid-column: auto;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .footer-contact-col {
            grid-column: auto;
        }
        .footer-bottom {
            flex-direction: column;
            gap: 8px;
            text-align: center;
        }
    }
</style>

<!-- 🌿 Classic Simple Botanical Footer for R.S. International -->
<footer class="site-footer">
    <div class="footer-container">
        
        <!-- 1. Brand Column -->
        <div class="footer-brand">
            <a href="index.php" class="footer-logo">
                <div class="footer-logo-wrap">
                    <img 
                        src="assets/images/logo1.jpeg" 
                        alt="R.S. International Logo" 
                        class="footer-logo-img" 
                        onerror="this.src='images/logo.png';"
                    >
                </div>
                <span class="footer-brand-title">RS International</span>
            </a>
            <p class="footer-bio">
               Your trusted supplier of herbal medicines, medicinal herbs, herbal extracts, natural gums, dry fruits, and vegetable seeds, delivering quality products across India.
</p>
            </p>
        </div>

        <!-- 2. Side-by-Side Links Group: Quick Links + Our Collections -->
        <div class="footer-links-group">
            <!-- Quick Links Column -->
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="medicinal-herbs.php">Products</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>

            <!-- Our Collections Column (Directly to the side of Quick Links) -->
            <div class="footer-col">
                <h4>Our Collections</h4>
                <ul class="footer-links">
                    <li><a href="medicinal-herbs.php">Medicinal Herbs</a></li>
                    <li><a href="herbal-extracts.php">Herbal Extracts</a></li>
                    <li><a href="spices.php">Spices &amp; Blends</a></li>
                    <li><a href="dry-fruits.php">Dry Fruits &amp; Nuts</a></li>
                    <li><a href="vegetable-seeds.php">Vegetable Seeds</a></li>
                    <li><a href="essential-oils.php">Gums &amp; Resins</a></li>
                </ul>
            </div>
        </div>

        <!-- 3. Contact & Location Column -->
        <div class="footer-col footer-contact-col">
            <h4>Get in Touch</h4>
            <ul class="footer-contact-list">
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span> Address • 1071-72, Gandhi Gali, Fatehpuri - Delhi-110006  </span>
                </li>
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <a href="mailto:info@rsinternational.com">rsinternational2011@gmail.com</a>
                </li>
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    <a href="tel:+919876543210">+91 9810977161 ,<br>011-41023511</a>
                
                </li>
            </ul>
        </div>

    </div>

    <!-- Bottom Copyright Row -->
    <div class="footer-bottom">
        <div>&copy; <?php echo date("Y"); ?> RS International. All rights reserved.</div>
        <div class="footer-bottom-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
        </div>
    </div>
</footer>
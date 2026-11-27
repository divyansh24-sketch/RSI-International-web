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
        text-decoration: none;
        margin-bottom: 14px;
        transition: transform 0.25s ease, opacity 0.2s ease;
    }

    .footer-logo:hover {
        transform: translateY(-1px);
        opacity: 0.94;
    }

    /* Smart Auto-Crop Wrapper for logo4.png (Like Navbar) */
    .footer-logo-crop {
        height: 60px;
        width: 240px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        position: relative;
    }

    .footer-logo-img {
        height: 290px;
        width: 290px;
        max-width: none;
        object-fit: contain;
        display: block;
        flex-shrink: 0;
        margin-left: -22px;
        mix-blend-mode: multiply;
        transition: transform 0.25s ease;
    }

    .footer-logo:hover .footer-logo-img {
        transform: scale(1.03);
    }

    .footer-bio {
        font-size: 17px;
        line-height: 1.62;
        color: #55685a;
        max-width: 320px;
        margin-bottom: 14px;
    }

    /* 🌐 Social Icons */
    .footer-socials {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 4px;
    }

    .footer-social-link {
        width: 66px;
        height: 66px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #ded5c5;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #1e3827;
        text-decoration: none;
        transition: all 0.25s ease;
        box-shadow: 0 2px 6px rgba(30, 56, 39, 0.06);
    }

    .footer-social-link svg {
        transition: transform 0.2s ease;
    }

    .footer-social-link:hover {
        background: #1e3827;
        color: #ffffff;
        border-color: #1e3827;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(30, 56, 39, 0.15);
    }

    .footer-social-link:hover svg {
        transform: scale(2.08);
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
        font-size: 17.5px;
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
        gap: 12px;
        font-size: 16.5px;
        color: #55685a;
    }

    .footer-contact-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        line-height: 1.5;
    }

    .footer-contact-list li svg {
        color: #8c7348;
        flex-shrink: 0;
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
        .footer-logo-crop {
            height: 50px;
            width: 200px;
        }
        .footer-logo-img {
            height: 245px;
            width: 245px;
            margin-left: -18px;
        }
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
        
        <!-- 1. Brand Column (With logo4.png) -->
        <div class="footer-brand">
            <a href="index.php" class="footer-logo" title="R.S. International">
                <div class="footer-logo-crop">
                    <img 
                        src="assets/images/logo4.png" 
                        alt="R.S. International" 
                        class="footer-logo-img" 
                    >
                </div>
            </a>
            <p class="footer-bio">
               Your trusted supplier of  MEDICINAL HERBS, HERBAL EXTRACTS, SPICES, DRY FRUITS, VEGETABLE SEEDS and NATURAL RESINS, delivering quality products across India.
            </p>

            <!-- 🌐 Social Media Links -->
            <div class="footer-socials">
                <!-- Facebook -->
                <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Facebook">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                    </svg>
                </a>

                <!-- Instagram -->
                <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="Instagram">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                </a>

                <!-- LinkedIn -->
                <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" class="footer-social-link" aria-label="LinkedIn">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                        <rect x="2" y="9" width="4" height="12"></rect>
                        <circle cx="4" cy="4" r="2"></circle>
                    </svg>
                </a>
            </div>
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
                    <li><a href="gums.php">Gums &amp; Resins</a></li>
                </ul>
            </div>
        </div>

        <!-- 3. Contact & Location Column -->
        <div class="footer-col footer-contact-col">
            <h4>Get in Touch</h4>
            <ul class="footer-contact-list">
                <!-- Address -->
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span> Address • 1071-72, II floor ,Gandhi Gali, Fatehpuri, Delhi - 110006 <br> INDIA</span>
                </li>

                <!-- Email -->
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <a href="mailto:rsinternational2011@gmail.com">rsinternational2011@gmail.com</a>
                </li>

                <!-- 💬 WhatsApp Mobile -->
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.63C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.04 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.16 12.04 20.16C10.66 20.16 9.3 19.8 8.1 19.08L7.81 18.91L4.69 19.73L5.52 16.69L5.33 16.39C4.54 15.13 4.12 13.54 4.12 11.91C4.12 7.37 7.82 3.67 12.05 3.67M9.22 7.39C9.04 7.39 8.75 7.46 8.5 7.73C8.25 8 7.55 8.66 7.55 10C7.55 11.34 8.53 12.63 8.67 12.82C8.81 13 10.6 15.77 13.33 16.95C14 17.24 14.52 17.41 14.92 17.54C15.58 17.75 16.19 17.72 16.66 17.65C17.19 17.57 18.29 16.98 18.52 16.33C18.75 15.68 18.75 15.13 18.68 15.01C18.61 14.89 18.43 14.82 18.15 14.68C17.87 14.54 16.5 13.87 16.25 13.78C16 13.69 15.81 13.64 15.63 13.92C15.45 14.2 14.92 14.82 14.76 15.01C14.6 15.2 14.44 15.22 14.16 15.08C13.88 14.94 13 14.65 11.94 13.71C11.12 12.97 10.56 12.06 10.4 11.78C10.24 11.5 10.38 11.35 10.52 11.21C10.65 11.08 10.81 10.87 10.95 10.71C11.09 10.55 11.14 10.43 11.23 10.25C11.32 10.06 11.28 9.9 11.21 9.76C11.14 9.62 10.59 8.25 10.36 7.7C10.14 7.16 9.91 7.23 9.75 7.22C9.59 7.22 9.4 7.22 9.22 7.39Z"></path>
                    </svg>
                    <a href="https://wa.me/919810977161" target="_blank" rel="noopener noreferrer">+91 9810977161 ,  <br>+91 9212266161</a>
                </li>

                <!-- ☎️ Landline Number -->
                <li>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    <a href="tel:01141023511"> +91 011-41023511 
                       </a>
                </li>
            </ul>  
        </div>

    </div>

    <!-- Bottom Copyright Row -->
    <div class="footer-bottom">
        <div>&copy; <?php echo date("Y"); ?> <strong>R.S. International</strong>. All rights reserved. Made with ❤️ BY Devlofox</div>
        <div class="footer-bottom-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
        </div>
    </div>
</footer>
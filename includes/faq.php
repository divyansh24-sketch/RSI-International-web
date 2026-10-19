<style>
    /* ========================================================= */
    /* 🌿 1. CLEAN HORIZONTAL CONTACT SECTION                    */
    /* ========================================================= */
    .contact-section {
        background-color: #f8f6f0;
        padding: 55px 7%;
        border-top: 1px solid #eae5db;
        border-bottom: 1px solid #eae5db;
    }

    .contact-container {
        max-width: 1220px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1fr 1.05fr;
        gap: 42px;
        align-items: center;
    }

    /* ========================================================= */
    /* 🖼️ 2. COLUMN 1: LEFT IMAGE                                */
    /* ========================================================= */
    .contact-img-col {
        width: 100%;
        height: 235px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(30, 56, 39, 0.06);
        background-color: #ede8df;
    }

    .contact-img-col img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* ========================================================= */
    /* ✍️ 3. COLUMN 2: CENTER TEXT & CONTACT DETAILS             */
    /* ========================================================= */
    .contact-info-col {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .contact-heading {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 32px;
        color: #1e3827;
        font-weight: 600;
        margin-bottom: 12px;
        letter-spacing: -0.3px;
    }

    .contact-subtext {
        font-family: 'Hind', sans-serif;
        font-size: 14.5px;
        color: #55685a;
        line-height: 1.6;
        margin-bottom: 22px;
    }

    .contact-details {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        color: #3b5042;
    }

    .contact-item svg {
        color: #4b6253;
        flex-shrink: 0;
    }

    .contact-item a {
        color: #3b5042;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .contact-item a:hover {
        color: #1e3827;
    }

    /* ========================================================= */
    /* 📮 4. COLUMN 3: RIGHT MINIMAL FORM                        */
    /* ========================================================= */
    .contact-form-col {
        width: 100%;
    }

    .contact-form {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .contact-input,
    .contact-textarea {
        width: 100%;
        padding: 11px 14px;
        border-radius: 6px;
        border: 1px solid #ded5c7;
        background-color: #ffffff;
        font-family: 'Hind', sans-serif;
        font-size: 14px;
        color: #243a2c;
        outline: none;
        transition: border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .contact-input::placeholder,
    .contact-textarea::placeholder {
        color: #9baa9f;
    }

    .contact-input:focus,
    .contact-textarea:focus {
        border-color: #1e3827;
        box-shadow: 0 0 0 2px rgba(30, 56, 39, 0.08);
    }

    .contact-textarea {
        resize: none;
        height: 78px;
    }

    .contact-submit-btn {
        background-color: #1e3827;
        color: #ffffff;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.3px;
        cursor: pointer;
        width: 100%;
        transition: background-color 0.25s ease, transform 0.2s ease;
    }

    .contact-submit-btn:hover {
        background-color: #2a4c35;
    }

    /* ========================================================= */
    /* 📱 RESPONSIVE DESIGN                                      */
    /* ========================================================= */
    @media (max-width: 992px) {
        .contact-container {
            grid-template-columns: 1fr 1fr;
            gap: 32px;
        }
        .contact-img-col {
            grid-column: span 2;
            height: 260px;
        }
    }

    @media (max-width: 650px) {
        .contact-section {
            padding: 45px 20px;
        }
        .contact-container {
            grid-template-columns: 1fr;
            gap: 26px;
        }
        .contact-img-col {
            grid-column: span 1;
            height: 200px;
        }
        .contact-heading {
            font-size: 28px;
        }
    }
</style>

<section class="contact-section" id="contactSection">
    <div class="contact-container">
        
        <!-- 1. Left: Botanical Image -->
        <div class="contact-img-col">
            <img src="assets/images/herbs.jpg" alt="Botanical herbs and mortar" onerror="this.src='https://images.unsplash.com/photo-1540420773420-3366772f4999?w=600&auto=format&fit=crop&q=80'">
        </div>

        <!-- 2. Center: Text & Contact Details -->
        <div class="contact-info-col">
            <h2 class="contact-heading">Get in Touch</h2>
            <p class="contact-subtext">Have any questions or need assistance? We're here to help. Reach out to us and we'll get back to you as soon as possible.</p>
            
            <div class="contact-details">
                <div class="contact-item">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    <a href="tel:+919876543210">+91 98765 43210</a>
                </div>
                <div class="contact-item">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <a href="mailto:info@rsinternational.com">info@rsinternational.com</a>
                </div>
                <div class="contact-item">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span>New Delhi, India</span>
                </div>
            </div>
        </div>

        <!-- 3. Right: Minimal Form -->
        <div class="contact-form-col">
            <form id="contactForm" class="contact-form" action="#" method="POST">
                <input type="text" name="name" class="contact-input" placeholder="Your Name" required>
                <input type="email" name="email" class="contact-input" placeholder="Your Email" required>
                <textarea name="message" class="contact-textarea" placeholder="Your Message" rows="3" required></textarea>
                <button type="submit" class="contact-submit-btn">Send Message</button>
            </form>
        </div>

    </div>
</section>
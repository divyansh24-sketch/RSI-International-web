<style>
  /* ========================================================= */
  /* 🏆 CERTIFICATION STRIP WITH HEADER (3 COLUMNS)            */
  /* ========================================================= */
  .cert-strip-section {
    background: #ffffff;
    border-top: 1px solid #eae5db;
    border-bottom: 1px solid #eae5db;
    padding: 42px 4% 35px 4%;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
  }

  /* 🌿 ●──────── OUR CERTIFICATIONS ────────● */
  .cert-title-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 22px;
    max-width: 980px;
    margin: 0 auto 36px auto;
    padding: 0 10px;
  }

  .cert-main-heading {
    font-size: 20px;
    font-weight: 800;
    color: #1e3827;
    letter-spacing: 2.2px;
    text-transform: uppercase;
    margin: 0;
    white-space: nowrap;
  }

  /* Line with Dot at the Outer Ends */
  .cert-line-bar {
    flex: 1;
    height: 1.5px;
    background: #5b6e62;
    position: relative;
    display: flex;
    align-items: center;
  }

  .cert-line-bar.left {
    justify-content: flex-start;
  }

  .cert-line-bar.right {
    justify-content: flex-end;
  }

  .cert-line-bar::before {
    content: '';
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #5b6e62;
    flex-shrink: 0;
  }

  /* ========================================================= */
  /* 🌾 3 Columns Grid                                         */
  /* ========================================================= */
  .cert-strip-container {
    max-width: 980px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    align-items: start;
  }

  .cert-column {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 0 24px;
    border-right: 1px solid #e5ded3;
  }

  .cert-column:last-child {
    border-right: none;
  }

  /* Centered Logo Box */
  .cert-logo-box {
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
  }

  .cert-logo-box img {
    max-height: 64px;
    max-width: 110px;
    width: auto;
    object-fit: contain;
    display: block;
    transition: transform 0.25s ease;
  }

  .cert-column:hover .cert-logo-box img {
    transform: scale(1.06);
  }

  /* Deep Navy Bold Title */
  .cert-title {
    font-size: 14.5px;
    font-weight: 800;
    color: #0b3967;
    margin: 0 0 6px 0;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    line-height: 1.3;
  }

  /* Subtitle Description */
  .cert-desc {
    font-size: 12.5px;
    color: #3b4941;
    line-height: 1.45;
    margin: 0;
    max-width: 220px;
  }

  /* ========================================================= */
  /* 📱 RESPONSIVE (Tablets & Mobile)                          */
  /* ========================================================= */
  @media (max-width: 768px) {
    .cert-strip-container {
      grid-template-columns: 1fr;
      row-gap: 24px;
    }
    .cert-column {
      border-right: none;
      border-bottom: 1px solid #e5ded3;
      padding-bottom: 22px;
      padding-left: 0;
      padding-right: 0;
    }
    .cert-column:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }
  }

  @media (max-width: 600px) {
    .cert-title-wrapper {
      gap: 12px;
      margin-bottom: 24px;
    }
    .cert-main-heading {
      font-size: 16px;
      letter-spacing: 1.2px;
    }
  }
</style>

<!-- 🌿 CERTIFICATIONS STRIP -->
<div class="cert-strip-section">

  <!-- 🌿 Header: ●──────── OUR CERTIFICATIONS ────────● -->
  <div class="cert-title-wrapper">
    <div class="cert-line-bar left"></div>
    <h2 class="cert-main-heading">OUR CERTIFICATIONS</h2>
    <div class="cert-line-bar right"></div>
  </div>

  <div class="cert-strip-container">

    <!-- 1. FSSAI LICENSED -->
    <div class="cert-column">
      <div class="cert-logo-box">
        <img 
          src="assets/images/c1.png" 
          alt="FSSAI Logo" 
          loading="lazy"
          onerror="this.src='https://upload.wikimedia.org/wikipedia/en/e/e2/FSSAI_logo.png';"
        >
      </div>
      <h4 class="cert-title">FSSAI LICENSED</h4>
      <p class="cert-desc">Food Safety and Standards<br>Authority of India</p>
    </div>

    <!-- 2. MSME REGISTERED -->
    <div class="cert-column">
      <div class="cert-logo-box">
        <img 
          src="assets/images/msme.png" 
          alt="MSME Logo" 
          loading="lazy"
          onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/e/ea/MSME_logo.png';"
        >
      </div>
      <h4 class="cert-title">MSME REGISTERED</h4>
      <p class="cert-desc">Ministry of Micro, Small &amp;<br>Medium Enterprises</p>
    </div>

    <!-- 3. IEC APPROVED -->
    <div class="cert-column">
      <div class="cert-logo-box">
        <img 
          src="assets/images/iec.png" 
          alt="IEC Logo" 
          loading="lazy"
          onerror="this.src='assets/images/iec.png';"
        >
      </div>
      <h4 class="cert-title">IEC CERTIFIED</h4>
      <p class="cert-desc">Importer Exporter Code<br>DGFT, Govt. of India</p>
    </div>

  </div>
</div>
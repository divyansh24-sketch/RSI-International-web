<style>
  .site-header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 68px;
    max-height: 68px;
    z-index: 1000;
    box-sizing: border-box;
    background: rgba(253, 251, 248, 0.94);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-bottom: 1px solid rgba(226, 221, 211, 0.4);
    box-shadow: 0 2px 14px rgba(15, 39, 29, 0.04);
    display: flex;
    align-items: center;
    transition: height 0.3s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.3s ease, box-shadow 0.3s ease;
  }

  .site-header.scrolled {
    height: 60px;
    max-height: 60px;
    background: rgba(255, 255, 255, 0.98);
    box-shadow: 0 4px 20px rgba(15, 39, 29, 0.08);
    border-bottom-color: rgba(226, 221, 211, 0.6);
  }

  .site-header .container {
    width: 100%;
    max-width: 1220px;
    padding: 0 20px;
    margin: 0 auto;
  }

  .site-header .navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    height: 100%;
    gap: 16px;
  }

  .site-header .brand-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    flex-shrink: 0;
    transition: transform 0.3s ease;
  }

  .site-header .brand-logo:hover {
    transform: translateY(-1px);
  }

  .site-header .logo-leaf-icon {
    width: 34px;
    height: 34px;
    min-width: 34px;
    background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 100%);
    border-radius: 50% 8px 50% 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(27, 67, 50, 0.22);
    transition: transform 0.35s ease;
  }

  .site-header .brand-logo:hover .logo-leaf-icon {
    transform: rotate(-10deg) scale(1.08);
  }

  .site-header .brand-text {
    display: flex;
    flex-direction: column;
  }

  .site-header .brand-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 1.22rem;
    font-weight: 700;
    color: #0f271d;
    line-height: 1.1;
    white-space: nowrap;
  }

  .site-header .brand-sub {
    font-family: 'Poppins', sans-serif;
    font-size: 0.62rem;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #c28b50;
    font-weight: 600;
    line-height: 1;
    margin-top: 2px;
    white-space: nowrap;
  }

  .site-header .nav-links {
    display: flex;
    align-items: center;
    gap: 20px;
    list-style: none;
    margin: 0;
    padding: 0;
    flex-shrink: 1;
    white-space: nowrap;
  }

  .site-header .nav-link {
    font-family: 'Poppins', sans-serif;
    font-size: 0.88rem;
    font-weight: 500;
    color: #192e22;
    text-decoration: none;
    position: relative;
    padding: 6px 2px;
    transition: color 0.2s ease;
    white-space: nowrap;
  }

  .site-header .nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: #2d6a4f;
    transition: width 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    border-radius: 2px;
  }

  .site-header .nav-link:hover,
  .site-header .nav-link.active {
    color: #2d6a4f;
  }

  .site-header .nav-link:hover::after,
  .site-header .nav-link.active::after {
    width: 100%;
  }

  .site-header .header-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
  }

  .site-header .btn-shop-now {
    background: #1b4332;
    color: #ffffff;
    padding: 8px 18px;
    border-radius: 50px;
    font-family: 'Poppins', sans-serif;
    font-size: 0.82rem;
    font-weight: 600;
    letter-spacing: 0.3px;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 3px 10px rgba(15, 39, 29, 0.16);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    white-space: nowrap;
  }

  .site-header .btn-shop-now:hover {
    background: #2d6a4f;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(45, 106, 79, 0.25);
    color: #ffffff;
  }

  .site-header .mobile-toggle {
    display: none;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 5px;
    width: 40px;
    height: 40px;
    background: rgba(26, 54, 34, 0.05);
    border: 1px solid rgba(26, 54, 34, 0.12);
    border-radius: 10px;
    cursor: pointer;
  }

  .site-header .mobile-toggle span {
    display: block;
    height: 2.3px;
    width: 22px;
    background: #1a3622;
    border-radius: 2px;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease;
  }

  .site-header .mobile-toggle.active span:nth-child(1) {
    transform: translateY(7.3px) rotate(45deg);
  }

  .site-header .mobile-toggle.active span:nth-child(2) {
    opacity: 0;
    transform: scaleX(0);
  }

  .site-header .mobile-toggle.active span:nth-child(3) {
    transform: translateY(-7.3px) rotate(-45deg);
  }

  .site-header .dropdown {
    position: relative;
  }

  .site-header .dropdown-arrow {
    display: inline-block;
    transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    font-size: 11px;
  }

  .site-header .dropdown:hover .dropdown-arrow {
    transform: rotate(180deg);
    color: #1a3622;
  }

  .site-header .dropdown-content {
    position: absolute;
    top: 100%;
    left: 50%;
    margin-top: 18px;
    transform: translateX(-50%) translateY(14px) scale(0.95);
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(16px);
    min-width: 210px;
    box-shadow: 0 16px 40px rgba(26, 54, 34, 0.15);
    border-radius: 18px;
    padding: 10px 0;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.35s ease, transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), visibility 0.35s;
    border: 1px solid rgba(26, 54, 34, 0.08);
    overflow: hidden;
  }

  .site-header .dropdown:hover .dropdown-content {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(0) scale(1);
  }

  .site-header .dropdown-content a {
    color: #4a4a4a;
    padding: 10px 22px;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 13.5px;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
  }

  .site-header .dropdown-content a::before {
    content: '\2022';
    color: #2a5234;
    opacity: 0;
    transform: translateX(-8px);
    transition: all 0.25s ease;
  }

  .site-header .dropdown-content a:hover {
    background-color: rgba(26, 54, 34, 0.07);
    color: #1a3622;
    padding-left: 28px;
    font-weight: 500;
  }

  .site-header .dropdown-content a:hover::before {
    opacity: 1;
    transform: translateX(0);
  }

  @media (max-width: 1120px) and (min-width: 1025px) {
    .site-header .nav-links {
      gap: 13px;
    }

    .site-header .nav-link {
      font-size: 0.82rem;
    }

    .site-header .brand-title {
      font-size: 1.12rem;
    }

    .site-header .btn-shop-now {
      padding: 7px 14px;
      font-size: 0.78rem;
    }
  }

  @media (max-width: 1024px) {
    .site-header .mobile-toggle {
      display: flex;
      flex-shrink: 0;
      z-index: 1001;
    }

    .site-header .header-actions .btn-shop-now {
      display: none;
    }

    .site-header .nav-links {
      position: fixed;
      top: 62px;
      left: 0;
      width: 100%;
      max-height: calc(100vh - 62px);
      overflow-y: auto;
      background: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      flex-direction: column;
      align-items: flex-start;
      padding: 24px 28px;
      gap: 16px;
      box-shadow: 0 15px 30px rgba(15, 39, 29, 0.12);
      border-bottom: 1px solid rgba(226, 221, 211, 0.6);
      transform: translateY(-130%);
      transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
      z-index: 999;
    }

    .site-header .nav-links.active {
      transform: translateY(0);
    }

    .site-header .nav-link {
      font-size: 1rem;
      padding: 6px 0;
      width: 100%;
      display: block;
      border-bottom: 1px solid rgba(226, 221, 211, 0.3);
    }

    .site-header .dropdown-content,
    .site-header .dropdown:hover .dropdown-content {
      display: none;
      position: static;
      width: 100%;
      margin: 0;
      padding: 4px 0;
      transform: none;
      opacity: 0;
      visibility: hidden;
    }

    .site-header .dropdown.open .dropdown-content {
      display: block;
      opacity: 1;
      visibility: visible;
    }

    .site-header .dropdown.open .dropdown-arrow {
      transform: rotate(180deg);
    }
  }

  @media (max-width: 992px) {
    .site-header {
      height: 62px;
      max-height: 62px;
    }

    .site-header.scrolled {
      height: 58px;
      max-height: 58px;
    }
  }
</style>

<?php $currentPage = basename($_SERVER['PHP_SELF'] ?? ''); ?>
<header class="site-header" id="site-header">
  <div class="container">
    <nav class="navbar">
      <a href="index.php" class="brand-logo" aria-label="Herbal &amp; Naturals Home">
        <span class="logo-leaf-icon" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
          </svg>
        </span>
        <span class="brand-text">
          <span class="brand-title">Herbal &amp; Naturals</span>
          <span class="brand-sub">Pure Nature • Better Health</span>
        </span>
      </a>

      <ul class="nav-links" id="nav-links">
        <li><a href="index.php" class="nav-link<?= $currentPage === 'index.php' ? ' active' : '' ?>">Home</a></li>
        <li><a href="about.php" class="nav-link<?= $currentPage === 'about.php' ? ' active' : '' ?>">About Us</a></li>
        <li class="dropdown">
          <a href="products.php" class="nav-link<?= $currentPage === 'products.php' ? ' active' : '' ?>" id="productsDropdownToggle">
            Products <span class="dropdown-arrow">▾</span>
          </a>
          <div class="dropdown-content">
            <a href="products.php?cat=medicinal-herbs">Medicinal Herbs</a>
            <a href="products.php?cat=spices">Spices</a>
            <a href="products.php?cat=dry-fruits">Dry Fruits</a>
            <a href="products.php?cat=vegetable-seeds">Vegetable Seeds</a>
            <a href="products.php?cat=essential-oils">Essential Oils</a>
          </div>
        </li>
        <li><a href="gallery.php" class="nav-link<?= $currentPage === 'gallery.php' ? ' active' : '' ?>">Gallery</a></li>
        <li><a href="contact.php" class="nav-link">Contact</a></li>
      </ul>

      <div class="header-actions">
        <a href="index.php#products" class="btn-shop-now">
          <span>Explore Shop</span>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
        <button class="mobile-toggle" id="mobile-toggle" type="button" aria-label="Toggle navigation menu" aria-expanded="false">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </nav>
  </div>
</header>

<script>
  (function() {
    const siteHeader = document.getElementById('site-header');
    const mobileToggle = document.getElementById('mobile-toggle');
    const navLinks = document.getElementById('nav-links');
    const dropdown = siteHeader.querySelector('.dropdown');
    const dropdownToggle = document.getElementById('productsDropdownToggle');

    window.addEventListener('scroll', function() {
      siteHeader.classList.toggle('scrolled', window.scrollY > 25);
    }, { passive: true });

    mobileToggle.addEventListener('click', function(event) {
      event.stopPropagation();
      const isOpen = mobileToggle.classList.toggle('active');
      navLinks.classList.toggle('active', isOpen);
      mobileToggle.setAttribute('aria-expanded', String(isOpen));
      if (!isOpen) dropdown.classList.remove('open');
    });

    dropdownToggle.addEventListener('click', function(event) {
      if (window.innerWidth <= 1024) {
        event.preventDefault();
        event.stopPropagation();
        dropdown.classList.toggle('open');
      }
    });

    navLinks.querySelectorAll('.nav-link').forEach(function(link) {
      link.addEventListener('click', function() {
        if (link === dropdownToggle && window.innerWidth <= 1024) return;
        mobileToggle.classList.remove('active');
        navLinks.classList.remove('active');
        mobileToggle.setAttribute('aria-expanded', 'false');
        dropdown.classList.remove('open');
      });
    });

    document.addEventListener('click', function(event) {
      if (!siteHeader.contains(event.target)) {
        mobileToggle.classList.remove('active');
        navLinks.classList.remove('active');
        mobileToggle.setAttribute('aria-expanded', 'false');
        dropdown.classList.remove('open');
      }
    });
  })();
</script>
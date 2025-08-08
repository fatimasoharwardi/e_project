<?php
include '../includes/auth_check.php';
include_once __DIR__ . '/../includes/header_manufacturer.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>SRS Electrical Testing | Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --charcoal-black: #22272a;
      --charcoal-black-dark: #181b1d;
      --charcoal-black-light: #2d3236;
      --orange: #ff9800;
      --accent: #ff9800;
      --background: #f9fafb;
      --divider: #D6D6D6;
    }
    body {
      background: #f6f7fa;
      font-family: 'Poppins', Arial, sans-serif;
      color: var(--charcoal-black);
      position: relative;
      min-height: 100vh;
      overflow-x: hidden;
    }
    /* --- Main Background Design --- */
    body::before {
      content: "";
      position: fixed;
      left: -120px;
      top: -80px;
      width: 520px;
      height: 520px;
      background: radial-gradient(circle, var(--accent) 0%, #fff0 80%);
      opacity: 0.09;
      z-index: 0;
      border-radius: 50%;
      pointer-events: none;
      filter: blur(2px);
    }
    body::after {
      content: "";
      position: fixed;
      right: -120px;
      bottom: -80px;
      width: 520px;
      height: 520px;
      background: radial-gradient(circle, var(--charcoal-black) 0%, #fff0 80%);
      opacity: 0.08;
      z-index: 0;
      border-radius: 50%;
      pointer-events: none;
      filter: blur(2px);
    }
    .bg-circles {
      position: fixed;
      left: 50%;
      top: 50%;
      width: 100vw;
      height: 100vh;
      z-index: 0;
      pointer-events: none;
      transform: translate(-50%, -50%);
    }
    .bg-circles span {
      position: absolute;
      border-radius: 50%;
      opacity: 0.09;
      filter: blur(2px);
      pointer-events: none;
    }
    .bg-circles .circle1 {
      width: 420px; height: 420px;
      left: 10vw; top: 10vh;
      background: var(--accent);
    }
    .bg-circles .circle2 {
      width: 340px; height: 340px;
      right: 8vw; bottom: 12vh;
      background: var(--charcoal-black);
    }
    .bg-circles .circle3 {
      width: 220px; height: 220px;
      left: 60vw; top: 60vh;
      background: var(--accent);
    }
    /* --- Hero Block --- */
    .hero-block-section {
      width: 100%;
      background: transparent;
      padding: 64px 0 32px 0;
      display: flex;
      justify-content: center;
      align-items: center;
      border-bottom: 1.5px solid var(--divider);
      box-shadow: none;
      position: relative;
      z-index: 1;
      min-height: 420px;
      background: linear-gradient(120deg, #fffbe8 0%, #f9fafb 100%);
    }
    .hero-block-wrap {
      max-width: 1200px;
      width: 100%;
      display: flex;
      gap: 0;
      border-radius: 0;
      box-shadow: none;
      overflow: visible;
      border: none;
      background: transparent;
      flex-direction: row-reverse;
      align-items: center;
    }
    .hero-block-img-side {
      flex: 1.2;
      background: none;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 48px 16px;
      position: relative;
    }
    .hero-block-img-main {
      width: 340px;
      height: 340px;
      border-radius: 50%;
      background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=facearea&w=600&q=80') center/cover no-repeat;
      box-shadow: 0 8px 32px rgba(255,152,0,0.13);
      border: 6px solid var(--accent);
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      z-index: 2;
    }
    .hero-block-content-side {
      flex: 2;
      padding: 54px 56px;
      background: transparent;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: flex-start;
    }
    .hero-block-heading {
      font-size: 2.7rem;
      font-weight: 900;
      color: var(--charcoal-black-dark);
      margin-bottom: 18px;
      letter-spacing: 2px;
      text-shadow: 0 4px 16px rgba(255,152,0,0.09);
      position: relative;
      z-index: 2;
      text-transform: uppercase;
      line-height: 1.1;
      background: linear-gradient(90deg, var(--accent) 10%, var(--charcoal-black) 90%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .hero-block-heading::after {
      content: "";
      display: block;
      width: 90px;
      height: 7px;
      background: var(--accent);
      border-radius: 3px;
      margin: 18px 0 0 0;
      box-shadow: 0 2px 8px #ffe5c7;
      opacity: 0.8;
      animation: underlineAnim 1.2s cubic-bezier(.77,0,.18,1);
    }
    .hero-block-desc {
      font-size: 1.25rem;
      color: var(--charcoal-black);
      line-height: 1.7;
      font-weight: 500;
      margin-bottom: 32px;
      margin-top: 10px;
      text-shadow: 0 1px 0 #fff;
      letter-spacing: 0.5px;
      background: #fffbe8;
      border-radius: 10px;
      padding: 18px 22px 18px 0px;
      box-shadow: 0 2px 8px rgba(255,152,0,0.07);
    }
    .btn-orange {
      background: var(--accent);
      color: #fff;
      border: none;
      border-radius: 7px;
      padding: 14px 44px;
      font-weight: 800;
      font-size: 1.13rem;
      box-shadow: 0 2px 14px rgba(255,140,0,0.13);
      transition: background 0.2s, box-shadow 0.2s, transform 0.2s, color 0.2s;
      display: inline-block;
      margin-top: 10px;
      letter-spacing: 1px;
      text-transform: uppercase;
      border: 2.5px solid var(--charcoal-black);
    }
    .btn-orange:hover {
      background: #fff;
      color: var(--accent);
      box-shadow: 0 8px 32px rgba(255,140,0,0.18);
      transform: translateY(-2px) scale(1.07);
      border-color: var(--accent);
    }
    @media (max-width: 991px) {
      .hero-block-content-side { padding: 28px 10px;}
      .hero-block-heading { font-size: 2rem;}
      .hero-block-desc { font-size: 1.08rem;}
      .hero-block-img-main { width: 180px; height: 180px;}
    }
    @media (max-width: 767px) {
      .hero-block-section { padding: 20px 0;}
      .hero-block_wrap { flex-direction: column-reverse; border-radius: 0;}
      .hero-block-img-side { padding: 16px 0;}
      .hero-block-content-side { padding: 10px 2px;}
      .hero-block-heading { font-size: 1.15rem;}
      .hero-block-img-main { width: 90px; height: 90px;}
    }
    /* --- Info Cards --- */
    .info-cards-section {
      width: 100%;
      padding: 16px 0 24px 0;
      background: transparent;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      z-index: 1;
      position: relative;
    }
    .info-cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit,minmax(210px,1fr));
      gap: 1.6rem;
      max-width: 1100px;
      width: 100%;
      padding: 0 16px;
    }
    .info-card {
      background: #fff;
      border-radius: 22px;
      box-shadow: 0 2px 16px rgba(45,43,42,0.08);
      padding: 38px 20px 32px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      transition: border-color 0.18s, background 0.18s, box-shadow 0.18s, color 0.18s, transform 0.13s;
      border: 2.5px solid #23272a;
      min-width: 210px;
      min-height: 120px;
      position: relative;
      overflow: hidden;
      font-family: 'Poppins', Arial, sans-serif;
      font-weight: 500;
    }
    .info-card:hover {
      border-color: var(--accent);
      background: #fffbe8;
      color: var(--accent);
      box-shadow: 0 2px 16px rgba(255,152,0,0.10);
      transform: none;
    }
    .info-card-icon {
      font-size: 2.3rem;
      color: #fff;
      margin-bottom: 14px;
      background: #23272a;
      border-radius: 50%;
      padding: 16px;
      box-shadow: 0 2px 8px rgba(45,43,42,0.10);
      border: 2.5px solid #fff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 58px;
      height: 58px;
      transition: background 0.2s, color 0.2s;
    }
    .info-card:hover .info-card-icon {
      background: var(--accent);
      color: #fff;
      border-color: var(--charcoal-black);
    }
    .info-card-title {
      font-size: 1.22rem;
      font-weight: 800;
      color: var(--charcoal-black);
      margin-bottom: 2px;
      letter-spacing: 1px;
      text-shadow: 0 1px 0 #fff;
      text-transform: uppercase;
    }
    .info-card-desc {
      font-size: 1.09rem;
      color: #555;
      font-weight: 400;
      line-height: 1.6;
      margin-top: 2px;
    }
    /* --- Our Services Cards --- */
    .services-cards-section .info-card {
      background: #fff;
      border-radius: 22px;
      box-shadow: 0 2px 14px rgba(45,43,42,0.07);
      border: 2.5px solid var(--accent);
      transition: border-color 0.18s, background 0.18s, box-shadow 0.18s, color 0.18s, transform 0.13s;
      font-weight: 500;
    }
    .services-cards-section .info-card:hover {
      border-color: var(--charcoal-black);
      background: #fff3e0;
      color: var(--charcoal-black);
      box-shadow: 0 2px 14px rgba(255,152,0,0.10);
      transform: none;
    }
    .services-cards-section .info-card-icon {
      background: var(--accent);
      color: #fff;
      border-color: #fff;
    }
    .services-cards-section .info-card:hover .info-card-icon {
      background: #23272a;
      color: var(--accent);
      border-color: var(--accent);
    }
    /* --- Modern Headings --- */
    .section-heading {
      font-size: 2.3rem;
      font-weight: 900;
      color: var(--charcoal-black-dark);
      letter-spacing: 1.2px;
      background: none;
      text-align: center;
      text-shadow: 0 2px 14px rgba(255,152,0,0.09), 0 1px 0 #fff;
      margin-bottom: 18px;
      margin-top: 38px;
      position: relative;
      z-index: 1;
      padding-bottom: 0.5rem;
      text-transform: uppercase;
      font-family: 'Poppins', Arial, sans-serif;
    }
    .section-heading::after {
      content: "";
      display: block;
      width: 120px;
      height: 7px;
      background: var(--accent);
      border-radius: 3px;
      margin: 12px auto 0 auto;
      box-shadow: 0 2px 8px #ffe5c7;
      opacity: 0.8;
      animation: underlineAnim 1.2s cubic-bezier(.77,0,.18,1);
    }
    @keyframes underlineAnim {
      0% { width: 0; opacity: 0; }
      60% { width: 120px; opacity: 1; }
      100% { width: 120px; opacity: 0.8; }
    }
    @media (max-width: 767px) {
      .section-heading { font-size: 1.15rem; margin-top: 16px;}
      .section-heading::after { width: 40px; height: 3px; }
    }
    /* --- SRS Testing Block --- */
    .srs-block-section {
      width: 100%;
      background: transparent;
      padding: 48px 0 32px 0;
      display: flex;
      justify-content: center;
      align-items: center;
      border-top: 1.5px solid var(--divider);
      border-bottom: 1.5px solid var(--divider);
      z-index: 1;
      position: relative;
    }
    .srs-block-wrap {
      max-width: 1050px;
      width: 100%;
      display: flex;
      gap: 0;
      border-radius: 26px;
      box-shadow: 0 4px 32px rgba(34,39,42,0.07);
      border: 1.5px solid var(--divider);
      overflow: hidden;
      background: #fff;
    }
    .srs-block-img-side {
      flex: 1;
      background: var(--charcoal-black);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0 48px;
    }
    .srs-block-img-custom {
      width: 100%;
      max-width: 400px;
      height: 260px;
      object-fit: cover;
      border-radius: 18px;
      border: 3px solid var(--orange);
      background: var(--charcoal-black-dark);
      box-shadow: 0 4px 24px rgba(255,140,0,0.10);
      display: block;
      margin: 0 auto;
    }
    .srs-block-content-side {
      flex: 2;
      padding: 54px 56px;
      background: transparent;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .srs-block-title {
      font-size: 2.3rem;
      font-weight: 700;
      color: var(--charcoal-black);
      margin-bottom: 12px;
      letter-spacing: 1.2px;
      text-shadow: 0 4px 16px rgba(255,152,0,0.08);
    }
    .srs-block-desc {
      font-size: 1.18rem;
      color: var(--charcoal-black-dark);
      line-height: 1.85;
      font-weight: 500;
      margin-bottom: 0;
    }
    @media (max-width: 991px) {
      .srs-block-content-side { padding: 28px 10px;}
      .srs-block-title { font-size: 1.3rem;}
      .srs-block-desc { font-size: 1rem;}
      .srs-block-img-custom { max-width: 200px; height: 110px;}
      .srs-block-img-side { padding: 0 18px;}
    }
    @media (max-width: 767px) {
      .srs-block-section { padding: 16px 0;}
      .srs-block-wrap { flex-direction: column; border-radius: 16px;}
      .srs-block-img-side { padding: 8px 0;}
      .srs-block-content-side { padding: 10px 2px;}
      .srs-block-title { font-size: 1rem;}
      .srs-block-img-custom { max-width: 90px; height: 40px;}
    }
    /* --- Overview Section --- */
    .overview-section-custom {
      background: #fff;
      border-radius: 22px;
      box-shadow: 0 4px 32px rgba(0,0,0,0.13);
      padding: 48px 24px 48px 24px;
      margin-bottom: 40px;
      border: 1.5px solid var(--divider);
      z-index: 1;
      position: relative;
    }
    .overview-card {
      background: #fff;
      border-radius: 18px;
      border: 2px solid #23272a;
      color: var(--charcoal-black);
      box-shadow: 0 2px 14px rgba(45,43,42,0.09);
      padding: 38px 22px 32px 22px;
      margin-bottom: 22px;
      transition: box-shadow 0.18s, border-color 0.18s, transform 0.18s, background 0.18s;
      min-height: 230px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    .overview-card:hover {
      box-shadow: 0 10px 32px rgba(45,43,42,0.17);
      border-color: var(--accent);
      transform: translateY(-8px) scale(1.05);
      color: #e67c18;
      background: #fff8e1;
    }
    .overview-icon {
      font-size: 2.7rem;
      margin-bottom: 12px;
      color: #fff;
      background: #23272a;
      border-radius: 50%;
      padding: 12px;
      margin-bottom: 14px;
      box-shadow: 0 2px 8px rgba(45,43,42,0.08);
      border: 2px solid #fff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 48px;
      height: 48px;
      transition: color 0.2s, background 0.2s, transform 0.2s;
    }
    .overview-card:hover .overview-icon {
      background: var(--accent);
      color: #fff;
    }
    .overview-card-title {
      font-size: 1.25rem;
      font-weight: 700;
      margin-top: 6px;
      letter-spacing: 0.5px;
      color: var(--charcoal-black);
    }
    .overview-card-desc {
      font-size: 1.08rem;
      color: #555;
      margin-top: 10px;
      line-height: 1.7;
    }
    .test-bar-bg {
      background: #ffe3b5;
      border-radius: 8px;
      height: 12px;
      width: 80%;
      margin: 14px auto 0 auto;
      overflow: hidden;
      box-shadow: 0 1px 4px rgba(255,140,0,0.07);
    }
    .test-bar-fill {
      background: linear-gradient(90deg, #e67c18 60%, #ff9800 100%);
      height: 100%;
      border-radius: 8px;
      transition: width 0.5s;
      box-shadow: 0 1px 4px rgba(255,140,0,0.12);
    }
    /* --- Help Section --- */
    .help-section {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 2px 12px rgba(45,43,42,0.05);
      padding: 36px 0;
      margin-top: 24px;
      margin-bottom: 24px;
      border: 1.5px solid var(--divider);
      z-index: 1;
      position: relative;
    }
    .help-section .gray-text {
      color: #999;
      font-size: 1.13rem;
    }
    /* --- Footer --- */
    .footer {
      background: linear-gradient(90deg, var(--charcoal-black-dark) 80%, var(--accent) 120%);
      color: white;
      padding: 24px 0;
      letter-spacing: 0.7px;
      font-size: 1.08rem;
      border-top-left-radius: 18px;
      border-top-right-radius: 18px;
      box-shadow: 0 -2px 12px rgba(255,140,0,0.07);
      text-align: center;
    }
  </style>
</head>
<body>
<!-- Navbar included via header_manufacturer.php -->
<div class="bg-circles">
  <span class="circle1"></span>
  <span class="circle2"></span>
  <span class="circle3"></span>
</div>
<!-- Hero Block Section -->
<section class="hero-block-section">
  <div class="hero-block-wrap">
    <div class="hero-block-img-side">
      <div class="hero-block-img-main"></div>
    </div>
    <div class="hero-block-content-side">
      <div class="hero-block-heading">Welcome to SRS Electrical Testing</div>
      <div class="hero-block-desc">
        <b>Reliable &amp; Precise Electrical Testing Solutions.</b><br>
        We provide industry-leading services with advanced technology, certified equipment, and expert engineers.<br>
        <span style="color:var(--accent);font-weight:700;">Your safety and satisfaction are our top priorities.</span> Experience the difference with SRS Testing.
      </div>
      <a href="#product" class="btn btn-orange">Add Product</a>
    </div>
  </div>
</section>
<!-- Why Choose Us -->
<div class="section-heading" id="reason">Why You Should Choose SRS Testing</div>
<section class="info-cards-section">
  <div class="info-cards-grid">
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-check2-circle"></i></div>
      <div class="info-card-title">Accurate Testing</div>
      <div class="info-card-desc">Precision in every measurement</div>
    </div>
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-award"></i></div>
      <div class="info-card-title">Certified Equipment</div>
      <div class="info-card-desc">Internationally approved tools</div>
    </div>
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-person-badge"></i></div>
      <div class="info-card-title">Expert Engineers</div>
      <div class="info-card-desc">Highly skilled professionals</div>
    </div>
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-lightning-charge"></i></div>
      <div class="info-card-title">Fast Turnaround</div>
      <div class="info-card-desc">Quick and reliable service</div>
    </div>
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-cash-coin"></i></div>
      <div class="info-card-title">Affordable Pricing</div>
      <div class="info-card-desc">Best value for your money</div>
    </div>
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-headset"></i></div>
      <div class="info-card-title">Customer Support</div>
      <div class="info-card-desc">24/7 assistance</div>
    </div>
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-people"></i></div>
      <div class="info-card-title">Trusted by Industry</div>
      <div class="info-card-desc">Preferred by top companies</div>
    </div>
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-cpu"></i></div>
      <div class="info-card-title">Latest Technology</div>
      <div class="info-card-desc">Cutting-edge solutions</div>
    </div>
  </div>
</section>
<!-- Our Services -->
<div class="section-heading" id="product">Our Testing Services</div>
<section class="info-cards-section services-cards-section">
  <div class="info-cards-grid">
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-lightning"></i></div>
      <div class="info-card-title">Voltage Testing</div>
      <div class="info-card-desc">Comprehensive voltage analysis and safety checks.</div>
    </div>
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-clipboard2-check"></i></div>
      <div class="info-card-title">Testing Kits</div>
      <div class="info-card-desc">All-in-one kits for field and lab testing.</div>
    </div>
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-sliders"></i></div>
      <div class="info-card-title">Calibration Services</div>
      <div class="info-card-desc">Precision calibration for all instruments.</div>
    </div>
  </div>
</section>
<!-- SRS Testing Block Section -->
<section class="srs-block-section" id="srs">
  <div class="srs-block-wrap">
    <div class="srs-block-img-side">
      <img src="srs testing.jpeg" alt="SRS Testing Lab" class="srs-block-img-custom shadow">
    </div>
    <div class="srs-block-content-side">
      <div class="srs-block-title">SRS Testing</div>
      <div class="srs-block-desc">
        We ensure the highest standard of SRS electrical testing services.<br>
        With state-of-the-art labs and expert technicians, we deliver precise and trustworthy results.<br>
        Our commitment to quality and safety makes us the preferred choice for clients seeking reliable electrical testing solutions.
      </div>
    </div>
  </div>
</section>
<!-- Overview Section -->
<div class="section-heading" id="overview">A Quick Overview</div>
<section class="container overview-section-custom">
  <div class="row text-center g-4">
    <div class="col-md-4">
      <div class="overview-card" onclick="overviewCardClick('Tools')">
        <i class="bi bi-tools overview-icon"></i>
        <span class="overview-card-title">Tools</span>
        <span class="overview-card-desc">Advanced and reliable tools for all your electrical testing needs.</span>
      </div>
    </div>
    <div class="col-md-4">
      <div class="overview-card" onclick="overviewCardClick('Success')">
        <i class="bi bi-patch-check-fill overview-icon" style="color:#e67c18"></i>
        <span class="overview-card-title" style="color:#e67c18">Success</span>
        <span class="overview-card-desc">Our proven track record ensures your projects succeed every time.</span>
        <div class="test-bar-bg mt-3">
          <div id="test-bar-fill" class="test-bar-fill" style="width: 100%;"></div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="overview-card" onclick="overviewCardClick('Growth')">
        <i class="bi bi-graph-up-arrow overview-icon"></i>
        <span class="overview-card-title">Growth</span>
        <span class="overview-card-desc">Partner with us for continuous improvement and business growth.</span>
      </div>
    </div>
  </div>
</section>
<!-- Help Section -->
<div class="section-heading">Need Assistance?</div>
<section class="container help-section text-center">
  <p class="gray-text">Contact us at <b>support@srstesting.com</b> or call <b>+92-300-0000000</b></p>
  <a href="#" class="btn btn-orange">Get Support</a>
</section>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Simulate test results: true = pass, false = fail
  const testResults = [true, true, true]; // Change any to false to simulate a fail

  function updateTestBar() {
    const bar = document.getElementById('test-bar-fill');
    if (testResults.every(Boolean)) {
      bar.style.width = '100%';
    } else {
      bar.style.width = '40%';
    }
  }

  // Overview card click handler
  function overviewCardClick(card) {
    if(card === 'Tools') {
      alert('Tools: Explore our advanced testing tools!');
    } else if(card === 'Success') {
      alert('Success: All tests passed successfully!');
    } else if(card === 'Growth') {
      alert('Growth: See your progress and analytics!');
    }
  }
  updateTestBar();
</script>
</body>
</html>
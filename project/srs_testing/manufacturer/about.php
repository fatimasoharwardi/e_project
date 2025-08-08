<?php
include '../includes/auth_check.php';
include_once __DIR__ . '/../includes/header_manufacturer.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us | Manufacturer Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #2d2b2a;
      --accent: #d97e1a;
      --background: #ffffff;
      --divider: #D6D6D6;
    }
    html, body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', Arial, sans-serif;
      background: var(--background);
      color: var(--primary);
      scroll-behavior: smooth;
    }
    /* Hero Section */
    .hero-section {
      width: 100%;
      padding: 64px 0 48px 0;
      background: linear-gradient(180deg, #232323 0% 50%, #f5f5f5 50% 100%);

      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      min-height: 340px;
    }
    .hero-card {
      position: relative;
      max-width: 700px;
      width: 100%;
      min-height: 340px;
      border-radius: 24px;
      box-shadow: 0 2px 24px rgba(45,43,42,0.07);
      overflow: hidden;
      border: 1px solid var(--divider);
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: linear-gradient(90deg, #fff 0%, #f5f5f5 100%);
    }
    .hero-card-content {
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      height: 100%;
      text-align: center;
      padding: 32px;
    }
    .hero-card-title {
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 18px;
      letter-spacing: 2px;
      color: var(--primary);
      text-shadow: none;
    }
    .hero-card-desc {
      font-size: 1.13rem;
      font-weight: 400;
      color: var(--primary);
      text-shadow: none;
    }
    @media (max-width: 900px) {
      .hero-card-content { padding: 24px 8px; }
      .hero-card-title { font-size: 1.5rem;}
      .hero-card-desc { font-size: 1rem;}
    }
    @media (max-width: 600px) {
      .hero-card { min-height: 220px; }
      .hero-card-title { font-size: 1.1rem;}
      .hero-card-content { padding: 14px 4px;}
      .hero-card-desc { font-size: 0.98rem;}
    }
    /* Info Cards Section */
    .info-cards-section {
      width: 100%;
      padding: 48px 0 24px 0;
      background: #f5f5f5;
      display: flex;
      justify-content: center;
      align-items: flex-start;
    }
    .info-cards-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2rem;
      max-width: 1100px;
      width: 100%;
      padding: 0 16px;
    }
    .info-card {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 2px 16px rgba(45,43,42,0.07);
      padding: 32px 24px;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      transition: box-shadow 0.2s, border-color 0.2s, transform 0.2s;
      border: 1px solid var(--divider);
      min-width: 220px;
    }
    .info-card:hover {
      box-shadow: 0 4px 32px rgba(217,126,26,0.13);
      border-color: var(--accent);
      transform: translateY(-4px) scale(1.03);
    }
    .info-card-icon {
      font-size: 2.2rem;
      color: var(--accent);
      margin-bottom: 14px;
      transition: color 0.2s;
    }
    .info-card:hover .info-card-icon {
      color: #2d2b2a;
    }
    .info-card-title {
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 10px;
      letter-spacing: 1px;
    }
    .info-card-desc {
      font-size: 1.08rem;
      color: #555;
      font-weight: 400;
      line-height: 1.6;
    }
    /* Story Section */
/* Story Section */
    .story-section {
      width: 100%;
      background: linear-gradient(120deg, #fff 60%, #f5f5f5 100%);
      padding: 64px 0 48px 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      border-top: 1px solid var(--divider);
      box-shadow: 0 4px 32px rgba(45,43,42,0.03);
    }
    .story-title {
      font-size: 2.3rem;
      font-weight: 700;
      color: var(--accent);
      margin-bottom: 24px;
      text-align: center;
      letter-spacing: 1.5px;
      text-shadow: 0 2px 8px #fff7;
    }
    .story-layout {
      display: flex;
      flex-direction: row;
      align-items: flex-start;
      justify-content: center;
      gap: 48px;
      max-width: 1100px;
      width: 100%;
      margin: 40px auto 0 auto; /* more top space */
    }
    .story-timeline {
      flex: 2; /* make left side bigger */
      display: flex;
      flex-direction: column;
      gap: 36px;
      padding: 0 0 0 12px;
      border-left: 3px solid var(--accent);
      min-width: 260px;
    }
    .story-event {
      position: relative;
      padding-left: 32px;
    }
    .story-event:before {
      content: '';
      position: absolute;
      left: -18px;
      top: 8px;
      width: 18px;
      height: 18px;
      background: var(--accent);
      border-radius: 50%;
      border: 3px solid #fff;
      box-shadow: 0 0 0 4px #f5f5f5;
    }
    .story-event-year {
      font-size: 1.08rem;
      font-weight: 700;
      color: var(--accent);
      margin-bottom: 4px;
      letter-spacing: 1px;
    }
    .story-event-title {
      font-size: 1.13rem;
      font-weight: 600;
      color: var(--primary);
      margin-bottom: 2px;
    }
    .story-event-desc {
      font-size: 1.05rem;
      color: #444;
      line-height: 1.6;
    }
    .story-image-col {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      min-width: 220px;
      padding: 52px  0 0 0;
    }
    .story-image {
      width: 100%;
      max-width: 340px;
      border-radius: 18px;
      box-shadow: 0 4px 24px rgba(45,43,42,0.08);
      margin-bottom: 24px;
      object-fit: cover;
    }
    .story-summary {
      font-size: 1.13rem;
      color: #555;
      background: #fff8;
      border-radius: 12px;
      padding: 18px 24px;
      box-shadow: 0 2px 12px rgba(217,126,26,0.06);
      text-align: center;
    }
    @media (max-width: 1000px) {
      .story-layout { flex-direction: column; gap: 24px; }
      .story-image-col, .story-timeline { max-width: 100%; }
      .story-image { margin: 0 auto 18px auto; }
    }
    @media (max-width: 600px) {
      .story-section { padding: 32px 0;}
      .story-title { font-size: 1.1rem;}
      .story-summary { font-size: 0.98rem; padding: 10px 6px;}
      .story-event-title { font-size: 1rem;}
      .story-event-desc { font-size: 0.95rem;}
    }
  </style>
</head>
<body>
<!-- Manufacturer Navbar -->
<!-- header_manufacturer.php is already included above -->

<!-- Hero Section -->
<section class="hero-section">
  <div class="hero-card">
    <div class="hero-card-content">
      <div class="hero-card-title">About Us</div>
      <div class="hero-card-desc">
        Welcome to Manufacturer Portal.<br>
        We are dedicated to empowering manufacturers with smart, reliable, and beautiful solutions.<br>
        Our journey is about innovation, trust, and a commitment to excellence.<br>
        From humble beginnings to industry leadership, our mission is to help you create, manage, and grow with confidence.<br>
        We believe in the power of great products and great people.
      </div>
    </div>
  </div>
</section>

<!-- Info Cards Section -->
<section class="info-cards-section">
  <div class="info-cards-grid">
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-star-fill"></i></div>
      <div class="info-card-title">Why Choose Us</div>
      <div class="info-card-desc">
        <ul style="list-style:none; padding-left:0; margin-bottom:0;">
          <li>✔ Premium products & constant innovation</li>
          <li>✔ Trusted by hundreds of manufacturers</li>
          <li>✔ Dedicated support & easy onboarding</li>
        </ul>
      </div>
    </div>
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-heart-fill"></i></div>
      <div class="info-card-title">Our Value</div>
      <div class="info-card-desc">
        <ul style="list-style:none; padding-left:0; margin-bottom:0;">
          <li>✔ Trust, quality, and sustainable practices</li>
          <li>✔ Honest relationships & premium materials</li>
          <li>✔ Care for our planet & community</li>
        </ul>
      </div>
    </div>
    <div class="info-card">
      <div class="info-card-icon"><i class="bi bi-rocket"></i></div>
      <div class="info-card-title">Our Mission</div>
      <div class="info-card-desc">
        <ul style="list-style:none; padding-left:0; margin-bottom:0;">
          <li>✔ Empower creativity for every generation</li>
          <li>✔ Provide innovative tools for growth</li>
          <li>✔ Make compliance and management simple</li>
        </ul>
      </div>
    </div>
  </div>
</section>


<!-- Full-Width Story Section -->
<section class="story-section">
  <div class="story-title">Our Journey</div>
  <div class="story-layout">
    <div class="story-timeline">
      <div class="story-event">
        <div class="story-event-year">2020</div>
        <div class="story-event-title">Founded</div>
        <div class="story-event-desc">Manufacturer Portal was established with a vision to transform the manufacturing industry through technology and creativity.</div>
      </div>
      <div class="story-event">
        <div class="story-event-year">2021</div>
        <div class="story-event-title">First Product Launch</div>
        <div class="story-event-desc">Launched our first digital platform, making product management and compliance easier for manufacturers.</div>
      </div>
      <div class="story-event">
        <div class="story-event-year">2022</div>
        <div class="story-event-title">Global Expansion</div>
        <div class="story-event-desc">Expanded to international markets and introduced eco-friendly practices, building a global community.</div>
      </div>
      <div class="story-event">
        <div class="story-event-year">2023</div>
        <div class="story-event-title">Industry Recognition</div>
        <div class="story-event-desc">Recognized as a leading provider of innovative solutions and achieved major compliance certifications.</div>
      </div>
      <div class="story-event">
        <div class="story-event-year">2024</div>
        <div class="story-event-title">Advanced Features</div>
        <div class="story-event-desc">Launched analytics, real-time support, and new features to help manufacturers thrive in a digital world.</div>
      </div>
    </div>
    <div class="story-image-col">
      <img class="story-image" src="https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?auto=format&fit=crop&w=600&q=80" alt="Our Journey">
      <div class="story-summary">
        <b>From a bold idea to a trusted partner.</b><br>
        Our journey is defined by innovation, growth, and a relentless focus on helping manufacturers succeed. We continue to evolve, always putting our clients first.
      </div>
    </div>
  </div>
</section>


<?php include_once __DIR__ . '/../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
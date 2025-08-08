</div> <!-- container -->
<footer class="modern-footer">
  <div class="footer-grid">
   
    <div class="footer-col links">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="#" class="footer-link">Home</a></li>
        <li><a href="#" class="footer-link">About</a></li>
        <li><a href="#" class="footer-link">Services</a></li>
        <li><a href="#" class="footer-link">Contact</a></li>
        <li><a href="#" class="footer-link">Careers</a></li>
      </ul>
    </div>
    <div class="footer-col services">
      <h4>Services</h4>
      <ul>
        <li><a href="#" class="footer-link">SRS Review</a></li>
        <li><a href="#" class="footer-link">Test Planning</a></li>
        <li><a href="#" class="footer-link">Automation</a></li>
        <li><a href="#" class="footer-link">Consulting</a></li>
      </ul>
    </div>
    <div class="footer-col contact">
      <h4>Contact Us</h4>
      <ul class="footer-contact-list">
        <li><span class="footer-icon">&#x1F4CD;</span> 123 Main Street, Karachi, PK</li>
        <li><span class="footer-icon">&#x260E;</span> +92 300 1234567</li>
        <li><span class="footer-icon">&#x2709;</span> info@srs-testing.com</li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    &copy; <?= date("Y") ?> SRS Testing Company. All rights reserved.
  </div>
</footer>
<!-- Font Awesome CDN for social icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
:root {
  --charcoal-black: #22272a;
  --charcoal-black-dark: #181b1d;
  --charcoal-black-light: #2d3236;
  --orange: #ff9800;
  --accent: #ff9800;
}
.modern-footer {
  background: #2d3236;
  background-color: #2d3236; /* already there */
  background-image: none !important; /* force no image */
  backdrop-filter: none !important; /* remove blur if any */
  z-index: 1000; /* bring it to front */
  position: fixed;
  left: 0;
  bottom: 0;
  width: 100%;
  color: #fff;
  padding: 56px 0 24px 0;
  border-radius: 0;
  box-shadow: 0 -4px 32px rgba(0,0,0,0.10);
  margin-top: 64px;
  font-family: 'Poppins', Arial, sans-serif;
  opacity: 1;
  
}
.footer-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 40px;
  max-width: 1100px;
  margin: 0 auto 24px auto;
  padding: 0 32px;
}
.footer-col h4 {
  color: var(--accent);
  font-size: 1.15rem;
  margin-bottom: 14px;
  font-weight: 700;
  letter-spacing: 1px;
}
.footer-logo {
  font-size: 2rem;
  font-weight: 800;
  letter-spacing: 1.5px;
  margin-bottom: 10px;
}
.footer-highlight {
  color: var(--accent);
  font-weight: 900;
}
.footer-desc {
  font-size: 1.05rem;
  color: #e0e0e0;
  margin-bottom: 10px;
  line-height: 1.6;
}
.footer-col ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.footer-col ul li {
  margin-bottom: 10px;
}
.footer-link {
  color: #fff;
  text-decoration: none;
  font-size: 1rem;
  position: relative;
  padding: 4px 0 4px 0;
  border-radius: 0;
  transition: color 0.18s cubic-bezier(.4,2,.6,1);
  font-weight: 500;
  letter-spacing: 0.5px;
}
.footer-link::after {
  content: '';
  display: block;
  width: 0;
  height: 2.5px;
  background: linear-gradient(90deg, var(--accent) 60%, #fff 100%);
  transition: width 0.32s cubic-bezier(.4,2,.6,1);
  position: absolute;
  left: 0;
  bottom: 0;
  border-radius: 2px;
}
.footer-link:hover::after, .footer-link:focus::after {
  width: 100%;
}
.footer-link:hover, .footer-link:focus {
  color: #fff;
  /* No background or color change, only underline */
  text-shadow: 0 2px 8px rgba(255,152,0,0.10);
  letter-spacing: 1px;
}
.footer-contact-list {
  font-size: 1rem;
  color: #e0e0e0;
}
.footer-icon {
  color: var(--accent);
  margin-right: 8px;
  font-size: 1.1em;
}
.footer-bottom {
  text-align: center;
  font-size: 1.05rem;
  color: #bdbdbd;
  margin-top: 18px;
  letter-spacing: 0.5px;
}
@media (max-width: 900px) {
  .footer-grid {
    grid-template-columns: 1fr 1fr;
    gap: 28px;
    padding: 0 16px;
  }
}
@media (max-width: 600px) {
  .footer-grid {
    grid-template-columns: 1fr;
    gap: 18px;
    padding: 0 8px;
  }
  .footer-logo {
    font-size: 1.3rem;
  }
  .modern-footer {
    padding: 32px 0 16px 0;
  }
}
</style>
</body>
</html>

<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CardioHealth: Cardiovascular Appointment System</title>
  <link rel="shortcut icon" type="image/x-icon" href="heart-logo.png" />
  <link rel="stylesheet" href="index.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">

</head>
<body>

  <header>
    <div class="header-content">
      <div class="logo">
        <span>❤️ CardioHealth</span>
      </div>
      <nav>
        <a href="login_register.php">Login</a>
        <a href="login_register.php">Register</a>
      </nav>
    </div>
  </header>

  <section class="hero">
    <div class="hero-content">
      <div class="hero-text">
        <h1>Cardiovascular Health & Care</h1>
        <p class="tagline">Expert heart health services with compassionate care for your cardiovascular wellness. Your trusted partner in cardiac health management. ❤️</p>
        <div class="cta-buttons">
          <a href="#appointment" class="cta-button cta-primary">Book Appointment</a>
          <a href="#services" class="cta-button cta-secondary">View Services</a>
        </div>
      </div>
      <div class="hero-visual">
        <div class="floating-card">
          <h3>🩺 Expert Cardiac Care</h3>
          <p>Comprehensive cardiovascular health services from routine check-ups to specialized cardiac procedures. Your heart health is our priority with state-of-the-art medical technology.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="services" id="services">
    <div class="services-content">
      <h2 class="section-title">Our Cardiovascular Services</h2>
      <p class="section-subtitle">Complete cardiac care solutions for optimal heart health with advanced medical technology and experienced healthcare professionals</p>
      
      <div class="services-grid">
        <div class="service-card">
          <span class="service-icon">🩺</span>
          <h3>Cardiac Check-up</h3>
          <p>Comprehensive heart health evaluation including ECG, blood pressure monitoring, and detailed risk assessment.</p>
          <div class="service-price">From ₱2,500</div>
        </div>
        
        <div class="service-card">
          <span class="service-icon">📊</span>
          <h3>Echocardiogram</h3>
          <p>Advanced ultrasound imaging technology to assess heart structure and function in comprehensive detail.</p>
          <div class="service-price">From ₱4,000</div>
        </div>
        
        <div class="service-card">
          <span class="service-icon">⚡</span>
          <h3>ECG/EKG Testing</h3>
          <p>State-of-the-art electrocardiogram testing to monitor heart rhythm and detect any irregularities.</p>
          <div class="service-price">From ₱800</div>
        </div>
        
        <div class="service-card">
          <span class="service-icon">🏃‍♂️</span>
          <h3>Stress Testing</h3>
          <p>Comprehensive exercise stress tests to evaluate heart performance under controlled physical stress.</p>
          <div class="service-price">From ₱3,500</div>
        </div>
        
        <div class="service-card">
          <span class="service-icon">🩸</span>
          <h3>Cardiac Blood Panel</h3>
          <p>Complete blood work analysis including cholesterol, triglycerides, and essential cardiac enzymes.</p>
          <div class="service-price">From ₱1,500</div>
        </div>
        
        <div class="service-card">
          <span class="service-icon">📱</span>
          <h3>Holter Monitoring</h3>
          <p>Extended 24-48 hour continuous heart rhythm monitoring for comprehensive cardiac analysis.</p>
          <div class="service-price">From ₱5,000</div>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <div class="footer-content">
      <p>CardioHealth - Cardiovascular Health Appointment System. Your Heart, Our Priority. Excellence in Cardiac Care.</p>
    </div>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
          e.preventDefault();
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
            target.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
          }
        });
      });

      window.addEventListener('scroll', function() {
        const header = document.querySelector('header');
        if (window.scrollY > 100) {
          header.style.background = 'rgba(255, 255, 255, 0.99)';
          header.style.boxShadow = '0 4px 30px rgba(220, 53, 69, 0.2)';
        } else {
          header.style.background = 'rgba(255, 255, 255, 0.98)';
          header.style.boxShadow = '0 4px 25px rgba(220, 53, 69, 0.15)';
        }
      });

      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, observerOptions);

      document.querySelectorAll('.service-card').forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(50px)';
        card.style.transition = `opacity 0.8s ease ${index * 0.1}s, transform 0.8s ease ${index * 0.1}s`;
        observer.observe(card);
      });
    });
  </script>

</body>
</html>
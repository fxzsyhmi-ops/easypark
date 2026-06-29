<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ParkEase - Smart Vehicle Parking System</title>
  <style>
    :root {
      --primary: #0066ff;
      --dark: #0f172a;
      --light: #f8fafc;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', system-ui, sans-serif;
      background: var(--dark);
      color: white;
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* Navbar */
    nav {
      position: fixed;
      top: 0;
      width: 100%;
      background: rgba(15, 23, 42, 0.95);
      backdrop-filter: blur(12px);
      z-index: 1000;
      padding: 1rem 0;
    }
    .nav-container {
      max-width: 1300px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 2rem;
    }
    .logo {
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--primary);
      text-decoration: none;
    }
    .nav-links a {
      color: white;
      text-decoration: none;
      margin-left: 2.2rem;
      font-weight: 500;
      transition: color 0.3s;
    }
    .nav-links a:hover {
      color: var(--primary);
    }
    .nav-btn {
      padding: 10px 24px;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      font-weight: 600;
    }

    /* Hero Section */
    .hero {
      height: 100vh;
      background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.85)), 
                  url('https://source.unsplash.com/random/1920x1080/?modern-parking') center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      position: relative;
    }
    .hero-content {
      max-width: 900px;
      padding: 0 2rem;
    }
    .hero h1 {
      font-size: 4.5rem;
      line-height: 1.1;
      margin-bottom: 1.5rem;
    }
    .hero p {
      font-size: 1.4rem;
      margin-bottom: 2.5rem;
      opacity: 0.9;
    }
    .cta-buttons {
      display: flex;
      gap: 1.5rem;
      justify-content: center;
      flex-wrap: wrap;
    }
    .btn {
      padding: 16px 36px;
      font-size: 1.1rem;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s;
      display: inline-block;
    }
    .btn-primary {
      background: var(--primary);
      color: white;
    }
    .btn-primary:hover {
      background: #0052cc;
      transform: translateY(-4px);
    }
    .btn-outline {
      background: transparent;
      color: white;
      border: 2px solid white;
    }
    .btn-outline:hover {
      background: white;
      color: var(--dark);
    }

    /* Features */
    .features {
      padding: 100px 0;
      background: #1e2937;
    }
    .container {
      max-width: 1300px;
      margin: 0 auto;
      padding: 0 2rem;
    }
    h2 {
      text-align: center;
      font-size: 3rem;
      margin-bottom: 4rem;
    }
    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 2rem;
    }
    .feature {
      background: rgba(255,255,255,0.08);
      padding: 2.5rem;
      border-radius: 20px;
      text-align: center;
      transition: transform 0.4s;
    }
    .feature:hover {
      transform: translateY(-15px);
    }
    .feature-icon {
      font-size: 3.5rem;
      margin-bottom: 1.5rem;
    }

    /* Stats */
    .stats {
      padding: 80px 0;
      background: linear-gradient(135deg, #0066ff, #003399);
      text-align: center;
    }
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 3rem;
    }
    .stat-item h3 {
      font-size: 3.5rem;
      margin-bottom: 0.5rem;
    }

    /* Footer */
    footer {
      background: #0a0f1c;
      padding: 60px 0 30px;
      text-align: center;
    }
    .footer-links {
      margin: 2rem 0;
    }
    .footer-links a {
      color: #94a3b8;
      margin: 0 1rem;
      text-decoration: none;
    }

    @media (max-width: 768px) {
      .hero h1 { font-size: 3rem; }
      .nav-links a { margin-left: 1rem; font-size: 0.95rem; }
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <nav>
    <div class="nav-container">
      <a href="#" class="logo">ParkEase</a>
      <div class="nav-links">
        <a href="#features">Features</a>
        <a href="#how-it-works">How it Works</a>
        <a href="#">Locations</a>
        <a href="#">Pricing</a>
      </div>
      <button class="nav-btn" onclick="alert('Login / Sign Up coming soon!')">Get Started</button>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Never Search for Parking Again</h1>
      <p>Intelligent parking system that finds, reserves, and guides you to the perfect spot in seconds.</p>
      
      <div class="cta-buttons">
        <a href="#" class="btn btn-primary">Find Parking Now</a>
        <a href="#" class="btn btn-outline">Watch 1-Min Demo</a>
      </div>
      
      <p style="margin-top: 3rem; font-size: 1.1rem; opacity: 0.8;">
        ✅ Real-time availability • ✅ Instant booking • ✅ AI-powered guidance
      </p>
    </div>
  </section>

  <!-- Stats -->
  <section class="stats">
    <div class="container">
      <div class="stats-grid">
        <div class="stat-item">
          <h3>1,284</h3>
          <p>Parking Slots Managed</p>
        </div>
        <div class="stat-item">
          <h3>98.7%</h3>
          <p>Detection Accuracy</p>
        </div>
        <div class="stat-item">
          <h3>45s</h3>
          <p>Average Time to Park</p>
        </div>
        <div class="stat-item">
          <h3>12,459</h3>
          <p>Happy Drivers Today</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Features -->
  <section id="features" class="features">
    <div class="container">
      <h2>Why Choose ParkEase?</h2>
      <div class="features-grid">
        <div class="feature">
          <div class="feature-icon">📍</div>
          <h3>Real-Time Availability</h3>
          <p>See exactly which spots are free right now across all your parking locations.</p>
        </div>
        <div class="feature">
          <div class="feature-icon">🚗</div>
          <h3>Smart Navigation</h3>
          <p>AI guides you directly to your reserved spot with turn-by-turn directions.</p>
        </div>
        <div class="feature">
          <div class="feature-icon">📱</div>
          <h3>Mobile First</h3>
          <p>Book, pay, and manage your parking from your phone in under 10 seconds.</p>
        </div>
        <div class="feature">
          <div class="feature-icon">💳</div>
          <h3>Cashless & Contactless</h3>
          <p>Pay automatically when you leave using card, Touch 'n Go, or QR code.</p>
        </div>
        <div class="feature">
          <div class="feature-icon">🛡️</div>
          <h3>Secure & Reliable</h3>
          <p>IoT sensors + AI computer vision ensure 99% accurate slot detection.</p>
        </div>
        <div class="feature">
          <div class="feature-icon">📊</div>
          <h3>Analytics Dashboard</h3>
          <p>Complete insights for parking operators and building managers.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section style="padding: 100px 0; text-align: center; background: #1e2937;">
    <div class="container">
      <h2 style="font-size: 2.8rem; margin-bottom: 1.5rem;">Ready to Make Parking Stress-Free?</h2>
      <p style="font-size: 1.3rem; max-width: 700px; margin: 0 auto 3rem;">
        Join thousands of drivers who save time and frustration every day with ParkEase.
      </p>
      <a href="#" class="btn btn-primary" style="font-size: 1.3rem; padding: 18px 48px;">
        Start Using ParkEase Today
      </a>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p style="font-size: 2rem; font-weight: 700; color: var(--primary);">ParkEase</p>
      <p>Smart Vehicle Parking System</p>
      
      <div class="footer-links">
        <a href="#">About Us</a>
        <a href="#">Features</a>
        <a href="#">Locations</a>
        <a href="#">Support</a>
        <a href="#">Contact</a>
      </div>
      
      <p style="margin-top: 2rem; opacity: 0.6; font-size: 0.95rem;">
        &copy; 2026 ParkEase • Kampung Baru Balakong, Selangor, Malaysia
      </p>
    </div>
  </footer>

</body>
</html>
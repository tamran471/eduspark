<?php
session_start();        // session start har page me
include __DIR__ . '/db.php';  // database connection include
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Pakistani Universities | EDUSPARK</title>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --primary: #2563eb;
      --secondary: #ec4899;
      --dark: #0f172a;
      --light: #f8fafc;
      --white: #ffffff;
    }

    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: var(--light);
    }

    /* Navbar */
    nav {
      width: 100%;
      position: fixed;
      top: 0;
      left: 0;
      background: rgba(15, 23, 42, 0.85);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 60px;
      z-index: 100;
      backdrop-filter: blur(6px);
    }
    .logo {
      font-size: 26px;
      font-weight: 700;
      color: var(--primary);
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .logo span {
      color: var(--secondary);
    }
    nav ul {
      display: flex;
      gap: 25px;
      list-style: none;
    }
    nav ul li a {
      text-decoration: none;
      color: var(--white);
      font-weight: 500;
      transition: 0.3s;
    }
    nav ul li a:hover {
      color: var(--secondary);
    }

    /* Hero Section */
    header {
      width: 100%;
      height: 60vh;
      background: linear-gradient(135deg, rgba(37,99,235,0.85), rgba(236,72,153,0.8)), 
                  url('https://images.unsplash.com/photo-1593115057322-e94b77572f20?auto=format&fit=crop&w=1770&q=80') center/cover no-repeat;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 20px;
      margin-top: 70px;
    }
    header h1 {
      font-size: 46px;
      margin-bottom: 10px;
    }
    header p {
      font-size: 18px;
      max-width: 700px;
      margin: auto;
    }

    /* About Section */
    .about-section {
      background: #f9f9ff;
      padding: 100px 60px;
    }
    .section-header {
      text-align: center;
      margin-bottom: 50px;
    }
    .section-header h2 {
      font-size: 36px;
      color: var(--primary);
      margin-bottom: 10px;
    }
    .section-header p {
      color: #555;
      max-width: 800px;
      margin: 0 auto;
    }
	


   /* Stats Section */
.stats-section {
  background: #ff69b4; /* Pink background */
  padding: 80px 60px;
  text-align: center;
  color: #fff; /* Text white for better contrast */
}

.stats-container {
  display: flex;
  justify-content: space-around;
  flex-wrap: wrap;
  gap: 30px;
  max-width: 1200px;
  margin: 0 auto;
}

.stat-item {
  flex: 1;
  min-width: 200px;
}

.stat-number {
  font-size: 42px;
  font-weight: 700;
  color: #fff; /* Stats number white */
  margin-bottom: 10px;
}

.stat-label {
  color: #fff; /* Stats label white */
  font-size: 18px;
}

    /* Universities Section */
    .universities-section {
      background: #f9f9ff;
      padding: 100px 60px;
    }

    /* Cards Grid */
    .uni-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
    }
    .uni-card {
      background: white;
      border-radius: 18px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: 0.4s;
      text-align: center;
      position: relative;
    }
    .uni-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }
    .uni-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .uni-card-content {
      padding: 20px;
    }
    .uni-card h3 {
      font-size: 20px;
      color: var(--primary);
      margin-bottom: 10px;
    }
    .uni-card p {
      color: #555;
      margin-bottom: 15px;
      font-size: 15px;
    }
    
    /* Rating and Projects */
    .uni-stats {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
      padding: 0 10px;
    }
    .rating, .projects-count {
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .rating-value, .projects-value {
      font-size: 24px;
      font-weight: 700;
      color: var(--primary);
    }
    .rating-label, .projects-label {
      font-size: 14px;
      color: #777;
    }
    .stars {
      color: #fbbf24;
      margin-top: 5px;
    }
    
    .view-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      color: white;
      text-decoration: none;
      border-radius: 30px;
      padding: 10px 22px;
      font-size: 15px;
      transition: all 0.3s ease;
      margin-top: 10px;
      justify-content: center;
    }
    .view-btn:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 15px rgba(236, 72, 153, 0.3);
    }

   /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            padding: 60px 0 30px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-column h3 {
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--white);
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: var(--secondary);
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 12px;
        }
        
        .footer-links a {
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 15px;
        }
        
        .footer-links a:hover {
            color: var(--secondary);
            padding-left: 5px;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #374151;
            color: var(--text-light);
            font-size: 14px;
        }
        
        .footer-bottom a {
            color: var(--secondary);
            text-decoration: none;
        }
    /* Responsive */
    @media (max-width: 768px) {
      nav {
        padding: 15px 20px;
        flex-direction: column;
        gap: 15px;
      }
      
      header h1 {
        font-size: 36px;
      }
      
      .about-section, .universities-section, .stats-section {
        padding: 60px 20px;
      }
      
      .stats-container {
        flex-direction: column;
        gap: 40px;
      }
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav>
    <div class="logo">
      <i class="fa-solid fa-graduation-cap"></i> EDU<span>SPARK</span>
    </div>
	
    <ul>
      <li><a href="Home.html">Home</a></li>
      <li><a href="About.html">About</a></li>
      <li><a href="University.html" style="color:#ec4899;" Class="avtive">University</a></li>
      <li><a href="projects.html">Projects</a></li>
      <li><a href="contact.html">Contact</a></li>
	  
	  
    </ul>
  </nav>

  <!-- Hero -->
  <header>
    <div>
      <h1>Pakistani Partner Universities</h1>
      <p>Showcasing excellence in Pakistani higher education institutions and their innovative projects.</p>
    </div>
  </header>

  <!-- About Section -->
  <section class="about-section">
    <div class="section-header">
      <h2>About Our Pakistani University Partners</h2>
      <p>EDUSPARK collaborates with leading Pakistani universities to foster innovation, research, and academic excellence. Our platform connects students, faculty, and industry partners to create impactful projects that address real-world challenges.</p>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="stats-section">
    <div class="stats-container">
      <div class="stat-item">
        <div class="stat-number">25+</div>
        <div class="stat-label">Pakistani Universities</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">500+</div>
        <div class="stat-label">Projects Completed</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">1200+</div>
        <div class="stat-label">Students Engaged</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">15+</div>
        <div class="stat-label">Industry Partners</div>
      </div>
    </div>
  </section>

  <!-- Universities Section -->
  <section class="universities-section">
    <div class="section-header">
      <h2>Featured Pakistani Universities</h2>
      <p>Discover the top universities in Pakistan and their innovative projects on EDUSPARK.</p>
    </div>

    <div class="uni-grid">
      <!-- NUST -->
      <div class="uni-card">
        <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80" alt="NUST University">
        <div class="uni-card-content">
          <h3>National University of Sciences & Technology (NUST)</h3>
          <p>Premier STEM institution known for research excellence and innovation in engineering and technology.</p>
          <div class="uni-stats">
            <div class="rating">
              <div class="rating-value">4.8</div>
              <div class="rating-label">Rating</div>
              <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
            </div>
            <div class="projects-count">
              <div class="projects-value">142</div>
              <div class="projects-label">Projects</div>
            </div>
          </div>
          <a href="https://nust.edu.pk" target="_blank" class="view-btn">
            <i class="fas fa-external-link-alt"></i> Visit Website
          </a>
        </div>
      </div>

      <!-- LUMS -->
      <div class="uni-card">
        <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=800&q=80" alt="LUMS University">
        <div class="uni-card-content">
          <h3>Lahore University of Management Sciences (LUMS)</h3>
          <p>Leading institution for business, humanities, and social sciences with a strong research focus.</p>
          <div class="uni-stats">
            <div class="rating">
              <div class="rating-value">4.7</div>
              <div class="rating-label">Rating</div>
              <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
              </div>
            </div>
            <div class="projects-count">
              <div class="projects-value">98</div>
              <div class="projects-label">Projects</div>
            </div>
          </div>
          <a href="https://lums.edu.pk" target="_blank" class="view-btn">
            <i class="fas fa-external-link-alt"></i> Visit Website
          </a>
        </div>
      </div>

      <!-- FAST -->
      <div class="uni-card">
        <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=800&q=80" alt="FAST University">
        <div class="uni-card-content">
          <h3>FAST National University</h3>
          <p>Renowned for computer science and IT education with strong industry connections.</p>
          <div class="uni-stats">
            <div class="rating">
              <div class="rating-value">4.6</div>
              <div class="rating-label">Rating</div>
              <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
              </div>
            </div>
            <div class="projects-count">
              <div class="projects-value">156</div>
              <div class="projects-label">Projects</div>
            </div>
          </div>
          <a href="https://nu.edu.pk" target="_blank" class="view-btn">
            <i class="fas fa-external-link-alt"></i> Visit Website
          </a>
        </div>
      </div>

      <!-- UET Lahore -->
      <div class="uni-card">
        <img src="https://images.unsplash.com/photo-1591123120675-6f7f1aae0e5b?auto=format&fit=crop&w=800&q=80" alt="UET Lahore">
        <div class="uni-card-content">
          <h3>University of Engineering & Technology (UET) Lahore</h3>
          <p>One of Pakistan's oldest and most prestigious engineering universities.</p>
          <div class="uni-stats">
            <div class="rating">
              <div class="rating-value">4.5</div>
              <div class="rating-label">Rating</div>
              <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
              </div>
            </div>
            <div class="projects-count">
              <div class="projects-value">124</div>
              <div class="projects-label">Projects</div>
            </div>
          </div>
          <a href="https://uet.edu.pk" target="_blank" class="view-btn">
            <i class="fas fa-external-link-alt"></i> Visit Website
          </a>
        </div>
      </div>

      <!-- COMSATS -->
      <div class="uni-card">
        <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=800&q=80" alt="COMSATS University">
        <div class="uni-card-content">
          <h3>COMSATS University Islamabad</h3>
          <p>Modern university with strong focus on technology, engineering, and applied sciences.</p>
          <div class="uni-stats">
            <div class="rating">
              <div class="rating-value">4.4</div>
              <div class="rating-label">Rating</div>
              <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
              </div>
            </div>
            <div class="projects-count">
              <div class="projects-value">87</div>
              <div class="projects-label">Projects</div>
            </div>
          </div>
          <a href="https://comsats.edu.pk" target="_blank" class="view-btn">
            <i class="fas fa-external-link-alt"></i> Visit Website
          </a>
        </div>
      </div>

      <!-- University of Punjab -->
      <div class="uni-card">
        <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=800&q=80" alt="University of Punjab">
        <div class="uni-card-content">
          <h3>University of the Punjab</h3>
          <p>Pakistan's oldest university with diverse academic programs and rich history.</p>
          <div class="uni-stats">
            <div class="rating">
              <div class="rating-value">4.3</div>
              <div class="rating-label">Rating</div>
              <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="far fa-star"></i>
              </div>
            </div>
            <div class="projects-count">
              <div class="projects-value">76</div>
              <div class="projects-label">Projects</div>
            </div>
          </div>
          <a href="https://pu.edu.pk" target="_blank" class="view-btn">
            <i class="fas fa-external-link-alt"></i> Visit Website
          </a>
        </div>
      </div>
    </div>
  </section>
  <footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-column">
                <h3>EDUSPARK</h3>
                <p>Empowering students and institutions through innovative educational technology solutions.</p>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="Home.html">Home</a></li>
                    <li><a href="About.html">About</a></li>
                    <li><a href="University.html">University</a></li>
                    <li><a href="Projects.html">Projects</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact Info</h3>
                <ul class="footer-links">
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> 123 Education Street, City</a></li>
                    <li><a href="mailto:info@eduspark.com"><i class="fas fa-envelope"></i> info@eduspark.com</a></li>
                    <li><a href="tel:+1234567890"><i class="fas fa-phone"></i> +1 (234) 567-890</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 EDUSPARK | All Rights Reserved | <a href="index.html">Back to Home</a></p>
        </div>
    </div>
</footer>

 

</body>
</html>
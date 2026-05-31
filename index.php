<?php
session_start();        // session start har page me
include __DIR__ . '/db.php';  // database connection include
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EDUSPARK | Showcase Your Project</title>
 
  <style>
    :root {
      --primary: #2563eb;
      --primary-dark: #1e40af;
      --secondary: #ec4899;
      --accent: #f59e0b;
      --light: #f8fafc;
      --dark: #1e293b;
      --text: #475569;
      --text-light: #94a3b8;
      --white: #ffffff;
      --border: #e2e8f0;
      --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1),
                0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: var(--light);
      color: var(--dark);
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* ✅ Navbar Section */
    header {
      background: var(--white);
      box-shadow: var(--shadow);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .container {
      width: 90%;
      max-width: 1200px;
      margin: auto;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 0;
    }

    .logo {
      font-size: 24px;
      font-weight: 700;
      color: var(--primary);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .logo span {
      color: var(--secondary);
    }

    .logo i {
      font-size: 26px;
    }

    .nav-links {
      display: flex;
      gap: 25px;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--text);
      font-weight: 500;
      transition: all 0.3s ease;
      position: relative;
    }

    .nav-links a:hover {
      color: var(--primary);
    }

    .nav-links a.active {
      color: var(--primary);
      font-weight: 600;
    }

    .nav-links a.active::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 100%;
      height: 2px;
      background-color: var(--primary);
    }

    /* Hero Section */
.hero {
  background: var(--white);
  text-align: center;
  color: var(--dark);
}

.hero-image img {
  width: 100%;
  height: 80vh;
  object-fit: cover;
  display: block;
  border-bottom: 4px solid var(--primary);
}

.hero-content {
  margin-top: 40px;
  padding: 0 20px;
}

.hero-content h2 {
  font-size: 42px;
  color: var(--primary-dark);
  font-weight: 700;
  margin-bottom: 15px;
}

.hero-content p {
  font-size: 18px;
  color: var(--text);
  margin-bottom: 25px;
  max-width: 700px;
  margin-left: auto;
  margin-right: auto;
}

.hero-content button {
  background: var(--primary);
  color: var(--white);
  border: none;
  padding: 12px 32px;
  border-radius: 25px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}

.hero-content button:hover {
  background: var(--primary-dark);
  transform: translateY(-3px);
}
/* Features Section */
    .features {
      text-align: center;
      padding: 80px 20px;
      background: var(--white);
    }

    .features h2 {
      font-size: 36px;
      color: var(--dark);
      margin-bottom: 40px;
      position: relative;
    }

    .features h2::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: linear-gradient(to right, var(--primary), var(--secondary));
      border-radius: 2px;
    }

    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      max-width: 1000px;
      margin: 0 auto;
    }

    .feature-card {
      background: var(--light);
      padding: 35px;
      border-radius: 16px;
      box-shadow: var(--shadow);
      transition: 0.3s;
      border: 1px solid var(--border);
    }

    .feature-card:hover {
      transform: translateY(-8px);
    }

    .feature-card h3 {
      color: var(--primary);
      margin-bottom: 10px;
      font-size: 22px;
    }

    /* How It Works */
    .how-it-works {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: var(--white);
      text-align: center;
      padding: 80px 20px;
    }

    .how-it-works h2 {
      font-size: 36px;
      margin-bottom: 30px;
    }

    .steps {
      max-width: 900px;
      margin: 0 auto;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-around;
      gap: 20px;
    }

    .step {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      padding: 25px;
      width: 250px;
      box-shadow: var(--shadow);
    }

    .step span {
      font-size: 24px;
      font-weight: bold;
      color: var(--white);
      display: block;
      margin-bottom: 10px;
    }


.uni-filter, .comp-filter {
  margin-bottom: 30px;
  text-align: center;
}

.uni-filter button, .comp-filter button {
  background: var(--white);
  border: 2px solid var(--primary);
  color: var(--primary-dark);
  font-weight: 500;
  padding: 8px 20px;
  margin: 5px;
  border-radius: 25px;
  cursor: pointer;
  transition: 0.3s;
}

.uni-filter button.active, .comp-filter button.active,
.uni-filter button:hover, .comp-filter button:hover {
  background: var(--primary);
  color: var(--white);
}

.universities, .companies {
  padding: 80px 20px;
  text-align: center;
  background: var(--white);
}

.universities h2, .companies h2 {
  font-size: 36px;
  color: var(--dark);
  margin-bottom: 50px;
  position: relative;
}

.universities h2::after, .companies h2::after {
  content: '';
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  width: 80px;
  height: 3px;
  background: linear-gradient(to right, var(--primary), var(--secondary));
  border-radius: 2px;
}

.university-grid, .company-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 30px;
  max-width: 1100px;
  margin: 0 auto;
}

.university-card, .company-card {
  background: var(--light);
  border: 1px solid var(--border);
  border-radius: 16px;
  overflow: hidden;
  box-shadow: var(--shadow);
  transition: 0.3s ease;
}

.university-card:hover, .company-card:hover {
  transform: translateY(-8px);
}

.university-card img, .company-card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

.university-card h3, .company-card h3 {
  color: var(--primary);
  margin: 15px 0 10px;
}

.university-card p, .company-card p {
  padding: 0 15px;
  color: var(--text);
  font-size: 15px;
}

.btn {
  display: inline-block;
  margin: 20px auto;
  background: var(--primary);
  color: var(--white);
  padding: 10px 25px;
  border-radius: 25px;
  text-decoration: none;
  transition: 0.3s ease;
}

.btn:hover {
  background: var(--primary-dark);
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
		
		



  </style>
</head>

<body>

  <!-- ✅ Navbar -->
  <header>
  
   <div class="container">

    <nav class="navbar">

        <a href="index.html" class="logo">

            <i class="fas fa-graduation-cap"></i>

            EDU<span>SPARK</span>

        </a>
        <div class="nav-links">
          <a href="index.php" class="active">Home</a>
          <a href="About.php">About</a>
          <a href="University.php">university</a>
          <a href="Project.php">Projects</a>
          <a href="Contact.php">Contact</a>
		      <a href="Login.php">Login</a>
		   
   
        </div>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero" style="height:auto; padding-bottom:60px;">
    <div class="hero-image">
      <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1400&q=80" alt="Team collaboration" />
    </div>

    <div class="hero-content">
      <h2>Showcase Your Project. Connect with Opportunities.</h2>
      <p>Upload your academic projects and get noticed by mentors and companies seeking top talent.</p>
      <button>Get Started</button>
    </div>
  </section>
  <!-- How It Works -->
  <section class="how-it-works">
    <h2>How It Works</h2>
    <div class="steps">
      <div class="step">
        <span>1</span>
        <p>Sign up as a student, mentor, or company.</p>
      </div>
      <div class="step">
        <span>2</span>
        <p>Upload your project or browse existing ones.</p>
      </div>
      <div class="step">
        <span>3</span>
        <p>Connect, collaborate, and grow together.</p>
      </div>
    </div>
  </section>

  <!-- Universities Section -->
  <section class="universities">
    <div class="container">
      <h2>Partner Universities</h2>

      <div class="uni-filter">
        <button data-city="all" class="active">All</button>
        <button data-city="islamabad">Islamabad</button>
        <button data-city="lahore">Lahore</button>
        <button data-city="faisalabad">Faisalabad</button>
      </div>
	  <div class="scroll-buttons">
        <button id="scrollLeft" class="btn">←</button>
        <button id="scrollRight" class="btn">→</button>
      </div>
	  <div class="university-grid">

  <div class="university-card" data-city="lahore">
    <img src="C:\xampp\htdocs\EduSpark\images/LUMS university.JPEG" alt="LUMS Lahore Campus">
    <h3>Lahore University of Management Sciences (LUMS)</h3>
    <p>LUMS is one of Pakistan’s top universities, known for its excellence in business, computer science, and engineering education.</p>
    <a href="https://www.lums.edu.pk/" target="_blank" class="btn">Visit Website</a>
  </div>


</div>
<div class="university-grid">

  <div class="university-card" data-city="islamabad">
    <img src="C:\xampp\htdocs\EduSpark\images/NUST university.JPEG" alt="NUST University">
    <h3>National University of Sciences and Technology (NUST)</h3>
    <p>NUST is a leading university fostering innovation, research, and entrepreneurship across multiple disciplines.</p>
    <a href="https://www.nust.edu.pk/" target="_blank" class="btn">Visit Website</a>
  </div>

  </div>

</div>


 <div class="university-grid">
  
  <div class="university-card" data-city="faisalabad">
    <img src="C:\xampp\htdocs\EduSpark\images/university of agriculture.JPEG" alt="University of Agriculture Faisalabad">
    <h3>University of Agriculture (UAF)</h3>
    <p>Renowned for its research and education in agriculture, veterinary, and life sciences.</p>
    <a href="https://www.uaf.edu.pk/" target="_blank" class="btn">Visit Website</a>
  </div>

  

</div>

        
  </section>

  <!-- Companies Section -->
  <section class="companies">
    <div class="container">
      <h2>Our Partner Companies</h2>

      <div class="comp-filter">
        <button data-city="all" class="active">All</button>
        <button data-city="islamabad">Islamabad</button>
        <button data-city="lahore">Lahore</button>
        <button data-city="karachi">Karachi</button>
        <button data-city="faisalabad">Faisalabad</button>
      </div>

      <div class="company-grid">
        <div class="company-card" data-city="lahore">
          <img src="C:\xampp\htdocs\EduSpark\images/System Limited.JPEG" alt="Systems Limited"> 
          <h3>Systems Limited</h3>
          <p>Pakistan’s first IT company, leading in software development and digital transformation solutions.</p>
          <a href="https://www.systemsltd.com/" target="_blank" class="btn">Visit Website</a>
        </div>

        <div class="company-card" data-city="karachi">
          <img src="C:\xampp\htdocs\EduSpark\images/10 pearls.JPEG" alt="10Pearls">
          <h3>10Pearls</h3>
          <p>A global technology company empowering businesses through innovation, design, and digital solutions.</p>
          <a href="https://10pearls.com/" target="_blank" class="btn">Visit Website</a>
        </div>

        <div class="company-card" data-city="islamabad">
          <img src="C:\xampp\htdocs\EduSpark\images/TKXEL.JPEG" alt="Tkxel">
          <h3>Tkxel</h3>
          <p>Tkxel is a software development powerhouse helping businesses worldwide build high-quality digital products.</p>
          <a href="https://tkxel.com/" target="_blank" class="btn">Visit Website</a>
        </div>
      </div>
    </div>
  </section>
  
  <!-- Footer -->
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
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="courses.html">University</a></li>
                    <li><a href="projects.html">Projects</a></li>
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

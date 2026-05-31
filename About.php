<?php
include __DIR__ . '/db.php';   // database connection include
?>



<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>About Us | EDUSPARK</title>



<!-- Fonts & Icons -->

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">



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

        --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);

        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);

    }

    

    * {

        margin: 0;

        padding: 0;

        box-sizing: border-box;

        font-family: "Poppins", sans-serif;

    }

    

    body {

        background-color: var(--light);

        color: var(--text);

        line-height: 1.6;

        overflow-x: hidden;

    }

    

    .container {

        max-width: 1200px;

        margin: 0 auto;

        padding: 0 20px;

    }

    

    /* Header */

    header {

        background-color: var(--white);

        box-shadow: var(--shadow);

        position: sticky;

        top: 0;

        z-index: 100;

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

        background: linear-gradient(135deg, rgba(37, 99, 235, 0.9), rgba(236, 72, 153, 0.8)),

            url("https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1770&q=80") center/cover no-repeat;

        color: var(--white);

        text-align: center;

        padding: 80px 20px;

        position: relative;

    }

    

    .hero-content {

        max-width: 800px;

        margin: 0 auto;

    }

    

    .hero h1 {

        font-size: 42px;

        font-weight: 700;

        margin-bottom: 15px;

        line-height: 1.2;

    }

    

    .hero p {

        font-size: 18px;

        margin-bottom: 25px;

        opacity: 0.95;

    }

    

    /* Section Headers */

    .section-header {

        text-align: center;

        margin-bottom: 50px;

    }

    

    .section-header h2 {

        font-size: 32px;

        color: var(--dark);

        margin-bottom: 12px;

        position: relative;

        display: inline-block;

    }

    

    .section-header h2::after {

        content: '';

        position: absolute;

        bottom: -8px;

        left: 50%;

        transform: translateX(-50%);

        width: 60px;

        height: 3px;

        background: linear-gradient(to right, var(--primary), var(--secondary));

        border-radius: 2px;

    }

    

    .section-header p {

        color: var(--text-light);

        max-width: 700px;

        margin: 0 auto;

        font-size: 16px;

    }

    

    /* Mission & Vision - 6 Cards Layout */

    .mission-vision {

        padding: 70px 0;

        background-color: var(--white);

    }

    

    .mission-cards {

        display: grid;

        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));

        gap: 25px;

    }

    

    .mission-card {

        background: var(--white);

        padding: 35px 30px;

        border-radius: 16px;

        box-shadow: var(--shadow);

        transition: all 0.3s ease;

        border: 1px solid var(--border);

        position: relative;

        overflow: hidden;

        text-align: center;

        height: 100%;

        display: flex;

        flex-direction: column;

        justify-content: space-between;

    }

    

    .mission-card::before {

        content: '';

        position: absolute;

        top: 0;

        left: 0;

        width: 100%;

        height: 5px;

        background: linear-gradient(90deg, var(--primary), var(--secondary));

    }

    

    .mission-card:hover {

        transform: translateY(-8px);

        box-shadow: var(--shadow-lg);

    }

    

    .mission-card i {

        font-size: 42px;

        margin-bottom: 20px;

        display: inline-block;

        background: linear-gradient(135deg, var(--primary), var(--secondary));

        -webkit-background-clip: text;

        -webkit-text-fill-color: transparent;

    }

    

    .mission-card h3 {

        font-size: 22px;

        color: var(--dark);

        margin-bottom: 15px;

    }

    

    .mission-card p {

        color: var(--text);

        font-size: 15px;

        line-height: 1.6;

        flex-grow: 1;

    }

    

    /* Partner Universities Section - Fixed */

    .universities {

        padding: 70px 0;

        background: linear-gradient(135deg, #1e293b, #374151);

    }

    

    .universities .section-header h2,

    .universities .section-header p {

        color: var(--white);

    }

    

    .university-cards {

        display: grid;

        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));

        gap: 25px;

    }

    

    .university-card {

        background: var(--white);

        border-radius: 16px;

        overflow: hidden;

        box-shadow: var(--shadow);

        transition: all 0.3s ease;

        border: 1px solid var(--border);

        height: 100%;

        display: flex;

        flex-direction: column;

    }

    

    .university-card:hover {

        transform: translateY(-8px);

        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);

    }

    

    .university-img {

        width: 100%;

        height: 200px;

        object-fit: cover;

        display: block;

    }

    

    .university-content {

        padding: 25px 20px;

        text-align: center;

        flex-grow: 1;

        display: flex;

        flex-direction: column;

        justify-content: space-between;

    }

    

    .university-content h3 {

        font-size: 20px;

        color: var(--dark);

        margin-bottom: 10px;

    }

    

    .university-content p {

        color: var(--text);

        font-size: 14px;

        line-height: 1.5;

        margin-bottom: 15px;

        flex-grow: 1;

    }

    

    .university-stats {

        display: flex;

        justify-content: space-around;

        border-top: 1px solid var(--border);

        padding-top: 15px;

        margin-top: 15px;

    }

    

    .stat {

        text-align: center;

    }

    

    .stat-number {

        font-size: 18px;

        font-weight: 700;

        color: var(--primary);

        display: block;

    }

    

    .stat-label {

        font-size: 12px;

        color: var(--text-light);

    }

    

    /* Stats Section - Fixed */

    .stats {

        padding: 80px 0;

        background: linear-gradient(135deg, var(--primary), var(--primary-dark));

        color: var(--white);

        text-align: center;

    }

    

    .stats-container {

        display: grid;

        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));

        gap: 40px;

    }

    

    .stat-item {

        padding: 20px;

        background: rgba(255, 255, 255, 0.1);

        border-radius: 12px;

        backdrop-filter: blur(10px);

        border: 1px solid rgba(255, 255, 255, 0.2);

    }

    

    .stat-item .stat-number {

        font-size: 48px;

        font-weight: 700;

        margin-bottom: 10px;

        display: block;

        color: var(--white);

    }

    

    .stat-item .stat-label {

        font-size: 18px;

        opacity: 0.9;

        color: var(--white);

    }

    

    /* Why Choose Us */

    .why-choose {

        padding: 70px 0;

        background-color: var(--light);

    }

    

    .features {

        display: grid;

        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));

        gap: 25px;

    }

    

    .feature-box {

        background: var(--white);

        padding: 35px 25px;

        border-radius: 16px;

        box-shadow: var(--shadow);

        transition: all 0.3s ease;

        text-align: center;

        border: 1px solid var(--border);

        position: relative;

        overflow: hidden;

        height: 100%;

        display: flex;

        flex-direction: column;

        justify-content: space-between;

    }

    

    .feature-box::before {

        content: '';

        position: absolute;

        top: 0;

        left: 0;

        width: 100%;

        height: 4px;

        background: linear-gradient(90deg, var(--primary), var(--secondary));

        transform: scaleX(0);

        transform-origin: left;

        transition: transform 0.5s ease;

    }

    

    .feature-box:hover::before {

        transform: scaleX(1);

    }

    

    .feature-box:hover {

        transform: translateY(-8px);

        box-shadow: var(--shadow-lg);

    }

    

    .feature-box i {

        font-size: 42px;

        margin-bottom: 20px;

        display: inline-block;

        background: linear-gradient(135deg, var(--primary), var(--secondary));

        -webkit-background-clip: text;

        -webkit-text-fill-color: transparent;

    }

    

    .feature-box h4 {

        font-size: 20px;

        color: var(--dark);

        margin-bottom: 15px;

    }

    

    .feature-box p {

        color: var(--text);

        font-size: 15px;

        line-height: 1.6;

        flex-grow: 1;

    }

    

    /* Team Section - Fixed with Female Members */

    .team {

        padding: 70px 0;

        background-color: var(--white);

    }

    

    .team-members {

        display: flex;

        justify-content: center;

        gap: 30px;

        flex-wrap: wrap;

    }

    

    .member {

        background: var(--light);

        border-radius: 16px;

        padding: 35px 25px;

        box-shadow: var(--shadow);

        transition: all 0.3s ease;

        text-align: center;

        border: 1px solid var(--border);

        width: 100%;

        max-width: 350px;

        position: relative;

        overflow: hidden;

        height: 100%;

        display: flex;

        flex-direction: column;

        justify-content: space-between;

    }

    

    .member::before {

        content: '';

        position: absolute;

        top: 0;

        left: 0;

        width: 100%;

        height: 4px;

        background: linear-gradient(90deg, var(--primary), var(--secondary));

    }

    

    .member:hover {

        transform: translateY(-8px);

        box-shadow: var(--shadow-lg);

    }

    

    .member-img {

        width: 140px;

        height: 140px;

        border-radius: 50%;

        object-fit: cover;

        margin: 0 auto 20px;

        border: 4px solid var(--white);

        box-shadow: var(--shadow);

        display: block;

    }

    

    .member h4 {

        color: var(--dark);

        font-size: 22px;

        margin-bottom: 8px;

    }

    

    .member p {

        color: var(--secondary);

        font-size: 16px;

        margin-bottom: 15px;

        font-weight: 500;

    }

    

    .member-desc {

        color: var(--text);

        font-size: 14px;

        margin-bottom: 20px;

        line-height: 1.6;

        flex-grow: 1;

    }

    

    .social-icons {

        display: flex;

        justify-content: center;

        gap: 12px;

    }

    

    .social-icons a {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 38px;

        height: 38px;

        border-radius: 50%;

        background-color: var(--white);

        color: var(--primary);

        transition: all 0.3s ease;

        box-shadow: var(--shadow);

    }

    

    .social-icons a:hover {

        background-color: var(--primary);

        color: var(--white);

        transform: translateY(-3px);

    }

    

    /* CTA Section */

    .cta {

        padding: 80px 0;

        background: linear-gradient(135deg, var(--primary), var(--secondary));

        color: var(--white);

        text-align: center;

        position: relative;

        overflow: hidden;

    }

    

    .cta::before {

        content: '';

        position: absolute;

        top: 0;

        left: 0;

        width: 100%;

        height: 100%;

        background: url('https://images.unsplash.com/photo-1557804506-669a67965ba0?w=800') center/cover no-repeat;

        opacity: 0.1;

    }

    

    .cta-content {

        max-width: 700px;

        margin: 0 auto;

        position: relative;

        z-index: 1;

    }

    

    .cta h2 {

        font-size: 36px;

        margin-bottom: 20px;

    }

    

    .cta p {

        font-size: 18px;

        margin-bottom: 30px;

        opacity: 0.95;

    }

    

    .btn {

        padding: 14px 32px;

        border-radius: 30px;

        font-weight: 600;

        cursor: pointer;

        transition: all 0.3s ease;

        border: none;

        font-size: 16px;

        display: inline-flex;

        align-items: center;

        gap: 8px;

    }

    

    .btn-primary {

        background-color: var(--white);

        color: var(--primary);

    }

    

    .btn-primary:hover {

        background-color: var(--light);

        transform: translateY(-3px);

        box-shadow: 0 10px 20px rgba(255, 255, 255, 0.2);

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

    

    /* Responsive Design */

    @media (max-width: 768px) {

        .hero h1 {

            font-size: 32px;

        }

        

        .hero p {

            font-size: 16px;

        }

        

        .section-header h2 {

            font-size: 28px;

        }

        

        .nav-links {

            display: none;

        }

        

        .team-members {

            flex-direction: column;

            align-items: center;

        }

        

        .mission-cards,

        .features,

        .university-cards {

            grid-template-columns: 1fr;

        }

        

        .stats-container {

            grid-template-columns: repeat(2, 1fr);

            gap: 20px;

        }

    }

    

    @media (max-width: 480px) {

        .hero {

            padding: 60px 20px;

        }

        

        .hero h1 {

            font-size: 28px;

        }

        

        .mission-card, .feature-box, .member, .university-card {

            padding: 25px 20px;

        }

        

        .section-header h2 {

            font-size: 24px;

        }

        

        .stats-container {

            grid-template-columns: 1fr;

        }

    }

</style>

</head><body><!-- Header --><header><div class="container">

    <nav class="navbar">

        <a href="index.html" class="logo">

            <i class="fas fa-graduation-cap"></i>

            EDU<span>SPARK</span>

        </a>

        <div class="nav-links">

            <a href="Home.html">Home</a>

            <a href="About.html" class="active">About</a>

            <a href="University.html">University</a>

            <a href="projects.html">Projects</a>

            <a href="contact.html">Contact</a>
			
			<a href="Login.html">Login</a>

        </div>

    </nav>

</div>

</header><!-- Hero Section --><section class="hero"><div class="hero-content">

    <h1>About EDUSPARK</h1>

    <p>Empowering students and institutions by showcasing innovation, learning, and opportunities through technology.</p>

</div>

</section><!-- Mission & Vision - 6 Cards Layout --><section class="mission-vision"><div class="container">

    <div class="section-header">

        <h2>Our Mission & Vision</h2>

        <p>Driving educational transformation through innovative technology solutions</p>

    </div>

    <div class="mission-cards">

        <div class="mission-card">

            <i class="fa-solid fa-bullseye"></i>

            <h3>Our Mission</h3>

            <p>To empower students and educators by providing a platform that promotes creativity, innovation, and collaboration in education through technology.</p>

        </div>

        <div class="mission-card">

            <i class="fa-solid fa-lightbulb"></i>

            <h3>Our Vision</h3>

            <p>To become a global leader in educational technology, inspiring learners to think, build, and lead in a digital world.</p>

        </div>

        <div class="mission-card">

            <i class="fa-solid fa-rocket"></i>

            <h3>Innovation First</h3>

            <p>We believe in pushing boundaries and exploring new frontiers in educational technology to create transformative learning experiences.</p>

        </div>

        <div class="mission-card">

            <i class="fa-solid fa-handshake"></i>

            <h3>Collaboration</h3>

            <p>Building strong partnerships with institutions, educators, and industry leaders to create meaningful educational opportunities.</p>

        </div>

        <div class="mission-card">

            <i class="fa-solid fa-graduation-cap"></i>

            <h3>Excellence</h3>

            <p>Committed to maintaining the highest standards of educational quality and student success across all our programs.</p>

        </div>

        <div class="mission-card">

            <i class="fa-solid fa-globe"></i>

            <h3>Global Reach</h3>

            <p>Expanding access to quality education worldwide through technology and innovative learning solutions.</p>

        </div>

    </div>

</div>

</section><!-- Partner Universities Section - Fixed with Working Images --><!-- Font Awesome Icons --><linkrel="stylesheet"

href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"

/>

<!-- Partner Universities Section --><section class="universities" style="padding: 80px 0; background: #0f172a; color: #f1f5f9; font-family: 'Poppins', sans-serif;">  <div class="container" style="max-width: 1200px; margin: auto; text-align: center;"><div class="section-header" style="margin-bottom: 40px;">

  <h2 style="font-size: 2.2rem; color: #38bdf8;">🎓 Our Partner Universities</h2>

  <p style="color: #cbd5e1;">Collaborating with top institutions worldwide to provide quality education</p>

</div>



<div class="university-cards" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 25px;">

  

  <!-- Stanford -->

  <div class="university-card">

    <div class="icon-wrapper">

      <i class="fa-solid fa-university"></i>

    </div>

    <img src="https://www.timeshighereducation.com/sites/default/files/stanford_university_1.jpg" alt="Stanford University">

    <div class="university-content">

      <h3>Stanford University</h3>

      <p>Innovation hub with world-class research and entrepreneurship programs.</p>

      <div class="university-stats">

        <div><i class="fa-solid fa-book"></i> 15+ Courses</div>

        <div><i class="fa-solid fa-user-graduate"></i> 2K+ Students</div>

      </div>

    </div>

  </div>



  <!-- Harvard -->

  <div class="university-card">

    <div class="icon-wrapper">

      <i class="fa-solid fa-university"></i>

    </div>

    <img src="https://sumfinity.com/wp-content/uploads/2023/01/Harvard-University-Campus.jpg" alt="Harvard University">

    <div class="university-content">

      <h3>Harvard University</h3>

      <p>Excellence in law, business, and liberal arts with global impact.</p>

      <div class="university-stats">

        <div><i class="fa-solid fa-book"></i> 18+ Courses</div>

        <div><i class="fa-solid fa-user-graduate"></i> 2.5K+ Students</div>

      </div>

    </div>

  </div>



  <!-- MIT -->

  <div class="university-card">

    <div class="icon-wrapper">

      <i class="fa-solid fa-university"></i>

    </div>

    <img src="https://news.mit.edu/sites/default/files/images/201808/Dome-MIT.jpeg" alt="MIT">

    <div class="university-content">

      <h3>MIT</h3>

      <p>Engineering and tech powerhouse with cutting-edge research programs.</p>

      <div class="university-stats">

        <div><i class="fa-solid fa-book"></i> 12+ Courses</div>

        <div><i class="fa-solid fa-user-graduate"></i> 1.8K+ Students</div>

      </div>

    </div>

  </div>



  <!-- Oxford -->

  <div class="university-card">

    <div class="icon-wrapper">

      <i class="fa-solid fa-university"></i>

    </div>

    <img src="https://theoxfordmagazine.com/wp-content/uploads/university-of-oxford-01-1920x1080-1.jpg" alt="Oxford University">

    <div class="university-content">

      <h3>Oxford University</h3>

      <p>Historic institution with unmatched academic and research excellence.</p>

      <div class="university-stats">

        <div><i class="fa-solid fa-book"></i> 14+ Courses</div>

        <div><i class="fa-solid fa-user-graduate"></i> 1.9K+ Students</div>

      </div>

    </div>

  </div>



</div>

  </div></section><style>
  
.university-card {
  
  background: #1e293b;
  
  border-radius: 16px;
  
  overflow: hidden;
  
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
  
  transition: all 0.3s ease;
  
  position: relative;
  
}
  
.university-card:hover {
  
  transform: translateY(-5px);
  
  box-shadow: 0 8px 20px rgba(56, 189, 248, 0.4);
  
}
  
.icon-wrapper {
  
  position: absolute;
  
  top: 15px;
  
  left: 15px;
  
  background: linear-gradient(135deg, #38bdf8, #2563eb);
  
  color: white;
  
  border-radius: 50%;
  
  width: 45px;
  
  height: 45px;
  
  display: flex;
  
  align-items: center;
  
  justify-content: center;
  
  font-size: 20px;
  
  box-shadow: 0 0 10px rgba(56, 189, 248, 0.5);
  
}
  
.university-card img {
  
  width: 100%;
  
  height: 220px;
  
  object-fit: cover;
  
  display: block;
  
}
  
.university-content {
  
  padding: 20px;
  
}
  
.university-content h3 {
  
  color: #38bdf8;
  
  margin-bottom: 10px;
  
}
  
.university-content p {
  
  color: #cbd5e1;
  
  font-size: 14px;
  
  margin-bottom: 15px;
  
}
  
.university-stats {
  
  display: flex;
  
  justify-content: space-around;
  
  align-items: center;
  
  color: #94a3b8;
  
  font-weight: 500;
  
}
  
.university-stats i {
  
  color: #38bdf8;
  
  margin-right: 6px;
  
}
  
</style>  <!-- Hover Animation -->  <script>
  
    const cards = document.querySelectorAll('.university-card');
  
    cards.forEach(card => {
  
      card.addEventListener('mouseenter', () => {
  
        const img = card.querySelector('img');
  
        img.style.transform = 'scale(1.1)';
  
        card.style.transform = 'translateY(-10px)';
  
        card.style.boxShadow = '0 12px 24px rgba(0,0,0,0.15)';
  
      });
  
      card.addEventListener('mouseleave', () => {
  
        const img = card.querySelector('img');
  
        img.style.transform = 'scale(1)';
  
        card.style.transform = 'translateY(0)';
  
        card.style.boxShadow = '0 6px 18px rgba(0,0,0,0.08)';
  
      });
  
    });
  
  </script></section><!-- Stats Section - Fixed --><section class="stats"><div class="container">

    <div class="stats-container">

        <div class="stat-item">

            <span class="stat-number">50+</span>

            <span class="stat-label">Partner Institutions</span>

        </div>

        <div class="stat-item">

            <span class="stat-number">10K+</span>

            <span class="stat-label">Active Students</span>

        </div>

        <div class="stat-item">

            <span class="stat-number">500+</span>

            <span class="stat-label">Projects Completed</span>

        </div>

        <div class="stat-item">

            <span class="stat-number">95%</span>

            <span class="stat-label">Satisfaction Rate</span>

        </div>

    </div>

</div>


<!-- Team Section - Fixed with Working Female Images --><!-- Team Section --><section class="team"><div class="container">

    <div class="section-header">

        <h2>Meet Our Team</h2>

        <p>Our passionate leaders are redefining the future of education through technology</p>

    </div>

    <div class="team-members">

        <div class="member">

            <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e?auto=format&fit=crop&w=400&q=80" alt="Irha Abid" class="member-img">

            <h4>Irha Abid</h4>

            <p>Founder & CEO</p>

            <p class="member-desc">Irha leads EDUSPARK with a vision to make learning accessible and engaging for everyone.</p>

            <div class="social-icons">

                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>

                <a href="#"><i class="fa-brands fa-twitter"></i></a>

                <a href="#"><i class="fa-solid fa-envelope"></i></a>

            </div>

        </div>



        <div class="member">

            <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=400&q=80" alt="Noor fatima" class="member-img">

            <h4>Noor Fatima</h4>

            <p>Head of Education</p>

            <p class="member-desc">Noor ensures our academic programs deliver meaningful learning experiences for all students.</p>

            <div class="social-icons">

                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>

                <a href="#"><i class="fa-brands fa-instagram"></i></a>

                <a href="#"><i class="fa-solid fa-envelope"></i></a>

            </div>

        </div>

    </div>

</div>

</section><!-- CTA --><section class="cta"><div class="cta-content">

    <h2>Ready to Collaborate with EDUSPARK?</h2>

    <p>Join thousands of students and educators who are already transforming education with us</p>

    <a href="login.html" target="_blank" class="btn btn-primary">
    Join Us Today <i class="fas fa-arrow-right"></i>
</a>

</div>

</section><!-- Footer --><footer><div class="container">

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

</footer></body></html>

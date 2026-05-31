<?php
session_start();        // session start har page me
include __DIR__ . '/db.php';   // database connection include
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Projects | EDUSPARK</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

  <style>
    :root {
      --primary: #2563eb;
      --primary-dark: #1e40af;
      --secondary: #ec4899;
      --light: #f8fafc;
      --dark: #1e293b;
      --text: #475569;
      --text-light: #94a3b8;
      --white: #ffffff;
      --border: #e2e8f0;
      --shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
      --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
      --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }
    
    body {
      background: var(--light);
      color: var(--text);
      line-height: 1.6;
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
    header {
      background: var(--white);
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
    
    .nav-links {
      display: flex;
      gap: 25px;
    }
    
    .nav-links a {
      text-decoration: none;
      color: var(--text);
      font-weight: 500;
      transition: 0.3s;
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
      background: var(--primary);
    }
    
    /* Hero */
    .hero {
      background: linear-gradient(135deg, rgba(37,99,235,0.9), rgba(236,72,153,0.8)),
                  url("https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1770&q=80") center/cover no-repeat;
      color: var(--white);
      text-align: center;
      padding: 100px 20px;
    }
    
    .hero h1 {
      font-size: 42px;
      margin-bottom: 15px;
    }
    
    .hero p {
      font-size: 18px;
      opacity: 0.95;
      max-width: 700px;
      margin: 0 auto;
    }

    /* Stats Section */
    .stats-section {
      background: var(--white);
      padding: 40px 0;
      box-shadow: var(--shadow);
    }
    
    .stats-container {
      display: flex;
      justify-content: space-around;
      text-align: center;
      flex-wrap: wrap;
      gap: 20px;
    }
    
    .stat-item {
      flex: 1;
      min-width: 200px;
    }
    
    .stat-number {
      font-size: 36px;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 5px;
    }
    
    .stat-label {
      color: var(--text-light);
      font-size: 14px;
    }

    /* Filters & Search */
    .filter-section {
      padding: 50px 0 30px;
      text-align: center;
    }
    
    .search-bar {
      max-width: 500px;
      margin: 0 auto 25px;
      position: relative;
    }
    
    .search-bar input {
      width: 100%;
      padding: 12px 45px 12px 20px;
      border-radius: 30px;
      border: 1px solid var(--border);
      box-shadow: var(--shadow);
      font-size: 16px;
      outline: none;
      transition: all 0.3s;
    }
    
    .search-bar input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    
    .search-bar i {
      position: absolute;
      right: 18px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-light);
    }
    
    .filter-buttons {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px;
    }
    
    .filter-btn {
      padding: 10px 20px;
      border-radius: 25px;
      border: 1px solid var(--border);
      background: var(--white);
      cursor: pointer;
      font-weight: 500;
      transition: 0.3s;
      color: var(--text);
    }
    
    .filter-btn.active, .filter-btn:hover {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: var(--white);
      box-shadow: var(--shadow-lg);
      border: none;
    }

    /* Projects Grid */
    .projects-section {
      padding: 40px 0;
    }
    
    .section-header {
      text-align: center;
      margin-bottom: 40px;
    }
    
    .section-header h2 {
      font-size: 32px;
      color: var(--dark);
      margin-bottom: 10px;
    }
    
    .section-header p {
      color: var(--text-light);
      max-width: 600px;
      margin: 0 auto;
    }
    
    .projects-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 30px;
    }
    
    .project-card {
      background: var(--white);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: 0.3s;
      border: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      position: relative;
    }
    
    .project-card:hover {
      transform: translateY(-8px);
      box-shadow: var(--shadow-lg);
    }
    
    .project-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: transform 0.5s;
    }
    
    .project-card:hover img {
      transform: scale(1.05);
    }
    
    .project-content {
      padding: 20px;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
    }
    
    .project-content h3 {
      color: var(--dark);
      margin-bottom: 8px;
    }
    
    .project-content p {
      color: var(--text-light);
      font-size: 14px;
      margin-bottom: 10px;
    }
    
    .project-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 15px;
    }
    
    .project-tag {
      background: rgba(37, 99, 235, 0.1);
      color: var(--primary);
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 500;
    }
    
    .project-meta {
      margin-top: auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-top: 1px solid var(--border);
      padding-top: 10px;
      font-size: 14px;
      color: var(--text-light);
    }
    
    .project-meta i {
      color: var(--secondary);
      margin-right: 5px;
    }
    
    .project-actions {
      display: flex;
      gap: 10px;
      margin-top: 15px;
    }
    
    .project-btn {
      flex: 1;
      padding: 8px 0;
      border-radius: 6px;
      border: 1px solid var(--border);
      background: var(--white);
      color: var(--text);
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s;
    }
    
    .project-btn.primary {
      background: var(--primary);
      color: white;
      border-color: var(--primary);
    }
    
    .project-btn:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow);
    }

    /* Project Details Modal */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.7);
      z-index: 1000;
      overflow-y: auto;
    }
    
    .modal-content {
      background: var(--white);
      margin: 50px auto;
      border-radius: 16px;
      width: 90%;
      max-width: 900px;
      box-shadow: var(--shadow-lg);
      overflow: hidden;
      animation: modalFade 0.3s;
    }
    
    @keyframes modalFade {
      from { opacity: 0; transform: translateY(-50px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .modal-header {
      padding: 20px;
      border-bottom: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .modal-header h2 {
      color: var(--dark);
      font-size: 24px;
    }
    
    .close-btn {
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: var(--text-light);
      transition: 0.3s;
    }
    
    .close-btn:hover {
      color: var(--secondary);
    }
    
    .modal-body {
      padding: 20px;
    }
    
    .project-hero {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 20px;
    }
    
    .project-info {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 30px;
      margin-bottom: 30px;
    }
    
    .project-description h3 {
      color: var(--dark);
      margin-bottom: 15px;
      font-size: 20px;
    }
    
    .project-description p {
      margin-bottom: 15px;
      line-height: 1.7;
    }
    
    .project-details {
      background: var(--light);
      padding: 20px;
      border-radius: 12px;
      height: fit-content;
    }
    
    .detail-item {
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }
    
    .detail-item i {
      color: var(--primary);
      margin-right: 10px;
      width: 20px;
    }
    
    .tech-stack {
      margin-top: 30px;
    }
    
    .tech-stack h3 {
      color: var(--dark);
      margin-bottom: 15px;
      font-size: 20px;
    }
    
    .tech-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }
    
    .tech-tag {
      background: var(--primary);
      color: white;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 14px;
    }
    
    .project-gallery {
      margin-top: 30px;
    }
    
    .project-gallery h3 {
      color: var(--dark);
      margin-bottom: 15px;
      font-size: 20px;
    }
    
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 15px;
    }
    
    .gallery-item {
      height: 150px;
      border-radius: 8px;
      overflow: hidden;
    }
    
    .gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s;
    }
    
    .gallery-item:hover img {
      transform: scale(1.05);
    }

    /* Pagination */
    .pagination {
      display: flex;
      justify-content: center;
      margin-top: 50px;
      gap: 10px;
    }
    
    .pagination-btn {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: var(--white);
      color: var(--text);
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .pagination-btn.active, .pagination-btn:hover {
      background: var(--primary);
      color: white;
      border-color: var(--primary);
    }

    /* CTA */
    .cta {
      padding: 80px 0;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: var(--white);
      text-align: center;
    }
    
    .cta h2 {
      font-size: 32px;
      margin-bottom: 15px;
    }
    
    .cta p {
      font-size: 18px;
      margin-bottom: 25px;
    }
    
    .btn {
      padding: 12px 28px;
      border-radius: 30px;
      border: none;
      background: var(--white);
      color: var(--primary);
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }
    
    .btn:hover {
      transform: translateY(-3px);
      background: var(--light);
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
      margin-bottom: 20px;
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
      background: var(--secondary);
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
      transition: 0.3s;
    }
    
    .footer-links a:hover {
      color: var(--secondary);
    }
    
    .footer-bottom {
      text-align: center;
      padding-top: 30px;
      border-top: 1px solid #374151;
      font-size: 14px;
      color: var(--text-light);
    }
    
    .footer-bottom a {
      color: var(--secondary);
      text-decoration: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        gap: 15px;
      }
      
      .nav-links {
        gap: 15px;
      }
      
      .hero h1 {
        font-size: 32px;
      }
      
      .projects-grid {
        grid-template-columns: 1fr;
      }
      
      .stats-container {
        flex-direction: column;
        gap: 30px;
      }
      
      .filter-buttons {
        gap: 5px;
      }
      
      .filter-btn {
        padding: 8px 15px;
        font-size: 14px;
      }
      
      .project-info {
        grid-template-columns: 1fr;
      }
      
      .modal-content {
        width: 95%;
        margin: 20px auto;
      }
    }
  </style>
</head>
<body>

<!-- Header -->
<header>
  <div class="container">
    <nav class="navbar">
      <a href="index.html" class="logo"><i class="fas fa-graduation-cap"></i> EDU<span>SPARK</span></a>
      <div class="nav-links">
        <a href="index.html">Home</a>
        <a href="About.html">About</a>
		<a href="University.html">University</a>
        <a href="Projects.html" class="active">Projects</a>
        <a href="Contact.html">Contact</a>
        <a href="login.html">Login</a>
      </div>
    </nav>
  </div>
</header>

<!-- Hero -->
<section class="hero">
  <h1>Explore Innovative Student Projects</h1>
  <p>Browse through hundreds of student-built projects from top universities worldwide.</p>
</section>

<!-- Stats Section -->
<section class="stats-section">
  <div class="container">
    <div class="stats-container">
      <div class="stat-item">
        <div class="stat-number">500+</div>
        <div class="stat-label">Projects</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">120+</div>
        <div class="stat-label">Universities</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">15+</div>
        <div class="stat-label">Categories</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">50+</div>
        <div class="stat-label">Countries</div>
      </div>
    </div>
  </div>
</section>

<!-- Filters -->
<section class="filter-section container">
  <div class="search-bar">
    <input type="text" placeholder="Search projects..." />
    <i class="fas fa-search"></i>
  </div>
  <div class="filter-buttons">
    <button class="filter-btn active">All</button>
    <button class="filter-btn">Web Development</button>
    <button class="filter-btn">AI & ML</button>
    <button class="filter-btn">Mobile Apps</button>
    <button class="filter-btn">Data Science</button>
    <button class="filter-btn">Cyber Security</button>
  </div>
</section>

<!-- Projects Grid -->
<section class="projects-section container">
  <div class="section-header">
    <h2>Featured Projects</h2>
    <p>Discover innovative solutions created by talented students from around the world</p>
  </div>
  
  <div class="projects-grid">
    <!-- Project 1 -->
    <div class="project-card" data-category="AI & ML">
      <img src="https://images.unsplash.com/photo-1581091012184-5c8d7b0b7d5c?auto=format&fit=crop&w=800&q=80" alt="AI Chatbot for Education" />
      <div class="project-content">
        <h3>AI Chatbot for Education</h3>
        <p>An interactive chatbot that helps students with academic queries using natural language processing.</p>
        <div class="project-tags">
          <span class="project-tag">AI & ML</span>
          <span class="project-tag">Education</span>
          <span class="project-tag">NLP</span>
        </div>
        <div class="project-actions">
          <button class="project-btn primary view-details" data-project="1">View Details</button>
          <button class="project-btn save-btn">Save</button>
        </div>
        <div class="project-meta">
          <span><i class="fa-solid fa-user"></i> Ayesha Khan</span>
          <span><i class="fa-solid fa-building"></i> NUST</span>
        </div>
      </div>
    </div>

    <!-- Project 2 -->
    <div class="project-card" data-category="Web Development">
      <img src="https://images.unsplash.com/photo-1603791452906-bb9ba3c0f7a2?auto=format&fit=crop&w=800&q=80" alt="Real Estate Finder" />
      <div class="project-content">
        <h3>Real Estate Finder</h3>
        <p>A property listing web app connecting buyers and sellers with advanced filtering and mapping features.</p>
        <div class="project-tags">
          <span class="project-tag">Web Development</span>
          <span class="project-tag">Real Estate</span>
          <span class="project-tag">Maps API</span>
        </div>
        <div class="project-actions">
          <button class="project-btn primary view-details" data-project="2">View Details</button>
          <button class="project-btn save-btn">Save</button>
        </div>
        <div class="project-meta">
          <span><i class="fa-solid fa-user"></i> Irha Abid</span>
          <span><i class="fa-solid fa-building"></i> Superior University</span>
        </div>
      </div>
    </div>

    <!-- Project 3 -->
    <div class="project-card" data-category="AI & ML">
      <img src="https://images.unsplash.com/photo-1556761175-129418cb2dfe?auto=format&fit=crop&w=800&q=80" alt="Smart Attendance System" />
      <div class="project-content">
        <h3>Smart Attendance System</h3>
        <p>Face recognition-based attendance tracking system for universities with real-time reporting.</p>
        <div class="project-tags">
          <span class="project-tag">AI & ML</span>
          <span class="project-tag">Face Recognition</span>
          <span class="project-tag">University</span>
        </div>
        <div class="project-actions">
          <button class="project-btn primary view-details" data-project="3">View Details</button>
          <button class="project-btn save-btn">Save</button>
        </div>
        <div class="project-meta">
          <span><i class="fa-solid fa-user"></i> Noor Fatima</span>
          <span><i class="fa-solid fa-building"></i> Superior University</span>
        </div>
      </div>
    </div>

    <!-- Project 4 -->
    <div class="project-card" data-category="Mobile Apps">
      <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80" alt="Health Monitoring App" />
      <div class="project-content">
        <h3>Health Monitoring App</h3>
        <p>A mobile application that tracks vital signs and provides health insights using IoT sensors.</p>
        <div class="project-tags">
          <span class="project-tag">Mobile Apps</span>
          <span class="project-tag">Healthcare</span>
          <span class="project-tag">IoT</span>
        </div>
        <div class="project-actions">
          <button class="project-btn primary view-details" data-project="4">View Details</button>
          <button class="project-btn save-btn">Save</button>
        </div>
        <div class="project-meta">
          <span><i class="fa-solid fa-user"></i> Ali Raza</span>
          <span><i class="fa-solid fa-building"></i> FAST University</span>
        </div>
      </div>
    </div>

    <!-- Project 5 -->
    <div class="project-card" data-category="Data Science">
      <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80" alt="Eco-Friendly Delivery System" />
      <div class="project-content">
        <h3>Eco-Friendly Delivery System</h3>
        <p>Optimized delivery routing system that reduces carbon emissions and delivery times.</p>
        <div class="project-tags">
          <span class="project-tag">Data Science</span>
          <span class="project-tag">Logistics</span>
          <span class="project-tag">Sustainability</span>
        </div>
        <div class="project-actions">
          <button class="project-btn primary view-details" data-project="5">View Details</button>
          <button class="project-btn save-btn">Save</button>
        </div>
        <div class="project-meta">
          <span><i class="fa-solid fa-user"></i> Sara Ahmed</span>
          <span><i class="fa-solid fa-building"></i> LUMS</span>
        </div>
      </div>
    </div>

    <!-- Project 6 -->
    <div class="project-card" data-category="Cyber Security">
      <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80" alt="Blockchain Voting System" />
      <div class="project-content">
        <h3>Blockchain Voting System</h3>
        <p>A secure, transparent voting platform using blockchain technology to prevent fraud.</p>
        <div class="project-tags">
          <span class="project-tag">Blockchain</span>
          <span class="project-tag">Cyber Security</span>
          <span class="project-tag">Voting</span>
        </div>
        <div class="project-actions">
          <button class="project-btn primary view-details" data-project="6">View Details</button>
          <button class="project-btn save-btn">Save</button>
        </div>
        <div class="project-meta">
          <span><i class="fa-solid fa-user"></i> Zain Malik</span>
          <span><i class="fa-solid fa-building"></i> UET Lahore</span>
        </div>
      </div>
    </div>
  </div>

  <div class="pagination">
    <button class="pagination-btn"><i class="fas fa-chevron-left"></i></button>
    <button class="pagination-btn active">1</button>
    <button class="pagination-btn">2</button>
    <button class="pagination-btn">3</button>
    <button class="pagination-btn">4</button>
    <button class="pagination-btn"><i class="fas fa-chevron-right"></i></button>
  </div>
</section>

<!-- Project Details Modal -->
<div id="projectModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h2 id="modalTitle">Project Title</h2>
      <button class="close-btn">&times;</button>
    </div>
    <div class="modal-body">
      <img id="modalImage" src="" alt="Project Image" class="project-hero">
      
      <div class="project-info">
        <div class="project-description">
          <h3>Project Overview</h3>
          <p id="modalDescription">Project description will appear here...</p>
          
          <h3>Problem Statement</h3>
          <p id="modalProblem">Problem statement will appear here...</p>
          
          <h3>Solution</h3>
          <p id="modalSolution">Solution details will appear here...</p>
        </div>
        
        <div class="project-details">
          <div class="detail-item">
            <i class="fas fa-user"></i>
            <span id="modalAuthor">Author Name</span>
          </div>
          <div class="detail-item">
            <i class="fas fa-building"></i>
            <span id="modalUniversity">University Name</span>
          </div>
          <div class="detail-item">
            <i class="fas fa-calendar"></i>
            <span id="modalDate">Completion Date</span>
          </div>
          <div class="detail-item">
            <i class="fas fa-tags"></i>
            <span id="modalCategory">Project Category</span>
          </div>
          <div class="detail-item">
            <i class="fas fa-code-branch"></i>
            <span id="modalStatus">Project Status</span>
          </div>
          <div class="detail-item">
            <i class="fas fa-users"></i>
            <span id="modalTeam">Team Members</span>
          </div>
        </div>
      </div>
      
      <div class="tech-stack">
        <h3>Technology Stack</h3>
        <div class="tech-tags" id="modalTechStack">
          <!-- Tech tags will be inserted here -->
        </div>
      </div>
      
      <div class="project-gallery">
        <h3>Project Gallery</h3>
        <div class="gallery-grid" id="modalGallery">
          <!-- Gallery images will be inserted here -->
        </div>
      </div>
    </div>
  </div>
</div>

<!-- CTA -->
<section class="cta">
  <div class="container">
    <h2>Want to Submit Your Own Project?</h2>
    <p>Join EDUSPARK today and showcase your innovation to the world!</p>
	<a href="login.html" target="_blank" class="btn btn-primary">Submit Project</a>
    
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
          <li><a href="About.html">About</a></li>
		  <li><a href="University.html">University</a></li>
          <li><a href="Project.html"class="active">Projects</a></li>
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
<div class="modal" id="projectModal">
  <div class="modal-content">
    <div class="modal-header">
      <h2>Project Details</h2>
      <button class="close-btn" id="closeModalBtn">&times;</button>
    </div>
    <div class="modal-body">
      <img src="https://images.unsplash.com/photo-1556761175-129418cb2dfe?auto=format&fit=crop&w=800&q=80" class="project-hero">

      <div class="project-info">
        <div class="project-description">
          <h3>Project Overview</h3>
          <p>Here you can display full project details dynamically later.</p>
          <p>Technology used: HTML, CSS, JavaScript, Firebase, ML etc.</p>
        </div>

        <div class="project-details">
          <div class="detail-item"><i class="fas fa-user"></i> Student: Sample Name</div>
          <div class="detail-item"><i class="fas fa-building"></i> University: Example University</div>
          <div class="detail-item"><i class="fas fa-calendar"></i> Year: 2024</div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Project data
  const projects = {
    1: {
      title: "AI Chatbot for Education",
      image: "https://images.unsplash.com/photo-1581091012184-5c8d7b0b7d5c?auto=format&fit=crop&w=800&q=80",
      description: "An interactive chatbot that helps students with academic queries using natural language processing. This project aims to provide 24/7 academic support to students, reducing the workload on faculty members.",
      problem: "Students often have questions outside of class hours and need immediate assistance with academic concepts, assignments, and course materials.",
      solution: "Developed an AI-powered chatbot that can understand natural language queries and provide accurate, contextual responses based on course materials and frequently asked questions.",
      author: "Ayesha Khan",
      university: "NUST",
      date: "March 2024",
      category: "AI & ML",
      status: "Completed",
      team: "Ayesha Khan (Lead), Muhammad Ali, Fatima Noor",
      techStack: ["Python", "TensorFlow", "NLTK", "Flask", "React", "MongoDB"],
      gallery: [
        "https://images.unsplash.com/photo-1581091012184-5c8d7b0b7d5c?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1581091226825-c6a89e7e4801?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1581091226033-d5c48150dbaa?auto=format&fit=crop&w=400&q=80"
      ]
    },
    2: {
      title: "Real Estate Finder",
      image: "https://images.unsplash.com/photo-1603791452906-bb9ba3c0f7a2?auto=format&fit=crop&w=800&q=80",
      description: "A property listing web app connecting buyers and sellers with advanced filtering and mapping features. The platform includes virtual tours and AI-based property recommendations.",
      problem: "The real estate market lacks a centralized platform that provides comprehensive property information with advanced search capabilities and reliable verification.",
      solution: "Created a full-stack web application with interactive maps, advanced filtering, property verification system, and AI-powered recommendations based on user preferences.",
      author: "Irha Abid",
      university: "Superior University",
      date: "January 2024",
      category: "Web Development",
      status: "Completed",
      team: "Irha Abid (Lead), Hassan Raza, Zara Khan",
      techStack: ["JavaScript", "React", "Node.js", "MongoDB", "Google Maps API", "Express"],
      gallery: [
        "https://images.unsplash.com/photo-1603791452906-bb9ba3c0f7a2?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=400&q=80"
      ]
    },
    3: {
      title: "Smart Attendance System",
      image: "https://images.unsplash.com/photo-1556761175-129418cb2dfe?auto=format&fit=crop&w=800&q=80",
      description: "Face recognition-based attendance tracking system for universities with real-time reporting. The system eliminates proxy attendance and provides accurate records.",
      problem: "Traditional attendance systems are time-consuming, prone to errors, and vulnerable to proxy attendance, leading to inaccurate records.",
      solution: "Implemented a facial recognition system that automatically marks attendance when students enter the classroom, with real-time reporting for faculty and administration.",
      author: "Noor Fatima",
      university: "Superior University",
      date: "February 2024",
      category: "AI & ML",
      status: "Completed",
      team: "Noor Fatima (Lead), Ahmed Raza, Sanaullah Khan",
      techStack: ["Python", "OpenCV", "TensorFlow", "Django", "React", "SQLite"],
      gallery: [
        "https://images.unsplash.com/photo-1556761175-129418cb2dfe?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1551650975-87deedd944c3?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=400&q=80"
      ]
    },
    4: {
      title: "Health Monitoring App",
      image: "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80",
      description: "A mobile application that tracks vital signs and provides health insights using IoT sensors. The app connects with wearable devices to monitor health metrics continuously.",
      problem: "People with chronic conditions need continuous health monitoring but lack affordable, accessible solutions that provide real-time insights and alerts.",
      solution: "Developed a mobile app that integrates with IoT sensors to track vital signs, analyze trends, and send alerts to users and healthcare providers when abnormalities are detected.",
      author: "Ali Raza",
      university: "FAST University",
      date: "December 2023",
      category: "Mobile Apps",
      status: "Completed",
      team: "Ali Raza (Lead), Sara Ahmed, Bilal Khan",
      techStack: ["Flutter", "Dart", "Firebase", "Node.js", "Python", "TensorFlow Lite"],
      gallery: [
        "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1581093458791-8a6b22b5f6ce?auto=format&fit=crop&w=400&q=80"
      ]
    },
    5: {
      title: "Eco-Friendly Delivery System",
      image: "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80",
      description: "Optimized delivery routing system that reduces carbon emissions and delivery times. The system uses machine learning to predict traffic patterns and optimize routes.",
      problem: "Delivery services often use inefficient routes leading to increased fuel consumption, higher costs, and negative environmental impact.",
      solution: "Created an AI-powered routing system that considers multiple factors including traffic, weather, and delivery priorities to optimize routes for efficiency and sustainability.",
      author: "Sara Ahmed",
      university: "LUMS",
      date: "November 2023",
      category: "Data Science",
      status: "Completed",
      team: "Sara Ahmed (Lead), Zainab Malik, Usman Ali",
      techStack: ["Python", "Pandas", "Scikit-learn", "React", "Node.js", "PostgreSQL"],
      gallery: [
        "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=400&q=80"
      ]
    },
    6: {
      title: "Blockchain Voting System",
      image: "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80",
      description: "A secure, transparent voting platform using blockchain technology to prevent fraud. The system ensures vote integrity and provides verifiable results.",
      problem: "Traditional voting systems face challenges with security, transparency, and verifiability, leading to concerns about election integrity.",
      solution: "Developed a blockchain-based voting platform that provides end-to-end encryption, voter anonymity, and transparent, tamper-proof vote counting.",
      author: "Zain Malik",
      university: "UET Lahore",
      date: "October 2023",
      category: "Cyber Security",
      status: "Completed",
      team: "Zain Malik (Lead), Ayesha Noor, Hassan Ahmed",
      techStack: ["Solidity", "Ethereum", "Web3.js", "React", "Node.js", "MongoDB"],
      gallery: [
        "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1639762681485-074b7f938ba0?auto=format&fit=crop&w=400&q=80",
        "https://images.unsplash.com/photo-1639762681057-40897d1ac98b?auto=format&fit=crop&w=400&q=80"
      ]
    }
  };

  // DOM elements
  const modal = document.getElementById('projectModal');
  const closeBtn = document.querySelector('.close-btn');
  const viewDetailsBtns = document.querySelectorAll('.view-details');
  const filterButtons = document.querySelectorAll('.filter-btn');
  const projectCards = document.querySelectorAll('.project-card');
  const searchInput = document.querySelector('.search-bar input');
  const saveButtons = document.querySelectorAll('.save-btn');

  // Open modal with project details
  viewDetailsBtns.forEach(button => {
    button.addEventListener('click', function() {
      const projectId = this.getAttribute('data-project');
      const project = projects[projectId];
      
      if (project) {
        document.getElementById('modalTitle').textContent = project.title;
        document.getElementById('modalImage').src = project.image;
        document.getElementById('modalDescription').textContent = project.description;
        document.getElementById('modalProblem').textContent = project.problem;
        document.getElementById('modalSolution').textContent = project.solution;
        document.getElementById('modalAuthor').textContent = project.author;
        document.getElementById('modalUniversity').textContent = project.university;
        document.getElementById('modalDate').textContent = project.date;
        document.getElementById('modalCategory').textContent = project.category;
        document.getElementById('modalStatus').textContent = project.status;
        document.getElementById('modalTeam').textContent = project.team;
        
        // Populate tech stack
        const techStackContainer = document.getElementById('modalTechStack');
        techStackContainer.innerHTML = '';
        project.techStack.forEach(tech => {
          const techTag = document.createElement('span');
          techTag.className = 'tech-tag';
          techTag.textContent = tech;
          techStackContainer.appendChild(techTag);
        });
        
        // Populate gallery
        const galleryContainer = document.getElementById('modalGallery');
        galleryContainer.innerHTML = '';
        project.gallery.forEach(image => {
          const galleryItem = document.createElement('div');
          galleryItem.className = 'gallery-item';
          const img = document.createElement('img');
          img.src = image;
          img.alt = project.title;
          galleryItem.appendChild(img);
          galleryContainer.appendChild(galleryItem);
        });
        
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
      }
    });
  });

  // Close modal
  closeBtn.addEventListener('click', function() {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
  });

  // Close modal when clicking outside
  window.addEventListener('click', function(event) {
    if (event.target === modal) {
      modal.style.display = 'none';
      document.body.style.overflow = 'auto';
    }
  });

  // Filter functionality
  filterButtons.forEach(button => {
    button.addEventListener('click', function() {
      // Remove active class from all buttons
      filterButtons.forEach(btn => btn.classList.remove('active'));
      
      // Add active class to clicked button
      this.classList.add('active');
      
      const filterValue = this.textContent.trim();
      
      // Filter projects
      projectCards.forEach(card => {
        if (filterValue === 'All') {
          card.style.display = 'flex';
        } else {
          const category = card.getAttribute('data-category');
          card.style.display = category === filterValue ? 'flex' : 'none';
        }
      });
    });
  });
  
  // Search functionality
  searchInput.addEventListener('input', function() {
    const searchValue = this.value.toLowerCase();
    
    projectCards.forEach(card => {
      const title = card.querySelector('h3').textContent.toLowerCase();
      const description = card.querySelector('p').textContent.toLowerCase();
      
      if (title.includes(searchValue) || description.includes(searchValue)) {
        card.style.display = 'flex';
      } else {
        card.style.display = 'none';
      }
    });
  });
  
  // Save button functionality
  saveButtons.forEach(button => {
    button.addEventListener('click', function() {
      const projectTitle = this.closest('.project-card').querySelector('h3').textContent;
      this.textContent = this.textContent === 'Saved' ? 'Save' : 'Saved';
      this.style.backgroundColor = this.textContent === 'Saved' ? '#10b981' : '';
      this.style.color = this.textContent === 'Saved' ? 'white' : '';
      
      // Show notification
      const notification = document.createElement('div');
      notification.textContent = `Project "${projectTitle}" ${this.textContent === 'Saved' ? 'saved' : 'unsaved'}!`;
      notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #10b981;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 1001;
        transition: all 0.3s;
      `;
      document.body.appendChild(notification);
      
      setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => {
          document.body.removeChild(notification);
        }, 300);
      }, 2000);
    });
  });
</script>
<script>
// ================== VIEW DETAILS MODAL ==================
const modal = document.getElementById("projectModal");
const modalClose = document.getElementById("closeModalBtn");

// Open modal on click
document.querySelectorAll(".view-details").forEach(btn => {
    btn.addEventListener("click", () => {
        modal.style.display = "block";
    });
});

// Close modal
modalClose.addEventListener("click", () => {
    modal.style.display = "none";
});

// Close when clicking outside modal
window.addEventListener("click", (e) => {
    if (e.target === modal) {
        modal.style.display = "none";
    }
});

// ================== SAVE BUTTON ==================
document.querySelectorAll(".save-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        btn.innerText = "✓ Saved";
        btn.style.background = "#22c55e";
        btn.style.color = "white";
    });
});

// ================== FILTER PROJECTS ==================
const filterButtons = document.querySelectorAll(".filter-btn");
const cards = document.querySelectorAll(".project-card");

filterButtons.forEach(btn => {
    btn.addEventListener("click", () => {

        filterButtons.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");

        const category = btn.innerText;

        cards.forEach(card => {
            if (category === "All" || card.dataset.category === category) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });

    });
});
</script>

</body>
</html>
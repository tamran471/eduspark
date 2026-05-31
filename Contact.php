<?php
session_start();        // session start har page me
include __DIR__ . '/db.php';   // database connection include
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us | EduSpark</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <style>
    :root {
      --primary: #2563eb;
      --primary-dark: #1e40af;
      --secondary: #ec4899;
      --light: #f8fafc;
      --dark: #1e293b;
      --text: #475569;
      --white: #ffffff;
      --shadow: 0 4px 6px -1px rgba(0,0,0,0.1),
                0 2px 4px -1px rgba(0,0,0,0.06);
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: var(--light);
      color: var(--dark);
    }

    /* ===== Navbar ===== */
    header {
      background: var(--white);
      box-shadow: var(--shadow);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .navbar {
      max-width: 1200px;
      margin: auto;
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
    }

    .logo span { color: var(--secondary); }

    .nav-links {
      display: flex;
      gap: 25px;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--text);
      font-weight: 500;
      transition: 0.3s;
    }

    .nav-links a:hover,
    .nav-links a.active {
      color: var(--primary);
    }

    /* ===== Contact Section ===== */
    .contact-section {
      max-width: 1200px;
      margin: 60px auto;
      padding: 0 20px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 40px;
    }

    .contact-left {
      flex: 1;
      min-width: 320px;
      background: var(--white);
      box-shadow: var(--shadow);
      padding: 30px;
      border-radius: 12px;
    }

    .contact-left h2 {
      font-size: 28px;
      margin-bottom: 10px;
      color: var(--primary);
    }

    .contact-left p {
      color: var(--text);
      margin-bottom: 25px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    input, textarea {
      padding: 12px 15px;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 16px;
      font-family: 'Poppins', sans-serif;
      outline: none;
      transition: border 0.3s ease;
    }

    input:focus, textarea:focus {
      border-color: var(--primary);
    }

    textarea {
      resize: none;
      height: 120px;
    }

    button {
      background: var(--primary);
      color: var(--white);
      border: none;
      padding: 12px;
      font-size: 16px;
      font-weight: 600;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: var(--primary-dark);
    }

    .contact-right {
      flex: 1;
      min-width: 320px;
    }

    .contact-right img {
      width: 100%;
      border-radius: 16px;
      box-shadow: var(--shadow);
    }

    /* ===== Footer ===== */
    footer {
      background: var(--dark);
      color: var(--white);
      text-align: center;
      padding: 20px 0;
      margin-top: 60px;
    }

    @media (max-width: 768px) {
      .contact-section {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <!-- ===== Navbar ===== -->
  <header>
    <div class="navbar">
      <a href="#" class="logo">Edu<span>Spark</span></a>
      <nav class="nav-links">
        <a href="Home.html">Home</a>
		<a href="About.html">About</a>
        <a href="University.html">University</a>
        <a href="Projects.html">Projects</a>
        <a href="Contact.html" class="active">Contact</a>
      </nav>
    </div>
  </header>

  <!-- ===== Contact Section ===== -->
  <section class="contact-section">
    <!-- Left: Contact Form -->
    <div class="contact-left">
      <h2>Contact Us</h2>
      <p>We’d love to hear from you! Please fill out the form below and we’ll get back to you soon.</p>
      <form>
        <input type="text" placeholder="Your Name" required>
        <input type="email" placeholder="Your Email" required>
        <textarea placeholder="Your Message" required></textarea>
        <button type="submit"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
      </form>
    </div>

    <!-- Right: Image -->
    <div class="contact-right">
      <img src="F:\5 semester\Project\images/contact.PNG" alt="Contact Us">
    </div>
  </section>

  <!-- ===== Footer ===== -->
  <footer>
    <p>&copy; 2025 EduSpark. All rights reserved.</p>
  </footer>
</body>
</html>
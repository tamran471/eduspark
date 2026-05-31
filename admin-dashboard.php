<?php
session_start();
include __DIR__ . '/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit();
}
if ($_SESSION['role'] != 'admin') {
  header("Location: login.html");
}

$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);

if ($_SESSION['role'] != 'admin') {
  header("Location: login.html");
}

$projects = $pdo->query("SELECT p.*, u.username FROM projects p JOIN users u ON p.user_id = u.id")->fetchAll();

if ($_SESSION['role'] != 'admin') {
  header("Location: login.html");
}

$universities = $pdo->query("SELECT * FROM universities")->fetchAll();
if ($_SESSION['role'] != 'admin') {
  header("Location: login.html");
}

$feedbacks = $pdo->query("SELECT f.*, u.username FROM feedback f JOIN users u ON f.user_id=u.id")->fetchAll();

if ($_SESSION['role'] != 'admin') {
  header("Location: login.html");
}

$reports = $pdo->query("SELECT r.*, u.username FROM reports r LEFT JOIN users u ON r.user_id=u.id")->fetchAll();


?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduSpark Admin Dashboard</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    :root {
      --bg: #f8f9fa;
      --sidebar: #212529;
      --text: #000;
      --card: #fff;
    }
    body.dark {
      --bg: #121212;
      --sidebar: #000;
      --text: #f8f9fa;
      --card: #1e1e1e;
    }
    body {
      font-family: "Poppins", sans-serif;
      background-color: var(--bg);
      color: var(--text);
      transition: 0.3s;
    }
    #wrapper {
      display: flex;
      min-height: 100vh;
    }
    #sidebar {
      width: 250px;
      background-color: var(--sidebar);
      transition: all 0.3s;
    }
    #sidebar h4 {
      color: white;
      text-align: center;
      padding: 15px 0;
      border-bottom: 1px solid gray;
    }
    #sidebar a {
      display: block;
      color: white;
      padding: 12px 20px;
      text-decoration: none;
    }
    #sidebar a:hover, #sidebar a.active {
      background-color: #343a40;
    }
    #content {
      flex: 1;
      padding: 20px;
    }
    .card {
      background-color: var(--card);
      border: none;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    @media (max-width: 768px) {
      #sidebar { margin-left: -250px; }
      #sidebar.active { margin-left: 0; }
    }
  </style>
</head>
<body>

  <div id="wrapper">
    <!-- Sidebar -->
    <div id="sidebar">
      <h4>EduSpark Admin</h4>
      <a href="#" class="active" data-section="dashboard">Dashboard</a>
      <a href="#" data-section="users">User Management</a>
      <a href="#" data-section="projects">Project Management</a>
      <a href="#" data-section="universities">University Management</a>
      <a href="#" data-section="feedback">Feedback & Ratings</a>
      <a href="#" data-section="reports">Reports / Analytics</a>
      <a href="#" data-section="messages">Messages / Queries</a>
      <a href="#" data-section="profile">Admin Profile</a>
    </div>

    <!-- Page Content -->
    <div id="content">
      <nav class="navbar navbar-light bg-light border-bottom mb-3 px-3">
        <button class="btn btn-primary" id="menuToggle">☰</button>
        <button class="btn btn-dark ms-2" id="darkMode">🌙</button>
        <div class="ms-auto">
          <span>Welcome, Admin</span>
        </div>
      </nav>

      <!-- DASHBOARD -->
      <section id="dashboard" class="section">
        <h3>Dashboard Overview</h3>
        <div class="row g-3 mt-2">
          <div class="col-md-3 col-sm-6"><div class="card p-3 text-bg-primary"><h6>Total Students</h6><h4>450</h4></div></div>
          <div class="col-md-3 col-sm-6"><div class="card p-3 text-bg-success"><h6>Total Mentors</h6><h4>75</h4></div></div>
          <div class="col-md-3 col-sm-6"><div class="card p-3 text-bg-warning"><h6>Universities</h6><h4>12</h4></div></div>
          <div class="col-md-3 col-sm-6"><div class="card p-3 text-bg-danger"><h6>Total Projects</h6><h4>230</h4></div></div>
        </div>

        <div class="card mt-4 p-3">
          <h5>User & Project Activity</h5>
          <canvas id="chart1" height="100"></canvas>
        </div>
      </section>

      <!-- USERS -->
      <section id="users" class="section d-none">
        <h3>User Management</h3>
        <input type="text" class="form-control my-3" id="userSearch" placeholder="Search user...">
        <table class="table table-hover">
          <thead><tr><th>#</th><th>Name</th><th>Role</th><th>Status</th><th>Action</th></tr></thead>
          <tbody id="userTable">
            <tr><td>1</td><td>Ali Khan</td><td>Student</td><td>Active</td><td><button class="btn btn-sm btn-warning">Block</button></td></tr>
            <tr><td>2</td><td>Fatima</td><td>Mentor</td><td>Pending</td><td><button class="btn btn-sm btn-success">Approve</button></td></tr>
            <tr><td>3</td><td>UET Lahore</td><td>University</td><td>Active</td><td><button class="btn btn-sm btn-danger">Delete</button></td></tr>
          </tbody>
        </table>
      </section>

      <!-- PROJECTS -->
      <section id="projects" class="section d-none">
        <h3>Project Management</h3>
        <div class="mb-3">
          <select class="form-select w-auto d-inline">
            <option>All Universities</option><option>GCUF</option><option>UAF</option><option>UET</option>
          </select>
          <select class="form-select w-auto d-inline">
            <option>All Status</option><option>Approved</option><option>Pending</option><option>Rejected</option>
          </select>
        </div>
        <table class="table table-striped">
          <thead><tr><th>#</th><th>Project Title</th><th>University</th><th>Status</th><th>Action</th></tr></thead>
          <tbody>
            <tr><td>1</td><td>Smart Campus Portal</td><td>GCUF</td><td>Approved</td><td><button class="btn btn-sm btn-warning">Edit</button></td></tr>
            <tr><td>2</td><td>AI Chatbot</td><td>UET</td><td>Pending</td><td><button class="btn btn-sm btn-success">Approve</button></td></tr>
          </tbody>
        </table>
      </section>

      <!-- UNIVERSITIES -->
      <section id="universities" class="section d-none">
        <h3>University Management</h3>
        <button class="btn btn-primary mb-3">Add New University</button>
        <table class="table table-bordered">
          <thead><tr><th>#</th><th>University</th><th>Projects</th><th>Ranking</th><th>Action</th></tr></thead>
          <tbody>
            <tr><td>1</td><td>GCUF</td><td>80</td><td>1st</td><td><button class="btn btn-sm btn-danger">Delete</button></td></tr>
            <tr><td>2</td><td>UAF</td><td>60</td><td>2nd</td><td><button class="btn btn-sm btn-danger">Delete</button></td></tr>
          </tbody>
        </table>
      </section>

      <!-- FEEDBACK -->
      <section id="feedback" class="section d-none">
        <h3>Feedback & Ratings</h3>
        <table class="table table-hover">
          <thead><tr><th>#</th><th>User</th><th>Project</th><th>Rating</th><th>Comment</th><th>Action</th></tr></thead>
          <tbody>
            <tr><td>1</td><td>Fatima</td><td>Smart Portal</td><td>5⭐</td><td>Excellent work!</td><td><button class="btn btn-sm btn-danger">Remove</button></td></tr>
            <tr><td>2</td><td>Ahmed</td><td>AI Chatbot</td><td>4⭐</td><td>Good improvement needed.</td><td><button class="btn btn-sm btn-danger">Remove</button></td></tr>
          </tbody>
        </table>
      </section>

      <!-- REPORTS -->
      <section id="reports" class="section d-none">
        <h3>Reports / Analytics</h3>
        <div class="card p-3">
          <h5>Project Upload Trends</h5>
          <canvas id="chart2" height="100"></canvas>
        </div>
      </section>

      <!-- MESSAGES -->
      <section id="messages" class="section d-none">
        <h3>Messages / Queries</h3>
        <table class="table table-striped">
          <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Message</th><th>Action</th></tr></thead>
          <tbody>
            <tr><td>1</td><td>Hina</td><td>hina@gmail.com</td><td>Need help with login.</td><td><button class="btn btn-sm btn-success">Reply</button></td></tr>
          </tbody>
        </table>
      </section>

      <!-- PROFILE -->
      <section id="profile" class="section d-none">
        <h3>Admin Profile Settings</h3>
        <form class="w-50 mt-3">
          <div class="mb-3"><label>Name</label><input type="text" class="form-control" value="Admin User"></div>
          <div class="mb-3"><label>Email</label><input type="email" class="form-control" value="admin@eduspark.com"></div>
          <div class="mb-3"><label>Password</label><input type="password" class="form-control" value="********"></div>
          <button class="btn btn-success">Update</button>
        </form>
      </section>

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Sidebar toggle
    document.getElementById("menuToggle").onclick = () => {
      document.getElementById("sidebar").classList.toggle("active");
    };

    // Dark mode toggle
    const darkBtn = document.getElementById("darkMode");
    darkBtn.onclick = () => {
      document.body.classList.toggle("dark");
      darkBtn.textContent = document.body.classList.contains("dark") ? "☀️" : "🌙";
    };

    // Navigation switching
    const links = document.querySelectorAll("#sidebar a");
    const sections = document.querySelectorAll(".section");
    links.forEach(link => {
      link.addEventListener("click", e => {
        e.preventDefault();
        links.forEach(l => l.classList.remove("active"));
        link.classList.add("active");
        sections.forEach(s => s.classList.add("d-none"));
        document.getElementById(link.dataset.section).classList.remove("d-none");
      });
    });

    // Chart 1 (User/Project Activity)
    new Chart(document.getElementById("chart1"), {
      type: "line",
      data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
        datasets: [
          { label: "Users", data: [30, 45, 60, 50, 80, 90], borderColor: "#0d6efd", fill: false },
          { label: "Projects", data: [10, 25, 40, 35, 50, 70], borderColor: "#198754", fill: false }
        ]
      },
      options: { responsive: true }
    });

    // Chart 2 (Project Trends)
    new Chart(document.getElementById("chart2"), {
      type: "bar",
      data: {
        labels: ["AI", "Web", "IoT", "Mobile", "Data Science"],
        datasets: [{
          label: "Projects per Category",
          data: [25, 40, 15, 30, 20],
          backgroundColor: "#0d6efd"
        }]
      },
      options: { responsive: true }
    });

    // User Search Filter
    document.getElementById("userSearch").addEventListener("keyup", function() {
      const val = this.value.toLowerCase();
      document.querySelectorAll("#userTable tr").forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(val) ? "" : "none";
      });
    });
  </script>
</body>
</html>

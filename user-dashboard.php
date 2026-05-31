<?php
session_start();
include __DIR__ . '/db.php';

// --- ROLE CHECK ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- ADD PROJECT ---
if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $desc  = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO projects (user_id, title, description) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $title, $desc);
    $stmt->execute();

    echo "Project Added!";
}

// --- GET USER DATA ---
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// --- UPDATE PROFILE ---
if (isset($_POST['update'])) {

    $name = $_POST['full_name'];

    $stmt = $conn->prepare("UPDATE users SET full_name=? WHERE id=?");
    $stmt->bind_param("si", $name, $user_id);
    $stmt->execute();

    echo "Profile Updated!";
}

// --- CHANGE PASSWORD ---
if (isset($_POST['change'])) {

    $new_pass = $_POST['password'];  // plain text (same as login)
    
    $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param("si", $new_pass, $user_id);
    $stmt->execute();

    echo "Password Updated!";
}

?>











<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | EDUSPARK</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #ec4899;
            --dark: #0f172a;
            --light: #f8fafc;
            --white: #ffffff;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --gray: #64748b;
        }
        * {margin:0; padding:0; box-sizing:border-box; font-family: 'Poppins', sans-serif;}
        body {background-color: #f1f5f9; color: var(--dark); line-height: 1.6;}
        
        /* Navbar - Fixed to White */
        nav {width:100%; position:fixed; top:0; left:0; background: var(--white); display:flex; justify-content:space-between; align-items:center; padding:15px 60px; z-index:100; box-shadow:0 2px 10px rgba(0,0,0,0.1);}
        .logo {font-size:26px; font-weight:700; display:flex; align-items:center; gap:6px; color: var(--primary);}
        .logo span {color: var(--secondary);}
        .nav-right {display:flex; align-items:center; gap:20px;}
        .user-profile {display:flex; align-items:center; gap:10px; color: var(--dark); cursor:pointer;}
        .user-avatar {width:40px; height:40px; border-radius:50%; background: linear-gradient(135deg,var(--primary),var(--secondary)); display:flex; align-items:center; justify-content:center; color:white; font-weight:600;}
        .notification-icon {position:relative; font-size:20px; cursor:pointer; color:var(--dark);}
        .notification-badge {position:absolute; top:-5px; right:-5px; background:var(--secondary); color:white; width:18px; height:18px; border-radius:50%; font-size:12px; display:flex; align-items:center; justify-content:center;}

        /* Notification Dropdown */
        .notification-dropdown {
            position: absolute;
            top: 50px;
            right: 20px;
            width: 350px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            z-index: 1000;
            display: none;
        }
        .notification-dropdown.active {
            display: block;
        }
        .notification-header {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .notification-list {
            max-height: 300px;
            overflow-y: auto;
        }
        .notification-item {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f5f9;
            cursor: pointer;
            transition: background 0.3s;
        }
        .notification-item:hover {
            background: #f8fafc;
        }
        .notification-item.unread {
            background: rgba(37, 99, 235, 0.05);
        }
        .notification-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--dark);
        }
        .notification-message {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 5px;
        }
        .notification-time {
            font-size: 12px;
            color: #94a3b8;
        }
        .mark-all-read {
            color: var(--primary);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .dashboard-container {display:flex; margin-top:70px; min-height:calc(100vh - 70px);}
        .sidebar {width:250px; background: var(--white); box-shadow:0 0 20px rgba(0,0,0,0.1); padding:30px 0; position:fixed; height:calc(100vh - 70px); overflow-y:auto; transition: transform 0.3s ease;}
        .sidebar-menu {list-style:none;}
        .sidebar-menu li {margin-bottom:5px;}
        .sidebar-menu a {display:flex; align-items:center; gap:12px; padding:15px 25px; text-decoration:none; color:var(--dark); transition:all 0.3s; border-left:4px solid transparent;}
        .sidebar-menu a:hover, .sidebar-menu a.active {background: rgba(37,99,235,0.1); color: var(--primary); border-left-color: var(--primary);}
        .sidebar-menu i {width:20px; text-align:center;}

        .main-content {flex:1; margin-left:250px; padding:30px; transition: margin-left 0.3s ease; min-height: calc(100vh - 140px);}
        .page-section {display:none;}
        .page-section.active {display:block;}

        /* Common Styles */
        .card {background: var(--white); border-radius:15px; box-shadow:0 5px 15px rgba(0,0,0,0.08); padding:25px; margin-bottom:25px; transition: transform 0.3s;}
        .card:hover {transform: translateY(-5px);}
        .card-header {display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;}
        .card-title {font-size:20px; font-weight:600; color:var(--dark);}
        .btn {padding:10px 20px; border-radius:8px; border:none; font-weight:500; cursor:pointer; transition:all 0.3s; display:inline-flex; align-items:center; gap:8px;}
        .btn-primary {background: var(--primary); color:white;}
        .btn-primary:hover {background: #1d4ed8;}
        .btn-secondary {background: var(--secondary); color:white;}
        .btn-secondary:hover {background: #db2777;}
        .btn-outline {background: transparent; border:1px solid var(--primary); color:var(--primary);}
        
        /* Dashboard Styles */
        .welcome-section {background: linear-gradient(135deg, var(--primary), var(--secondary)); color:white; padding:30px; border-radius:15px; margin-bottom:30px;}
        .welcome-text h1 {font-size:28px; margin-bottom:10px;}
        .welcome-stats {display:flex; gap:30px; margin-top:20px;}
        .stat-box {text-align:center;}
        .stat-number {font-size:32px; font-weight:700; margin-bottom:5px;}
        .stat-label {font-size:14px; opacity:0.9;}
        
        .dashboard-grid {display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:25px; margin-bottom:30px;}
        
        .progress-item {margin-bottom:20px;}
        .progress-header {display:flex; justify-content:space-between; margin-bottom:8px;}
        .progress-bar {height:8px; background:#e2e8f0; border-radius:10px; overflow:hidden;}
        .progress-fill {height:100%; border-radius:10px;}
        .progress-70 {width:70%; background:var(--primary);}
        .progress-85 {width:85%; background:var(--success);}
        .progress-60 {width:60%; background:var(--warning);}
        
        .activity-list {list-style:none;}
        .activity-item {display:flex; align-items:center; gap:15px; padding:15px 0; border-bottom:1px solid #f1f5f9;}
        .activity-item:last-child {border-bottom:none;}
        .activity-icon {width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; color:white;}
        .activity-content {flex:1;}
        .activity-title {font-weight:500; margin-bottom:5px;}
        .activity-time {font-size:12px; color:#64748b;}
        
        .projects-grid {display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:20px;}
        .project-card {background:var(--white); border-radius:12px; overflow:hidden; box-shadow:0 3px 10px rgba(0,0,0,0.1); transition:transform 0.3s;}
        .project-card:hover {transform:translateY(-5px);}
        .project-image {width:100%; height:150px; object-fit:cover;}
        .project-content {padding:20px;}
        .project-title {font-weight:600; margin-bottom:10px; color:var(--dark);}
        .project-description {font-size:14px; color:#64748b; margin-bottom:15px;}
        .project-status {display:inline-block; padding:5px 12px; border-radius:20px; font-size:12px; font-weight:500;}
        .status-completed {background:rgba(16,185,129,0.1); color:var(--success);}
        .status-in-progress {background:rgba(245,158,11,0.1); color:var(--warning);}
        .status-pending {background:rgba(100,116,139,0.1); color:#64748b;}
        
        /* Profile Styles */
        .profile-header {background:linear-gradient(135deg, var(--primary), var(--secondary)); color:white; padding:40px; border-radius:15px; text-align:center; margin-bottom:30px;}
        .profile-avatar {width:100px; height:100px; border-radius:50%; background:rgba(255,255,255,0.2); display:flex; align-items:center; justify-content:center; font-size:40px; margin:0 auto 20px; border:4px solid white;}
        .profile-info-grid {display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:25px;}
        
        .form-group {margin-bottom:20px;}
        .form-label {display:block; margin-bottom:8px; font-weight:500; color:var(--dark);}
        .form-control {width:100%; padding:12px 15px; border:1px solid #e2e8f0; border-radius:8px; font-size:14px; transition:border-color 0.3s;}
        .form-control:focus {outline:none; border-color:var(--primary); box-shadow:0 0 0 3px rgba(37,99,235,0.1);}
        
        /* Table Styles */
        .table {width:100%; background:var(--white); border-radius:15px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.08);}
        .table-header {background:#f8fafc; padding:20px; border-bottom:1px solid #e2e8f0;}
        .table-body {padding:0;}
        .table-row {display:grid; grid-template-columns:2fr 1fr 1fr 1fr; padding:15px 20px; border-bottom:1px solid #f1f5f9; align-items:center;}
        .table-row:last-child {border-bottom:none;}
        .table-row.header {font-weight:600; background:#f8fafc;}
        
        /* Footer - Fixed at bottom */
        footer {background: var(--dark); color: var(--white); padding: 25px 30px; text-align: center; margin-top: 50px;}
        .footer-content {max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;}
        .footer-links {display: flex; gap: 25px;}
        .footer-links a {color: var(--white); text-decoration: none; transition: color 0.3s;}
        .footer-links a:hover {color: var(--secondary);}
        .footer-bottom {margin-top: 20px; padding-top: 20px; border-top: 1px solid #374151; width: 100%;}
        .social-links {display: flex; gap: 15px;}
        .social-links a {color: var(--white); font-size: 18px; transition: color 0.3s;}
        .social-links a:hover {color: var(--secondary);}

        .mobile-menu-btn {display:none; background:none; border:none; color:var(--dark); font-size:24px; cursor:pointer;}
        @media (max-width:1024px) {.sidebar{width:200px;} .main-content{margin-left:200px;}}
        @media (max-width:768px){
            .mobile-menu-btn{display:block;}
            .sidebar{transform:translateX(-100%);}
            .sidebar.active{transform:translateX(0);}
            .main-content{margin-left:0;}
            .notification-dropdown{width:300px; right:10px;}
            .footer-content{flex-direction:column; text-align:center;}
            .footer-links{justify-content:center;}
        }
    </style>
</head>
<body>

<nav>
    <div style="display:flex; align-items:center; gap:15px;">
        <button class="mobile-menu-btn"><i class="fas fa-bars"></i></button>
        <div class="logo"><i class="fa-solid fa-graduation-cap"></i> EDU<span>SPARK</span></div>
    </div>
    <div class="nav-right">
        <div class="notification-icon" id="notificationIcon">
            <i class="fas fa-bell"></i>
            <span class="notification-badge">3</span>
            
            <!-- Notification Dropdown -->
            <div class="notification-dropdown" id="notificationDropdown">
                <div class="notification-header">
                    <h4>Notifications</h4>
                    <button class="mark-all-read" id="markAllRead">Mark all as read</button>
                </div>
                <div class="notification-list">
                    <div class="notification-item unread">
                        <div class="notification-title">Project Approved</div>
                        <div class="notification-message">Your project "AI Chatbot" has been approved by the review committee.</div>
                        <div class="notification-time">2 hours ago</div>
                    </div>
                    <div class="notification-item unread">
                        <div class="notification-title">New Message</div>
                        <div class="notification-message">You have a new message from Dr. Ahmed regarding your application.</div>
                        <div class="notification-time">5 hours ago</div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-title">Event Reminder</div>
                        <div class="notification-message">EDUSPARK Hackathon 2024 is starting in 3 days.</div>
                        <div class="notification-time">1 day ago</div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-title">Course Update</div>
                        <div class="notification-message">New content added to your Web Development course.</div>
                        <div class="notification-time">2 days ago</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="user-profile" id="userProfile">
            <div class="user-avatar">AS</div>
            <div><div class="user-name">Ayesha Siddiqa</div><div class="user-role">Student</div></div>
        </div>
    </div>
</nav>

<div class="dashboard-container">
    <div class="sidebar" id="sidebar">
        <ul class="sidebar-menu">
            <li><a href="#" class="nav-link active" data-page="dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="#" class="nav-link" data-page="profile"><i class="fas fa-user-graduate"></i> My Profile</a></li>
            <li><a href="#" class="nav-link" data-page="projects"><i class="fas fa-project-diagram"></i> My Projects</a></li>
            <li><a href="#" class="nav-link" data-page="applications"><i class="fas fa-tasks"></i> Applications</a></li>
            <li><a href="#" class="nav-link" data-page="universities"><i class="fas fa-university"></i> Universities</a></li>
            <li><a href="#" class="nav-link" data-page="events"><i class="fas fa-calendar"></i> Events</a></li>
            <li><a href="#" class="nav-link" data-page="settings"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="#" class="nav-link" data-page="logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <!-- Dashboard Page -->
        <div class="page-section active" id="dashboard">
            <div class="welcome-section">
                <div class="welcome-text">
                    <h1>Welcome back, Ayesha!</h1>
                    <p>Here's what's happening with your EDUSPARK account today.</p>
                </div>
                <div class="welcome-stats">
                    <div class="stat-box">
                        <div class="stat-number">5</div>
                        <div class="stat-label">Active Projects</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">12</div>
                        <div class="stat-label">Completed</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">3</div>
                        <div class="stat-label">Applications</div>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Learning Progress</h3>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span>Web Development</span>
                            <span>70%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill progress-70"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span>Data Science</span>
                            <span>85%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill progress-85"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span>AI & Machine Learning</span>
                            <span>60%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill progress-60"></div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Activity</h3>
                    </div>
                    <ul class="activity-list">
                        <li class="activity-item">
                            <div class="activity-icon" style="background:var(--primary);">
                                <i class="fas fa-project-diagram"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">Project "AI Chatbot" submitted</div>
                                <div class="activity-time">2 hours ago</div>
                            </div>
                        </li>
                        <li class="activity-item">
                            <div class="activity-icon" style="background:var(--success);">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">Application to NUST approved</div>
                                <div class="activity-time">1 day ago</div>
                            </div>
                        </li>
                        <li class="activity-item">
                            <div class="activity-icon" style="background:var(--warning);">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">Deadline approaching: Web App Project</div>
                                <div class="activity-time">2 days ago</div>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Quick Stats</h3>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:15px; padding-bottom:15px; border-bottom:1px solid #f1f5f9;">
                        <span>Profile Completion</span>
                        <span style="font-weight:600; color:var(--primary);">85%</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:15px; padding-bottom:15px; border-bottom:1px solid #f1f5f9;">
                        <span>Projects Submitted</span>
                        <span style="font-weight:600; color:var(--success);">12</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:15px;">
                        <span>Connections</span>
                        <span style="font-weight:600; color:var(--secondary);">24</span>
                    </div>
                    <button class="btn btn-primary" style="width:100%; margin-top:15px;">
                        <i class="fas fa-plus"></i> Create New Project
                    </button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">My Projects</h3>
                    <button class="btn btn-secondary">
                        <i class="fas fa-plus"></i> Add Project
                    </button>
                </div>
                <div class="projects-grid">
                    <div class="project-card">
                        <img src="https://images.unsplash.com/photo-1581091012184-5c8d7b0b7d5c?auto=format&fit=crop&w=400&q=80" alt="AI Chatbot" class="project-image">
                        <div class="project-content">
                            <h4 class="project-title">AI Education Chatbot</h4>
                            <p class="project-description">An interactive chatbot for student queries using NLP</p>
                            <span class="project-status status-completed">Completed</span>
                        </div>
                    </div>
                    <div class="project-card">
                        <img src="https://images.unsplash.com/photo-1603791452906-bb9ba3c0f7a2?auto=format&fit=crop&w=400&q=80" alt="Real Estate App" class="project-image">
                        <div class="project-content">
                            <h4 class="project-title">Real Estate Finder</h4>
                            <p class="project-description">Property listing platform with advanced filtering</p>
                            <span class="project-status status-in-progress">In Progress</span>
                        </div>
                    </div>
                    <div class="project-card">
                        <img src="https://images.unsplash.com/photo-1556761175-129418cb2dfe?auto=format&fit=crop&w=400&q=80" alt="Attendance System" class="project-image">
                        <div class="project-content">
                            <h4 class="project-title">Smart Attendance System</h4>
                            <p class="project-description">Face recognition-based attendance tracking</p>
                            <span class="project-status status-in-progress">In Progress</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Page -->
        <div class="page-section" id="profile">
            <div class="profile-header">
                <div class="profile-avatar">AS</div>
                <h1>Ayesha Siddiqa</h1>
                <p>Computer Science Student | EDUSPARK Member</p>
            </div>

            <div class="profile-info-grid">
                <div class="card">
                    <h3 style="margin-bottom:20px;">Personal Information</h3>
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" value="Ayesha Siddiqa">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="ayesha.siddiqa@eduspark.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="tel" class="form-control" value="+92 300 1234567">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Location</label>
                        <input type="text" class="form-control" value="Lahore, Pakistan">
                    </div>
                    <button class="btn btn-primary">Update Profile</button>
                </div>

                <div class="card">
                    <h3 style="margin-bottom:20px;">Academic Information</h3>
                    <div class="form-group">
                        <label class="form-label">Current University</label>
                        <input type="text" class="form-control" value="FAST National University">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Degree Program</label>
                        <input type="text" class="form-control" value="BS Computer Science">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Expected Graduation</label>
                        <input type="text" class="form-control" value="June 2025">
                    </div>
                    <div class="form-group">
                        <label class="form-label">CGPA</label>
                        <input type="text" class="form-control" value="3.8/4.0">
                    </div>
                </div>

                <div class="card">
                    <h3 style="margin-bottom:20px;">Skills & Interests</h3>
                    <div class="form-group">
                        <label class="form-label">Technical Skills</label>
                        <input type="text" class="form-control" value="Python, JavaScript, React, Node.js, Machine Learning">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Research Interests</label>
                        <input type="text" class="form-control" value="AI in Education, Natural Language Processing, EdTech">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Achievements</label>
                        <textarea class="form-control" rows="3">Winner of National Hackathon 2023, Published research paper on AI in education</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Projects Page -->
        <div class="page-section" id="projects">
            <div class="card-header" style="margin-bottom:30px;">
                <h2 style="color:var(--primary);">My Projects</h2>
                <button class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Project
                </button>
            </div>

            <div class="projects-grid">
                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1581091012184-5c8d7b0b7d5c?auto=format&fit=crop&w=400&q=80" alt="AI Chatbot" class="project-image">
                    <div class="project-content">
                        <h4 class="project-title">AI Education Chatbot</h4>
                        <p class="project-description">An interactive chatbot for student queries using NLP and machine learning algorithms.</p>
                        <div style="display:flex; gap:10px; margin-top:15px;">
                            <span class="project-status status-completed">Completed</span>
                            <span style="font-size:12px; color:var(--gray);"><i class="fas fa-calendar"></i> Jan 2024</span>
                        </div>
                        <div style="margin-top:15px; display:flex; gap:10px;">
                            <button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">View Details</button>
                            <button class="btn btn-primary" style="padding:5px 10px; font-size:12px;">Edit</button>
                        </div>
                    </div>
                </div>

                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1603791452906-bb9ba3c0f7a2?auto=format&fit=crop&w=400&q=80" alt="Real Estate App" class="project-image">
                    <div class="project-content">
                        <h4 class="project-title">Real Estate Finder</h4>
                        <p class="project-description">A comprehensive property listing platform with advanced search and virtual tours.</p>
                        <div style="display:flex; gap:10px; margin-top:15px;">
                            <span class="project-status status-in-progress">In Progress</span>
                            <span style="font-size:12px; color:var(--gray);"><i class="fas fa-calendar"></i> Due Mar 2024</span>
                        </div>
                        <div style="margin-top:15px; display:flex; gap:10px;">
                            <button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">View Details</button>
                            <button class="btn btn-primary" style="padding:5px 10px; font-size:12px;">Edit</button>
                        </div>
                    </div>
                </div>

                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1556761175-129418cb2dfe?auto=format&fit=crop&w=400&q=80" alt="Attendance System" class="project-image">
                    <div class="project-content">
                        <h4 class="project-title">Smart Attendance System</h4>
                        <p class="project-description">Face recognition-based attendance system with real-time reporting and analytics.</p>
                        <div style="display:flex; gap:10px; margin-top:15px;">
                            <span class="project-status status-in-progress">In Progress</span>
                            <span style="font-size:12px; color:var(--gray);"><i class="fas fa-calendar"></i> Due Apr 2024</span>
                        </div>
                        <div style="margin-top:15px; display:flex; gap:10px;">
                            <button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">View Details</button>
                            <button class="btn btn-primary" style="padding:5px 10px; font-size:12px;">Edit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Applications Page -->
        <div class="page-section" id="applications">
            <div class="card-header" style="margin-bottom:30px;">
                <h2 style="color:var(--primary);">My Applications</h2>
                <button class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Application
                </button>
            </div>

            <div class="table">
                <div class="table-header">
                    <h3>University Applications</h3>
                </div>
                <div class="table-body">
                    <div class="table-row header">
                        <div>University</div>
                        <div>Program</div>
                        <div>Status</div>
                        <div>Action</div>
                    </div>
                    <div class="table-row">
                        <div>NUST</div>
                        <div>MS Computer Science</div>
                        <div><span class="project-status status-completed">Approved</span></div>
                        <div><button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">View</button></div>
                    </div>
                    <div class="table-row">
                        <div>LUMS</div>
                        <div>MS Data Science</div>
                        <div><span class="project-status status-in-progress">Under Review</span></div>
                        <div><button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">View</button></div>
                    </div>
                    <div class="table-row">
                        <div>FAST University</div>
                        <div>PhD Artificial Intelligence</div>
                        <div><span class="project-status status-pending">Pending</span></div>
                        <div><button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">View</button></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Universities Page -->
        <div class="page-section" id="universities">
            <div class="card-header" style="margin-bottom:30px;">
                <h2 style="color:var(--primary);">Partner Universities</h2>
            </div>

            <div class="projects-grid">
                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=400&q=80" alt="NUST" class="project-image">
                    <div class="project-content">
                        <h4 class="project-title">NUST</h4>
                        <p class="project-description">National University of Sciences & Technology - Premier STEM institution.</p>
                        <div style="margin-top:15px; display:flex; gap:10px;">
                            <button class="btn btn-primary" style="padding:5px 10px; font-size:12px;">View Programs</button>
                            <button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">Apply Now</button>
                        </div>
                    </div>
                </div>

                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=400&q=80" alt="LUMS" class="project-image">
                    <div class="project-content">
                        <h4 class="project-title">LUMS</h4>
                        <p class="project-description">Lahore University of Management Sciences - Leading business and humanities institution.</p>
                        <div style="margin-top:15px; display:flex; gap:10px;">
                            <button class="btn btn-primary" style="padding:5px 10px; font-size:12px;">View Programs</button>
                            <button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">Apply Now</button>
                        </div>
                    </div>
                </div>

                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=400&q=80" alt="FAST" class="project-image">
                    <div class="project-content">
                        <h4 class="project-title">FAST University</h4>
                        <p class="project-description">Renowned for computer science and IT education with strong industry connections.</p>
                        <div style="margin-top:15px; display:flex; gap:10px;">
                            <button class="btn btn-primary" style="padding:5px 10px; font-size:12px;">View Programs</button>
                            <button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">Apply Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Events Page -->
        <div class="page-section" id="events">
            <div class="card-header" style="margin-bottom:30px;">
                <h2 style="color:var(--primary);">Upcoming Events</h2>
                <button class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create Event
                </button>
            </div>

            <div class="projects-grid">
                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=400&q=80" alt="Hackathon" class="project-image">
                    <div class="project-content">
                        <h4 class="project-title">EDUSPARK Hackathon 2024</h4>
                        <p class="project-description">48-hour coding competition focusing on educational technology solutions.</p>
                        <div style="display:flex; gap:10px; margin-top:15px;">
                            <span style="font-size:12px; color:var(--gray);"><i class="fas fa-calendar"></i> March 15-16, 2024</span>
                        </div>
                        <div style="margin-top:15px; display:flex; gap:10px;">
                            <button class="btn btn-primary" style="padding:5px 10px; font-size:12px;">Register</button>
                            <button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">Details</button>
                        </div>
                    </div>
                </div>

                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=400&q=80" alt="Workshop" class="project-image">
                    <div class="project-content">
                        <h4 class="project-title">AI in Education Workshop</h4>
                        <p class="project-description">Hands-on workshop on implementing AI solutions in educational settings.</p>
                        <div style="display:flex; gap:10px; margin-top:15px;">
                            <span style="font-size:12px; color:var(--gray);"><i class="fas fa-calendar"></i> March 22, 2024</span>
                        </div>
                        <div style="margin-top:15px; display:flex; gap:10px;">
                            <button class="btn btn-primary" style="padding:5px 10px; font-size:12px;">Register</button>
                            <button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">Details</button>
                        </div>
                    </div>
                </div>

                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=400&q=80" alt="Seminar" class="project-image">
                    <div class="project-content">
                        <h4 class="project-title">Career Guidance Seminar</h4>
                        <p class="project-description">Expert advice on career paths in technology and research fields.</p>
                        <div style="display:flex; gap:10px; margin-top:15px;">
                            <span style="font-size:12px; color:var(--gray);"><i class="fas fa-calendar"></i> April 5, 2024</span>
                        </div>
                        <div style="margin-top:15px; display:flex; gap:10px;">
                            <button class="btn btn-primary" style="padding:5px 10px; font-size:12px;">Register</button>
                            <button class="btn btn-outline" style="padding:5px 10px; font-size:12px;">Details</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings Page -->
        <div class="page-section" id="settings">
            <div class="card-header" style="margin-bottom:30px;">
                <h2 style="color:var(--primary);">Account Settings</h2>
            </div>

            <div class="profile-info-grid">
                <div class="card">
                    <h3 style="margin-bottom:20px;">Notification Settings</h3>
                    <div style="display:flex; justify-content:space-between; margin-bottom:15px; padding-bottom:15px; border-bottom:1px solid #f1f5f9;">
                        <span>Email Notifications</span>
                        <input type="checkbox" checked>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:15px; padding-bottom:15px; border-bottom:1px solid #f1f5f9;">
                        <span>Project Updates</span>
                        <input type="checkbox" checked>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:15px;">
                        <span>Application Alerts</span>
                        <input type="checkbox" checked>
                    </div>
                    <button class="btn btn-primary" style="margin-top:15px;">Save Changes</button>
                </div>

                <div class="card">
                    <h3 style="margin-bottom:20px;">Privacy Settings</h3>
                    <div style="display:flex; justify-content:space-between; margin-bottom:15px; padding-bottom:15px; border-bottom:1px solid #f1f5f9;">
                        <span>Profile Visibility</span>
                        <select class="form-control" style="width:auto;">
                            <option>Public</option>
                            <option>Private</option>
                            <option>Connections Only</option>
                        </select>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:15px; padding-bottom:15px; border-bottom:1px solid #f1f5f9;">
                        <span>Project Visibility</span>
                        <select class="form-control" style="width:auto;">
                            <option>Public</option>
                            <option>Private</option>
                            <option>Connections Only</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" style="margin-top:15px;">Save Changes</button>
                </div>

                <div class="card">
                    <h3 style="margin-bottom:20px;">Account Management</h3>
                    <button class="btn btn-outline" style="width:100%; margin-bottom:10px;">Change Password</button>
                    <button class="btn btn-outline" style="width:100%; margin-bottom:10px;">Download My Data</button>
                    <button class="btn btn-outline" style="width:100%; margin-bottom:10px; color:var(--danger);">Deactivate Account</button>
                </div>
            </div>
        </div>

        <!-- Logout Page -->
        <div class="page-section" id="logout">
            <div class="card" style="text-align:center; padding:50px;">
                <h2 style="color:var(--primary); margin-bottom:20px;">You have been logged out</h2>
                <p style="margin-bottom:30px;">Thank you for using EDUSPARK. We hope to see you again soon!</p>
                <button class="btn btn-primary" onclick="location.reload()">
                    <i class="fas fa-sign-in-alt"></i> Login Again
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Fixed Footer -->
<footer>
    <div class="footer-content">
        <div class="logo" style="color: white;">
            <i class="fa-solid fa-graduation-cap"></i> EDU<span style="color: var(--secondary);">SPARK</span>
        </div>
        
        <div class="footer-links">
            <a href="#">Home</a>
            <a href="#">About</a>
            <a href="#">Universities</a>
            <a href="#">Projects</a>
            <a href="#">Contact</a>
        </div>
        
        <div class="social-links">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2025 <strong>EDUSPARK</strong>. All Rights Reserved. | <a href="#" style="color: var(--secondary);">Privacy Policy</a> | <a href="#" style="color: var(--secondary);">Terms of Service</a></p>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const navLinks = document.querySelectorAll('.nav-link');
    const pageSections = document.querySelectorAll('.page-section');
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const sidebar = document.getElementById('sidebar');
    const notificationIcon = document.getElementById('notificationIcon');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const markAllRead = document.getElementById('markAllRead');
    const notificationBadge = document.querySelector('.notification-badge');

    // Navigation functionality
    navLinks.forEach(link => {
        link.addEventListener('click', function(e){
            e.preventDefault();
            navLinks.forEach(l=>l.classList.remove('active'));
            this.classList.add('active');

            const target = this.getAttribute('data-page');
            pageSections.forEach(section=>section.classList.remove('active'));
            const targetSection = document.getElementById(target);
            if(targetSection) targetSection.classList.add('active');

            if(window.innerWidth <= 768) sidebar.classList.remove('active');
        });
    });

    // Mobile menu toggle
    mobileMenuBtn.addEventListener('click',()=> sidebar.classList.toggle('active'));

    // Notification functionality
    notificationIcon.addEventListener('click', function(e) {
        e.stopPropagation();
        notificationDropdown.classList.toggle('active');
    });

    // Mark all as read
    markAllRead.addEventListener('click', function() {
        const unreadItems = document.querySelectorAll('.notification-item.unread');
        unreadItems.forEach(item => {
            item.classList.remove('unread');
        });
        notificationBadge.textContent = '0';
        notificationBadge.style.display = 'none';
    });

    // Close notification dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!notificationIcon.contains(e.target) && !notificationDropdown.contains(e.target)) {
            notificationDropdown.classList.remove('active');
        }
    });

    // Add hover effects to cards
    const cards = document.querySelectorAll('.card, .project-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>

</body>
</html>
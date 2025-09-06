<?php
session_start();

// Check if user is already logged in
if(isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if($_SESSION['role'] === 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: student/dashboard.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System - Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1>Attendance System</h1>
                <p>PHP OOP-based Student Attendance Management</p>
            </div>
            
            <div class="card-body">
                <h3>Welcome to the Attendance System</h3>
                <p>This system provides:</p>
                <ul style="text-align: left; margin: 20px 0;">
                    <li>Student and Admin user roles</li>
                    <li>Attendance tracking and management</li>
                    <li>Real-time dashboard with statistics</li>
                    <li>Modern, responsive UI design</li>
                    <li>Secure authentication system</li>
                </ul>
                
                <div class="form-actions">
                    <a href="auth/login.php" class="btn btn-primary">Login</a>
                    <a href="auth/register.php" class="btn btn-secondary">Register</a>
                </div>
                
                <div class="login-footer">
                    <h4>Getting Started:</h4>
                    <p>1. Create database 'attendance_system' in phpMyAdmin</p>
                    <p>2. Import the database/schema.sql file</p>
                    <p>3. Register your first admin account</p>
                    <p>4. Start managing students and attendance</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

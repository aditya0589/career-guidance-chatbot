<?php
require_once 'auth_check.php';
requireAdmin();
include '../config.php';

// Fetch stats
$user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
$alumni_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM alumni"))['count'];
$update_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM updates"))['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .sidebar { height: 100vh; background: #212529; color: white; padding-top: 20px; position: fixed; width: 250px; }
        .sidebar a { color: white; text-decoration: none; padding: 15px; display: block; transition: 0.3s; }
        .sidebar a:hover { background: #343a40; }
        .content { margin-left: 250px; padding: 40px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .stat-card { text-align: center; padding: 20px; }
        .stat-card h2 { font-weight: 700; color: #28a745; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center">CMS Admin</h4>
    <hr>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="manage_alumni.php">Manage Alumni</a>
    <a href="manage_updates.php">Manage Updates</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="content">
    <h2>Welcome to the Admin Dashboard</h2>
    <p class="text-muted">Manage your website content efficiently.</p>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card stat-card">
                <h3>Users</h3>
                <h2><?= $user_count ?></h2>
                <a href="manage_users.php" class="btn btn-sm btn-outline-success">View Details</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <h3>Alumni</h3>
                <h2><?= $alumni_count ?></h2>
                <a href="manage_alumni.php" class="btn btn-sm btn-outline-success">View Details</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <h3>Updates</h3>
                <h2><?= $update_count ?></h2>
                <a href="manage_updates.php" class="btn btn-sm btn-outline-success">View Details</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<?php
include "../includes/db.php";
include "../includes/auth.php";

requireAdmin();

$total_users = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='student'")
)['total'];

$total_services = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM services")
)['total'];

$total_requests = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests")
)['total'];

$total_skills = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM skills")
)['total'];
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h1>Admin Dashboard</h1>
    <p>CampusConnect Administration Panel</p>
</div>

<div class="grid">
    <div class="stat-card">
        <h3>Total Students</h3>
        <h1><?php echo $total_users; ?></h1>
    </div>

    <div class="stat-card">
        <h3>Total Skills</h3>
        <h1><?php echo $total_skills; ?></h1>
    </div>

    <div class="stat-card">
        <h3>Total Services</h3>
        <h1><?php echo $total_services; ?></h1>
    </div>

    <div class="stat-card">
        <h3>Total Requests</h3>
        <h1><?php echo $total_requests; ?></h1>
    </div>
</div>

<div class="card">
    <h2>Admin Controls</h2>

    <a href="manage_users.php" class="btn">Manage Users</a>
    <a href="manage_services.php" class="btn">Manage Services</a>
    <a href="manage_requests.php" class="btn">Manage Requests</a>
    <a href="reports.php" class="btn">Reports</a>
</div>

<?php include "../includes/footer.php"; ?>
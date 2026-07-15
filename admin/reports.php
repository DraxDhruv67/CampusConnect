<?php
include "../includes/db.php";
include "../includes/auth.php";

requireAdmin();

$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='student'"))['total'];
$total_admins = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='admin'"))['total'];
$total_skills = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM skills"))['total'];
$total_services = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM services"))['total'];
$active_services = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM services WHERE status='active'"))['total'];
$inactive_services = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM services WHERE status='inactive'"))['total'];
$pending_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests WHERE status='pending'"))['total'];
$accepted_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests WHERE status='accepted'"))['total'];
$rejected_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests WHERE status='rejected'"))['total'];
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h1>Reports Dashboard</h1>
    <p>Overall summary of CampusConnect platform activity.</p>
</div>

<div class="card">
    <h2>User Report</h2>
    <p><b>Total Students:</b> <?php echo $total_students; ?></p>
    <p><b>Total Admins:</b> <?php echo $total_admins; ?></p>
</div>

<div class="card">
    <h2>Skill & Service Report</h2>
    <p><b>Total Skills:</b> <?php echo $total_skills; ?></p>
    <p><b>Total Services:</b> <?php echo $total_services; ?></p>
    <p><b>Active Services:</b> <?php echo $active_services; ?></p>
    <p><b>Inactive Services:</b> <?php echo $inactive_services; ?></p>
</div>

<div class="card">
    <h2>Collaboration Request Report</h2>
    <p><b>Pending Requests:</b> <?php echo $pending_requests; ?></p>
    <p><b>Accepted Requests:</b> <?php echo $accepted_requests; ?></p>
    <p><b>Rejected Requests:</b> <?php echo $rejected_requests; ?></p>
</div>

<div class="card">
    <h2>Project Completion Status</h2>
    <p>Authentication Module: Completed</p>
    <p>Skill & Service Management Module: Completed</p>
    <p>Collaboration Request Module: Completed</p>
    <p>Admin & Reports Module: Completed</p>
</div>

<br>
<a href="dashboard.php" class="btn">Back to Admin Dashboard</a>

<?php include "../includes/footer.php"; ?>
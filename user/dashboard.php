<?php
include "../includes/db.php";
include "../includes/auth.php";

requireLogin();

$user_id = $_SESSION['user_id'];

$skills_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM skills WHERE user_id=$user_id"))['total'];
$services_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM services WHERE user_id=$user_id"))['total'];
$sent_requests_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests WHERE sender_id=$user_id"))['total'];
$received_requests_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM requests WHERE receiver_id=$user_id"))['total'];
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h1>Welcome, <?php echo $_SESSION['name']; ?></h1>
    <p>This is your CampusConnect student dashboard.</p>
</div>

<div class="grid">
    <div class="stat-card">
        <h3>Total Skills</h3>
        <h1><?php echo $skills_count; ?></h1>
    </div>

    <div class="stat-card">
        <h3>Total Services</h3>
        <h1><?php echo $services_count; ?></h1>
    </div>

    <div class="stat-card">
        <h3>Sent Requests</h3>
        <h1><?php echo $sent_requests_count; ?></h1>
    </div>

    <div class="stat-card">
        <h3>Received Requests</h3>
        <h1><?php echo $received_requests_count; ?></h1>
    </div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <a href="profile.php" class="btn">My Profile</a>
    <a href="add_skill.php" class="btn">Add Skill</a>
    <a href="manage_skills.php" class="btn">Manage Skills</a>
    <a href="add_service.php" class="btn">Add Service</a>
    <a href="manage_services.php" class="btn">Manage Services</a>
    <a href="my_requests.php" class="btn">My Requests</a>
    <a href="received_requests.php" class="btn">Received Requests</a>
</div>

<?php include "../includes/footer.php"; ?>
<?php
include "../includes/db.php";
include "../includes/auth.php";

requireLogin();

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM users WHERE user_id=$user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>My Profile</h2>

    <p><b>Name:</b> <?php echo $user['name']; ?></p>
    <p><b>Email:</b> <?php echo $user['email']; ?></p>
    <p><b>Department:</b> <?php echo $user['department']; ?></p>
    <p><b>Year:</b> <?php echo $user['year']; ?></p>
    <p><b>Role:</b> <?php echo ucfirst($user['role']); ?></p>
    <p><b>Joined On:</b> <?php echo $user['created_at']; ?></p>

    <br>
    <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>

<?php include "../includes/footer.php"; ?>
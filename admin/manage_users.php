<?php
include "../includes/db.php";
include "../includes/auth.php";

requireAdmin();

if (isset($_GET['delete'])) {
    $user_id = (int) $_GET['delete'];

    mysqli_query($conn, "DELETE FROM users WHERE user_id=$user_id AND role='student'");

    header("Location: manage_users.php");
    exit();
}

$sql = "SELECT * FROM users WHERE role='student' ORDER BY user_id DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>Manage Users</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Year</th>
            <th>Joined</th>
            <th>Action</th>
        </tr>

        <?php while ($user = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $user['user_id']; ?></td>
            <td><?php echo $user['name']; ?></td>
            <td><?php echo $user['email']; ?></td>
            <td><?php echo $user['department']; ?></td>
            <td><?php echo $user['year']; ?></td>
            <td><?php echo $user['created_at']; ?></td>
            <td>
                <a href="manage_users.php?delete=<?php echo $user['user_id']; ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Delete this user?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="dashboard.php" class="btn">Back</a>
</div>

<?php include "../includes/footer.php"; ?>
<?php
include "../includes/db.php";
include "../includes/auth.php";

requireLogin();

$user_id = $_SESSION['user_id'];

if (isset($_GET['delete'])) {
    $service_id = (int) $_GET['delete'];

    mysqli_query($conn, "DELETE FROM services WHERE service_id=$service_id AND user_id=$user_id");

    header("Location: manage_services.php");
    exit();
}

$sql = "SELECT * FROM services WHERE user_id=$user_id ORDER BY service_id DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>Manage Services</h2>

    <a href="add_service.php" class="btn">Add New Service</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while ($service = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $service['service_id']; ?></td>
            <td><?php echo $service['title']; ?></td>
            <td><?php echo $service['category']; ?></td>
            <td><?php echo $service['status']; ?></td>
            <td>
                <a href="edit_service.php?id=<?php echo $service['service_id']; ?>" class="btn">Edit</a>

                <a href="manage_services.php?delete=<?php echo $service['service_id']; ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Delete this service?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

    <br>
    <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>

<?php include "../includes/footer.php"; ?>
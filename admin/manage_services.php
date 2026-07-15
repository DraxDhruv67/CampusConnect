<?php
include "../includes/db.php";
include "../includes/auth.php";

requireAdmin();

if (isset($_GET['delete'])) {
    $service_id = (int) $_GET['delete'];

    mysqli_query($conn, "DELETE FROM services WHERE service_id=$service_id");

    header("Location: manage_services.php");
    exit();
}

$sql = "SELECT services.*, users.name, users.email
        FROM services
        JOIN users ON services.user_id = users.user_id
        ORDER BY services.service_id DESC";

$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>Manage Services</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Service</th>
            <th>Category</th>
            <th>Posted By</th>
            <th>Email</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while ($service = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $service['service_id']; ?></td>
            <td><?php echo $service['title']; ?></td>
            <td><?php echo $service['category']; ?></td>
            <td><?php echo $service['name']; ?></td>
            <td><?php echo $service['email']; ?></td>
            <td><?php echo ucfirst($service['status']); ?></td>
            <td>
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
    <a href="dashboard.php" class="btn">Back</a>
</div>

<?php include "../includes/footer.php"; ?>
<?php
include "../includes/db.php";
include "../includes/auth.php";

requireLogin();

$user_id = $_SESSION['user_id'];

$sql = "SELECT requests.*, services.title, users.name AS receiver_name
        FROM requests
        JOIN services ON requests.service_id = services.service_id
        JOIN users ON requests.receiver_id = users.user_id
        WHERE requests.sender_id=$user_id
        ORDER BY requests.request_id DESC";

$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>My Sent Requests</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Service</th>
            <th>Receiver</th>
            <th>Message</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['request_id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['receiver_name']; ?></td>
            <td><?php echo $row['message']; ?></td>
            <td><?php echo ucfirst($row['status']); ?></td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="dashboard.php" class="btn">Back</a>
</div>

<?php include "../includes/footer.php"; ?>
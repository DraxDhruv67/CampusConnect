<?php
include "../includes/db.php";
include "../includes/auth.php";

requireAdmin();

if (isset($_GET['delete'])) {
    $request_id = (int) $_GET['delete'];

    mysqli_query($conn, "DELETE FROM requests WHERE request_id=$request_id");

    header("Location: manage_requests.php");
    exit();
}

$sql = "SELECT requests.*, 
               services.title,
               sender.name AS sender_name,
               receiver.name AS receiver_name
        FROM requests
        JOIN services ON requests.service_id = services.service_id
        JOIN users sender ON requests.sender_id = sender.user_id
        JOIN users receiver ON requests.receiver_id = receiver.user_id
        ORDER BY requests.request_id DESC";

$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>Manage Collaboration Requests</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Service</th>
            <th>Sender</th>
            <th>Receiver</th>
            <th>Message</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while ($req = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $req['request_id']; ?></td>
            <td><?php echo $req['title']; ?></td>
            <td><?php echo $req['sender_name']; ?></td>
            <td><?php echo $req['receiver_name']; ?></td>
            <td><?php echo $req['message']; ?></td>
            <td><?php echo ucfirst($req['status']); ?></td>
            <td>
                <a href="manage_requests.php?delete=<?php echo $req['request_id']; ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Delete this request?')">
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
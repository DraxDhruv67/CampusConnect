<?php
include "../includes/db.php";
include "../includes/auth.php";

requireLogin();

$user_id = $_SESSION['user_id'];

if (isset($_GET['action']) && isset($_GET['id'])) {
    $request_id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($action == "accept" || $action == "reject") {
        mysqli_query($conn,
            "UPDATE requests
             SET status='$action'
             WHERE request_id=$request_id
             AND receiver_id=$user_id"
        );

        header("Location: received_requests.php");
        exit();
    }
}

$sql = "SELECT requests.*, services.title, users.name AS sender_name
        FROM requests
        JOIN services ON requests.service_id = services.service_id
        JOIN users ON requests.sender_id = users.user_id
        WHERE requests.receiver_id=$user_id
        ORDER BY requests.request_id DESC";

$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>Received Requests</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Service</th>
            <th>Sender</th>
            <th>Message</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['request_id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['sender_name']; ?></td>
            <td><?php echo $row['message']; ?></td>
            <td><?php echo ucfirst($row['status']); ?></td>
            <td>
                <?php if ($row['status'] == "pending") { ?>
                    <a href="received_requests.php?action=accept&id=<?php echo $row['request_id']; ?>"
                       class="btn btn-success">Accept</a>

                    <a href="received_requests.php?action=reject&id=<?php echo $row['request_id']; ?>"
                       class="btn btn-danger">Reject</a>
                <?php } else { ?>
                    Completed
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="dashboard.php" class="btn">Back</a>
</div>

<?php include "../includes/footer.php"; ?>
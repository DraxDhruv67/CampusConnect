<?php
include "includes/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_GET['id'])) {
    header("Location: services.php");
    exit();
}

$service_id = (int) $_GET['id'];

$sql = "SELECT services.*, users.name, users.department, users.user_id AS owner_id
        FROM services
        JOIN users ON services.user_id = users.user_id
        WHERE services.service_id=$service_id";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: services.php");
    exit();
}

$service = mysqli_fetch_assoc($result);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_SESSION['user_id'])) {
        $message = "<p class='error'>Please login first.</p>";
    } else {

        $sender_id = $_SESSION['user_id'];
        $receiver_id = $service['owner_id'];
        $request_message = mysqli_real_escape_string($conn, $_POST['message']);

        if ($sender_id == $receiver_id) {
            $message = "<p class='error'>You cannot request your own service.</p>";
        } else {

            $check = mysqli_query($conn,
                "SELECT * FROM requests
                 WHERE service_id=$service_id
                 AND sender_id=$sender_id"
            );

            if (mysqli_num_rows($check) > 0) {
                $message = "<p class='error'>Request already sent.</p>";
            } else {

                $insert = "INSERT INTO requests
                           (service_id, sender_id, receiver_id, message)
                           VALUES
                           ($service_id, $sender_id, $receiver_id, '$request_message')";

                if (mysqli_query($conn, $insert)) {
                    $message = "<p class='success'>Collaboration request sent successfully.</p>";
                } else {
                    $message = "<p class='error'>Failed to send request.</p>";
                }
            }
        }
    }
}
?>

<?php include "includes/header.php"; ?>

<div class="card">
    <h1><?php echo $service['title']; ?></h1>

    <p><b>Category:</b> <?php echo $service['category']; ?></p>
    <p><b>Posted By:</b> <?php echo $service['name']; ?></p>
    <p><b>Department:</b> <?php echo $service['department']; ?></p>
    <p><b>Status:</b> <?php echo ucfirst($service['status']); ?></p>

    <br>

    <p><?php echo $service['description']; ?></p>
</div>

<div class="card">
    <h2>Send Collaboration Request</h2>

    <?php echo $message; ?>

    <form method="POST">
        <textarea name="message" rows="5"
                  placeholder="Write why you want to collaborate..."
                  required></textarea>

        <button type="submit">Send Request</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
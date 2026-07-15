<?php
include "../includes/db.php";
include "../includes/auth.php";

requireLogin();

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: manage_services.php");
    exit();
}

$service_id = (int) $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM services WHERE service_id=$service_id AND user_id=$user_id");

if (mysqli_num_rows($result) == 0) {
    header("Location: manage_services.php");
    exit();
}

$service = mysqli_fetch_assoc($result);
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $update = "UPDATE services 
               SET title='$title', description='$description', category='$category', status='$status'
               WHERE service_id=$service_id AND user_id=$user_id";

    if (mysqli_query($conn, $update)) {
        header("Location: manage_services.php");
        exit();
    } else {
        $message = "<p class='error'>Update failed.</p>";
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>Edit Service</h2>

    <?php echo $message; ?>

    <form method="POST">
        <label>Service Title</label>
        <input type="text" name="title" value="<?php echo $service['title']; ?>" required>

        <label>Description</label>
        <textarea name="description" rows="5" required><?php echo $service['description']; ?></textarea>

        <label>Category</label>
        <input type="text" name="category" value="<?php echo $service['category']; ?>" required>

        <label>Status</label>
        <select name="status" required>
            <option value="active" <?php if($service['status']=="active") echo "selected"; ?>>Active</option>
            <option value="inactive" <?php if($service['status']=="inactive") echo "selected"; ?>>Inactive</option>
        </select>

        <button type="submit">Update Service</button>
    </form>

    <br>
    <a href="manage_services.php" class="btn">Back</a>
</div>

<?php include "../includes/footer.php"; ?>
<?php
include "../includes/db.php";
include "../includes/auth.php";

requireLogin();

$message = "";
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    $sql = "INSERT INTO services (user_id, title, description, category)
            VALUES ($user_id, '$title', '$description', '$category')";

    if (mysqli_query($conn, $sql)) {
        $message = "<p class='success'>Service added successfully.</p>";
    } else {
        $message = "<p class='error'>Failed to add service.</p>";
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>Add Service</h2>

    <?php echo $message; ?>

    <form method="POST">

        <label>Service Title</label>
        <input type="text" name="title"
               placeholder="e.g. Python Tutoring"
               required>

        <label>Description</label>
        <textarea name="description" rows="5"
                  placeholder="Describe your service"
                  required></textarea>

        <label>Category</label>
        <input type="text" name="category"
               placeholder="e.g. Programming, Design"
               required>

        <button type="submit">Add Service</button>
    </form>

    <br>
    <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>

<?php include "../includes/footer.php"; ?>
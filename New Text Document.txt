<?php
include "../includes/db.php";
include "../includes/auth.php";

requireLogin();

$message = "";
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $skill_name = mysqli_real_escape_string($conn, $_POST['skill_name']);
    $skill_level = mysqli_real_escape_string($conn, $_POST['skill_level']);

    $sql = "INSERT INTO skills (user_id, skill_name, skill_level)
            VALUES ($user_id, '$skill_name', '$skill_level')";

    if (mysqli_query($conn, $sql)) {
        $message = "<p class='success'>Skill added successfully.</p>";
    } else {
        $message = "<p class='error'>Failed to add skill.</p>";
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>Add Skill</h2>

    <?php echo $message; ?>

    <form method="POST">
        <label>Skill Name</label>
        <input type="text" name="skill_name" placeholder="e.g. Python, UI/UX, PHP" required>

        <label>Skill Level</label>
        <select name="skill_level" required>
            <option value="">Select Level</option>
            <option value="Beginner">Beginner</option>
            <option value="Intermediate">Intermediate</option>
            <option value="Advanced">Advanced</option>
        </select>

        <button type="submit">Add Skill</button>
    </form>

    <br>
    <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>

<?php include "../includes/footer.php"; ?>
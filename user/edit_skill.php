<?php
include "../includes/db.php";
include "../includes/auth.php";

requireLogin();

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: manage_skills.php");
    exit();
}

$skill_id = (int) $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM skills WHERE skill_id=$skill_id AND user_id=$user_id");

if (mysqli_num_rows($result) == 0) {
    header("Location: manage_skills.php");
    exit();
}

$skill = mysqli_fetch_assoc($result);
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $skill_name = mysqli_real_escape_string($conn, $_POST['skill_name']);
    $skill_level = mysqli_real_escape_string($conn, $_POST['skill_level']);

    $update = "UPDATE skills
               SET skill_name='$skill_name', skill_level='$skill_level'
               WHERE skill_id=$skill_id AND user_id=$user_id";

    if (mysqli_query($conn, $update)) {
        header("Location: manage_skills.php");
        exit();
    } else {
        $message = "<p class='error'>Update failed.</p>";
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>Edit Skill</h2>

    <?php echo $message; ?>

    <form method="POST">
        <label>Skill Name</label>
        <input type="text" name="skill_name"
               value="<?php echo $skill['skill_name']; ?>" required>

        <label>Skill Level</label>
        <select name="skill_level" required>
            <option value="Beginner" <?php if($skill['skill_level']=="Beginner") echo "selected"; ?>>Beginner</option>
            <option value="Intermediate" <?php if($skill['skill_level']=="Intermediate") echo "selected"; ?>>Intermediate</option>
            <option value="Advanced" <?php if($skill['skill_level']=="Advanced") echo "selected"; ?>>Advanced</option>
        </select>

        <button type="submit">Update Skill</button>
    </form>

    <br>
    <a href="manage_skills.php" class="btn">Back</a>
</div>

<?php include "../includes/footer.php"; ?>
<?php
include "../includes/db.php";
include "../includes/auth.php";

requireLogin();

$user_id = $_SESSION['user_id'];

if (isset($_GET['delete'])) {
    $skill_id = (int) $_GET['delete'];

    mysqli_query($conn, "DELETE FROM skills WHERE skill_id=$skill_id AND user_id=$user_id");

    header("Location: manage_skills.php");
    exit();
}

$sql = "SELECT * FROM skills WHERE user_id=$user_id ORDER BY skill_id DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>

<div class="card">
    <h2>Manage Skills</h2>

    <a href="add_skill.php" class="btn">Add New Skill</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Skill Name</th>
            <th>Level</th>
            <th>Actions</th>
        </tr>

        <?php while ($skill = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $skill['skill_id']; ?></td>
            <td><?php echo $skill['skill_name']; ?></td>
            <td><?php echo $skill['skill_level']; ?></td>
            <td>
                <a href="edit_skill.php?id=<?php echo $skill['skill_id']; ?>" class="btn">Edit</a>
                <a href="manage_skills.php?delete=<?php echo $skill['skill_id']; ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Delete this skill?')">Delete</a>
            </td>
        </tr>
        <?php } ?>

    </table>

    <br>
    <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>

<?php include "../includes/footer.php"; ?>
<?php
include "includes/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "<p class='error'>Passwords do not match.</p>";
    } else {
        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0) {
            $message = "<p class='error'>Email already registered.</p>";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, email, password, department, year, role)
                    VALUES ('$name', '$email', '$hashed_password', '$department', '$year', 'student')";

            if (mysqli_query($conn, $sql)) {
                $message = "<p class='success'>Registration successful. You can now login.</p>";
            } else {
                $message = "<p class='error'>Registration failed.</p>";
            }
        }
    }
}
?>

<?php include "includes/header.php"; ?>

<div class="card auth-box">
    <h2>Student Registration</h2>

    <?php echo $message; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Department</label>
        <input type="text" name="department" placeholder="e.g. CSE, AIDS, ENTC" required>

        <label>Year</label>
        <select name="year" required>
            <option value="">Select Year</option>
            <option value="First Year">First Year</option>
            <option value="Second Year">Second Year</option>
            <option value="Third Year">Third Year</option>
            <option value="Final Year">Final Year</option>
        </select>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>

    <br>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

<?php include "includes/footer.php"; ?>
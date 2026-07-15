<?php
include "includes/db.php";

$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql = "SELECT services.*, users.name, users.department
            FROM services
            JOIN users ON services.user_id = users.user_id
            WHERE services.status='active'
            AND (
                services.title LIKE '%$search%' OR
                services.category LIKE '%$search%' OR
                services.description LIKE '%$search%' OR
                users.name LIKE '%$search%'
            )
            ORDER BY services.service_id DESC";
} else {
    $sql = "SELECT services.*, users.name, users.department
            FROM services
            JOIN users ON services.user_id = users.user_id
            WHERE services.status='active'
            ORDER BY services.service_id DESC";
}

$result = mysqli_query($conn, $sql);
?>

<?php include "includes/header.php"; ?>

<div class="card">
    <h1>Available Student Services</h1>
    <p>Browse services offered by students across campus.</p>

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search by title, category, skill, or student name"
               value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>
</div>

<div class="grid">
<?php
if (mysqli_num_rows($result) > 0) {
    while ($service = mysqli_fetch_assoc($result)) {
?>

    <div class="card service-card">
        <h2><?php echo $service['title']; ?></h2>

        <span class="badge"><?php echo $service['category']; ?></span>

        <p><b>Posted By:</b> <?php echo $service['name']; ?></p>
        <p><b>Department:</b> <?php echo $service['department']; ?></p>

        <p>
            <?php echo substr($service['description'], 0, 110); ?>...
        </p>

        <a href="service_details.php?id=<?php echo $service['service_id']; ?>" class="btn">
            View Details
        </a>
    </div>

<?php
    }
} else {
?>
    <div class="card">
        <h2>No services found</h2>
        <p>Try searching with a different keyword.</p>
    </div>
<?php } ?>
</div>

<?php include "includes/footer.php"; ?>
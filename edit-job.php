<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Job not found");
}

$job_id = $_GET['id'];
$employer_id = $_SESSION['employer_id'];

// Fetch job (security: only own jobs)
$sql = "SELECT * FROM jobs WHERE id = $job_id AND employer_id = $employer_id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) != 1) {
    die("Unauthorized access");
}

$job = mysqli_fetch_assoc($result);

// Update job
if (isset($_POST['update_job'])) {

    $job_title = $_POST['job_title'];
    $job_description = $_POST['job_description'];
    $location = $_POST['location'];
    $salary = $_POST['salary'];
    $vacancies = $_POST['vacancies'];

    $update = "UPDATE jobs SET
                job_title = '$job_title',
                job_description = '$job_description',
                location = '$location',
                salary = '$salary',
                vacancies = '$vacancies'
               WHERE id = $job_id AND employer_id = $employer_id";

    if (mysqli_query($conn, $update)) {
    header("Location: edit-job.php?id=$job_id&updated=1");
    exit();
} else {
        $error = "Update failed";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Job</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">Job Portal</div>
    <ul class="nav-links">
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="manage-jobs.php">Manage Jobs</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Edit Job</h2>
    
    <?php if (isset($_GET['updated'])) { ?>
    <p style="color:green;">Job updated successfully!</p>
<?php } ?>

    <?php if (isset($success)) { ?>
        <p style="color:green;"><?php echo $success; ?></p>
    <?php } ?>

    <?php if (isset($error)) { ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="job_title"
               value="<?php echo $job['job_title']; ?>" required><br><br>

        <textarea name="job_description" required><?php echo $job['job_description']; ?></textarea><br><br>

        <input type="text" name="location"
               value="<?php echo $job['location']; ?>"><br><br>

        <input type="text" name="salary"
               value="<?php echo $job['salary']; ?>"><br><br>

        <input type="number" name="vacancies"
               value="<?php echo $job['vacancies']; ?>" min="0" required><br><br>

        <button type="submit" name="update_job">Update Job</button>
    </form>
</div>

</body>
</html>

<?php
include("../config/db.php");

if (!isset($_GET['id'])) {
    die("Job not found");
}

$job_id = $_GET['id'];

$sql = "SELECT jobs.*, employers.company_name
        FROM jobs
        JOIN employers ON jobs.employer_id = employers.id
        WHERE jobs.id = $job_id";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) != 1) {
    die("Job not found");
}

$job = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $job['job_title']; ?> | Job Details</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">Job Portal</div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="jobs.php">Jobs</a></li>
    </ul>
</nav>

<div class="container">
    <h2><?php echo $job['job_title']; ?></h2>

    <p><strong>Company:</strong> <?php echo $job['company_name']; ?></p>
    <p><strong>Location:</strong> <?php echo $job['location']; ?></p>
    <p><strong>Salary:</strong> <?php echo $job['salary']; ?></p>
    <p><strong>Vacancies:</strong> <?php echo $job['vacancies']; ?></p>

    <h3>Job Description</h3>
    <p><?php echo nl2br($job['job_description']); ?></p>

    <?php if ($job['vacancies'] > 0) { ?>
        <p style="color:green;"><strong>Hiring Open</strong></p>
    <?php } else { ?>
        <p style="color:red;"><strong>Hiring Closed</strong></p>
    <?php } ?>
</div>

</body>
</html>

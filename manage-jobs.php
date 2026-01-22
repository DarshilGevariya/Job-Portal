<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

$employer_id = $_SESSION['employer_id'];

// Reduce vacancy
if (isset($_GET['place_job_id'])) {
    $job_id = $_GET['place_job_id'];

    $update = "UPDATE jobs 
               SET vacancies = vacancies - 1 
               WHERE id = $job_id AND employer_id = $employer_id AND vacancies > 0";

    mysqli_query($conn, $update);
}

// Fetch employer jobs
$sql = "SELECT * FROM jobs WHERE employer_id = $employer_id";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Jobs</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">Job Portal</div>
    <ul class="nav-links">
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>My Jobs</h2>

    <?php while ($job = mysqli_fetch_assoc($result)) { ?>

        <div style="border:1px solid #ddd; padding:15px; margin-bottom:15px;">
    <h3><?php echo $job['job_title']; ?></h3>
    <p>Vacancies: <?php echo $job['vacancies']; ?></p>

    <a href="edit-job.php?id=<?php echo $job['id']; ?>">Edit</a>
    |
    <a href="delete-job.php?id=<?php echo $job['id']; ?>"
       onclick="return confirm('Are you sure you want to delete this job?');">
       Delete
    </a>
    <br><br>

    <?php if ($job['vacancies'] > 0) { ?>
        <a href="?place_job_id=<?php echo $job['id']; ?>">Place Candidate</a>
    <?php } else { ?>
        <span style="color:red;">Hiring Closed</span>
    <?php } ?>
</div>



    <?php } ?>
</div>

</body>
</html>

<?php
session_start();

if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employer Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">Job Portal</div>
    <ul class="nav-links">
        <li><a href="../public/index.php">Home</a></li>
        <li><a href="../public/jobs.php">Jobs</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Welcome, <?php echo $_SESSION['company_name']; ?> 👋</h2>
    <p>This is your dashboard.</p>

    <a href="post-job.php">Post a Job</a><br><br>
    <a href="manage-jobs.php">Manage My Jobs</a>


</div>

</body>
</html>

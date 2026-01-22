<?php
session_start();
include("../config/db.php");

// Protect page
if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

// Handle form submission
if (isset($_POST['post_job'])) {

    $job_title = $_POST['job_title'];
    $job_description = $_POST['job_description'];
    $location = $_POST['location'];
    $salary = $_POST['salary'];
    $vacancies = $_POST['vacancies'];
    $employer_id = $_SESSION['employer_id'];

    $sql = "INSERT INTO jobs (employer_id, job_title, job_description, location, salary, vacancies)
        VALUES ('$employer_id', '$job_title', '$job_description', '$location', '$salary', '$vacancies')";


    if (mysqli_query($conn, $sql)) {
        $success = "Job posted successfully!";
    } else {
        $error = "Something went wrong. Try again.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Post Job | Employer</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">Job Portal</div>
    <ul class="nav-links">
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="../public/jobs.php">Jobs</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Post a Job</h2>

    <?php if (isset($success)) { ?>
        <p style="color:green;"><?php echo $success; ?></p>
    <?php } ?>

    <?php if (isset($error)) { ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="job_title" placeholder="Job Title" required><br><br>

        <textarea name="job_description" placeholder="Job Description" required></textarea><br><br>

        <input type="text" name="location" placeholder="Location"><br><br>

        <input type="text" name="salary" placeholder="Salary (e.g. ₹10,000 – ₹15,000)"><br><br>

        <input type="number" name="vacancies" placeholder="Number of Vacancies" min="1" required><br><br>

        <button type="submit" name="post_job">Post Job</button>
    </form>
</div>

</body>
</html>

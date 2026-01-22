<?php
include("../config/db.php");

// Fetch all jobs (latest first)
$sql = "SELECT jobs.*, employers.company_name
        FROM jobs
        JOIN employers ON jobs.employer_id = employers.id
        ORDER BY jobs.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jobs | Job Portal</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">Job Portal</div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="jobs.php">Jobs</a></li>
        <li><a href="../employer/login.php">Login</a></li>
        <li><a href="../employer/register.php">Register</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Available Jobs</h2>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($job = mysqli_fetch_assoc($result)) { ?>

            <div style="border:1px solid #ddd; padding:15px; margin-bottom:15px;">
                <h3>
    <a href="job-details.php?id=<?php echo $job['id']; ?>">
        <?php echo $job['job_title']; ?>
    </a>
</h3>


                <p><strong>Company:</strong> <?php echo $job['company_name']; ?></p>

                <p><strong>Location:</strong> 
                    <?php echo $job['location'] ? $job['location'] : "Not specified"; ?>
                </p>

                <p><strong>Salary:</strong> 
                    <?php echo $job['salary'] ? $job['salary'] : "Negotiable"; ?>
                </p>

                <p><?php echo substr($job['job_description'], 0, 150); ?>...</p>
            </div>
                
                <p><strong>Vacancies:</strong> <?php echo $job['vacancies']; ?></p>
                
<?php if ($job['vacancies'] > 0) { ?>
    <p style="color:green;"><strong>Hiring Open</strong></p>
<?php } else { ?>
    <p style="color:red;"><strong>Hiring Closed</strong></p>
<?php } ?>


        <?php } ?>

    <?php } else { ?>

        <p>No jobs available right now.</p>

    <?php } ?>
</div>

</body>
</html>

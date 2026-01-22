<?php
session_start();
include("../config/db.php");

// Check login
if (!isset($_SESSION['employer_id'])) {
    header("Location: login.php");
    exit();
}

// Check job ID
if (!isset($_GET['id'])) {
    die("Job not found");
}

$job_id = $_GET['id'];
$employer_id = $_SESSION['employer_id'];

// Delete only employer's own job (SECURITY)
$sql = "DELETE FROM jobs 
        WHERE id = $job_id AND employer_id = $employer_id";

if (mysqli_query($conn, $sql)) {
    header("Location: manage-jobs.php");
    exit();
} else {
    echo "Failed to delete job.";
}

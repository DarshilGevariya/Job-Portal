<?php
session_start();
include("../config/db.php");

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch employer by email
    $sql = "SELECT * FROM employers WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        // Verify hashed password
        if (password_verify($password, $row['password'])) {

            // Store data in session
            $_SESSION['employer_id'] = $row['id'];
            $_SESSION['company_name'] = $row['company_name'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Invalid password";
        }

    } else {
        $error = "Email not registered";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Employer Login | Job Portal</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">Job Portal</div>
    <ul class="nav-links">
        <li><a href="../public/index.php">Home</a></li>
        <li><a href="../public/jobs.php">Jobs</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Employer Login</h2>

    <form method="POST" action="">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>

<?php if (isset($error)) { ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<p style="margin-top:15px;">
    New employer?
    <a href="register.php">Register here</a>
</p>
</div>

</body>
</html>

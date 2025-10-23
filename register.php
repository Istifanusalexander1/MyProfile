<?php session_start(); ?>

<?php error_reporting(0); ?>

<?php
    if ($_SESSION['username'] != null){
        header("Location: home.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <h1>Register Now</h1>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        <input type="text" name="fullName" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="number" name="number" placeholder="Phone Number" required><br>
        <input type="text" name="username" placeholder="User Name" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="password" name="confirmPassword" placeholder="Confirm Password" required><br>
        <input type="submit" name="register" value="Register"><br>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
</body>
</html>


<?php 
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $fullName = $_POST['fullName'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirmPassword'];

        if(isset($_POST['register'])){
            if (!empty($fullName) && !empty($email) && !empty($number) && !empty($username) && !empty($password) && !empty($confirmPassword)){
                if ($password === $confirmPassword){
                    // Register Successfully
                    $_SESSION['fullName'] = $fullName;
                    $_SESSION['email'] = $email;
                    $_SESSION['number'] = $number;
                    $_SESSION['username'] = $username;
                    $_SESSION['password'] = $password;
                    header("Location: home.php");
                    echo "<h2>Registration Successful!</h2>";
                }
                else {
                    echo "<h2> Password Missmatch. Please try again.</h2>";
                }
            }
            else {
                echo "<h2> All fields are required. Please fill in all details.</h2>";
            }
        }
    }
?>
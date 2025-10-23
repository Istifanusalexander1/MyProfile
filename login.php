<?php session_start();?>

<?php error_reporting(0); ?>

<?php 
    if ($_SESSION['username'] != null){
        header("Location: home.php");
    }
    else{
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="registers.css">
</head>
<body>
    <h1>Login Now</h1>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="submit" name="login" value="Login">
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </form>
</body>
</html>


<?php 
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $username = $_POST['username'];
        $password = $_POST['password'];
        if(isset($_POST['login'])){
            if (!empty($username) && !empty($password)){
                // Login Successfully
                echo "<h2>Login Successful!</h2>";
                // Redirect to another page after successful login
                $_SESSION['username'] = $username;
                $_SESSION['password'] = $password;
                header("Location: home.php");
            }
            else {
                echo "<h2>Invalid username or password. Please try again.</h2>";
            }
        }
    }
?>
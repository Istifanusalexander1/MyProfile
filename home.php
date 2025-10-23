<?php session_start(); ?>

<?php 
    if ($_SESSION['username'] == ''){
        header("Location: login.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="home-s.css">
</head>
<body>

    <nav>
        <a href="#">Home</a> |
        <a href="profile.php">Profile</a> |
        <a href="#">About</a>
        <h1 class="userIndex"><?php echo $_SESSION['username'][0]; ?>
            <div class="profileDatas">
                <h4><strong style="font-size: 50px">Profile Info</strong></h4>
                <p><strong>Full Name: </strong> <?php echo $_SESSION['fullName']; ?> </p>
                <p><strong>Username: </strong> <?php echo $_SESSION['username']; ?></p>
                <p><strong>Password: </strong> <?php echo $_SESSION['password']; ?></p>
                <form action="<?php $_SERVER["PHP_SELF"] ?>" method="post">
                    <input type="submit" name="logout" value="Logout" class="logoutBtn" onclick="return confirm('Are you sure you want to logout?')">
                </form><?php
                    if (isset($_POST['logout'])){
                        session_destroy();
                        header("Location: login.php");
                    }
                ?>
            </div>
        </h1>
        <h1> Hi <?php echo $_SESSION['username']; ?>, Welcome to your home page! </h1>
    </nav>
    <div class="hero">
        <div class="profileInfo">
            <h2><strong style="font-size: 30px;">Profile Information</strong></h2>
            <img src="downssload.jpg" alt="">
            <p><strong>Full Name: </strong> <?php echo $_SESSION['fullName']; ?> </p>
            <p><strong>Username:</strong> <?php echo $_SESSION['username']; ?></p>
            <p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>
        </div>
        <h1> Hi <?php echo $_SESSION['username']; ?>, Welcome to your home page! </h1>
        <form action="<?php $_SERVER["PHP_SELF"]?>" method="POST">
            <input type="submit" name="logout" value="Logout" onclick="return confirm('Are you sure you want to logout?')">
        </form>
    </div>
</body>
</html>

<?php 
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        if (isset($_POST['logout'])){
            session_destroy();
            header("Location: login.php");
        }
    }
    if (isset($_POST['logout'])){
        session_destroy();
        header("Location: login.php");
    }
?>
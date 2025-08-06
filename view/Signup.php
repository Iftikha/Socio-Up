
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Socioup</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="errorDisplayModal <?php if (!isset($_COOKIE['err'])) echo 'hidden'; else echo 'show' ?>" id="errModal">
    <?php
    if (isset($_COOKIE['err'])) {
        echo '<h3 class="heading-md">Error: </h3>';
                echo '<p>'. $_COOKIE['err'] .'</p>';
        }
        setcookie('err', "", time() - 300, '/Signup');
    ?>
    <button class="btn-err" id="errModalCloseBtn">Close</button>
</div>

    <div class="bg"><img src="../assets/images/background.png" alt=""></div>
    <div class="signup-container">

        <div class="left">
            <h1 class="socioup">Socioup</h1>
        <p class="tagline">Connect with people you know. <br>
            <a href="#" class="link-sm">Made by Iftikhar Ahmed</a>
        </p>
    </div>
    <div class="right">
        <form action="../inc/signup.php" class="form" method="post">
            <h3 class="socioup">Sign up</h3>
            <input type="email" name="email" id="email" placeholder="Email" class="inp" required>
            <input type="text" name="username" id="username" placeholder="Username" class="inp" required>
            <input type="password" name="password" id="password" placeholder="Password" class="inp" required>
            <input type="password" name="conPass" id="conPass" placeholder="Confirm Password" class="inp" required>
            <p class="text-sm">Already have an account? <a href="/Login" class="link-sm">Log in</a></p>
            <button class="btn btn-full" type="submit">Sign up</button>
        </form>
    </div>
</div>
<script src="../assets/js/script.js"></script>
</body>
</html>
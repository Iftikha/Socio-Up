<?php 
    include __DIR__ . "/../inc/Navbar.php"; 
    include __DIR__ . "/../inc/Post.php";
    include __DIR__ . "/../inc/DisplayUserCardLong.php";
    if(!isset($_COOKIE['su_userid'])){
        setcookie('err', "Please log in.", time() + 300, '/Login');
        header('Location: /Login');
        exit;
    }
    $su_userid = base64_decode($_COOKIE['su_userid']);
    $user = explode(':', $su_userid, -1);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Socioup</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="flexBody">
    <div class="successDisplayModal <?php if (!isset($_COOKIE['prog'])) echo 'hidden'; else echo 'show'; ?>" id="errModal">
    <?php
    if (isset($_COOKIE['prog'])) {
                echo '<p>'. $_COOKIE['prog'] .'</p>';
        }
        setcookie('prog', "", time() - 300, '/');
    ?>
    <button class="btn-succ" id="errModalCloseBtn">Close</button>
</div>
    <section class="left">
    <?php displayNav($user[0]); ?>
    </section>
    <section class="center">
    <?php 
            displayPost(); 
         ?>
    </section>
    <section class="right">
        <h3 class='heading'>
            Suggested for you
            </h3>
        <?php displayUserCardLong() ?>
    </section>
    <script src="../assets/js/post.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>
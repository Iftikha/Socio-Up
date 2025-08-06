<?php
    include __DIR__ . "/../inc/NavbarSM.php";
    include __DIR__ . "/../inc/ChatCard.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inbox | Socioup</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<bod class="flexBody">
    <section class="lef-nav-sm">
        <?php displayNavBarSM(); ?>
    </section>
    <section class="left-chat-icon-container">
        <div class="top">
            <h1 class="heading">Inbox</h1>
            <?php displayUserChatCard(); ?>
        </div>
    </section>
    <section class="right-message-box-container">
    <?php include __DIR__ . "/../inc/ChatBoard.php"; ?>
    </section>
</body>
</html>
<?php
include(__DIR__ . "/../inc/Navbar.php");
$user_id = base64_decode($_COOKIE['su_userid']);
$user_id = explode(':', $user_id);
$user = $user_id[0];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Socio-Up | Notification</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>

    </style>
</head>

<body class="flexBody">
    <section class="left">
        <?php displayNav($user); ?>
    </section>
    <section class="right">
        <div class="notification-container">
            <div class="notification-header">
                <h2>Notifications</h2>
            </div>

            <div class="notification-section">
                <div class="notification-list">


                    <div class="notification-item notification-unread">
                        <div class="notification-avatar">J</div>
                        <div class="notification-content">
                            <div class="notification-text">
                                <span class="notification-username">john_doe</span>
                                <span class="notification-action"> liked your photo.</span>
                            </div>
                            <div class="notification-time">2m</div>
                        </div>
                        <div class="notification-media">IMG</div>
                    </div>




                    <div class="notification-item notification-unread">
                        <div class="notification-avatar">J</div>
                        <div class="notification-content">
                            <div class="notification-text">
                                <span class="notification-username">john_doe</span>
                                <span class="notification-action"> liked your photo.</span>
                            </div>
                            <div class="notification-time">2m</div>
                        </div>
                        <div class="notification-media">IMG</div>
                    </div><div class="notification-item notification-unread">
                        <div class="notification-avatar">J</div>
                        <div class="notification-content">
                            <div class="notification-text">
                                <span class="notification-username">john_doe</span>
                                <span class="notification-action"> liked your photo.</span>
                            </div>
                            <div class="notification-time">2m</div>
                        </div>
                        <div class="notification-media">IMG</div>
                    </div><div class="notification-item notification-unread">
                        <div class="notification-avatar">J</div>
                        <div class="notification-content">
                            <div class="notification-text">
                                <span class="notification-username">john_doe</span>
                                <span class="notification-action"> liked your photo.</span>
                            </div>
                            <div class="notification-time">2m</div>
                        </div>
                        <div class="notification-media">IMG</div>
                    </div><div class="notification-item notification-unread">
                        <div class="notification-avatar">J</div>
                        <div class="notification-content">
                            <div class="notification-text">
                                <span class="notification-username">john_doe</span>
                                <span class="notification-action"> liked your photo.</span>
                            </div>
                            <div class="notification-time">2m</div>
                        </div>
                        <div class="notification-media">IMG</div>
                    </div><div class="notification-item notification-unread">
                        <div class="notification-avatar">J</div>
                        <div class="notification-content">
                            <div class="notification-text">
                                <span class="notification-username">john_doe</span>
                                <span class="notification-action"> liked your photo.</span>
                            </div>
                            <div class="notification-time">2m</div>
                        </div>
                        <div class="notification-media">IMG</div>
                    </div><div class="notification-item notification-unread">
                        <div class="notification-avatar">J</div>
                        <div class="notification-content">
                            <div class="notification-text">
                                <span class="notification-username">john_doe</span>
                                <span class="notification-action"> liked your photo.</span>
                            </div>
                            <div class="notification-time">2m</div>
                        </div>
                        <div class="notification-media">IMG</div>
                    </div><div class="notification-item notification-unread">
                        <div class="notification-avatar">J</div>
                        <div class="notification-content">
                            <div class="notification-text">
                                <span class="notification-username">john_doe</span>
                                <span class="notification-action"> liked your photo.</span>
                            </div>
                            <div class="notification-time">2m</div>
                        </div>
                        <div class="notification-media">IMG</div>
                    </div><div class="notification-item notification-unread">
                        <div class="notification-avatar">J</div>
                        <div class="notification-content">
                            <div class="notification-text">
                                <span class="notification-username">john_doe</span>
                                <span class="notification-action"> liked your photo.</span>
                            </div>
                            <div class="notification-time">2m</div>
                        </div>
                        <div class="notification-media">IMG</div>
                    </div><div class="notification-item notification-unread">
                        <div class="notification-avatar">J</div>
                        <div class="notification-content">
                            <div class="notification-text">
                                <span class="notification-username">john_doe</span>
                                <span class="notification-action"> liked your photo.</span>
                            </div>
                            <div class="notification-time">2m</div>
                        </div>
                        <div class="notification-media">IMG</div>
                    </div><div class="notification-item notification-unread">
                        <div class="notification-avatar">J</div>
                        <div class="notification-content">
                            <div class="notification-text">
                                <span class="notification-username">john_doe</span>
                                <span class="notification-action"> liked your photo.</span>
                            </div>
                            <div class="notification-time">2m</div>
                        </div>
                        <div class="notification-media">IMG</div>
                    </div>


                </div>
            </div>
    </section>
</body>

</html>
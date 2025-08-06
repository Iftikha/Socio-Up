<?php
include __DIR__ . "/../inc/Navbar.php";
require_once __DIR__ . "/../config/config.php";
include __DIR__ . "/../inc/UserClass.php";
require_once __DIR__ . "/../inc/Function.php";
if (!isset($_COOKIE['su_userid'])) {
    setcookie('err', "Please log in.", time() + 300, '/Login');
    header('Location: /Login');
    exit;
}
$su_userid = base64_decode($_COOKIE['su_userid']);
$user = explode(':', $su_userid, -1);
$user = $user[0];

$conn = connectDB();

$userData = new User();

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $userData->setUserdata($row['id'], $row['username'], $row['email'], $row['profilepic'], $row['about'], $row['privacy']);
    }
}




?>


<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>View Profile | <?= $userData->username; ?></title>
    <link rel='stylesheet' href='../assets/style.css'>
</head>

<body class='flexBody'>
    <section class='left'><?php displayNav($user); ?></section>
    <section class='right-profile'>
        <div class='userInfoSection'>
            <div class='profile-pic-story-hlt'>
                <div class='profile-pic-xxl'>
                    <img src='<?= $userData->setDP(); ?>' alt=''>
                </div>
            </div>
            <div class='right-userInfoSection'>
                <div class='followers-following-post-count'>
                    <div class='followers'>
                        <p class='count-l'><?= getFollowersCount($user); ?></p>
                        <h4 class='heading-sm'><a href='/Profile/<?= $userData->id; ?>/Followers'
                                class='link-sm'>Followers</a></h4>
                    </div>
                    <div class='following'>
                        <p class='count-l'><?= getFollowingCount($user); ?></p>
                        <h4 class='heading-sm'><a href='/Profile/<?= $userData->id; ?>/Following'
                                class='link-sm'>Following</a></h4>
                    </div>
                    <div class='post-count'>
                        <p class='count-l'><?= getPostCount($userData->username); ?></p>
                        <h4 class='heading-sm'>Posts</h4>
                    </div>
                </div>
                <h3 class='username'><?= $userData->username; ?></h3>
                <div class='about'>
                    <p class='about'><?= $userData->about; ?></p>
                </div>
                <div class='actions'>
                    <?php if ($userData->checkSelf($user)) { ?>
                        <a href='/Profile/<?= $userData->id; ?>/Edit' class='link-sm'><button class='btn-sm'>Edit
                                Profile</button></a>
                    <?php } else {
                        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
                        $stmt->bind_param('s', $user);
                        $selfID;
                        if($stmt->execute()){
                            $result= $stmt->get_result();
                            $row = $result->fetch_assoc();
                            $selfID = $row['id'];
                        }
    // Viewing someone else's profile, check if following
    $stmt = $conn->prepare("SELECT * FROM followers WHERE follower_id = ? AND following_id = ?");
    $stmt->bind_param('ii', $selfID, $userData->id);
    $following = false;

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $following = $result->num_rows > 0;
    }

    if ($following) {
        ?>
        <a href='../inc/uUnfollow.php?id=<?= $userData->id; ?>' class='link-sm'>
            <button class='btn-sm'>Unfollow</button>
        </a>
        <?php
    } else {
        ?>
        <a href='../inc/Follow.php?id=<?= $userData->id; ?>' class='link-sm'>
            <button class='btn-sm'>Follow</button>
        </a>
                    <?php }} ?>
                </div>
            </div>
        </div>
        <div class='posts'>
            <?php
            $stmt = $conn->prepare("SELECT * FROM post");
            if ($stmt->execute()) {
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        if ($row['username'] == $userData->username) {


                            ?>
                            <div class='post-icon'>
                                <div class='post-like-count'>
                                    <div class='likes'>
                                        <div class="icon-like">

                                            <svg class='action-icon like-icon' id='like-icon' viewBox='0 0 24 24' fill='none'
                                                stroke='currentColor' stroke-width='2'>
                                                <path
                                                    d='M16.792 3.904A4.989 4.989 0 0121.5 9.122c0 3.072-2.652 4.959-5.197 7.222-2.512 2.243-3.865 3.469-4.303 3.752-.477-.309-2.143-1.823-4.303-3.752C5.141 14.072 2.5 12.167 2.5 9.122a4.989 4.989 0 014.708-5.218 4.21 4.21 0 013.675 1.941c.84 1.175.98 1.763 1.12 1.763s.278-.588 1.11-1.766a4.17 4.17 0 013.679-1.938z' />
                                            </svg>
                                        </div>
                                        <span class='like-count-no'><?= $row['likes']; ?></span>
                                    </div>
                                </div>
                                <img src='<?= $row['image'] ?>' alt=''>

                            </div>
                            <?php
                        }
                    }
                }
            }
            ?>
        </div>
    </section>
</body>

</html>
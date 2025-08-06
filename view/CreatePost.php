<?php
include __DIR__ . "/../inc/Navbar.php";
include __DIR__ . "/../inc/Post.php";
if (!isset($_COOKIE['su_userid'])) {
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
    <section class="left">
        <?php displayNav($user[0]); ?>
    </section>
    <section class="center-create-page">
        <form action="../inc/CreatePost.php" method="post" class="create-post-form" enctype="multipart/form-data">
        <div class="header-container">
            <a href="/" class="link-sm">Cancel</a>
            <h2 class="text-bold">Create new post</h2>
            <button class="btn-sm" id="shareBtn">Share</button>
        </div>
        <div class="form-container">

                    <label for="post" class="upload-btn" style="flex-direction: column" >
                        <div class="ifNoImageSelected"><svg class="upload-icon" viewBox="0 0 96 96" fill="none"
                            stroke="currentColor" stroke-width="1">
                            <rect x="8" y="8" width="80" height="80" rx="8" ry="8" />
                            <circle cx="31" cy="31" r="6" />
                            <path d="M88 64L68 44 28 84" />
                            <!-- <line x1="48" y1="32" x2="48" y2="64"/>
                    <line x1="32" y1="48" x2="64" y2="48"/> -->
                        </svg>
                        <span class="upload-label-text">
                            <h4>Drag photo and video here.</h4>
                            <p class="muted">Your photos and videos will be private untill you share them.</p>
                        </span>
                    </div>
                    <div class="image-preview" id="imagePreview">
                        <img class="preview-img" id="previewImg" alt="Preview">
                        <button class="change-btn">Change</button>
                    </div>
                </label>
                <input type="file" name="post" id="post" hidden>
                <div class="caption">
                    <label for="caption">Caption</label>
                    <textarea 
                    class="caption-textarea" 
                    id="captionInput"
                    placeholder="Write a caption..."
                    maxlength="2200"
                    oninput="updateCounter(); checkFormValid();"
                    name="caption"
                ></textarea>
                </div>
    </form>


    </section>
    <script src="../assets/js/createpost.js"></script>

</body>

</html>
<?php
require_once(__DIR__ . "/../config/config.php");

function displayPost()
{
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT * FROM post ORDER BY created_at DESC");
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $i = 0;
            while ($row = $result->fetch_assoc()) {

                $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
                $stmt->bind_param('s', $row['username']);
                if ($stmt->execute()) {
                    $userResult = $stmt->get_result();
                    if ($userResult->num_rows > 0) {
                        $user = $userResult->fetch_assoc();
                        echo "
                        <section class='post-container'>
    <div class='head'>
        <div class='profile-pic'>
            <img src='" . $user['profilepic'] . "' alt=''>
        </div>
        <div class='username'><a href='/Profile/" . $user['id'] . "' class='link-sm'>" . $row['username'] . "</a></div>
    </div>
    <div class='post-caption'>
        " . $row['about'] . "
    </div>
    <div class='post-image'>
        <img src='" . $row['image'] . "' alt=''>
    </div>
    <div class='post-options'>
        <div class='post-options-left'>
            <div class='action'>

                <div class='like-btn action-btn'  id='like-btn' onclick='toggleLikeSimple(" . $i . ")'>
                    <svg class='action-icon like-icon' id='like-icon' viewBox='0 0 24 24' fill='none' stroke='currentColor'
                    stroke-width='2'>
                    <path
                    d='M16.792 3.904A4.989 4.989 0 0121.5 9.122c0 3.072-2.652 4.959-5.197 7.222-2.512 2.243-3.865 3.469-4.303 3.752-.477-.309-2.143-1.823-4.303-3.752C5.141 14.072 2.5 12.167 2.5 9.122a4.989 4.989 0 014.708-5.218 4.21 4.21 0 013.675 1.941c.84 1.175.98 1.763 1.12 1.763s.278-.588 1.11-1.766a4.17 4.17 0 013.679-1.938z' />
                </svg>
            </div>
            <span class='like-count count' id='like-count'>" . $row['likes'] . "</span>
        </div>
        <div class='action'>

            <div class='comment-btn action-btn'>
                <svg class='action-icon' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                    <path d='M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z'/>
                </svg>
            </div>
            <span class='comment-count count' id='comment-count'>" . $row['comments'] . "</span>
        </div>
    <div class='action'>

        <div class='share-btn action-btn'>
            <svg class='action-icon' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                <line x1='22' y1='2' x2='11' y2='13'/>
                <polygon points='22,2 15,22 11,13 2,9 22,2'/>
            </svg>
        </div>
        <span class='share-count count' id='share-count'>" . $row['shares'] . "</span>
    </div>
        </div>
        <div class='action'>

            <div class='post-options-right action-btn' id='save-btn' onclick='toggleSaveSimple(" . $i . ")'>
                <svg class='action-icon save-icon' id='save-icon' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                    <path d='M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l7-3 7 3z'/>
                </svg>
            </div>
            <span class='save-count count' id='save-count'>" . $row['saves'] . "</span>
        </div>
            
    </div>
</section>";
                        $i++;
                    }
                }
            }
        }
    }
}
?>
<?php

require_once(__DIR__ . "/../config/config.php");

function displayUserCardLong()
{
    $conn = connectDB();
    
    // Check if cookie exists
    if (!isset($_COOKIE['su_userid'])) {
        return;
    }
    
    // Get current user username from cookie
    $decoded_cookie = base64_decode($_COOKIE['su_userid']);
    $cookie_parts = explode(':', $decoded_cookie);
    $username = $cookie_parts[0]; // Get username part before the colon
    
    // Get the current user's ID from username
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    
    if (!$stmt->execute()) {
        return;
    }
    
    $user_result = $stmt->get_result();
    if ($user_result->num_rows === 0) {
        return;
    }
    
    $current_user = $user_result->fetch_assoc();
    $current_user_id = $current_user['id'];
    
    // Optimized query to get users that current user is NOT following
    $sql = "SELECT u.id, u.username, u.profilepic 
            FROM users u 
            WHERE u.id != ? 
            AND u.id NOT IN (
                SELECT following_id 
                FROM followers 
                WHERE follower_id = ?
            ) 
            ORDER BY u.joined_at DESC 
            LIMIT 7";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $current_user_id, $current_user_id);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "
                <section class='userDisplay-container-long'>
                    <div class='left-display-card-long'>
                        <div class='profile-pic'>
                            <img src='" . htmlspecialchars($row['profilepic']) . "' alt=''>
                        </div>
                        <div class='username'>
                            <a href='/Profile/" . $row['id'] . "' class='link-sm'>" . htmlspecialchars($row['username']) . "</a>
                        </div>
                    </div>
                    <div class='action-btn'>
                        <a class='link-sm' href='../inc/Follow.php?id=" . $row['id'] . "'>
                            <button class='btn btn-follow'>Follow</button>
                        </a>
                    </div>
                </section>";
            }
        }
    }
    
    $stmt->close();
    $conn->close();
}

?>

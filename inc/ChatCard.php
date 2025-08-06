<?php
require_once(__DIR__ . "/../config/config.php");
    function displayUserChatCard(){
        $conn = connectDB();
        if(isset($_COOKIE['su_userid'])){
            $user_id = base64_decode($_COOKIE['su_userid']);
            $user_id = explode(':', $user_id, -1);
            $username = $user_id[0];
            $stmt = $conn->prepare("SELECT * FROM users");
            if($stmt->execute()){
                $result = $stmt->get_result();
                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        if($username != $row['username']){
                             echo "<a href='/Inbox/" . $row['id'] . "' class='link-sm chat-card-container'>
<section class='user-chat-card'>
    <div class='profile-pic-large'>
        <img src='". $row['profilepic'] ."' alt=''>
    </div>
    <div class='text-part'>
        ". $row['username'] ."
        <p class='muted-sm'>Last massege</p>
    </div>
</section>
</a>";
                        }
                    }
                }
            }
        }
    }
?>



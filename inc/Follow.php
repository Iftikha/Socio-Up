<?php
    require_once __DIR__ . "/../config/config.php";
    if($_SERVER['REQUEST_METHOD'] == 'GET'){
        $conn = connectDB();
        $following_id = $_GET['id'];
        $user_id = base64_decode($_COOKIE['su_userid']);
        $username = explode(':', $user_id);
        $username = $username[0];
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        if($stmt->execute()){
            $result = $stmt->get_result();
            $result = $result->fetch_assoc();
            $follower_id = $result['id'];

            $stmt = $conn->prepare("INSERT INTO followers (follower_id, following_id) VALUE (?, ?)");
            $stmt->bind_param('ii', $follower_id, $following_id);
            if($stmt->execute()){
                header("Location: /");
            }
        }
    }

?>
<?php

require_once __DIR__ . "/../config/config.php";
    function isValidUsername($username)
    {
        return preg_match('/^[a-zA-Z](?!.*[.]{2})[a-zA-Z0-9.]{2,29}(?<![._])$/', $username);
    }

    function getPostCount($user){
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM post WHERE username = ?");
        $stmt->bind_param('s', $user);
        if($stmt->execute()){
            $result = $stmt->get_result();
            return $result->num_rows;
        }
    }
    function getFollowersCount($user){
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM followers");
        $count = 0;
        if($stmt->execute()){
            $followers_Result = $stmt->get_result();
            if($followers_Result->num_rows > 0){
                $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
                $stmt->bind_param('s', $user);
                if($stmt->execute()){
                    $user_Result = $stmt->get_result();
                    if($user_Result->num_rows > 0){
                        while($user_Row = $user_Result->fetch_assoc()){
                            while($followers_row = $followers_Result->fetch_assoc()){
                                if($followers_row['following_id'] === $user_Row['id']){
                                    $count++;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $count;
    }
    function getFollowingCount($user){
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM followers");
        $count = 0;
        if($stmt->execute()){
            $followers_Result = $stmt->get_result();
            if($followers_Result->num_rows > 0){
                $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
                $stmt->bind_param('s', $user);
                if($stmt->execute()){
                    $user_Result = $stmt->get_result();
                    if($user_Result->num_rows > 0){
                        while($user_Row = $user_Result->fetch_assoc()){
                            while($followers_row = $followers_Result->fetch_assoc()){
                                if($followers_row['follower_id'] === $user_Row['id']){
                                    $count++;
                                }
                            }
                        }
                    }
                }
            }
        }
        return $count;
    }
?>
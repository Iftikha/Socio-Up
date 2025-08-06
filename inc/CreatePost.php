<?php

    require_once "../config/config.php";
    
    $conn = connectDB();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        if(isset($_FILES['post'])){
            $post = $_FILES['post'];
            $tmp_name = $post['tmp_name'];
            if(isset($_COOKIE['su_userid'])){

                $user_id = base64_decode($_COOKIE['su_userid']);
                $user_id = explode(':', $user_id, -1);
                $username = $user_id[0];
            }else{
                setcookie('err', "Please Login.", time() + 300, '/Login');
                header("Location: /Login");
                exit;
            }
            $type = mime_content_type($tmp_name);
            $type = explode('/', $type, 2);
            $type = $type[1];
            $allowed_fileTypes = ['jpeg', 'jpg', 'png', 'gif', 'webp'];
            if(in_array($type, $allowed_fileTypes)){                
                $filename = "IMG-" . date('ymdhs') . '.' . $type;
                $path = "../uploads/post/" . $filename;
                if(move_uploaded_file($tmp_name, $path)){
                    $caption = ($_POST['caption']) ? $_POST['caption'] : "";
                    $likes = 0; $comments = 0; $shares = 0; $saves = 0;
                    $stmt = $conn->prepare("INSERT INTO post (username, image, about, likes, comments, shares, saves) VALUE (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param('sssiiii', $username, $path, $caption, $likes, $comments, $shares, $saves);
                    if($stmt->execute()){
                        setcookie('prog', "Uploaded!", time() + 300, '/');
                        header("Location: /");
                        exit;
                    }else{
                        setcookie('err', "UNEXPECTED ERROR, PLEASE TRY AGAIN LATER!", time() + 300, '/Create/Post');
                        header("Location: /Create/Post");
                        exit;
                    }
                        
                }else{
                    setcookie('err', "Failed to upload file." , time() + 300, '/Create/Post');
                    header("Location: /Create/Post");
                    exit;
                }
            }else{
                setcookie('err', "Invalid File format.", time() + 300, "/Create/Post");
                header("Location: /Create/Post");
                exit;
            }

        }else{
            setcookie('err', "Please provide an image.", time() + 300, '/Create/Post');
            header("Location: /Create/Post");
            exit;
        }
    }

?>
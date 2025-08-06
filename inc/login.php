<?php

    require_once "../config/config.php";
    $conn = connectDB();

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $username = $_POST['username'];
        $password = $_POST['password'];
        if(!empty($username) && !empty($password)){
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? ");
            $stmt->bind_param('s', $username);
            if($stmt->execute()){
                $result = $stmt->get_result();
                $stmt->close();
                if($result->num_rows > 0){
                    $userFound = $result->fetch_assoc();
                    if(password_verify($password, $userFound['password'])){
                        $user = base64_encode($userFound['username'] . ':' . $userFound['email']);
                        setcookie('su_userid', $user, time() + 84000, '/');
                        setcookie('err', "" , time() - 300, '/Login');
                        header("Location: /");
                    }else{
                        setcookie('err', "Username or password is incorrect.", time() + 300, '/Login');
                        header("Location: /Login");
                        exit;
                    }
                }else{
                    setcookie('err', "User doesnot exists.", time() + 300, '/Login');
                    header("Location: /Login");
                    exit;
                }
            }else{
                setcookie('err', "UNEXPECTED ERROR OCCURED, PLEASE TRY AGAIN LATER!", time() + 300, '/Login');
                header("Location: /Login");
                exit;
            }
        }else{
            setcookie('err', "Please provide all fields.", time() + 300, '/Login');
            header("Location: /Login");
            exit;
        }
    }

?>
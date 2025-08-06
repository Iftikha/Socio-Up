<?php
require_once __DIR__ . '/../config/config.php'; // Make sure this path is correct and points to where connectDB() is defined
require_once __DIR__ . '/../inc/Function.php'; // Make sure this path is correct and points to where connectDB() is defined
$conn = connectDB();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $conPass = $_POST['conPass'];
    $pic = "../assets/images/default.png";
    $privacy = "public";
    if (!empty($email) && !empty($username) && !empty($password) && !empty($conPass)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                setcookie('err', "Email already in use.", time() + 300, '/Signup');
                header("Location: /Signup");
                exit;
            } else {
                $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
                $stmt->bind_param('s', $username);
                if ($stmt->execute()) {
                    $result = $stmt->get_result();
                    if ($result->num_rows > 0) {
                        setcookie('err', "Username not available.", time() + 300, '/Signup');
                        header("Location: /Signup");
                        exit;
                    } else {
                        if (isValidUsername($username)) {
                            if ($password === $conPass) {
                                $stmt = $conn->prepare("INSERT INTO users (email, username, password, profilepic, privacy) VALUE (?, ?, ?, ?, ?)");
                                $password = password_hash($password, PASSWORD_DEFAULT);
                                $stmt->bind_param('sssss', $email, $username, $password, $pic, $privacy);
                                if ($stmt->execute()) {
                                    $uid = base64_encode($username . ":" . $email);
                                    setcookie("su_userid", $uid, time() + 84000, '/');
                                    setcookie("err", "", time() - 84000, '/Signup');
                                    header("Location: /");
                                } else {
                                    setcookie('err', "UNEXPECTED SERVER ERROR. TRY AGAIN LATER!", time() + 300, '/Signup');
                                    header("Location: /Signup");
                                }
                            } else {
                                setcookie('err', "Password doesnot matched.", time() + 300, '/Singup');
                                header("Location: /Signup");
                                exit;
                            }
                        } else {
                            setcookie('err', "Username not allowed: '$username'", time() + 300, '/Signup');
                            header("Location: /Signup");
                            exit;
                        }
                    }
                }
            }
        } else {
            setcookie('err', "UNEXPECTED SERVER ERROR. TRY AGAIN LATER!", time() + 300, '/Signup');
            header("Location: /Signup");
            exit;
        }
    } else {
        setcookie('err', "Please provide all fields.", time() + 300, '/');
        header("Location: /Signup");
        exit;
    }
}
?>
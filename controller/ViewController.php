<?php
        function viewHomePage(){
            include __DIR__ . "/../view/Home.php";
        }

        function viewSignupPage(){
            include __DIR__ . "/../view/Signup.php";
        }

        function viewLoginPage(){
            include __DIR__ . "/../view/Login.php";
        }
        function viewCreatePostPage(){
            include __DIR__ . "/../view/CreatePost.php";
        }
        function viewInboxPage(){
            include __DIR__ . "/../view/Inbox.php";
        }
        function viewUserProfilePage($id){
            include __DIR__ . "/../view/Profile.php";
            // viewProfile($id);
        }
        function viewNotificationPage(){
            include __DIR__ . "/../view/Notification.php";
        }
?>
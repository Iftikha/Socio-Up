<?php
    use Bramus\Router\Router;
    $router = new Router();
    $router->get('/', function (){
        viewHomePage();
    });
    $router->get('/Signup', function (){
        viewSignupPage();
    });
    $router->get('/Login', function(){
        viewLoginPage();
    });
    $router->get('/Create/Post', function (){
        viewCreatePostPage();
    });
    $router->get('/Inbox', function(){
        viewInboxPage();
    });
    $router->get('/Profile/{id}', function($id){
        viewUserProfilePage($id);
    });
    $router->get('/Notification', function (){
        viewNotificationPage();
    });
    $router->run();
?>
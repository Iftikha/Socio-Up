<?php
    class User{
        public $id;
        public $username;
        public $email;
        public $profilepic;
        public $about;
        public $privacy;

        public function __construct(){}
        public function setUserdata($id, $username, $email, $profilepic, $about, $privacy){
            $this->id = $id;
            $this->username = $username;
            $this->email = $email;
            $this->profilepic = $profilepic;
            $this->about = $about;
            $this->privacy = $privacy;
        }
         public function setDP(){
            if($this->profilepic === "../assets/images/default.png"){
                $this->profilepic = "../assets/images/default_124.png";
            }
            return $this->profilepic;
         }

         public function checkSelf($su_id){
            if($this->username === $su_id){
                return true;
            }
            return false;
         }
    }
?>
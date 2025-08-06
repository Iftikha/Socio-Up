<?php
require_once(__DIR__ . "/../config/config.php");
function displayNavBarSM(){
    $conn = connectDB();
    if(isset($_COOKIE['su_userid'])){
        $user_id = base64_decode($_COOKIE['su_userid']);
        $user_id = explode(':', $user_id, -1);
        $username = $user_id[0];
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        if($stmt->execute()){
            $result = $stmt->get_result();
            if($result->num_rows > 0){
                $row = $result->fetch_assoc();
                echo "<section class='navBar SmallNavBar'>
    <div class='logo'>
        <img src='../assets/images/logo.png' alt=''>
    </div>
    <div class='nav-links'>

        <!-- HOME LINK -->

        <div class='nav-link'>
            <a href='/' class='link'>
                <svg class='nav-icon' viewBox='0 0 24 24' fill='currentColor'>
                    <path d='M9.005 16.545a2.997 2.997 0 012.997-2.997A2.997 2.997 0 0115 16.545V22h7V12.5L12 3 2 12.5V22h7.005z' fill='none' stroke='currentColor' stroke-linejoin='round' stroke-width='2'/>
                </svg>
                <!-- <span class='nav-text'>Home</span> -->
            </a>
        </div>

        <!-- MESSAGES LINK -->

        <div class='nav-link'>
            <a href='/Inbox' class='link'>
                <svg class='nav-icon' viewBox='0 0 24 24' fill='currentColor'>
                    <line fill='none' stroke='currentColor' stroke-linejoin='round' stroke-width='2' x1='22' x2='9.218' y1='3' y2='10.083'/>
                    <polygon fill='none' points='11.698 20.334 22 3.001 2 3.001 9.218 10.084 11.698 20.334' stroke='currentColor' stroke-linejoin='round' stroke-width='2'/>
                </svg>
                <!-- <span class='nav-text'>Inbox</span> -->
            </a>
        </div>

        <!-- NOTIFICATION LINK -->

        <div class='nav-link'>
            <a href='/Notification' class='link'>
                <svg class='nav-icon' viewBox='0 0 24 24' fill='currentColor'>
                    <path d='M16.792 3.904A4.989 4.989 0 0121.5 9.122c0 3.072-2.652 4.959-5.197 7.222-2.512 2.243-3.865 3.469-4.303 3.752-.477-.309-2.143-1.823-4.303-3.752C5.141 14.072 2.5 12.167 2.5 9.122a4.989 4.989 0 014.708-5.218 4.21 4.21 0 013.675 1.941c.84 1.175.98 1.763 1.12 1.763s.278-.588 1.11-1.766a4.17 4.17 0 013.679-1.938z' fill='none' stroke='currentColor' stroke-width='2'/>
                </svg>
                <!-- <span class='nav-text'>Notifications</span> -->
            </a>
        </div>

        <!-- CREATE LINK -->

        <div class='nav-link'>
            <a href='/Create/Post' class='link'>
                <svg class='nav-icon' viewBox='0 0 24 24' fill='currentColor'>
                    <path d='M2 12v3.45c0 2.849.698 4.005 1.606 4.944.94.909 2.098 1.608 4.946 1.608h6.896c2.848 0 4.006-.7 4.946-1.608C21.302 19.455 22 18.3 22 15.45V8.552c0-2.849-.698-4.006-1.606-4.945C19.454.698 18.296 0 15.448 0H8.552c-2.848 0-4.006.698-4.946 1.607C2.698 2.546 2 3.703 2 8.552z' fill='none' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round' stroke-width='2'/>
                    <line fill='none' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' x1='6.545' x2='17.455' y1='12.001' y2='12.001'/>
                    <line fill='none' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' x1='12.003' x2='12.003' y1='6.545' y2='17.455'/>
                </svg>
                <!-- <span class='nav-text'>Create</span> -->
            </a>
        </div>
        <div class='nav-link'>
            <a href='/Profile/". $row['id'] ."' class='link'>
                <div class='profile-pic'><img class='profilePic' src='". $row['profilepic'] ."'/></div>
                <!-- <span class='nav-text'>Profile</span> -->
            </a>
        </div>
    </div>
    <div class='nav-link'>
        <a href='' class='link'>
                <svg class='nav-icon' viewBox='0 0 24 24' fill='currentColor'>
                    <line x1='4' x2='20' y1='12' y2='12' fill='none' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round' stroke-width='2'/>
                    <line x1='4' x2='20' y1='6' y2='6' fill='none' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round' stroke-width='2'/>
                    <line x1='4' x2='20' y1='18' y2='18' fill='none' stroke='currentColor' stroke-linecap='round' stroke-linejoin='round' stroke-width='2'/>
                </svg>
                <!-- <span class='nav-text'>More</span> -->
            </a>
    </div>
</section>";
            }
        }

    }

}
?>


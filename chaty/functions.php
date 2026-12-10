<?php
function logout(){
    $_SESSION['username'] = null;
    header(location:'index.php');
}
?>
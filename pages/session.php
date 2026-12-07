<?php

@session_start();
if(time()>$_SESSION['expire']){ //if the page is inactive for 30 minutes
    @session_destroy(); // destroy session. 
}else {        
	$_SESSION['expire'] =time()+10800; // update 'login_time' to the last time a page containing this code was accessed.
}

if(!isset($_SESSION['wishlist'])){
    $_SESSION['wishlist']='';
}

?>
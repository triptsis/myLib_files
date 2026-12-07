<?php
session_start();

include '../classes/class.php';
$useri=new User();
if(isset($_POST['username']) ){
	if($_SESSION['logincounter']>=3){
		$useri->message('Αδύνατη πρόσβαση','alert');
		$_SESSION['logintimeout']=1;
		exit();
	}
	$username=$useri->clean($_POST['username']);
	$password=$useri->clean($_POST['password']);
	if($_POST['token']!==APP_DOMAIN){
		$useri->message('Αδύνατη πρόσβαση','alert');
		$_SESSION['logintimeout']=1;
		exit();
	}
	if($username=='admin'){	
		$password=sha1($password);
		$stmt=$pdo->prepare("SELECT * FROM `admins` WHERE `password`=?");	
		$stmt->execute([$password]);
		$result=$stmt->fetchAll();
		if(count($result)>0){
			$_SESSION['library_admin']="admin";
			$_SESSION['expire'] =time()+3600;
			echo "admin";
		}else {
			$useri->message('Λάθος όνομα χρήστη ή κωδικός','alert');
			$_SESSION['logincounter']++;
			return;
		}
	}else{
		$stmt=$pdo->prepare("SELECT * FROM `users` WHERE `email`=? AND `userid`=? AND `status`='active'");	
		$stmt->execute([$username, $password]);
		$isuser=$stmt->fetchAll();	
		if(count($isuser)>0){
            foreach($isuser as $row){
                $_SESSION['member_lfname']=$row['lname'].' '.$row['fname'];
                $_SESSION['member_email']=$row['email'];
			    $_SESSION['member_userid']=$row['userid'];
            }	
			$_SESSION['expire'] =time()+3600;
			//check for member saved wish list
			$wishlist=$pdo->query("SELECT `list` FROM `wish` WHERE `email`='$_SESSION[member_email]'")->fetch();
			if($wishlist){
				$_SESSION['wishlist']=$wishlist['list'];
			}
			echo "member";
		}else{
			$useri->message('Λάθος όνομα χρήστη ή κωδικός','alert');
			$_SESSION['logincounter']++;
			return;
		}
	}
}
if(isset($_SESSION['library_admin'])){

	if($_POST['method']=='changepassword'){
		$newpassword=$useri->clean($_POST['newpassword']);
		$newpassword=sha1($newpassword);
		$oldpassword=$useri->clean($_POST['oldpassword']);
		$oldpassword=sha1($oldpassword);
		$ispassword=$pdo->query("SELECT * FROM `admins` WHERE `password`='$oldpassword' AND `adminid`=1")->fetch();
		if(!$ispassword){
			$useri->message('Λάθος κωδικός διαχειριστή','alert');
			exit();
		}
		$updatepass=$useri->exec("UPDATE `admins` SET `password`='$newpassword' WHERE `password`='$oldpassword' AND `adminid`=1");
		if($updatepass){
			$useri->message('Επιτυχής αλλαγή του κωδικού','success');
		}else{
			$useri->message('Ενεπιτυχής αλλαγή του κωδικού','alert');
		}
		exit();
	}

	if($_POST['method']=='resetpassword'){
		$resetpass=$useri->exec("UPDATE `admins` SET `password`='d033e22ae348aeb5660fc2140aec35850c4da997' WHERE `adminid`=1");
		if($resetpass){
			$useri->message('Επιτυχής επαναφορά του κωδικού στις αρχικές ρυθμίσεις','success');
		}else{
			$useri->message('Αδύνατη επαναφορά του κωδικού','alert');
		}
		exit();
	}
}

if($_POST['logout']==1 ){
	unset($_SESSION['library_admin']);
	unset($_SESSION['member_userid']);
	unset($_SESSION['member_email']);
	unset($_SESSION['member_lfname']);
	unset($_SESSION['logincounter']);
	unset($_SESSION['token']);
	echo "logout";
}
?>

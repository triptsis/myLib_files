<?php
session_start();
include '../classes/class.php';
$page=new Page();

if(isset($_POST['mailname'])){
	$mailname=$page->clean($_POST['mailname']);
	$mailemail=$page->clean($_POST['mailemail']);
	$message=str_replace("\n","<br>",$_POST['mailmessage']);
	
	include('../classes/config.mail.php');

	$mail->Subject = $mailname.'-'.$mailemail;
	$mail->Body= $message;
	//look for email address in db	
	try {
		$adminResults=$pdo->query("SELECT `adminEmail` FROM `admins` WHERE `adminid`=1")->fetch();
		if($adminResults['adminEmail']==NULL || $adminResults['adminEmail']==''){
			$adminEmail=MAIL_ADMIN;
		}else{
			$adminEmail=$adminResults['adminEmail'];
		}
	} catch (Throwable $th) {
		$adminEmail=MAIL_ADMIN;
	}
	

	$mail->addAddress($adminEmail); 
	if(!$mail->send()) {
    	$page->message('Το μήνυμά σας δεν στάλθηκε','alert');
	} else {
   	 $page->message('Το μήνυμά σας εστάλη. Ευχαριστούμε.','success');
	}
}
?> 



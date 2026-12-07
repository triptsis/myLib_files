<?php
session_start();
if(time()>$_SESSION['expire']){ //if the page is inactive for 30 minutes
    session_destroy(); // destroy session. 
}else {        
	$_SESSION['expire'] =time()+3600; // update 'login_time' to the last time a page containing this code was accessed.
}

include '../classes/class.php';
$useri=new User();
$loani=new Loan();
$booki=new Book();
$page=new Page();

$intro_date=date('d-m-Y');
//user registration years
$years=$pdo->query("SELECT `userYears` FROM `admins` WHERE `adminid`=1")->fetch();
$end_date=date('d-m-Y', strtotime($intro_date. ' +'.$years['userYears'].' years'));

$user=array_map(array($useri,'clean'),$_POST);

//Open MEMBER Dialog by guest for registration
if($_POST['method']=='memberdialog'){
	//check for member registration
	$registration=$useri->linkQuery("SELECT `userRegistration` FROM `admins` WHERE `adminid`=1");
	$rowRegi=$registration->fetch_assoc();
	if($rowRegi['userRegistration']=='no'){
		$useri->message('Η εγγραφή μέλους είναι απενεργοποιημένη από τον διαχειριστή','alert');
		exit();
	}// END CHECK
	
	$userid=$_POST['userid'];
	$useri->userDialog($userid);
	exit();
}
//NEW MEMBER BY MEMBER
if($_POST['method']=='newmember' ){
	if($_POST['token']!==APP_DOMAIN){
		$useri->message('Αδύνατη εισαγωγή μέλους','alert');
		exit();
	}
	if (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
		$useri->message("Παρακαλώ συμπληρώστε σωστό email","alert");
		exit();
	}
	$status="inactive"; 
	
	$newmember=$pdo->prepare("INSERT INTO `users` (`at`, `lname`, `fname`, `fathers_name`, `date_birth`, `address`, `city`, `tk`, `country`, `tel`, `mobile`, `email`, `intro_date`, `end_date`, `cat_user`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '$intro_date', '$end_date', ?, '$status')");
	$newmember->execute([$user['at'], $user['lname'], $user['fname'], $user['fathers_name'], $user['date_birth'], $user['address'], $user['city'], $user['tk'], $user['country'], $user['tel'], $user['mobile'], $user['email'], $user['cat_user']]);
	$userid=$pdo->lastInsertId();
	if($userid>0){
		$useri->message('Επιτυχής αίτηση του '.$user['lname'].' '.$user['fname'].', θα σας σταλεί email ενεργοποίησης της συνδρομής σας','success');

		// Send email activation to user
		$domain=APP_DOMAIN;
		$school=APP_SCHOOL;
		$color=APP_COLOR;
		$message=<<<MAIL
		<meta charset="UTF-8"><link href="https://fonts.googleapis.com/css?family=Chewy|Permanent+Marker" rel="stylesheet">
		<div style="margin:10px;text-align:center;" >
		<a href="$domain" style="text-decoration:none;color:$color;" onmouseover="this.style.color='#cccccc';" onmouseout="this.style.color='$color';">
		<span style="font-size:40px;font-family: Chewy, cursive;font-weight:normal;" >myLib</span>
		<br><span style="font-size: 14px;font-weight:bold;" >Σχολική Βιβλιοθήκη</span></a>

		<p>Κάντε κλικ στον παρακάτω σύνδεσμο ενεργοποίησης του λογαριασμού σας στη Βιβλιοθήκη $school:</p>
		<a href="$domain/members?token=$user[email]&lname=$user[lname]&fname=$user[fname]" target="_blank">Ενεργοποιήστε πατώντας εδώ</a>
		<p>Διεύθυνση Βιβλιοθήκης $school: <a href="$domain" target="_blank">$domain</a></p>
		<p>Στοιχεία σύνδεσης:<br><b>Username:</b> $user[email] <br><b>Password:</b> $userid</p>
		Ευχαριστούμε
		<p>myLib Διαχείριση βιβλιοθήκης</p>
MAIL;
		$subject = "Ενεργοποίηση του λογαριασμού σας στη Βιβλιοθήκη ".$school;
		try {
			$useri->Email($subject,$message,$user['email']);
		} catch (Throwable $th) {
			$useri->message('Το μήνυμα ενεργοποίησης δεν στάλθηκε, επικοινωνήστε με τη βιβλιοθήκη','alert');
		}
	}else{
		$useri->message('Αδύνατη εισαγωγή του '.$user['lname'].' '.$user['fname'],'alert');
	}
	exit();		
}//END NEW MEMBER

//RESET PASSWORD BY MEMBER
if($_POST['method']=='resetpassword'){
	if($_POST['token']!==APP_DOMAIN){
		$useri->message('Αδύνατη επαναφορά κωδικού','alert');
		exit();
	}
	$useri->resetPassword($user['email']);
	exit();
}//RESET PASSWORD MEMBER


//SESSION ADMIN
if(isset($_SESSION['library_admin'])){ 

//SEARCH USER
if($_POST['method']=='searchuser'){
	if(isset($_GET['status'])){
		$status=$_GET['status'];
		$result=$pdo->query("SELECT * FROM `users` WHERE `status`='$status'")->fetchAll();
		$useri->usertable($result);
		exit();	
	}

	if($user['seekoperator']=='all'){
		$result=$pdo->query("SELECT * FROM `users`")->fetchAll();
		if(isset($_POST['columns'])){
			$useri->printUser($result,$_POST['columns']);
			exit();
		}
		$useri->usertable($result);
		exit();
	}
	if($user['seekoperator']=='loanstory'){
		if($user['seekuserid']!=''){
			$booki->myBooks($user['seekuserid']);
			exit();
		}else{
			$booki->message("Αναζήτηση μόνο με 'Userid' στο Ιστορικό δανεισμών","alert");
			exit();
		}
	}
	if($user['seekoperator']=='active'){
		$result=$pdo->query("SELECT * FROM `users` WHERE `status`='active'")->fetchAll();
		if(isset($_POST['columns'])){
			$useri->printUser($result,$_POST['columns']);
			exit();
		}
		$useri->usertable($result);
		exit();
	}
	if($user['seekoperator']=='inactive'){
		$result=$pdo->query("SELECT * FROM `users` WHERE `status`='inactive'")->fetchAll();
		if(isset($_POST['columns'])){
			$useri->printUser($result,$_POST['columns']);		
			exit();
		}
		$useri->usertable($result);
		exit();
	}
	if($user['seekoperator']=='timeout'){
		$result=$pdo->query("SELECT * FROM `users` WHERE `status`='timeout'")->fetchAll();
		if(isset($_POST['columns'])){
			$useri->selectUser($result,$_POST['columns']);
			exit();
		}
		$useri->usertable($result);
		exit();
	}
	$params=[];
	$query="SELECT * FROM `users` WHERE ";
	if(!$user['seekuserid']==''){
		$query.="userid=?";
		$query.=" $user[seekoperator] ";
		$params[]=$user['seekuserid'];
	}
	if(!$user['seekat']==''){
		$query.="at=?";
		$query.=" $user[seekoperator] ";
		$params[]=$user['seekat'];
	}	
	if(!$user['seeklname']==''){
		$query.="lname LIKE ?";
		$query.=" $user[seekoperator] ";
		$params[]='%'.$user['seeklname'].'%';
	}
	if(!$user['seekfname']==''){
		$query.="fname LIKE ?";
		$query.=" $user[seekoperator] ";
		$params[]='%'.$user['seekfname'].'%';
	}
	if(!$user['seekcat_user']==''){
		$query.="cat_user=?";
		$query.=" $user[seekoperator] ";
		$params[]=$user['seekcat_user'];
	}
	$query=rtrim($query," $user[seekoperator] ");
	$query.=" ORDER BY `userid` ASC";


	$stmt=$pdo->prepare($query);
	$stmt->execute($params);
	$result=$stmt->fetchAll();
	if(isset($_POST['columns'])){
		$useri->printUser($result,$_POST['columns']);
		exit();
	}
	$useri->usertable($result);
	exit();		
} //END SEARCH USER

if($_POST['method']=='userdialog'){
	$useri->userDialog($user['userid'],1);
	exit();
}

//UPDATE USER
if($_POST['method']=='updateuser'){ 
	$updateuser=$pdo->prepare("UPDATE `users` SET `at`=?, `lname`=?, `fname`=?, `fathers_name`=?, `date_birth`=?, `address`=?, `city`=?, `tk`=?, `country`=?, `tel`=?, `mobile`=?, `email`=?, `intro_date`='$intro_date', `end_date`='$end_date', `cat_user`=? , `status`=? WHERE `userid`=? ");
	$updateuser->execute([$user['at'], $user['lname'], $user['fname'], $user['fathers_name'], $user['date_birth'], $user['address'], $user['city'], $user['tk'], $user['country'], $user['tel'], $user['mobile'], $user['email'], $user['cat_user'], $user['status'], $user['userid']]);
	if($updateuser){
		$useri->message('Επιτυχής τροποποίηση του '.$user['lname'].' '. $user['fname'],'success');
		$useri->selectUser("SELECT * FROM users WHERE userid='$user[userid]'");
	}else{
		$useri->message('Αδύνατη η τροποποίηση του '.$user['lname'].' '.$user['fname'],'alert');
	}
	exit();			
} //END UPDATE USER

//DELETE USER
if($_POST['method']=='deleteuser'){
	//check if has loan
	$hasLoan=$pdo->prepare("SELECT `loanid` FROM loans WHERE `userid`=?");
	$hasLoan->execute([$user['deleteuserid']]);
	$result=$hasLoan->fetchAll();
	if(count($result)>0){
		$useri->message('Αδύνατη διαγραφή του χρήστη με userid '.$user['deleteuserid'].' έχει δανεισμό','alert');
	}else{
		$deleteuser=$pdo->prepare("DELETE FROM users WHERE `userid`=? LIMIT 1");
		$deleteuser->execute([$user['deleteuserid']]);
		if($deleteuser->rowCount()>0){
			$useri->message('Επιτυχής διαγραφή του χρήστη με userid '.$user['deleteuserid'],'success');
		}else{
			$useri->message('Αδύνατη διαγραφή του χρήστη με userid '.$user['deleteuserid'],'alert');
		}
	}
	exit();	
} //END DELETE USER

//USER PREVIEW
if($_POST['method']=='userpreview'){
	$useri->userpreview($user['userid']);
	exit();
} //END USER PREVIEW

//ONCHANGE USER return lname fname
if($_POST['method']=='onchange'){
	$useri->onchange($user['userid']);
	exit();		
}//END ONCHANGE

//NEW USER
if($_POST['method']=='newuser'){
	$status="active";
	$newuser=$pdo->prepare("INSERT INTO `users` (`at`, `lname`, `fname`, `fathers_name`, `date_birth`, `address`, `city`, `tk`, `country`, `tel`, `mobile`, `email`, `intro_date`, `end_date`, `cat_user`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '$intro_date', '$end_date', ?, '$status')");
	$newuser->execute([$user['at'], $user['lname'], $user['fname'], $user['fathers_name'], $user['date_birth'], $user['address'], $user['city'], $user['tk'], $user['country'], $user['tel'], $user['mobile'], $user['email'], $user['cat_user']]);
	$userid=$pdo->lastInsertId();
	if($userid){
		$useri->message('Επιτυχής εισαγωγή του '.$user['lname'].' '.$user['fname'].'<br>Στοιχεία σύνδεσης:<b>Username:</b> '.$user['email'].' <b>Password:</b> '.$userid,'success');
		$useri->selectUser("SELECT * FROM users WHERE `userid`=$userid");
		// Send email to user with login info
		$domain=APP_DOMAIN;
		$school=APP_SCHOOL;
		$color=APP_COLOR;
		$message=<<<MAIL
		<meta charset="UTF-8"><link href="https://fonts.googleapis.com/css?family=Chewy|Permanent+Marker" rel="stylesheet">
		<div style="margin:10px;text-align:center;" >
		<a href="$domain" style="text-decoration:none;color:$color;" onmouseover="this.style.color='#cccccc';" onmouseout="this.style.color='$color';">
		<span style="font-size:40px;font-family: Chewy, cursive;font-weight:normal;" >myLib</span>
		<br><span style="font-size: 14px;font-weight:bold;" >Σχολική Βιβλιοθήκη</span></a>

		<p>Διεύθυνση Βιβλιοθήκης $school: <a href="$domain" target="_blank">$domain</a></p>				
		<p>Στοιχεία σύνδεσης:<br><b>Username:</b> $user[email] <br><b>Password:</b> $userid</p>
		Ευχαριστούμε
		<p>myLib Διαχείριση βιβλιοθήκης</p>
MAIL;
		$subject = "Στοιχεία σύνδεσης του λογαριασμού σας στη Βιβλιοθήκη ".$school;
		if(!$useri->Email($subject,$message,$user['email'])) {
			$useri->message('Το μήνυμα με τα στοιχεία συνδεσης δεν στάλθηκε','alert');
			exit();
		}
	}else{
		$useri->message('Αδύνατη εισαγωγή του '.$user['lname'].' '.$user['fname'],'alert');
	}
	exit();	
}//END NEW USER 

//SMS SEND
if($_POST['method']=='sendsms'){
	$message=str_replace("\n","<br>",$_POST['message']);
	$color=APP_COLOR;
	$message='<div style="font-family: Chewy, cursive;font-weight: normal;color:'.$color.';font-size: 40px;">myLib</div><br>'.$message.'<p style="font-weight: bold;font-style:italic;">myLib Διαχείριση Βιβλιοθήκης</p>';
	$page->sendEmail($user['subject'],$message,$user['recipient']);
	exit();
}

//Newsletter 
if($_POST['method']=='newsletter'){
	$message=str_replace("\n","<br>",$_POST['message']);
	$message='<div style="font-family: Chewy, cursive;font-weight: normal;color:'.APP_COLOR.';font-size: 40px;">myLib</div><br>'.$message;
	$message.='<p style="font-weight: bold;font-style:italic;">myLib Διαχείριση Βιβλιοθήκης</p> <p><a href="'.APP_DOMAIN.'" target="_blank">'.APP_SCHOOL.'</a></p>';
	$response=[];
	$count=0;
	$useridArr=[];
	$subject=$user['subject'];
	
	include '../classes/config.mail.php';
	$mail->Subject = $subject;
	$mail->Body    = $message;
	
	switch ($user['letterList']) {
		case "all":
			$result=$pdo->query("SELECT `userid`, `email` FROM `users`")->fetchAll();
			foreach($result as $row){
				$mail->addAddress($row['email']);
				if($mail->send()){
					$mail->ClearAllRecipients();
					$count+=1;
				}else{
					$mail->ClearAllRecipients();
					array_push($useridArr,$row['userid']);
				}
			}
			break;
		case "toUser":
			$result=$pdo->query("SELECT `userid`, `email` FROM `users` WHERE `userid` IN ($_POST[userid])")->fetchAll();
			foreach($result as $row){
				$mail->addAddress($row['email']);
				if($mail->send()){
					$mail->ClearAllRecipients();
					$count+=1;
				}else{
					$mail->ClearAllRecipients();
					array_push($useridArr,$row['userid']);
				}
			}
			break;
		case "expireLoan":
			$result=$pdo->query("SELECT DISTINCT `userid` FROM `loans` WHERE `status`='timeout'")->fetchAll();
			foreach($result as $val){
				$row=$pdo->query("SELECT `userid`, `email` FROM `users` WHERE `userid`=$val[userid]")->fetch();
				$mail->addAddress($row['email']);
				if($mail->send()){
					$mail->ClearAllRecipients();
					$count+=1;
				}else{
					$mail->ClearAllRecipients();
					array_push($useridArr,$row['userid']);
				}		
			}
			break;
		case "allLoans":
			$result=$pdo->query("SELECT DISTINCT `userid` FROM `loans`")->fetchAll();
			foreach($result as $val){
				$row=$pdo->query("SELECT `userid`, `email` FROM `users` WHERE `userid`=$val[userid]")->fetch();
				$mail->addAddress($row['email']);
				if($mail->send()){
					$mail->ClearAllRecipients();
					$count+=1;
				}else{
					$mail->ClearAllRecipients();
					array_push($useridArr,$row['userid']);
				}
			}
			break;
		case "teachers":
			$result=$pdo->query("SELECT `userid`, `email` FROM `users` WHERE `cat_user`='Εργαζόμενος'")->fetchAll();
			foreach($result as $row){
				$mail->addAddress($row['email']);
				if($mail->send()){
					$mail->ClearAllRecipients();
					$count+=1;
				}else{
					$mail->ClearAllRecipients();
					array_push($useridArr,$row['userid']);
				}
			}
			break;
		case "students":
			$result=$pdo->query("SELECT `userid`, `email` FROM `users` WHERE `cat_user`='Μαθητής'")->fetchAll();
			foreach($result as $row){
				$mail->addAddress($row['email']);
				if($mail->send()){
					$mail->ClearAllRecipients();
					$count+=1;
				}else{
					$mail->ClearAllRecipients();
					array_push($useridArr,$row['userid']);
				}
			}
			break;
		case "simpleUsers":
			$result=$pdo->query("SELECT `userid`, `email` FROM `users` WHERE `cat_user`='Μέλος'")->fetchAll();
			foreach($result as $row){
				$mail->addAddress($row['email']);
				if($mail->send()){
					$mail->ClearAllRecipients();
					$count+=1;
				}else{
					$mail->ClearAllRecipients();
					array_push($useridArr,$row['userid']);
				}
			}
			break;
	}
	if(count($useridArr)>0){
		$response=['status'=>true, 'msg'=>'<div class="success">Το μήνυμα στάλθηκε σε '.$count.' μέλη</div> <div class="alert">Το μήνυμα δεν στάλθηκε στα μέλη με Userid: '.implode(",",$useridArr).'</div>'];
	}else{
		$response=['status'=>true, 'msg'=>'<div class="success">Το μήνυμα στάλθηκε σε '.$count.' μέλη</div>'];
	}
	echo json_encode($response);
	exit();
}

//ADD COMMENT
if($_POST['method']=='addComment'){ 
	$addComment=$pdo->prepare("UPDATE `users` SET `comments`=? WHERE `userid`=? ");
	$addComment->execute([$user['comment'], $user['userid']]);
	if($addComment){
		$useri->message('Επιτυχής εισαγωγή παρατήρησης για το μέλος με UserID: ('.$user['userid'].')','success');
		$useri->selectUser("SELECT * FROM users WHERE userid='$user[userid]'");
	}else{
		$useri->message('Αδύνατη η εισαγωγή παρατήρησης για το μέλος με UserID: ('.$user['userid'].')','alert');
	}
	exit();			
} //END ADD COMMENT

//DELETE Group Users
if($_POST['method']=='deleteGroupUsers'){ 
	$deleteList=explode(",",$_POST['deleteList']);
	$deleteUserStmt=$pdo->prepare("DELETE FROM `users` WHERE `userid`=? LIMIT 1");
	$notDeletedArr=[];
	$hasLoanStmt=$pdo->prepare("SELECT `loanid` FROM loans WHERE `userid`=?");
	
	foreach($deleteList as $userid){
		//check for loan
		$hasLoanStmt->execute([$userid]);
		if($hasLoanStmt->rowCount()>0){
			$notDeletedArr[]=$userid;
		}else{
			//delete user
			$deleteUserStmt->execute([(int)$userid]);
			if($deleteUserStmt->rowCount()==0){
				$notDeletedArr[]=$userid;
			}
		}
	}
	if(count($notDeletedArr)>0){
		$response=['status'=>false, 'msg'=>'<div class="alert">Τα μέλη με Userid: '.implode(",",$notDeletedArr).' ΔΕΝ διαγράφηκαν επείδη έχουν δανεισμό ή μη ομαλής λειτουργίας του συστήματος.</div>'];
	}else{
		$response=['status'=>true, 'msg'=>'<div class="success">Όλα τα μέλη διαγράφηκαν.</div>'];
	}
	echo json_encode($response);
	exit();			
} //END ADD COMMENT

}else{
	$page->loginTimeout();
} 
//END SESSION LIBRARY ADMIN
?>


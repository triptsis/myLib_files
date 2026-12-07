<?php
session_start();
if(time()>$_SESSION['expire']){ //if the page is inactive for 30 minutes
    session_destroy(); // destroy session. 
}else {        
	$_SESSION['expire'] =time()+3600; // update 'login_time' to the last time a page containing this code was accessed.
}

if(isset($_SESSION['library_admin'])){

include '../classes/class.php';
$loani=new Loan();
$useri=new User();
$booki=new Book(); 
$page=new Page();

//SEARCH LOAN
if($_POST['method']=='searchloan'){
	$seekloanid=$loani->clean($_POST['seekloanid']);
	$seekuserid=$loani->clean($_POST['seekuserid']);
	$seekbarcode=$loani->clean($_POST['seekbarcode']);
	$seeklfname=$loani->clean($_POST['seeklfname']);
	$seekloanstatus=$loani->clean($_POST['seekloanstatus']);
	$seekoperator=$loani->clean($_POST['seekoperator']);
	$seekdate_loan=$loani->clean($_POST['seekdate_loan']);		
	
	$params=[];
	$query="SELECT * FROM loans WHERE ";
	if(!$seekloanid==''){
		$query.="loanid=?";
		$query.=" $seekoperator ";
		$params[]=$seekloanid;
	}
	if(!$seekuserid==''){
		$query.="userid=?";
		$query.=" $seekoperator ";
		$params[]=$seekuserid;
	}	
	if(!$seekbarcode==''){
		$query.="(barcode1=? OR barcode2=? OR barcode3=? OR barcode4=?)";
		$query.=" $seekoperator "; 
		$params[]=$seekbarcode;
		$params[]=$seekbarcode;
		$params[]=$seekbarcode;
		$params[]=$seekbarcode;
	}
	if(!$seeklfname==''){
		$query.="lfname LIKE ?";
		$query.=" $seekoperator ";
		$params[]='%'.$seeklfname.'%';
	}
	
	if(!$seekdate_loan==''){
		$query.="start_date=?";
		$query.=" $seekoperator ";
		$params[]=$seekdate_loan;
	}

	if($seekloanstatus!='all'){
		$query.="status=?";
		$params[]=$seekloanstatus;
	}else{
		$query.="status in ('active','timeout')";
	}

	$query.=" ORDER BY loanid ASC";
	$stmt=$pdo->prepare($query);
	$stmt->execute($params);
	$result=$stmt->fetchAll();
	if(isset($_POST['print'])){
		$loani->printLoan($result);
		exit();
	}
	$loani->loantable($result);
	exit();
}//END SEARCH LOAN

if($_POST['method']=='loandialog'){
	$loanid=$_POST['loanid'];
	$userid=$_POST['userid'];
	
	$oldloan=$pdo->query("SELECT * FROM `loans` WHERE `loanid`='$loanid'")->fetch();
	if($oldloan) {
		$flag="updateloan";
		if($oldloan['barcode1']!=''){
			$book1='<p><label>Βιβλίο:</label> <span>('.$oldloan['barcode1'].') '.$oldloan['title1'].'</span></p>';
		}
		if($oldloan['barcode2']!=''){
			$book2='<p><label>Βιβλίο:</label> <span>('.$oldloan['barcode2'].') '.$oldloan['title2'].'</span></p>';
		}
		if($oldloan['barcode3']!=''){
			$book3='<p><label>Βιβλίο:</label> <span>('.$oldloan['barcode3'].') '.$oldloan['title3'].'</span></p>';
		}
		if($oldloan['barcode4']!=''){
			$book4='<p><label>Βιβλίο:</label> <span>('.$oldloan['barcode4'].') '.$oldloan['title4'].'</span></p>';
		}
		if($oldloan['details']!=''){
			$details='<p><label>Παρ/σεις:</label> '.$oldloan['details'].'</p>';
		}
	}else{
		$flag="newloan";
	}
	echo '<div id="loanerror"></div>';
	if($flag=='updateloan'){
		$loani->message('Για ανανέωση βιβλίου συμπληρώστε ξανά το barcode','infoalert',true);
		echo <<<UPDATE
		<p><label>Δανεισμός:</label> <span style="color:red" id="loanid">$oldloan[loanid]</span></p>
		$book1 $book2 $book3 $book4 $details
UPDATE;
		}

		$isloan=$pdo->query("SELECT * FROM loans WHERE `userid`='$userid'")->fetch();
		if($isloan){ 
			$loani->message('Υπάρχει δανεισμός στο μέλος ('.$userid.')','alert',true);
		}
		$loani->message('* Υποχρεωτικά πεδία προς συμπλήρωση','warning',true);
		$loani->message('Δανεισμός βιβλίων μόνο με Barcode','infoalert',true);
		$userList=$loani->userList();
		$loanDays=$pdo->query("SELECT `loanDays` FROM `admins` WHERE `adminid`=1")->fetch();
		echo <<<DIALOG
		<input type="hidden" id="flag" value="$flag"><span id="isLoanAlert"></span>
		<p><label>Ημέρες δανεισμού*:</label> <input type="number" id="period" title="Περίοδος δανεισμού" value="$loanDays[loanDays]" style="width:70px;"></p>
		<p><label>Μέλος(Userid)*:</label> <input type="number" id="userid" placeholder="Userid" title="Userid" value="$oldloan[userid]$userid" style="width:60px;"> / $userList</p>
		<table class="noborder" style="width:100%;">
		<tr><td><label>Βιβλίο1:</label><br><input type="number" id="barcode1" placeholder="Barcode" title="Βιβλίο1" style="width:80px;"><span id="title1"></span></td>
		<td><label>Βιβλίο2:</label><br><input type="number" id="barcode2" placeholder="Barcode" title="Βιβλίο2" style="width:80px;"><span id="title2"></span></p></td></tr>
		<tr><td><label>Βιβλίο3:</label><br><input type="number" id="barcode3" placeholder="Barcode" title="Βιβλίο3" style="width:80px;"><span id="title3"></span></p></td>
		<td><label>Βιβλίο4:</label><br><input type="number" id="barcode4" placeholder="Barcode" title="Βιβλίο4" style="width:80px;"><span id="title4"></span></td></tr>
		</table>
		<p><textarea id="details" placeholder="Παρατηρήσεις" title="Παρατηρήσεις" rows=3 cols=50></textarea></p>
DIALOG;

	exit();
}

//NEW - UPDATE LOAN
if($_POST['method']=='newloan' || $_POST['method']=='updateloan'){
	$userid=$useri->clean($_POST['userid']);	
	$barcode1=$booki->clean($_POST['barcode1']);
	$barcode2=$booki->clean($_POST['barcode2']);
	$barcode3=$booki->clean($_POST['barcode3']);
	$barcode4=$booki->clean($_POST['barcode4']);
	$period=$loani->clean($_POST['period']);
	$details=$loani->clean($_POST['details']);

	//check User and Get User data	
	$userData=$pdo->query("SELECT `lname`, `fname`, `email` FROM users WHERE `userid`=$userid AND `status`='active'")->fetch();
	if(!$userData){
		$newloan=['status'=>false, 'message'=>'Το μέλος με Userid: '.$userid.' δεν υπάρχει, αδύνατος ο δανεισμός.'];
		echo json_encode($newloan);
		exit();
	}
	//Delete old Loan for Update
	if($_POST['method']=='updateloan'){
		$loanid=$loani->clean($_POST['loanid']);
		$deleteloan=$loani->deleteLoan($loanid);
	}
	//check Book
	function checkBookLoan($barcode, $pdo){
		$book=$pdo->query("SELECT `barcode`, `loan` FROM `books` WHERE `barcode`=$barcode")->fetch();
		if($book){
			if($book['loan']=='inloan'){
				$newloan=['status'=>false, 'message'=>'Αδυναμία δανεισμού, η κατάσταση του βιβλίου με Barcode: '.$barcode.' είναι σε δανεισμό'];
				echo json_encode($newloan);
				exit();
			}
		}else{
			$newloan=['status'=>false, 'message'=>'Αδυναμία δανεισμού, δεν υπάρχει το βιβλίο με Barcode: '.$barcode];
			echo json_encode($newloan);
			exit();
		}
	}

	if($barcode1!=''){
		checkBookLoan($barcode1, $pdo);
	}
	if($barcode2!=''){
		checkBookLoan($barcode2, $pdo);
	}
	if($barcode3!=''){
		checkBookLoan($barcode3, $pdo);
	}
	if($barcode4!=''){
		checkBookLoan($barcode4, $pdo);
	}

	//new Loan
	$start_date=date('d-m-Y');
	$end_date=date('d-m-Y', strtotime(' +'.$period.' days'));
	$lfname=$userData['lname'].' '.$userData['fname'];
	$countbooks=0; //How many books in Loan

	if($barcode1!=''){
		$book=$pdo->query("SELECT `title` FROM `books` WHERE `barcode`=$barcode1")->fetch();
		$title1=$book['title'];			
		$countbooks+=1;
	}else {
		$title1='';	
	}
	if($barcode2!=''){
		$book=$pdo->query("SELECT `title` FROM `books` WHERE `barcode`=$barcode2")->fetch();
		$title2=$book['title'];			
		$countbooks+=1;
	}else {
		$title2='';	
	}
	if($barcode3!=''){
		$book=$pdo->query("SELECT `title` FROM `books` WHERE `barcode`=$barcode3")->fetch();
		$title3=$book['title'];			
		$countbooks+=1;
	}else {
		$title3='';	
	}
	if($barcode4!=''){
		$book=$pdo->query("SELECT `title` FROM `books` WHERE `barcode`=$barcode4")->fetch();
		$title4=$book['title'];			
		$countbooks+=1;
	}else {
		$title4='';	
	}
	try{
		$pdo->query("INSERT INTO `loans` (`userid`, `barcode1`, `barcode2`, `barcode3`, `barcode4`, `start_date`, `end_date`, `lfname`, `title1`, `title2`, `title3`, `title4`,`details`) VALUES ('$userid', '$barcode1', '$barcode2', '$barcode3', '$barcode4', '$start_date', '$end_date', '$lfname', '$title1', '$title2', '$title3', '$title4', '$details')");
		$loanid=$pdo->lastInsertId();
		//return mail infos
		$email=$userData['email'];
		$message=$loani->loanPrint($loanid); //message the card loan

		//update book status
		$bookStatus='';
		if($barcode1!=''){
			if(!$pdo->query("UPDATE `books` SET `loan`='inloan' WHERE `barcode`=$barcode1")){
				$bookStatus.='Η κατάσταση του βιβλίου ('.$barcode1.') δεν άλλαξε.<br>';
			}
		}
		if($barcode2!=''){
			if(!$pdo->query("UPDATE `books` SET `loan`='inloan' WHERE `barcode`=$barcode2")){
				$bookStatus.='Η κατάσταση του βιβλίου ('.$barcode2.') δεν άλλαξε.<br>';
			}
		}
		if($barcode3!=''){
			if(!$pdo->query("UPDATE `books` SET `loan`='inloan' WHERE `barcode`=$barcode3")){
				$bookStatus.='Η κατάσταση του βιβλίου ('.$barcode3.') δεν άλλαξε.<br>';
			}
		}
		if($barcode4!=''){
			if(!$pdo->query("UPDATE `books` SET `loan`='inloan' WHERE `barcode`=$barcode4")){
				$bookStatus.='Η κατάσταση του βιβλίου ('.$barcode4.') δεν άλλαξε.<br>';
			}
		}
		// Insert loan in loanStats table
		$pdo->query("INSERT INTO `loanStats` (`booksTotal`, `created`) VALUES ($countbooks, CURRENT_DATE())");

		//json output
		$newloan=['status'=>true, 'loanid'=>$loanid, 'email'=>$email, 'message'=>$message, 'bookStatus'=>$bookStatus];
		echo json_encode($newloan);
		exit();
	}catch(PDOException $e){
		$newloan=['status'=>false, 'message'=>'Αδυναμία δανεισμού, δοκιμάστε ξανά.'.$e];
		echo json_encode($newloan);
		exit();
	}
}//END NEW - UPDATE LOAN

//DELETE LOAN
if($_POST['method']=='deleteloan'){	
	$loanid=$loani->clean($_POST['deleteloan']);
	//get userid for sending email later
	$row2=$pdo->query("SELECT `userid` FROM `loans` WHERE `loanid`=$loanid")->fetch();
	//delete loan
	$deleteloan=$loani->deleteLoan($loanid);
	if($deleteloan>0){
		$loani->message('Επιτυχής λήξη του δανεισμού '.$loanid,'success');
		//fetch user email
		$row=$pdo->query("SELECT `email` FROM `users` WHERE `userid`=$row2[userid]")->fetch();

		$message='<div style="font-family: Chewy, cursive;font-weight: normal;color:'.APP_COLOR.';font-size: 40px;">myLib</div><br>';
		$message.='<p><b>Επιτυχής λήξη του δανεισμού '.$loanid.'</b></p>';
		$message.='<p>Η γνώμη σας μετράει, παρακαλούμε αξιολογήστε τα βιβλία του δανεισμού σας στον σύνδεσμο: <a href="'.APP_DOMAIN.'/members?email='.$row['email'].'&userid='.$row2['userid'].'&booksinLoan=booksinLoan" target="_blank">Αξιολογήστε</a><p>';
		$message.='<p style="font-weight: bold;font-style:italic;">myLib Διαχείριση Βιβλιοθήκης</p> <p><a href="'.APP_DOMAIN.'" target="_blank">'.APP_SCHOOL.'</a></p>';
		$subject='Αξιολογήστε τα βιβλία, η γνώμη σας μετράει.';
		$useri->Email($subject,$message,$row['email']);
	}else{
		$loani->message('Αδύνατη διαγραφή δανεισμού'.$loanid,'alert');
	}
	exit();
}//END DELETE LOAN

//ADD TIME LOAN
if($_POST['method']=='addTime'){
	$loanid=$loani->clean($_POST['loanid']);
	$period=$loani->clean($_POST['period']);
	$start_date=date('d-m-Y');
	$end_date=date('d-m-Y', strtotime($start_date. ' +'.$period.' days'));

	$addTime=$pdo->prepare("UPDATE `loans` SET `end_date`=?, `status`='active' WHERE `loanid`=?");
	$addTime->execute([$end_date, $loanid]);
	if($addTime){
		$loani->message('Επιτυχής ανανέωση χρόνου για τον loanid: '.$loanid,'success');
		$loani->selectLoan("SELECT * FROM `loans` WHERE `loanid`=$loanid");
	}else{
		$loani->message('Αδύνατη ανανέωση χρόνου ','alert');
	}	
	echo 
	exit();
}//ADD TIME LOAN

//ISLOAN
if($_POST['method']=='isloan'){
	$userid=$useri->clean($_POST['userid']);
	$isloan=$loani->select("SELECT `loanid` FROM loans WHERE userid='$userid'");
	if($isloan>0){ 
		$loani->selectLoan("SELECT * FROM loans WHERE userid='$userid'");
	}else{
		echo "No";	
	}
	exit();
}

//ONCHANE LOAN
if($_POST['method']=='onchange'){
	if(isset($_POST['useridchange'])) {
		$userid=$useri->clean($_POST['useridchange']);
		$useri->onchange($userid);
		exit();
	}
	if(isset($_POST['barcodechange'])) {
		$barcode=$_POST['barcodechange'];
		if($barcode!=''){
			$result=$pdo->query("SELECT `title`, `bookimg` FROM `books` WHERE `barcode`=$barcode")->fetch();
			echo '<div class="blockLoans"><img src="'.$result['bookimg'].'" alt="Μη διαθέσιμο εξώφυλλο" onerror="this.src=\'images/default.png\'"><p style="color:#2e6da4;">('.$barcode.')<br>'.$result['title'].'</p></div>';
		}else{
			echo '';
		}
		exit();
	}
}//END ONCHANGE LOAN

//PRINT LOAN
if($_POST['method']=='printloan'){
	$loanid=$_POST['loanid'];
	echo $loani->loanPrint($loanid);
	exit();
}//END PRINT LOAN	

//EMAIL LOAN Card
if($_POST['method']=='emailloan'){
	$userid=$_POST['userid'];
	$message=$_POST['message'];
	$loani->loanEmail($userid,$message);
	exit();
}
//END EMAIL LOAN

//Email Rate Book  
if($_POST['method']=='emailRate'){
	$row=$pdo->query("SELECT `email` FROM `users` WHERE `userid`=$_POST[userid]")->fetch();

	$message='<div style="font-family: Chewy, cursive;font-weight: normal;color:'.APP_COLOR.';font-size: 40px;">myLib</div><br>';
	$message.='<p>Η γνώμη σας μετράει, παρακαλούμε αξιολογήστε τα βιβλία του δανεισμού σας στον σύνδεσμο: <a href="'.APP_DOMAIN.'/members?email='.$row['email'].'&userid='.$_POST['userid'].'&booksinLoan=booksinLoan" target="_blank">Αξιολογήστε</a><p>';
	$message.='<p style="font-weight: bold;font-style:italic;">myLib Διαχείριση Βιβλιοθήκης</p> <p><a href="'.APP_DOMAIN.'" target="_blank">'.APP_SCHOOL.'</a></p>';
	$subject='Αξιολογήστε τα βιβλία, η γνώμη σας μετράει.';
	$response=[];
	//Email
	if($useri->Email($subject,$message,$row['email'])){
		$response=['status'=>true, 'msg'=>'<div class="success">Το μήνυμα αξιολόγησης στάλθηκε ('.$row['email'].')</div>'];
	}else{
		$response=['status'=>true, 'msg'=>'<div class="alert">Το μήνυμα αξιολόγησης δεν στάλθηκε ('.$row['email'].')</div>'];
	}
	echo json_encode($response);
	exit();
}

if($_GET['method']=='BooksPerUser'){
	$startDate=$_GET['startDate'].' 00:00:00';
	$results=$pdo->query("SELECT `userid`, count(*) as `totalBooks` FROM `mybooks` where `returned_at`>='$startDate' GROUP BY `userid` ORDER BY `totalBooks` DESC")->fetchAll();
	$response=[];
	foreach($results as $val){
		$lfname=$pdo->query("SELECT * FROM `users` WHERE `userid`=$val[userid]")->fetch();
		$response[]=[
			'user'=>$lfname,
			'totalBooks'=>$val['totalBooks']
		];
	}
	
	echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
}

if($_GET['method']=='BookTotalLoans'){
	$results=$pdo->query("SELECT `barcode`, count(*) as `totalLoans` FROM `mybooks` GROUP BY `barcode` ORDER BY `totalLoans` DESC LIMIT 20")->fetchAll();
	$response=[];
	foreach($results as $val){
		$book=$pdo->query("SELECT `title` FROM `books` WHERE `barcode`=$val[barcode]")->fetch();
		$response[]=[
			'barcode'=>$val['barcode'],
			'title'=>$book['title'],
			'totalLoans'=>$val['totalLoans']
		];
	}
	
	echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
}

}else{
	$page->loginTimeout();
}
?> 
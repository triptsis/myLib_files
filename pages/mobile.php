<?php
session_start();
if(time()>$_SESSION['expire']){ //if the page is inactive for 30 minutes
    session_destroy(); // destroy session. 
}else {        
	$_SESSION['expire'] =time()+3600; // update 'login_time' to the last time a page containing this code was accessed.
}

include '../classes/class.php';
	$loani=new Loan();
	$useri=new User();
	$booki=new Book();
	$page=new Page();

$pin=$loani->clean($_POST['pin']);
$password=sha1($pin);
$isadmin=$useri->select("SELECT * FROM `admins` WHERE `password`='$password'");
if($isadmin>0){
	$realpin=$loani->clean($_POST['pin']);
}

if($_POST['method']=='login' && $pin==$realpin ){
	echo 'ok';
	exit();
}
//NEW LOAN
if($_POST['method']=='newloan' && $pin==$realpin ){
	$userid=$useri->clean($_POST['userid']);
	$barcode1=$booki->clean($_POST['barcode1']);	
	$barcode2=$booki->clean($_POST['barcode2']);
	$barcode3=$booki->clean($_POST['barcode3']);	
	$barcode4=$booki->clean($_POST['barcode4']);	
	$period=$loani->clean($_POST['period']);
	$details=$loani->clean($_POST['details']);
	
	//check User
	$isuser=$useri->select("SELECT * FROM `users` WHERE `userid`=$userid");
	if($isuser==0 || !$isuser){
		$useri->message('Το μέλος με Userid: '.$userid.' δεν υπάρχει, αδύνατος ο δανεισμός.','alert');
		exit();
	}
	//check Book
	if($barcode1!=''){
		$book1=$booki->select("SELECT * FROM `books` WHERE `barcode`=$barcode1");
		if($book1==0 || !$book1){
			$booki->message('Αδύνατος ο δανεισμός του βιβλίου με Barcode: '.$barcode1,'alert');
			exit();
		}
	}
	if($barcode2!=''){
		$book2=$booki->select("SELECT * FROM `books` WHERE `barcode`=$barcode2");
		if($book2==0 || !$book2){
			$booki->message('Αδύνατος ο δανεισμός του βιβλίου με Barcode: '.$barcode2,'alert');
			exit();
		}
	}
	if($barcode3!=''){
		$book3=$booki->select("SELECT * FROM `books` WHERE `barcode`=$barcode3");
		if($book3==0 || !$book3){
			$booki->message('Αδύνατος ο δανεισμός του βιβλίου με Barcode: '.$barcode3,'alert');
			exit();
		}
	}
	if($barcode4!=''){
		$book4=$booki->select("SELECT * FROM `books` WHERE `barcode`=$barcode4");
		if($book4==0 || !$book4){
			$booki->message('Αδύνατος ο δανεισμός του βιβλίου με Barcode: '.$barcode4,'alert');
			exit();
		}
	}
	//new Loan
	$new_loan=$loani->newLoan($userid,$barcode1,$barcode2,$barcode3,$barcode4,$period,$details);
	if($new_loan){
		$loani->selectLoan("SELECT * FROM loans WHERE userid='$userid'");
	}else {
		$loani->message('Ο δανεισμός δεν ολοκληρώθηκε','alert');	
	}
	exit();	 
}//END NEW LOAN

//DELETE LOAN
if($_POST['method']=='deleteloan' && $pin==$realpin){	
	$loanid=$loani->clean($_POST['deleteloan']);
	$deleteloan=$loani->deleteLoan($loanid);
	if($deleteloan>0){
		$loani->message('Επιτυχής λήξη του δανεισμού '.$loanid,'success');
		unlink('imgbarcode/'.$loanid.'.png'); 	
	}else{
		$loani->message('Αδύνατη διαγραφή δανεισμού'.$loanid,'alert');
	}
	exit();
}//END DELETE LOAN

//ADD TIME LOAN
if($_POST['method']=='addTime' && $pin==$realpin){
	$loanid=$loani->clean($_POST['loanid']);
	$period=$loani->clean($_POST['period']);
	$start_date=date('d-m-Y');
	$end_date=date('d-m-Y', strtotime($start_date. ' +'.$period.' days'));
	$addTime=$loani->exec("UPDATE `loans` SET `end_date`='$end_date', `status`='active' WHERE `loanid`=$loanid");
	if($addTime){
		$loani->message('Επιτυχής ανανέωση χρόνου για τον loanid: '.$loanid,'success');
		$loani->selectLoan("SELECT * FROM `loans` WHERE `loanid`=$loanid");
	}else{
		$loani->message('Αδύνατη ανανέωση χρόνου ','alert');
	}	
	echo 
	exit();
}//ADD TIME LOAN

//RETURN BOOK
if($_POST['method']=='returnbook' && $pin==$realpin){
	$barcode=$_POST['barcode'];
	echo $booki->returnBook($barcode);
	exit();
} //END RETURN BOOK

//USER LIST
if($_POST['method']=='userList' && $pin==$realpin){
	
	echo $loani->userList();
	exit();
} //END USER LIST

//ALL LOANS
if($_POST['method']=='allLoans' && $pin==$realpin){
	
	$result=$loani->linkQuery("SELECT * FROM `loans`");
	echo '<select><option>Επιλέξτε δανεισμό:</option>';
	while ($row=$result->fetch_assoc()){
		$loanid=$row['loanid'];
		$lfname=$row['lfname'];
		echo '<option value='.$loanid.'>'.$lfname.'</option>';
	}
	echo '</select>';
	exit();
} //END ALL LOANS
//BOOKS IN LOAN
if($_POST['method']=='booksLoans' && $pin==$realpin){
	$loanid=$loani->clean($_POST['deleteloan']);
	$result=$loani->linkQuery("SELECT * FROM `loans` WHERE `loanid`=$loanid");
	$row=$result->fetch_assoc();
	if($row['barcode1']!=''){
		echo '('.$row['barcode1'].') '.$row['title1'].'||';
	}
	if($row['barcode2']!=''){
		echo '('.$row['barcode2'].') '.$row['title2'].'||';
	}
	if($row['barcode3']!=''){
		echo '('.$row['barcode3'].') '.$row['title3'].'||';
	}
	if($row['barcode4']!=''){
		echo '('.$row['barcode4'].') '.$row['title4'].'||';
	}
	exit();
} //END BOOKS IN LOAN
//SEARCH BOOK
if($_POST['method']=='searchbook' && $pin==$realpin){
	$value=$booki->clean($_POST['searchbook']);
	// check if is barcode search
	$isbarcode=$booki->select("SELECT * FROM `books` WHERE `barcode`=$value");
	if($isbarcode==1) {
		$result=$booki->linkQuery("SELECT * FROM `books` WHERE `barcode`=$value ");
		while ($row=$result->fetch_assoc()){
			echo '('.$row['barcode'].') '.$row['title'].'|'.$row['author'].' '.$row['publisher'].' '.$row['isbn'].'||';
		}
		exit();
	}
	// Search for isbn or title or author or publisher
	$value=str_replace('-','',$value);
	$isbook=$booki->select("SELECT * FROM `books` WHERE `isbn`='$value' OR `title` LIKE '%$value%' OR `author` LIKE '%$value%' OR `publisher` LIKE '%$value%'");
	$result=$booki->linkQuery("SELECT * FROM `books` WHERE `isbn`='$value' OR `title` LIKE '%$value%' OR `author` LIKE '%$value%' OR `publisher` LIKE '%$value%'");
	if($isbook>0){
		while ($row=$result->fetch_assoc()){
			echo '('.$row['barcode'].') '.$row['title'].'|'.$row['author'].' '.$row['publisher'].' '.$row['isbn'].'||';
		}
	}else{
		echo 'Δεν βρέθηκαν βιβλία';
	}
	exit();
} //END SEARCH BOOK
?>
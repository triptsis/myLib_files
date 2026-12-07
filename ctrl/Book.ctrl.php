<?php
session_start();
if(time()>$_SESSION['expire']){ //if the page is inactive for 30 minutes
    session_destroy(); // destroy session. 
}else {        
	$_SESSION['expire'] =time()+3600; // update 'login_time' to the last time a page containing this code was accessed.
}

include '../classes/class.php';
$page=new Page();
$booki=new Book();
$loani=new Loan();
$book=array_map(array($booki,'clean'),$_POST);

//SESSION ADMIN
if(isset($_SESSION['library_admin'])){

// Book Dialog
if($_POST['method']=='bookdialog'){
	
	$result=$pdo->query("SELECT * FROM `books` WHERE `barcode`=$book[barcode]")->fetch();
	echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
	
	exit();
}
//ONCHANGE BOOK
if($_POST['method']=='onchange'){
	if (!filter_var($book['barcodeonchange'], FILTER_VALIDATE_INT)) {
		$booki->message("Επιτρέπονται μόνο ακέραιες τιμές Barcode.","alert");
		exit();
	}
	$isbarcode=$booki->select("SELECT * FROM `books` WHERE `barcode`=$book[barcodeonchange]");
	if($isbarcode>0){
		$booki->message("To Barcode: ".$book['barcodeonchange']." υπάρχει ήδη.","alert");
	}else {
		echo "free barcode";	
	}
	exit();	
}
//Books List Categories
if($_POST['method']=='bookCategories'){
	$result=$booki->linkQuery("SELECT * FROM `bookCategories` ORDER BY `catName`");
	echo '<option value="">ή επιλέξτε θεματική κατηγορία</option>';
	$catArr=[];
	while($row=$result->fetch_assoc()){
		$catArr[$row['catNumber']]=$row['catName'];
	}
	$result2=$booki->linkQuery("SELECT DISTINCT `category`, `cat_number` FROM `books` ORDER BY `category`");
	while($row2=$result2->fetch_assoc()){
		$catArr[$row2['cat_number']]=$row2['category'];
	}
	asort($catArr);
	foreach($catArr as $key=>$val){
		echo '<option value="'.$key.'">['.$key.'] '.$val.'</option>';
	}
	exit();
}
if($_POST['method']=='bookCategories2'){
	$result=$booki->linkQuery("SELECT * FROM `bookCategories` ORDER BY `catNumber`");
	echo '<option value="">ή επιλέξτε θεματική κατηγορία</option>';
	$catArr=[];
	while($row=$result->fetch_assoc()){
		$catArr[$row['catNumber']]=$row['catName'];
	}
	$result2=$booki->linkQuery("SELECT DISTINCT `category`, `cat_number` FROM `books` ORDER BY `cat_number`");
	while($row2=$result2->fetch_assoc()){
		$catArr[$row2['cat_number']]=$row2['category'];
	}
	ksort($catArr);
	foreach($catArr as $key=>$val){
		echo '<option value="'.$key.'">['.$key.'] '.$val.'</option>';
	}
	exit();
}

//DELETE BOOK
if($_POST['method']=='deletebook'){
	$deletebook=$pdo->prepare("DELETE FROM books WHERE `barcode`=? LIMIT 1");
	$deletebook->execute([$book['deletebarcode']]);
	if($deletebook->rowCount()>0){
		$booki->message('Επιτυχής διαγραφή του βιβλίου με barcode ('.$book['deletebarcode'].')','success');
		unlink('../'.$book['deletebookimg']); 	
	}else{
		$booki->message('Αδύνατη διαγραφή του βιβλίου με barcode ('.$book['deletebarcode'].')','alert');
	}
	exit();
} //END DELETE BOOK

//RETURN BOOK
if($_POST['method']=='returnbook'){
	if (!filter_var($book['barcode'], FILTER_VALIDATE_INT)) {
		$booki->message("Επιτρέπονται μόνο ακέραιες τιμές Barcode.","alert");
		exit();
	}
	// $booki->returnBook($book['barcode']);

	$loan=$pdo->query("SELECT * FROM `loans` WHERE `barcode1`='$book[barcode]' OR `barcode2`='$book[barcode]' OR `barcode3`='$book[barcode]' OR `barcode4`='$book[barcode]'")->fetch();
	if($loan){
		$free=$pdo->query("UPDATE `books` SET `loan`='free' WHERE `barcode`=$book[barcode]");
		if($free){
			//if book returned, write book to table mybooks with the userid
			$mybook=$pdo->query("INSERT INTO `mybooks` (`userid`,`barcode`) VALUES ('$loan[userid]','$book[barcode]')");
			//Clear Loan
			$pdo->query("UPDATE `loans` SET `barcode1`='', `title1`='' WHERE `barcode1`='$book[barcode]'");
			$pdo->query("UPDATE `loans` SET `barcode2`='', `title2`='' WHERE `barcode2`='$book[barcode]'");
			$pdo->query("UPDATE `loans` SET `barcode3`='', `title3`='' WHERE `barcode3`='$book[barcode]'");
			$pdo->query("UPDATE `loans` SET `barcode4`='', `title4`='' WHERE `barcode4`='$book[barcode]'");
			
			//delete loan if empty and send email
			$deleteLoan=$pdo->query("DELETE FROM `loans` WHERE `barcode1`='' AND `barcode2`='' AND `barcode3`='' AND `barcode4`=''"); //if loan is empty of books update status=finished
			if($deleteLoan->rowCount()>0){
				$page->message('Λήξη δανεισμού: '.$loan['lfname'].' ('.$loan['userid'].')','infoalert');
				//Send Rate email
				$email=$pdo->query("SELECT `email` FROM `users` WHERE `userid`=$loan[userid]")->fetch();
				$message='<div style="font-family: Chewy, cursive;font-weight: normal;color:'.APP_COLOR.';font-size: 40px;">myLib</div><br>';
				$message.='<p><b>Επιτυχής λήξη δανεισμού.</b></p>';
				$message.='<p>Η γνώμη σας μετράει, παρακαλούμε αξιολογήστε τα βιβλία του δανεισμού σας στον σύνδεσμο: <a href="'.APP_DOMAIN.'/members?email='.$email['email'].'&userid='.$loan['userid'].'&booksinLoan=booksinLoan" target="_blank">Αξιολογήστε</a><p>';
				$message.='<p style="font-weight: bold;font-style:italic;">myLib Διαχείριση Βιβλιοθήκης</p> <p><a href="'.APP_DOMAIN.'" target="_blank">'.APP_SCHOOL.'</a></p>';
				$subject='Αξιολογήστε τα βιβλία, η γνώμη σας μετράει.';
				$page->Email($subject,$message,$email['email']);
			}
			$rafi=$pdo->query("SELECT `place` FROM `books` WHERE `barcode`=$book[barcode]")->fetch();
			$page->message('Επιτυχής επιστροφή του βιβλίου ('.$book['barcode'].')<br>Θέση/Ράφι: '.$rafi['place'],'success');
			}else{
				$page->message('Σφάλμα στην επιστροφή του βιβλίου δοκιμάστε ξανά.','alert');
				exit();
			}
	}else{
		$page->message('Το βιβλίο ('.$book['barcode'].') δεν βρίσκεται σε δανεισμό.','alert');
		exit();
	}
	exit();
} //END RETURN BOOK

//FEATURED BOOK
if($_POST['method']=='featured'){
	if($book['featured']=='no'){
		$stmt = $pdo->prepare("UPDATE `books` SET `featured`=1 WHERE `barcode`=?");
		$stmt->execute([$book['barcode']]);
		if($stmt){
			echo 'yes';
		}else{
			echo 'no';
		}
	}else{
		$stmt = $pdo->prepare("UPDATE `books` SET `featured`=0 WHERE `barcode`=?");
		$stmt->execute([$book['barcode']]);
		if($stmt){
			echo 'yes';
		}else{
			echo 'no';
		}
	}
	exit();
} //END FEATURED BOOK

//Publish Rate
if($_POST['method']=='publishRate'){
	$response=[];
	$publishRate=$pdo->prepare("UPDATE `rates` SET `status`=1 WHERE `rateid`=?");
	$publishRate->execute([$book['rateid']]);
	if($publishRate){
		$response=['status'=>true, 'msg'=>'<div class="success">Η αξιολόγηση δημοσιεύτηκε</div>'];
		echo json_encode($response);
	}else{
		$response=['status'=>false, 'msg'=>'<div class="alert">Ανεπιτυχής δημοσίευση</div>'];
		echo json_encode($response);
	}
	exit();
} //Publish Rate

//DELETE Rate
if($_POST['method']=='deleteRate'){
	$response=[];
	$deleteRate=$pdo->prepare("DELETE FROM `rates` WHERE `rateid`=? LIMIT 1");
	$deleteRate->execute([$book['rateid']]);
	if($deleteRate){
		$response=['status'=>true, 'msg'=>'<div class="success">Η αξιολόγηση διαγράφηκε</div>'];
		echo json_encode($response);
	}else{
		$response=['status'=>false, 'msg'=>'<div class="alert">Ανεπιτυχής διαγραφή</div>'];
		echo json_encode($response);
	}
	exit();
} //DELETE Rate

//New empty Barcode
if($_POST['method']=='emptyBarcode'){
	$maxBarcode=$pdo->query("SELECT `barcode` FROM `books` ORDER BY `barcode` DESC LIMIT 1")->fetch();

	$stmt=$pdo->prepare("SELECT count(`barcode`) FROM `books` WHERE `barcode`=?");
	for($i=1;$i<=$maxBarcode['barcode']+1;$i++){
		$stmt->execute([$i]);
		$isbarcode = $stmt->fetchColumn();
		if($isbarcode==0){
			echo $i;
			break;
		}
	}
}

}else{
	$page->loginTimeout();
}
?>


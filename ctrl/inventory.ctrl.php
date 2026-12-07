<?php
session_start();
if(time()>$_SESSION['expire']){ //if the page is inactive for 30 minutes
    session_destroy(); // destroy session. 
}else {        
	$_SESSION['expire'] =time()+3600; // update 'login_time' to the last time a page containing this code was accessed.
}

include '../classes/class.php';

$booki=new Book();
$page=new Page();

//SESSION ADMIN
if(isset($_SESSION['library_admin']) && isset($_POST['method'])){ 
	//Start Over
	if($_POST['method']=='startOver'){
		try{
			$pdo->query("UPDATE `books` SET `invStatus`=0");
			$pdo->query("UPDATE `inventory` SET `status`=1");

			//create new inventory
			$invTitle='Απογραφή_'.date('d-m-Y');
			$totalBooks=$pdo->query("SELECT `barcode` FROM `books`")->rowCount();
			
			$pdo->query("INSERT INTO `inventory` (`invTitle`,`bookTotal`) VALUES ('$invTitle', $totalBooks)");
			$response=['status'=>true];
		}catch(Exception $e){
			$response=['status'=>false, 'msg'=>'<div class="alert">Αδυναμία έναρξης νέας απογραφής</div>'];
		}
		echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);	
	}
	//Add Book to Inventory
	if($_POST['method']=='addBook'){
		//check if barcode exists
		$_POST['barcode']=(int)$_POST['barcode'];
		$isBarcode=$pdo->query("SELECT `barcode` FROM `books` WHERE `barcode`=$_POST[barcode]")->fetch();
		if(!$isBarcode){
			$response=['status'=>false, 'msg'=>'<div class="alert">Το βιβλίο ('.$_POST['barcode'].') δεν υπάρχει.</div>'];
			echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
			exit();	
		}
		//check if book has invStatus 1
		$isInv=$pdo->query("SELECT `invStatus` FROM `books` WHERE `barcode`=$_POST[barcode]")->fetch();
		if($isInv['invStatus']==1){
			$response=['status'=>false, 'msg'=>'<div class="alert">Το βιβλίο ('.$_POST['barcode'].') έχει ήδη απογραφεί.</div>'];
			echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
			exit();	
		}
		//add book
		try{
			//Update invStatus
			$pdo->query("UPDATE `books` SET `invStatus`=1 WHERE `barcode`=$_POST[barcode] LIMIT 1");
			//Update inventory `bookCheck`
			$inventory=$pdo->query("SELECT `bookCheck` FROM `inventory` WHERE `status`=0")->fetch();
			$invetory['bookCheck']+=1;
			$pdo->query("UPDATE `inventory` SET `bookCheck`=$invetory[bookCheck] WHERE `status`=0 LIMIT 1");

			$response=['status'=>true, 'msg'=>'<div class="success">Το βιβλίο ('.$_POST['barcode'].') καταγράφηκε.</div>'];
		}catch(Exception $e){

			$response=['status'=>false, 'msg'=>'<div class="alert">Το βιβλίο ('.$_POST['barcode'].') Δεν καταγράφηκε.</div>'];
		}
		
		echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
	}
	//Undo Book from Inventory
	if($_POST['method']=='undoBook'){
		//check if barcode exists
		$_POST['barcode']=(int)$_POST['barcode'];
		$isBarcode=$pdo->query("SELECT `barcode` FROM `books` WHERE `barcode`=$_POST[barcode]")->fetch();
		if(!$isBarcode){
			$response=['status'=>false, 'msg'=>'<div class="alert">Το βιβλίο ('.$_POST['barcode'].') δεν υπάρχει.</div>'];
			echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
			exit();	
		}
		//check if book has invStatus 0
		$isInv=$pdo->query("SELECT `invStatus` FROM `books` WHERE `barcode`=$_POST[barcode]")->fetch();
		if($isInv['invStatus']==0){
			$response=['status'=>false, 'msg'=>'<div class="alert">Το βιβλίο ('.$_POST['barcode'].') δεν έχει απογραφεί.</div>'];
			echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
			exit();	
		}
		//undo book
		try{
			//Update invStatus
			$pdo->query("UPDATE `books` SET `invStatus`=0 WHERE `barcode`=$_POST[barcode] LIMIT 1");
			//Update inventory `bookCheck`
			$inventory=$pdo->query("SELECT `bookCheck` FROM `inventory` WHERE `status`=0")->fetch();
			$invetory['bookCheck']-=1;
			$pdo->query("UPDATE `inventory` SET `bookCheck`=$invetory[bookCheck] WHERE `status`=0 LIMIT 1");

			$response=['status'=>true, 'msg'=>'<div class="success">Αναίρεση καταγραφής του βιβλίου ('.$_POST['barcode'].')</div>'];
		}catch(Exception $e){

			$response=['status'=>false, 'msg'=>'<div class="alert">Δεν έγινε αναίρεση καταγραφής βιβλίο ('.$_POST['barcode'].')</div>'];
		}
		
		echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
	}

}else{
	$page->loginTimeout();
} 
//END SESSION LIBRARY ADMIN
?>


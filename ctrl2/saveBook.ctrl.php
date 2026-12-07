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

$book=array_map(array($booki,'clean'),$_POST);

//clean
$book['copyrights']=str_replace( '\'', '',$book['copyrights']);
$book['copyrights']=str_replace( '\"', '',$book['copyrights']);
$book['info']=str_replace( '\'', '',$book['info']);

//check value of pages and year
if($book['pages']==''){
	$book['pages']=0;
}else{
	$book['pages']=(int)$book['pages'];
}
if($book['year_publish']==''){
	$book['year_publish']=null;
}

//SESSION ADMIN
if(isset($_SESSION['library_admin'])){

//NEW BOOK
if($_POST['method']=='newbook' || $_POST['method']=='copybook'){
	$today=date('d/m/Y');
	$imgpath='';
	//insert to database
	try {
		$newbook=$pdo->prepare("INSERT INTO `books` (`barcode`, `isbn`, `title`, `author`, `publisher`, `category`, `cat_number`, `author_letters`, `subtitle`, `language`, `title_prototype`, `pages`, `year_publish`, `origin`, `copyrights`, `info`, `loan`, `place`, `intro_date`, `keywords`, `extras`, `bookimg`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
		$newbook->execute([$book['barcode'], $book['isbn'], $book['title'], $book['author'], $book['publisher'], $book['category'], $book['cat_number'], $book['author_letters'], $book['subtitle'], $book['language'], $book['title_prototype'], $book['pages'], $book['year_publish'], $book['origin'], $book['copyrights'], $_POST['info'], $book['loan'], $book['place'], $today, $book['keywords'], $book['extras'], $imgpath]);
		$admin=1;
		$booki->message('Επιτυχής εισαγωγή του <i>'.$book['title'].'</i>','success');
		// Save image
		if($_POST['biblionetImg']!=''){
			// Image path
			$_POST['biblionetImg']=substr_replace($_POST['biblionetImg'],'',0,1);
			$coverArr=explode('@',$_POST['biblionetImg']);
			$ext = strtolower( pathinfo($coverArr[1], PATHINFO_EXTENSION) );
			$imgpath = '../bookimg/'.$book['barcode'].'.'.$ext;
			// Save image
			try {
				$streamContext = stream_context_create([
					'ssl' => [
						'verify_peer'      => false,
						'verify_peer_name' => false
					]
				]);
				file_put_contents($imgpath, file_get_contents($coverArr[0], false, $streamContext) );
				// imgpath new value for database	
				$imgpath = 'bookimg/'.$book['barcode'].'.'.$ext;
				//update img path
				$updateCover=$pdo->prepare("UPDATE `books` SET `bookimg`=? WHERE `barcode`=?");
				$updateCover->execute([$imgpath, $book['barcode']]);
				//post to cloud cover book
				$cloudDomain='https://mylib.gr';
				echo '<script>$.ajax({type: "POST",url: "'.$cloudDomain.'/pages/cloudbook.php",crossDomain: true,data: {method:"saveCover",barcode:'.$book['barcode'].',cover:"'.$imgpath.'",school:'.APP_SCHOOLID.'} })</script>';
			} catch (Exception $ex) {
				$booki->message('Το εξώφυλλο του βιβλίου με Barcode ('.$book['barcode'].') δεν αποθηκεύτηκε, ανεβάστε εξώφυλλο από τις επιλογές του βιβλίου','alert');
			}
		}
		//show new book
		$booki->selectBook("SELECT * FROM books WHERE `barcode`=$book[barcode]",$admin);
		exit();
	} catch (PDOException $e) {
		$booki->message('Το βιβλίο με Barcode ('.$book['barcode'].') δεν αποθηκεύτηκε. <i>'.$e.'</i>','alert');
		echo 'NOBOOK';
		exit();
	}	
} //END NEW BOOK

//UPDATE BOOK
if($_POST['method']=='updatebook'){
	try {
		$updatebook=$pdo->prepare("UPDATE `books` SET `isbn`=?, `title`=?, `author`=?, `publisher`=?, `category`=?, `cat_number`=?, `author_letters`=?, `subtitle`=?, `language`=?, `title_prototype`=?, `pages`=?, `year_publish`=?, `origin`=?, `copyrights`=?, `info`=?, `loan`=?, `place`=?, `keywords`=?, `extras`=? WHERE `barcode`=?");
		$updatebook->execute([$book['isbn'],$book['title'],$book['author'],$book['publisher'],$book['category'],$book['cat_number'],$book['author_letters'],$book['subtitle'],$book['language'],$book['title_prototype'],$book['pages'],$book['year_publish'],$book['origin'],$book['copyrights'],$_POST['info'],$book['loan'],$book['place'],$book['keywords'],$book['extras'],$book['barcode']]);
		$admin=1;
		$booki->message('Επιτυχής τροποποίηση του <i>'.$book['title'].'</i>','success');
		//show updated book
		$booki->selectBook("SELECT * FROM books WHERE barcode=$book[barcode]",$admin);
		exit();
	} catch (PDOException $e) {
		$booki->message('Το βιβλίο με Barcode ('.$book['barcode'].') δεν ανανεώθηκε. <i>'.$e.'</i>','alert');
		echo 'NOBOOK';
		exit();
	}
} //END UPDATE BOOK

}else{
	$page->loginTimeout();
}
?>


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

//All books
if($_POST['method']=='allBooks'){
	$result=$pdo->query("SELECT `barcode`, `title`, `author`, `category`, `bookimg`, `place`  FROM `books` ORDER BY `barcode` DESC")->fetchAll();
	echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
	exit();
}

//QUICK SEARCH BOOK
if($_POST['method']=='quickSearch'){
	if(isset($_POST['token']) && $_POST['token']!==APP_DOMAIN){
		$page->message('Αδύνατη αναζήτηση','alert');
		exit();
	}
	if($book['term']==''){
		$page->message("Αδύνατη αναζήτηση","alert");
		exit();
	}
	if(isset($_SESSION['library_admin'])){
		$admin=1;
		$stmt=$pdo->prepare("SELECT * FROM `books` WHERE `barcode`=? OR `title` LIKE ? OR `subtitle` LIKE ? OR `author` LIKE ? OR `publisher` LIKE ? OR `category` LIKE ? OR `keywords` LIKE ? OR `isbn`=?");
		$like='%'.$book['term'].'%';
		$stmt->execute([$book['term'], $like, $like, $like, $like, $like, $like, $book['term']]);
		$result=$stmt->fetchAll();
		$booki->booktable($result,$admin, $book['term']);
	}else{
		if(mb_strlen($book['term'],'utf8')<4 ){
			$page->message("Μικρό κριτήριο αναζήτησης","alert");
			exit();
		}
		$stmt=$pdo->prepare("SELECT * FROM `books` WHERE `title` LIKE ? OR `subtitle` LIKE ? OR `author` LIKE ? OR `publisher` LIKE ? OR `category` LIKE ? OR `keywords` LIKE ? OR `isbn`=?");
		$like='%'.$book['term'].'%';
		$stmt->execute([$like, $like, $like, $like, $like, $like, $book['term']]);
		$result=$stmt->fetchAll();
		$booki->booktable($result,$admin, $book['term']);
	}
	exit();
}

//SEARCH BOOK
if($_POST['method']=='searchbook'){
	if(isset($_POST['token']) && $_POST['token']!==APP_DOMAIN){
		$page->message('Αδύνατη αναζήτηση','alert');
		exit();
	}
	if(isset($_POST['desc'])){
		if($_POST['desc']=='ASC'){
			$desc='ORDER BY `barcode` ASC';
		}else{
			$desc='ORDER BY `barcode` DESC';
		}
	}else{
		$desc='ORDER BY `barcode` ASC';
	}

	if(isset($_SESSION['library_admin'])){
		$admin=1;
		//history of loans for book for admin 
		if($book['seekoperator']=='mybooks'){
			$booki->printmyBooks($book['seekbarcode']);
			exit();
		}
		//convert columns string to array 
		if(isset($_POST['columns'])){
			if($_POST['columns']!=''){
				$_POST['columns']=explode(',',$_POST['columns']);
			}
		}
		//Search start-end Barcode
		if(!$book['startbarcode']=='' && !$book['endbarcode']==''){
			$stmt=$pdo->prepare("SELECT * FROM books WHERE `barcode` BETWEEN ? AND ? $desc");
			$stmt->execute([$book['startbarcode'],$book['endbarcode']]);
			$result=$stmt->fetchAll();

			if($book['seekoperator']=='tax'){
				$booki->taxBook($result);
				exit();	
			}
			if(isset($_POST['columns'])){
				$booki->printBook($result,$_POST['columns']);
				exit();			
			}else{
				$booki->booktable($result,$admin);
				exit();
			}
		}
		if(!$book['startbarcode']=='' && $book['endbarcode']==''){
			$stmt=$pdo->prepare("SELECT * FROM books WHERE barcode>=? $desc");
			$stmt->execute([$book['startbarcode']]);
			$result=$stmt->fetchAll();
			if($book['seekoperator']=='tax'){
				$booki->taxBook($result);
				exit();	
			}
			if(isset($_POST['columns'])){
				$booki->printBook($result,$_POST['columns']);
				exit();			
			}else{
				$booki->booktable($result,$admin);
				exit();
			}
		}
		if($book['startbarcode']=='' && !$book['endbarcode']==''){
			$stmt=$pdo->prepare("SELECT * FROM books WHERE barcode<=? $desc");
			$stmt->execute([$book['endbarcode']]);
			$result=$stmt->fetchAll();
			if($book['seekoperator']=='tax'){
				$booki->taxBook($result);
				exit();	
			}
			if(isset($_POST['columns'])){
				$booki->printBook($result,$_POST['columns']);
				exit();			
			}else{
				$booki->booktable($result,$admin);
				exit();
			}
		}
		if(!$book['seekbarcode']==''){
			$stmt=$pdo->prepare("SELECT * FROM books WHERE barcode=? $desc");
			$stmt->execute([$book['seekbarcode']]);
			$result=$stmt->fetchAll();
			if($book['seekoperator']=='tax'){
				$booki->taxBook($result);
				exit();	
			}
			if(isset($_POST['columns'])){
				$booki->printBook($result,$_POST['columns']);
				exit();			
			}else{
				$booki->booktable($result,$admin);
				exit();
			}
		}
		//Search books loan Status
		if(isset($_POST['inLoan'])){
			$stmt=$pdo->prepare("SELECT * FROM books WHERE `loan`=?");
			$stmt->execute([$_POST['inLoan']]);
			$result=$stmt->fetchAll();
			if(isset($_POST['columns'])){
				$booki->printBook($result,$_POST['columns']);
				exit();			
			}else{
				$booki->booktable($result,$admin);
				exit();
			}
		}
		//Search Featured books
		if(isset($_POST['featured'])){
			$result=$pdo->query("SELECT * FROM books WHERE `featured`=1")->fetchAll();
			if(isset($_POST['columns'])){
				$booki->printBook($result,$_POST['columns']);
				exit();			
			}else{
				$booki->booktable($result,$admin);
				exit();
			}	
		}			
	}
	$params=[];
	$query="SELECT * FROM `books` WHERE ";
	$queryFlag=0;

	if(!$book['seekisbn']==''){
		$query.="isbn=?";
		$query.=" $book[seekoperator] ";
		$params[]=$book['seekisbn'];
		$queryFlag=1;
	}	
	if(!$book['seektitle']==''){
		$query.="title LIKE ?";
		$query.=" $book[seekoperator] ";
		$params[]='%'.$book['seektitle'].'%';
		//subtitle search
		$query.="subtitle LIKE ?";
		$query.=" $book[seekoperator] ";
		$params[]='%'.$book['seektitle'].'%';
		$queryFlag=1;
	}
	if(!$book['seekauthor']==''){
		$query.="author LIKE ?";
		$query.=" $book[seekoperator] ";
		$params[]='%'.$book['seekauthor'].'%';
		$queryFlag=1;
	}
	if(!$book['seekpublisher']==''){
		$query.="publisher LIKE ?";
		$query.=" $book[seekoperator] ";
		$params[]='%'.$book['seekpublisher'].'%';
		$queryFlag=1;
	}
	if(!$book['seekkeywords']==''){
		$query.="keywords LIKE ?";
		$query.=" $book[seekoperator] ";
		$params[]='%'.$book['seekkeywords'].'%';
		$queryFlag=1;
	}
	if(!$book['seekplace']==''){
		$query.="place=?";
		$query.=" $book[seekoperator] ";
		$params[]=$book['seekplace'];
		$queryFlag=1;
	}
	if(!$book['seekcategory']==''){
		$query.="category LIKE ?";
		$query.=" $book[seekoperator] ";
		$params[]='%'.$book['seekcategory'].'%';
		$queryFlag=1;
	}
	if(!$book['seekcat_number']==''){
		$query.="cat_number=?";
		$query.=" $book[seekoperator] ";
		$params[]=$book['seekcat_number'];
		$queryFlag=1;
	}
	if(!$book['seekintro_date']==''){
		$query.="intro_date=?";
		$query.=" $book[seekoperator] ";
		$params[]=$book['seekintro_date'];
		$queryFlag=1;
	}
	$query=rtrim($query," $book[seekoperator] ");
	$query.=" $desc";

	//No search term
	if($queryFlag==0){
		$page->message('Αδύνατη αναζήτηση, χρησιμοποιήστε όρο αναζήτησης','alert');
		exit();
	}

	$stmt=$pdo->prepare($query);
	$stmt->execute($params);
	$result=$stmt->fetchAll();
	if(isset($_POST['columns'])){
		$booki->printBook($result,$_POST['columns']);
		exit();			
	}
	$booki->booktable($result,$admin);
	exit();
} //END SEARCH

//BOOK IMG URL
if($_POST['method']=='bookimg'){
	$result=$booki->linkQuery("SELECT `bookimg` FROM `books` WHERE `barcode`=$book[barcode]");
	$row=$result->fetch_assoc();
	echo $row['bookimg'];
	exit();	
}//END IMG URL

//BOOK PREVIEW
if($_POST['method']=='bookview'){
	//fetch book data
	$book['barcode']=(int)$book['barcode'];
	$book=$pdo->query("SELECT * FROM `books` WHERE `barcode`=$book[barcode]")->fetch();
	//fetch loan data 
	if($book['loan']=='inloan'){
		$loan=$pdo->query("SELECT `end_date` FROM `loans` WHERE `barcode1`='$book[barcode]' OR `barcode2`='$book[barcode]' OR `barcode3`='$book[barcode]' OR `barcode4`='$book[barcode]'")->fetch();
		$loanEnd=$loan['end_date'];
	}else{
		$loanEnd='';
	}
	//fetch stars an comments
	$comments=[];
	$rank=$pdo->query("SELECT * FROM `rates` WHERE `barcode`=$book[barcode] AND `status`=1")->fetchAll();
	if(count($rank)>0){
		foreach($rank as $rowrank){
			$lfname=$pdo->query("SELECT `lname`, `fname` FROM `users` WHERE `userid`=$rowrank[userid]")->fetch();
			$comments[]=[
				'user'=>mb_substr($lfname['lname'], 0, 1).'** '.mb_substr($lfname['fname'], 0, 1).'** ',
				'comment'=>$rowrank['comment'],
				'star'=>$rowrank['rate'],
				'created'=>$rowrank['created']
			];
		}
	}
	//collect data
	$result=[
		'book'=>$book,
		'loanEnd'=>$loanEnd,
		'comments'=>$comments
	];
	echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
	exit();
} //END BOOK PREVIEW

//ADD WISH LIST
if($_POST['method']=='addToWish'){
	$_SESSION['wishlist']=$book['wishlist'];
	echo $book['wishlist'];
    exit();
} //END ADD WISH LIST
//VIEW WISH LIST
if($_POST['method']=='wishlist'){
	$wishlist=$book['wishlist'];
	$booki->selectBook("SELECT * FROM `books` WHERE `barcode` IN ($wishlist)");
    exit();
} //VIEW ADD WISH LIST
//SAVE WISH LIST
if($_POST['method']=='saveWish'){
	$response=[];
	if (!filter_var($book['email'], FILTER_VALIDATE_EMAIL)) {
		$response=['status'=>false, 'msg'=>'<div class="alert">Παρακαλώ συμπληρώστε σωστό email</div>'];
		echo json_encode($response);
		exit();
	}
	//check if member
	$ismember=$booki->select("SELECT `email` FROM `users` WHERE `email`='$book[email]'");
	if($ismember==0){
		$response=['status'=>false, 'msg'=>'<div class="alert">Δεν είστε εγγεγραμμένο μέλος, η λίστα δεν αποθηκεύτηκε.</div>'];
		echo json_encode($response);
		exit();
	}
	//delete old list for email
	$pdo->query("DELETE FROM `wish` WHERE `email`='$book[email]' LIMIT 1");
	//save list
	$saveWish=$pdo->prepare("INSERT INTO `wish` (`list`,`lfname`,`email`,`tel`, `details`) VALUES (?,?,?,?,?)");
	$saveWish->execute([$book['list'],$book['lfname'],$book['email'],$book['tel'],$book['details']]);
	if($saveWish){
		$response=['status'=>true, 'msg'=>'<div class="success">Η λίστα αποθηκεύτηκε.</div>'];
		echo json_encode($response);
	
		$_SESSION['wishlist']='';
	}else{
		$response=['status'=>false, 'msg'=>'<div class="alert">Η λίστα δεν αποθηκεύτηκε.</div>'];
		echo json_encode($response);
	}
	exit();
} //END SAVE WISH LIST

//Rate system 

//Save Rate
if($_POST['method']=='saveRate'){
	$response=[];
	$israte=$booki->select("SELECT `rateid` FROM `rates` WHERE `barcode`=$book[barcode] AND `userid`=$book[userid]");
	if($israte>0){
		$response=['status'=>false, 'msg'=>'<div class="alert">Υπάρχει ήδη αξιολόγηση για το το βιβλίο</div>'];
		echo json_encode($response);
		exit();
	}

	$saveRate=$pdo->prepare("INSERT INTO `rates` (`comment`,`barcode`,`userid`,`rate`,`status`) VALUES (?,?,?,?,?)");
	$book['comment']=str_replace('\n','<br>',$book['comment']);
	$book['comment']=str_replace('\r','<br>',$book['comment']);
	$saveRate->execute([$book['comment'],$book['barcode'],$book['userid'],$book['rate'],0]);
	if($saveRate){
		$response=['status'=>true, 'msg'=>'<div class="success">Η γνώμη σας μετράει, ευχαριστούμε. <br>Το σχόλιό σας, πριν δημοσιευθεί, θα αξιολογηθεί από τον διαχειριστή της βιβλιοθήκης για τυχόν απρεπή περιεχόμενο.</div>'];
		echo json_encode($response);
	}else{
		$response=['status'=>false, 'msg'=>'<div class="alert">Η αξιολόγησή σας δεν αποθηκεύτηκε. Παρακαλώ δοκιμάστε ξανά</div>'];
		echo json_encode($response);
	}
	exit();
} //END SAVE RATE 

//VIEW BOOK COMMENTS
if($_POST['method']=='viewcomments'){
	$barcode=$book['barcode'];
	//Show book title
	$titleresult=$booki->linkQuery("SELECT `title`, `bookimg` FROM `books` WHERE `barcode`=$barcode");
	$rowtitle=$titleresult->fetch_assoc();
	$title='<img src="'.APP_DOMAIN.'/'.$rowtitle['bookimg'].'" onerror="this.src=\'images/default.png\'"> <span style="margin-left:30px;">'.$rowtitle['title'].'</span>';
	
	//Rates, comments and Votes
	$listcomments=$booki->listComments($barcode);
	$starsRank=$booki->stars($barcode);
	echo '<p>'.$title.' '.$starsRank.'</p>'.$listcomments;
   exit();
} //VIEW BOOK COMMENTS

?>


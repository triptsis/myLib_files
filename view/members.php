<?php
include 'pages/session.php';

include 'classes/class.php';
$booki=new Book();
$page=new Page();
$useri=new User();
$loani=new Loan();
$title='members';
$pagetitle='Μέλη';
include 'pages/header.php';

//GET link for activation User
if(isset($_GET['token'])) { 
	$useri->activation();
}
//Get link from books loan for Rate forms
if(isset($_GET['booksinLoan'])) { 
	$stmt=$pdo->prepare("SELECT * FROM `users` WHERE `email`=? AND `userid`=? AND `status`='active'");	
	$stmt->execute([$_GET['email'], $_GET['userid']]);
	$isuser=$stmt->fetchAll();	
	if(count($isuser)>0){
		foreach($isuser as $row){
			$_SESSION['member_lfname']=$row['lname'].' '.$row['fname'];
			$_SESSION['member_email']=$row['email'];
			$_SESSION['member_userid']=$row['userid'];
		}	
		$_SESSION['expire'] =time()+3600;
		//create hidden input for javascript to read book titles array as string with ,
		echo '<input type="hidden" id="bookTitles" value="booksinLoan">';
	}else{
		$useri->message('Δεν έχετε τα απαραίτητα δικαίωματα','alert');
		exit();
	}
}

if(isset($_SESSION['member_userid'])){
	
?>

<style>
	#mybookresults table, #mybookresults td, #mybookresults th {
  		border: 1px solid;
	}
	#mybookresults table {
  		border-collapse: collapse;
  	}
</style>
<div class="wrapper">
	<div class="left">
		<?php include 'pages/menu.php'; ?>
	</div>

	<div class="right">
		<?php $page->displayLogo($title);?>
		<div class="main">
			<?php 
			//message
	  		$page->message('Από τις επιλογές <i><b>"Τα βιβλία μου"</i></b> και <i><b>"Οι δανεισμοί μου"</i></b> μπορείτε να αξιολογήσετε τα βιβλία που έχετε δανειστεί. Η γνώμη σας μετράει.','infoalert',true);
			$page->displaySearchBook(); 
			$page->quickSearch(); 
			?>
			<div class="info">
				<?php $page->displayInfo(); ?>
			</div>
			<div id="sms"></div>
			<div id="results"></div>
			<div id="loadmore"></div>
			<div id="loanresults">
				<?php $loani->loansMember($_SESSION['member_userid']); ?>
			</div>
			<div id="mybookresults">
				<?php $booki->myBooks($_SESSION['member_userid']); ?>
			</div>

			<?php $page->tag('150','35','Νέα Βιβλία'); ?>
			<div class="latest">
				<?php $booki->block("SELECT * FROM `books` ORDER BY STR_TO_DATE(intro_date, '%d/%m/%Y') DESC, `barcode` DESC LIMIT 20"); ?>
			</div>
		</div>
		<?php include 'pages/footer.php';?>
	</div> 
</div>
<?php 
	include 'pages/copyrights.php';
	include 'pages/modals.php';
}else{
	include_once 'noValidUser.php'; 
}
?>
</body></html>

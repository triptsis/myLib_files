<?php
include 'pages/session.php';

if(isset($_SESSION['library_admin'])){
	$admin=1;
	include 'classes/class.php';
	$booki=new Book();
	$useri=new User();
	$loani=new Loan();
	$page=new Page();
	$title='admin';
	$pagetitle='Διαχείριση';
	include 'pages/header.php';	
?>

<div class="wrapper">
<div class="left">
	<?php include 'pages/menu.php'; ?>
</div>

<div class="right">
	<?php $page->displayLogo($title); ?>
	<div class="main">
		<div class="printmenu">
			<?php include 'pages/printmenu.inc.php'; ?>
		</div>
		<?php
			$booki->refresh_myBooks(); //delete old rows (BEFORE 3 years) from mybooks
		?>


		<?php 
		$inactiveusers=$useri->select("SELECT * FROM `users` WHERE `status`='inactive'"); //Show how many users is for activation
		if($inactiveusers>0){
			$useri->message('Υπάρχουν ('.$inactiveusers.') νέοι χρήστες προς ενεργοποίηση','infoalert',true);
		}

		$timeout=$loani->select("SELECT * FROM `loans` WHERE `status`='timeout'"); //Show how many loans is timeout
		if($timeout>0){
			$loani->message('Υπάρχουν ('.$timeout.') εκπρόθεσμοί δανεισμοί','alert',true);
		}
		?>

		<div class="stats_wrapper">
			<div class="stats" id="loansstats"><?php $loani->loansstats();?></div>
			<div class="stats" id="usersstats"><?php $useri->usersstats();?></div>
			<div class="stats" id="booksstats"><?php $booki->booksstats();?></div>
			<div class="stats" id="loansstats2"><?php $loani->monthlystats();?></div>
		</div>

		<?php $page->quickSearch(); ?>
		<div id="sms"></div>
		<div id="results"> 
			<?php $booki->uploadImg(); ?> 
		</div>
		<div id="loadmore"></div>

		<div id="mylibNews" style="margin-top:30px;">
			<?php $page->tag('250','35','Ενημερώσεις myLib'); ?>
		</div>

	</div>
	<?php include 'pages/footer.php';?>
</div>

</div>

<script>
$('#menuhome').addClass('menuover')
</script>

<?php
	include 'pages/copyrights.php';
	include 'pages/modals.php';
}else{
	include_once 'noValidUser.php';
}
?>
</body></html>



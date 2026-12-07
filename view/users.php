<?php
include 'pages/session.php';

if(isset($_SESSION['library_admin'])){
	$admin=1;
	include 'classes/class.php';
	$useri=new User();
	$booki=new Book();
	$page=new Page();
	$loani=new Loan();
	$title='users';
	$pagetitle='Μέλη';
	include 'pages/header.php';
?>

<div class="wrapper">

	<div class="left">
		<?php include 'pages/menu.php'; ?>
	</div>

	<div class="right">
		<?php $page->displayLogo($title);?>

		<div class="main">
			<div class="printmenu">
				<?php include 'pages/printmenu.inc.php'; ?>
			</div>
			<?php $page->displaySearchUser(); ?>

			<?php $page->quickSearch(); ?>

			<div id="sms"></div>
			<div id="loanresults"></div>
			<div id="results">
				<?php $booki->uploadImg(); ?> 
			</div>
			<div id="loadmore"></div>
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




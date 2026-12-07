<?php
include 'pages/session.php';

if(isset($_SESSION['library_admin'])){
	$admin=1;
	include 'classes/class.php';
	$booki=new Book();
	$useri=new User();
	$loani=new Loan();
	$page=new Page();
	$title='books';
	$pagetitle='Βιβλία';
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
			<?php $page->displaySearchBook($admin,$title); ?>

			<?php $page->quickSearch(); ?>

			<div id="bookalert"></div>
			<div id="sqlalert"></div>
			<div id="sms"></div>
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





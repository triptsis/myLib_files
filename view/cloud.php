<?php
include 'pages/session.php';

if(isset($_SESSION['library_admin'])){
	$admin=1;
	include 'classes/class.php';
	$booki=new Book();
	$useri=new User();
	$loani=new Loan();
	$page=new Page();
	$title='cloud';
	$pagetitle='openLib';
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
			<h3>
				<span style="font-family: Chewy;font-weight: normal;font-size: 25px;margin-right:30px;"><i class="fa fa-cloud-download"></i> openLib cloud</span> <span class="cloudstats"></span> 
			</h3>
			<?php $page->quickSearch($title); ?>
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




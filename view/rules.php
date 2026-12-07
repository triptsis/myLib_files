<?php
session_start();
include 'classes/class.php';
$page=new Page();
$title='intro';
$pagetitle='Κανονισμός Βιβλιοθήκης';
include 'pages/header.php';
?>

<div class="wrapper">
<div class="left">
</div>

<div class="right">
<?php 
$page->backPage();
$page->displayLogo($title);
?>
<div class="main">
<h2 style="margin-top:50px;">Κανονισμός Σχολικής δανειστικής βιβλιοθήκης</h2>
<iframe src="./images/rules.pdf" width="100%" height="600px"></iframe>
</div>

<?php include 'pages/footer.php';?>
</div>

</div>
<?php include 'pages/copyrights.php';?>
</body></html>

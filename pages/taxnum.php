<script src="../js/jquery.min.js"></script>
<script>
$(function(){
	$('div:first').hide();
	window.print();
});
</script>
<meta charset="UTF-8">
<style>
.taxNum{
	display:inline-block;
	text-align:center;
	font-family: Chewy;
	padding-top:5px;
	margin-top:5px;
	margin-right:5px;
	border:1px solid #000;
	width:120px;
	height:60px;
}
</style>

<?php
session_start();
include '../classes/class.php';
$page=new Page();
$booki=new Book();

$n=0;
if(!isset($_GET['distinctBarcodes'])){
    if($_GET['tobarcode']==''){
        $_GET['tobarcode']=$_GET['frombarcode'];
    }
    $tobarcode=(int)$booki->clean($_GET['tobarcode']);
    $frombarcode=(int)$booki->clean($_GET['frombarcode'])-1;
    $stmt=$pdo->prepare("SELECT `barcode`, `cat_number`, `author_letters` FROM `books` WHERE `barcode`=?");
    for($i=$frombarcode;$i<=$tobarcode;$i++){
        $stmt->execute([$i]);
        $book=$stmt->fetch();
        echo '<div class="taxNum">'.$book['cat_number'].'<br>'.$book['author_letters'].' ('.$book['barcode'].')</div>';
    }    
}else{
	$distinctBarcodes=$booki->clean($_GET['distinctBarcodes']);
    $distinctBarcodes=str_replace(" ","",$_GET['distinctBarcodes']);
    $bars=explode(",",$distinctBarcodes);
    foreach($bars as $bar){
        $result=$booki->linkQuery("SELECT * FROM `books` WHERE `barcode`='$bar'");
        $row=$result->fetch_assoc();
		echo '<div class="taxNum">'.$row['cat_number'].'<br>'.$row['author_letters'].' ('.$row['barcode'].')</div>';
	}
}
 
?>

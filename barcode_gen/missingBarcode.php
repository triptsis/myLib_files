<?php
session_start();
include '../classes/class.php';
$page=new Page();
$booki=new Book();
?>
<!DOCTYPE html>
<html><meta charset="UTF-8">
<style>
.barcode{
	display:inline-block;
	text-align:center;
	font-family: Chewy;
	margin-top:5px;
    margin-right:5px;
    border:1px solid #000;
}
</style>
<body>
<?php
$result=$booki->linkQuery("SELECT `barcode` FROM `books` ORDER BY `barcode` DESC LIMIT 1");
$maxBarcode=$result->fetch_assoc();
for($i=1;$i<=$maxBarcode['barcode'];$i++){
    $isbarcode=$booki->select("SELECT `barcode` FROM `books` WHERE `barcode`=$i");
    if($isbarcode==0){
        echo '<div class="barcode">myLib<br>';
        echo '<img src="barcodegen.php?barcodetext='.$i.'" width="150" height="30">';
        echo '<br>'.$i.'</div>';
    }
}
?>
</body></html>
<script>
	window.print();
</script>
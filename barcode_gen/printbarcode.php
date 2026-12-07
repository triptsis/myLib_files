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
if(!isset($_GET['distinctBarcodes'])){
    if($_GET['tobarcode']==''){
        $_GET['tobarcode']=$_GET['frombarcode'];
    }
    for($i=$_GET['frombarcode'];$i<=$_GET['tobarcode'];$i++){
        echo '<div class="barcode">myLib<br>';
        echo '<img src="barcodegen.php?barcodetext='.$i.'" width="150" height="30">';
        echo '<br>'.$i.'</div>';
    }
}else{
    $distinctBarcodes=str_replace(" ","",$_GET['distinctBarcodes']);
    $bars=explode(",",$distinctBarcodes);
    foreach($bars as $bar){
        echo '<div class="barcode">myLib<br>';
        echo '<img src="barcodegen.php?barcodetext='.$bar.'" width="150" height="30">';
        echo '<br>'.$bar.'</div>';
    }
}
?>
<script>
	window.print();
</script>

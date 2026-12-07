<?php
include '../classes/class.php'; 
$booki=new Book();
$booksFeatured=$booki->select("SELECT `barcode` FROM `books` WHERE `featured`=1");
if($booksFeatured>0){
    $query="SELECT `barcode`, `title`, `author`, `bookimg` FROM `books` WHERE `featured`=1 ORDER BY RAND()";
}else{
    $query="SELECT `barcode`, `title`, `author`, `bookimg` FROM `books` ORDER BY RAND() LIMIT 20";
}
$booki->block($query);
?>
 
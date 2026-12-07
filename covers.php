<?php
if(isset($_GET['barcode'])){
    include 'classes/class.php';
    $booki=new Book();
    $barcode =$booki->clean($_GET['barcode']);
    $bookimg=$booki->linkQuery("SELECT `bookimg` FROM `books` WHERE `barcode`=$barcode");
    $row = $bookimg->fetch_assoc();
    $filename=$row['bookimg'];
    $extension=strtolower(end(explode(".", $filename)));
    $handle=fopen($filename,'rb');
    $cover=fread($handle,filesize($filename));
    fclose($handle);
    switch($extension){
        case 'jpg':
            header('Content-type: image/jpeg');
            echo $cover;
        break;
        case 'jpeg':
            header('Content-type: image/jpeg');
            echo $cover;
        break;
        case 'gif':
            header('Content-type: image/gif');
            echo $cover;
        break;
        case 'png':
            header('Content-type: image/png');
            echo $cover;
        break;
    }
}else{
    return false;
}


?>
<?php
session_start();
include '../classes/class.php';
$useri=new User();
$searchTerm = $useri->clean($_GET['term']);
if(isset($_SESSION['library_admin'])){
    $lnames=$useri->linkQuery("SELECT `lname` FROM `users` WHERE `lname` LIKE '$searchTerm%' ORDER BY `lname` ASC");
    $lnamesData = array();
    while($row = $lnames->fetch_assoc()){
        array_push($lnamesData, $row['lname']);
    }
    echo json_encode($lnamesData);
}
?>
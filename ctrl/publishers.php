<?php
session_start();
include '../classes/class.php';
$booki=new Book();
$searchTerm = $booki->clean($_GET['term']);
$publisher=$booki->linkQuery("SELECT DISTINCT `publisher` FROM `books` WHERE `publisher` LIKE '%$searchTerm%' ORDER BY `publisher` ASC");
$publishersData = array();
while($row = $publisher->fetch_assoc()){
    array_push($publishersData, $row['publisher']);
}
echo json_encode($publishersData);

?>
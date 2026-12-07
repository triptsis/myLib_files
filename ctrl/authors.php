<?php
session_start();
include '../classes/class.php';
$booki=new Book();
$searchTerm = $booki->clean($_GET['term']);
$author=$booki->linkQuery("SELECT DISTINCT `author` FROM `books` WHERE `author` LIKE '%$searchTerm%' ORDER BY `author` ASC");
$authorsData = array();
while($row = $author->fetch_assoc()){
    array_push($authorsData, $row['author']);
}
echo json_encode($authorsData);

?>
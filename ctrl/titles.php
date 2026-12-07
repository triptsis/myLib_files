<?php
session_start();
include '../classes/class.php';
$booki=new Book();
$searchTerm = $booki->clean($_GET['term']);
$titles=$booki->linkQuery("SELECT `title` FROM `books` WHERE `title` LIKE '$searchTerm%' ORDER BY `title` ASC");
$titlesData = array();
while($row = $titles->fetch_assoc()){
    array_push($titlesData, $row['title']);
}
echo json_encode($titlesData);

?>
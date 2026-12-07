<?php
session_start();
include '../classes/class.php';
$booki=new Book();
$searchTerm = $booki->clean($_GET['term']);
$place=$booki->linkQuery("SELECT DISTINCT `place` FROM `books` WHERE `place` LIKE '$searchTerm%' ORDER BY `place` ASC");
$placesData = array();
while($row = $place->fetch_assoc()){
    array_push($placesData, $row['place']);
}
echo json_encode($placesData);

?>
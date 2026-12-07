<?php
$sites=['http://mylib.sch.gr','http://mylib.gr','https://mylib.gr'];
$origin=$_SERVER["HTTP_ORIGIN"];

if (in_array($origin, $sites)) {
    header("Access-Control-Allow-Origin: ".$origin);
}
include './classes/class.php';
echo '<span style="color:'.APP_COLOR.';font-weight:bold;">'.APP_NAME.' '.APP_SCHOOL.'</span>';

?>
<?php
define('CLOUD_DOMAIN','https://mylib.gr');// domain του νέφους

//Route System
include 'classes/config.php';
//explode DOMAIN in array
$domain=explode('/',APP_DOMAIN);

//explode the GET requests from url, url[0] is the route
$url = explode('?', $_SERVER['REQUEST_URI'], 2);

$uri=explode('/',$url[0]);

function oops(){
    ?>
    <meta charset="UTF-8"><link href="https://fonts.googleapis.com/css?family=Chewy|Permanent+Marker" rel="stylesheet">
    <div style="margin:10px;text-align:center;" >
    <a href="javascript:history.back()" style="text-decoration:none;color:<?php echo APP_COLOR; ?>;" onmouseover="this.style.color='#cccccc';" onmouseout="this.style.color='<?php echo APP_COLOR; ?>';">
    <span style="font-size:100px;font-family: Chewy, cursive;font-weight:normal;" >myLib</span>
    <br><span style="font-size: 14px;font-weight:bold;" >Σχολική Βιβλιοθήκη</span></a>
    <p>Oops, η σελίδα δεν βρέθηκε...</div>
    <?php 
}

//Default page if not in root myLib folder then $uri cells is >= to $domain cells 
if(count($uri)>=count($domain)){
    oops();
    exit();
}

//define sites routes
//set routes, scan view dir
$routes=scandir('view/');
//remove . .. array values from scan
$routes=array_diff($routes, ['.','..']);

//get last cell of $uri as $route string
$route=$uri[count($uri)-1];
if($route===''){
    require 'view/intro.php';
    exit(); 
}

//Routing, look up if route is in defined routes
if(in_array($route.'.php', $routes)){
    require 'view/'.$route.'.php';
}else{ 
    oops();
}


?>
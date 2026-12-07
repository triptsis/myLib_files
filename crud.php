<?php
$sites=['http://mylib.gr','https://mylib.gr'];
$origin=$_SERVER["HTTP_ORIGIN"];

if (in_array($origin, $sites)) {
    header("Access-Control-Allow-Origin: ".$origin);
    header('Access-Control-Allow-Methods: POST, post');
    header('Access-Control-Max-Age: 3600');
    header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token');
    header('Access-Control-Allow-Credentials: true');
}
//upload config first time for new Library
if($_POST['method']=='uploadConfig'){ 
    if(isset($_FILES['configFile'])){
        $filetmp =$_FILES['configFile']['tmp_name'];
        if (file_exists('./classes/config.php')) {
            unlink('./classes/config.php');
        }
        $loaded=move_uploaded_file($filetmp,'./classes/config.php');
        if($loaded){
            echo '<div class="success"><i class="fa fa-check-circle"></i> config.php uploaded</div>';
        }else{
            echo '<div class="alert">ERROR config.php not uploaded </div>';
        }			
    }
    exit();
}

include 'classes/class.php';
$page=new Page();

if($_POST['method']=='update'){
    function uploadFile($fieldname,$path=NULL){
        if(isset($_FILES[$fieldname])){
            $filename = $_FILES[$fieldname]['name'];
            $filetmp =$_FILES[$fieldname]['tmp_name'];
            if(!isset($path)){
                $path='';			
            }
            if (file_exists($path.$filename)) {
                unlink($path.$filename);
            }
            $loaded=move_uploaded_file($filetmp,$path.$filename);
            if($loaded){
                echo '<div class="success"><i class="fa fa-check-circle"></i> '.$path.$filename.' uploaded to '.APP_SCHOOL.'</div>';
            }else{
                echo '<div class="alert">ERROR '.$path.$filename.' not uploaded to ('.APP_SCHOOLID.') '.APP_SCHOOL.'</div>';
            }			
        }
    }
    uploadFile("updatefile",$_POST['path']);
    exit();
}


if($_POST['method']=='mkdir'){
    if(mkdir($_POST['path'], 0755)){
        echo '<div class="success"><i class="fa fa-check-circle"></i> Folder created '.$_POST['path'].' '.APP_SCHOOL.'</div>';
    }else{
        echo '<div class="alert">Folder NOT created '.$_POST['path'].'  ('.APP_SCHOOLID.') '.APP_SCHOOL.'</div>';
    }
    exit();
}
if($_POST['method']=='delete'){
    if(unlink($_POST['deletepath'])){
        echo '<div class="success"><i class="fa fa-check-circle"></i> Deleted '.$_POST['deletepath'].' '.APP_SCHOOL.'</div>';
    }else{
        echo '<div class="alert">NOT Deleted '.$_POST['deletepath'].'  ('.APP_SCHOOLID.') '.APP_SCHOOL.'</div>';
    }
    exit();
}
if($_POST['method']=='rmdir'){
    if(rmdir($_POST['path'])){
        echo '<div class="success"><i class="fa fa-check-circle"></i> Folder removed '.$_POST['path'].' '.APP_SCHOOL.'</div>';
    }else{
        echo '<div class="alert">Folder NOT removed '.$_POST['path'].'  ('.APP_SCHOOLID.') '.APP_SCHOOL.'</div>';
    }
    exit();
}

/// PDO


try{
	$pdo = new PDO('mysql:dbname='.DB_NAME.';host='.DB_HOST, DB_USER, DB_PASS, [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"]);
}catch(PDOException $e) {
    echo '<div class="alert">'.$e.'</div>';
}


if($_POST['method']=='sqlupdate'){
    $result=$pdo->query($_POST['sqlquery']);
	if($result){
		$page->message('Success SQL '.APP_SCHOOL,'success');
	}else {
		$page->message('Wrong SQL  ('.APP_SCHOOLID.') '.APP_SCHOOL,'alert');
    }
    exit();
}

if($_POST['method']=='sqlSelect'){
    $JSONdata=$pdo->query($_POST['sqlquery'])->fetchAll();
    
    $JSONdata=array_map('cleanJSON',$JSONdata);
    echo json_encode($JSONdata, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
    exit();
}

//clean JSON data
function cleanJSON($str){
    $str=str_replace("'","\'",$str);
    $str=str_replace('"','\"',$str);
    $str=str_replace('\n','',$str);
    $str=str_replace('\r','',$str);
    return $str;
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf8">
    <title></title>
 
    <style> 

    </style>
</head>

<body>
<?PHP
session_start();
if(isset($_SESSION['library_admin']) ){

    if(time()>$_SESSION['expire']){ //if the page is inactive for 30 minutes
        session_destroy(); // destroy session. 
    }else {        
        $_SESSION['expire'] =time()+3600; // update 'login_time' to the last time a page containing this code was accessed.
    }

    include '../classes/class.php';
    $page=new Page();

    $tablename=$_POST['dbtableJSON'];
    $result=$pdo->query("SELECT * FROM `$tablename`")->fetchAll();
    echo json_encode($result,  JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
}
?>

</body>
</html>


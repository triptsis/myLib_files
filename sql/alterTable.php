<?php
session_start();
include '../classes/class.php';
$page=new Page();

if(isset($_POST['pin'])) {
        
    $password=sha1($_POST['pin']);
	$stmt=$pdo->prepare("SELECT * FROM `admins` WHERE `password`=?");	
	$stmt->execute([$password]);
	$result=$stmt->fetchAll();
	if(count($result)>0){
        $_SESSION['library_admin']="admin";
    
    }
}

if(isset($_SESSION['library_admin'])){
?>

<!DOCTYPE html>
<head>
<meta charset="UTF-8">
<title>myLib SQL Query</title>
</head>
<style>
body{
	margin-top: 10px;
	font: 15px 'League Gothic', Arial, sans-serif;
	background: #e4e0f3;
}
.wrapper{
	width:50%;
	margin:0 auto;
	background-color: #ffffff;
	border-radius:5px;
	box-shadow: 0 0 10px 3px rgba(44,82,100,.75);
	padding:10px 10px 10px 10px;
}
.success{
	background: #d4edda;
	border-radius:5px;
	padding:10px 5px 10px 10px;
	color: #155724;
	border:1px solid #c3e6cb;
	position: relative;
	margin: 5px;
} 
.alert{
	background: #f8d7da;
	border-radius:5px;
	padding:10px 5px 10px 10px;
	color: #721c24;
	border:1px solid #f5c6cb;
	position: relative;
	margin: 5px;
}
input, select, textarea{
	margin:0px 0px 5px 0px;
	padding:10px 5px 10px 10px;
	background-color: #eeeeee;
	border-radius:3px;
	border:0;
	border-bottom:2px solid #ddd;
	font-family:Lucida Grande,Lucida Sans,Arial,FontAwesome;
}
input:focus, textarea:focus, select:focus { 
	background-color: #ddd;
}
.redBtn{
	background-color: #d9534f;
	border-color: #d43f3a;
	color:#fff;
}
.redBtn:hover{
	background-color: #d43f3a;
}
.blueBtn{
	background-color: #1e91cf;
	border-color: #2e6da4;
	color:#fff;
}
.blueBtn:hover{
	background-color: #2e6da4;
}
</style>
<body>
<div class="wrapper">
<h3>SQL Statement</h3>
<form method="POST" action="">
	<p><textarea name="query" cols="100" rows=10></textarea></p>
	<input type="submit" value="SQL" class="blueBtn" name="SQLquery"> <input type="reset" value="Clear" class="redBtn">
</form>
<a href="myLib.sql" > Tables stracture </a>

<div>
<hr>
<h3>Ενημερώσεις αρχείων:</h3>
<form method="POST" enctype="multipart/form-data" action="">
	<table class="noborder">
    <tr><td style="width:300px;">Μονοπάτι: <select name="path">
    <option value="">root</option><option value="ctrl/">ctrl/</option><option value="view/">view/</option><option value="classes/">classes/</option><option value="js/">js/</option><option value="pages/">pages/</option>
    <option value="css/">css/</option><option value="images/">images/</option><option value="barcode_gen/">barcode_gen/</option>
    <option value="cards_gen/">cards_gen/</option><option value="sql/">sql/</option><option value="css/images/">css/images/</option><option value="pages/imgbarcode/">pages/imgbarcode/</option>
    </select></td>
    <td>Επιλογή αρχείου: <input type="file" name="updatefile" > <input type="submit" value="Ενημέρωση" class="blueBtn" name="submitFile"></td></tr>
    </table>
</form>
</div>

<?php

if(isset($_POST['SQLquery'])){
	$query=$_POST['query'];
	try {
		$stmt=$pdo->query($query);
		$page->message('SQL Query success','success');
	}catch (Exception $e){
		$page->message('ERROR SQL Query failed','alert');
	}
}


if(isset($_POST['submitFile'])){

    if(isset($_FILES['updatefile'])){
        $filename = $_FILES['updatefile']['name'];
        $filetmp =$_FILES['updatefile']['tmp_name'];
        
        $path=$_POST['path'];			
        
        if (file_exists('../'.$path.$filename)) {
            unlink('../'.$path.$filename);
        }
        $loaded=move_uploaded_file($filetmp,'../'.$path.$filename);
        if($loaded){
            $page->message('Success '.$path.$filename.' uploaded ','success');
        }else{
            $page->message('ERROR '.$path.$filename.' not uploaded ','alert');
        }			
    }
 
}
?>
</div>
</body></html> 
<?php
}else{
	echo '<form action="" method="POST">PIN: <input type="password" name="pin"> <input type="submit" value="OK"></form>';
}
?>



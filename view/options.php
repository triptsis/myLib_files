<?php
include 'pages/session.php';

if(isset($_SESSION['library_admin'])){
	$admin=1;
	include 'classes/class.php';
	$loani=new Loan();
	$useri=new User();
	$booki=new Book();
$page=new Page();
$title='options';
$pagetitle='Ρυθμίσεις';
include 'pages/header.php';
?>
<script src="js/table2excel.js"></script>
<script src="js/table2csv.js"></script>
<style>
input, select{
	background-color: #fff;
}
</style>
<body>
<div class="wrapper">
<div class="left">
	<?php include 'pages/menu.php'; ?>
</div>

<div class="right">
<?php $page->displayLogo($title);?>
<div class="main">
<div style="margin-top:50px;margin-bottom:30px;"><span style="font-family: Chewy;font-weight: normal;font-size: 25px;">Ρυθμίσεις myLib</span></div>
<div id="sms"></div>
<label><i class="fa fa-file-pdf-o"></i> Κανονισμός λειτουργίας: </label> Αρχείο pdf: 
<form method="post" action="" enctype="multipart/form-data"> 
        <label class="uploadBtn" for="rulesFile">Επιλέξτε αρχείο</label>
        <input type="file" name="rulesFile" id="rulesFile" style="display:none" accept=".pdf"> <span id="rulesFilename"></span>
		<button type="submit" class="blueBtn"><i class="fa fa-upload linkhover"></i> Αποθήκευση</button>
</form>
<?php
//save rules
if(isset($_FILES['rulesFile'])){
	$filename='./images/rules.pdf';
	$extension = strtolower( pathinfo($_FILES['rulesFile']['name'], PATHINFO_EXTENSION));
	if($extension=='pdf'){
		if(move_uploaded_file($_FILES['rulesFile']['tmp_name'], $filename)){
			$page->message('Επιτυχής ανέβασμα αρχείου','success');
		}else{
			$page->message('Αδύνατη η μεταφόρτωση του αρχείου','alert');
		}
	}else{
		$page->message('Αδύνατη η μεταφόρτωση του αρχείου, μόνο αρχεία pdf.','alert');
	}
}

//get myLib admin settings values
$options=$pdo->query("SELECT `userRegistration`, `loanDays`, `userYears` FROM `admins` WHERE `adminid`=1")->fetch();
?>

<hr>
<label><i class="fa fa-newspaper-o"></i> Νέα - Ανακοινώσεις: </label> <i class="fa fa-plus-circle linkhover" id="newnews" style="font-size:22px;margin-right: 10px;margin-left: 10px;" title="Νέα ανακοίνωση"></i>  <a href="news" target="_self"><i class="fa fa-cog linkhover" style="font-size:22px;" title="Επεξεργασία"></i> </a>
<hr>
<label><i class="fa fa-key"></i> Αλλαγή κωδικού: </label> <i class="fa fa-cog linkhover" id="changepassword" style="font-size:22px;margin-right: 10px;margin-left: 10px;" title="Αλλαγή κωδικού"></i>  
<label>Επαναφορά κωδικού: </label> <i class="fa fa-refresh linkhover" id="resetpassword" style="font-size:22px;margin-right: 10px;margin-left: 10px;" title="Επαναφορά κωδικού"></i> 
<hr>
<label><i class="fa fa-user"></i> Στοιχεία Διαχειριστή:</label><br>
<?php
	//look for email address in db	
	try {
		$adminResults=$pdo->query("SELECT `adminName`, `adminEmail` FROM `admins` WHERE `adminid`=1")->fetch();
		if($adminResults['adminName']==NULL || $adminResults['adminName']==''){
			$adminName=ADMIN_ΝΑΜΕ;
			$adminEmail=MAIL_ADMIN;
		}else{
			$adminName=$adminResults['adminName'];
			$adminEmail=$adminResults['adminEmail'];
		}
	} catch (Throwable $th) {
		$adminName=ADMIN_ΝΑΜΕ;
		$adminEmail=MAIL_ADMIN;
	}
?>
Ονοματεπώνυμο: <input type="text" id="adminName" placeholder="Ονοματεπώνυμο διαχειριστή" title="Ονοματεπώνυμο" value="<?php echo $adminName;?>" style="width:300px;"> 
Email: <input type="email" id="adminEmail" placeholder="Email διαχειριστή" title="Email" value="<?php echo $adminEmail;?>"> 
<button style="margin-left:20px;" id="saveAdmin" title="Αποθήκευση Διαχειριστή " class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> 
<hr>
<label><i class="fa fa-group"></i> Δυνατότητα εγγραφής στα μέλη</label> 
<?php
if($options['userRegistration']=='no'){
	echo '<span style="color:#665874;margin-left:10px;font-size:26px;font-weight:bold;" id="userReg" status="no" title="Κλικ ενεργοποίηση"><i class="fa fa-toggle-off linkhover"></i></span>';
}else{
	echo '<span style="color:blue;margin-left:10px;font-size:26px;font-weight:bold;" id="userReg" status="yes" title="Κλικ απενεργοποίηση"><i class="fa fa-toggle-on linkhover"></i></span>';
}
?>
<hr>
<label><i class="fa fa-calendar"></i> Προκαθορισμένες ημέρες δανεισμού </label> <input type="number" style="width:50px;" id="loanDays" placeholder="Ημέρες δανεισμού" min=1 step=1 value="<?php echo $options['loanDays']; ?>"> <button style="margin-left:20px;" id="saveLoanDays" title="Αποθήκευση Ημέρες δανεισμού" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button>
<hr>
<label><i class="fa fa-calendar"></i> Χρόνος ενεργοποίησης μέλους (έτη)</label> <input type="number" style="width:50px;" id="userYears" placeholder="Χρόνος ενεργός" min=1 step=1 value="<?php echo $options['userYears']; ?>"> <button style="margin-left:20px;" id="saveUserYears" title="Αποθήκευση Χρόνος ενεργός" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button>
<hr>
<label><i class="fa fa-book"></i> Προσθήκη θεματικής κατηγορίας</label> <input type="text" id="catName" placeholder="θεματική κατηγορία"> <input type="text" id="catDDC" placeholder="Ταξιν αρ" size="10"> <button style="margin-left:20px;" id="saveCat" title="Αποθήκευση Θεματικής κατηγορίας" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> 
<hr>
<label><i class="fa fa-pencil-square-o"></i> Επιστολή Γονικής Συναίνεσης</label> <a href="cards_gen/parents.php" target="_blank"><button class="blueBtn"><i class="fa fa-print" style="font-size:22px;margin-right:10px;margin-left:10px;"></i></button></a>
<hr>
<form method="POST" action="pages/exportExcel.php" target="_blank">
<label><i class="fa fa-download"></i> Λήψη αντιγράφων ασφαλείας XLS: </label>Πίνακας: <select name="dbtableExcel" title="Πίνακας της βάσης"><option value="books">Βιβλία</option><option value="users">Μέλη</option><option value="loans">Δανεισμοί</option><option value="mybooks">Ιστορικό Δανεισμών</option></select> 
<button style="margin-left:20px;" title="Λήψη πίνακα/εξαγωγή σε xls αρχείο" class="blueBtn"><i class="fa fa-download"></i> xls</button>
</form>
<br>
<form method="POST" action="pages/exportJSON.php" target="_blank">
<label><i class="fa fa-download"></i> Λήψη αντιγράφων ασφαλείας JSON: </label>Πίνακας: <select name="dbtableJSON" title="Πίνακας της βάσης"><option value="books">Βιβλία</option><option value="users">Μέλη</option><option value="loans">Δανεισμοί</option><option value="mybooks">Ιστορικό Δανεισμών</option></select> 
<button style="margin-left:20px;" title="Λήψη πίνακα/εξαγωγή σε JSON αρχείο" class="blueBtn"><i class="fa fa-download"></i> JSON</button>
</form>

<p><label><i class="fa fa-download"></i> Λήψη εξώφυλλων βιβλίων: </label> <button class="blueBtn" id="backupcover"><i class="fa fa-download" style="font-size:22px;margin-right: 10px;margin-left: 10px;" title="Εξώφυλλα βιβλίων"></i> (zip)</button></p> 
<hr>
<form action="" method="post" name="uploadCSV" enctype="multipart/form-data">
<label><i class="fa fa-upload"></i> Ανέβασμα αντιγράφων ασφαλείας ή εισαγωγή νέων βιβλίων/μελών :</label> 
<p>Επιλέξτε πίνακα: <select name="dbtable2" title="Πίνακας της βάσης"><option value="">Επιλέξτε πίνακα</option><option value="books">Βιβλία</option><option value="users">Μέλη</option><option value="loans">Δανεισμοί</option><option value="mybooks">Ιστορικό Δανεισμών</option></select><br>
Επιλογή xls ή JSON αρχείου: <input type="file" name="file" > <button type="submit" name="import" class="enterBtn-modal blueBtn"><i class="fa fa-upload"></i> Ανέβασμα</button></p>
</form>
Πρότυπα αρχείων (.xls) : <a href="sql/books.xls" class="linkhover">Βιβλία</a> - <a href="sql/users.xls" class="linkhover">Μέλη</a><br>
Πρότυπα αρχείων (.json) : <a href="sql/books.json" class="linkhover">Βιβλία</a> - <a href="sql/users.json" class="linkhover">Μέλη</a>
<div class="warning">Μόνο στην εισαγωγή νέων βιβλίων από αρχείο, παρακαλώ να στέλνετε το αρχείο σας στο lib@1epal-edess.pel.sch.gr προκειμένου να εισάγουμε και τα βιβλία σας στο νέφος. </div>
<hr>

<?php //UPLOAD-BACKUP files in db
	if (isset($_POST['import'])) {
		include 'pages/backup.php';
	}  //END UPLOAD
?>

</div>

<?php include 'pages/footer.php';?>
</div>

</div> <?php include 'pages/copyrights.php';?>

</body></html>



<div id="backupresults"></div>

<?php
	include 'pages/modals.php';

}else{ 
	include_once 'noValidUser.php';
}
?>
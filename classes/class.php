<?php
include 'config.php';

//if session token not exist, create one
if (empty($_SESSION['token'])) {
	$_SESSION['token'] = bin2hex(random_bytes(32));
	
}

try{
	$pdo = new PDO('mysql:dbname='.DB_NAME.';host='.DB_HOST, DB_USER, DB_PASS, [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"]);
}catch(PDOException $e) {?>
	<meta charset="UTF-8"><link href="https://fonts.googleapis.com/css?family=Chewy|Permanent+Marker" rel="stylesheet">
    <div style="margin:10px;text-align:center;" >
    <a href="" style="text-decoration:none;color:<?php echo APP_COLOR; ?>;" onmouseover="this.style.color='#cccccc';" onmouseout="this.style.color='<?php echo APP_COLOR; ?>';">
    <span style="font-size:100px;font-family: Chewy, cursive;font-weight:normal;" >myLib</span>
    <br><span style="font-size: 14px;font-weight:bold;" >Σχολική Βιβλιοθήκη</span></a>
    <p>Oops, η σελίδα δεν λειτουργεί... (no db connection) προσπαθήστε αργότερα</div>

<?php
}
	
class DBconnect{
	private $_host=DB_HOST;
	private $_username=DB_USER;
	private $_password=DB_PASS;
	private $_dbname=DB_NAME;
	protected $link;
	protected $pdo;
	
	public function __construct($pdo=NULL){
		if(isset($pdo)) {
			$this->pdo=$pdo;
		}
		$this->link=new mysqli($this->_host,$this->_username,$this->_password,$this->_dbname);
		if($this->link->connect_error) {
			exit();
		}
		$this->link->set_charset("utf8");
	}
	public function prepare($query){
		return $this->link->prepare($query);
	}
	public function clean($value){
		if(isset($value)){
			$value=htmlspecialchars($value);
			$value=trim($value);
			$value=str_ireplace( '\'', '',$value);
			
			return $this->link->real_escape_string($value);
		}
	}
	public function exec($query){
		$result=$this->link->query($query);
		if(!$result){
			return false;	
		}
		return true;   //returns true
	}
	public function insertedId($query){
		$result=$this->link->query($query);
		if(!$result){
			$this->message("Αδύνατη υποβολή ερωτήματος!!!","alert");
			return false;	
		}
		return $this->link->insert_id;   //returns the last inserted id
	}
	public function select($query){
		$result=$this->link->query($query);
		if(!$result){
			//$this->message("Αδύνατη υποβολή ερωτήματος!!!","alert");
			return false;	
		}
		return $result->num_rows;   //returns num_rows
	}
	public function linkQuery($query){
		$result=$this->link->query($query);
		if(!$result){
			$this->message("Αδύνατη υποβολή ερωτήματος!!!","alert");
			return false;	
		}
		return $result;   //returns result
	}
	public function message($message,$class,$close=NULL){
		if($close==true){
			$close='<span class="close">&times;</span>';
		}
		if($class=='success') {
			$fa='<i class="fa fa-check-circle"></i>';
		}else {
			$fa='';
		}
		echo <<<OUTPUT
		<div class="$class">$fa $message $close</div>
OUTPUT;
	}
	public function sendEmail($subject,$message,$to){
		include 'config.mail.php';
		$mail->Subject = $subject;
		$mail->Body    = $message;
		$mail->addAddress($to);
		if($mail->send()) {
			$this->message("Επιτυχής αποστολή email","success");
			$mail->ClearAllRecipients();
		}else{
			$this->message('Αποτυχία αποστολής email','alert');
		}
	}
	public function Email($subject,$message,$to){
		include 'config.mail.php';
		$mail->Subject = $subject;
		$mail->Body    = $message;
		$mail->addAddress($to);
		if($mail->send()) {
			$mail->ClearAllRecipients();
			return true;
		}else{
			$mail->ClearAllRecipients();
			return false;
		}
	}
} //end class
//-----------------------------------------------------------------------------------------

class Page extends DBconnect{
	public function __construct($pdo=NULL) {
		parent::__construct($pdo);	
	}
	public function backPage(){
		?>
		<label class="linkhover" onclick="javascript:history.back()" style="float:right;cursor:pointer;">Επιστροφή <i class="fa fa-sign-out"></i></label>
		<?php
	}
	public function displayLogo($title=NULL){ 
		?>  
		<header> 
		<?php
		$backArr=["intro","wish","rates","newsletter","allBooks"];
		if(in_array($title, $backArr)){
			echo '<div style="float:right;"><span style="margin-right:10px; font-family: Chewy;font-weight: normal;font-size:20px;color:'.APP_COLOR.'">'.APP_LOGO.'</span></div>';
		}elseif($title=='members'){
			echo '<div style="float:right;"><span style="margin-right:10px; font-family: Chewy;font-weight: normal;font-size:20px;color:'.APP_COLOR.'">'.APP_LOGO.'</span> Μέλος, <i>'.$_SESSION['member_lfname'].'<br>('.$_SESSION['member_email'].')</i> | <label id="menulogout" class="linkhover">Έξοδος <i class="fa fa-sign-out"></i></label></div>';
		}else{
			echo '<div style="float:right;"><span style="margin-right:10px; font-family: Chewy;font-weight: normal;font-size:20px;color:'.APP_COLOR.'">'.APP_LOGO.'</span> Διαχείριση | <label id="menulogout" class="linkhover">Έξοδος <i class="fa fa-sign-out"></i></label></div>';	
		}
		?>
			<span class="title"><?php echo APP_NAME.' '.APP_SCHOOL; ?></span>
		</header>
		<?php
	}
	public function displayInfo(){
	?>
		<iframe src="<?php echo CONTACT_MAP; ?>" width="700" height="350" frameborder="0" style="border:1px solid black;" allowfullscreen></iframe>
		<p><i class="fa fa-map"></i> <?php echo CONTACT_ADDRESS.'<br>'.CONTACT_CITY.' '.CONTACT_NOMOS.' '.CONTACT_TK; ?>
		<p><i class="fa fa-phone"></i> <?php echo CONTACT_TEL; ?></p>
		<p><i class="fa fa-fax"></i> <?php echo CONTACT_FAX; ?></p>
		<p><i class="fa fa-envelope"></i> <?php echo MAIL_CARD; ?><br>myLib@sch.gr</p>
		<p><i class="fa fa-globe"></i> <a href="<?php echo CONTACT_URL; ?>" target="_blank" style="text-decoration: none"><label style="cursor: pointer;"><?php echo CONTACT_URL; ?></label></a></p>
	<?php
	}
	public function quickSearch($title=NULL){
		if(isset($_SESSION['library_admin'])){
			if($title==='cloud'){
				echo '<div class="quickSearch"><input type="text" id="cloudterm" placeholder="&#xf0c2; &nbsp; Τίτλος, Συγγραφέας, ISBN (Press Enter)" title="Press Enter"></div>';
			}else{
				echo '<div class="quickSearch"><input type="text" id="term" placeholder="&#xf002; &nbsp; Barcode, Τίτλος, Συγγραφέας, Εκδόσεις, Θέμα, ISBN, Λέξεις Κλειδιά" title="Press Enter"></div>';
			}
		}else{ 	
			echo '<div class="quickSearch"><input type="text" id="term" placeholder="&#xf002; &nbsp; Τίτλος, Συγγραφέας, Εκδόσεις, Θέμα, ISBN, Λέξεις Κλειδιά" title="Press Enter"></div>';
		}
	}
	public function displaySearchBook($admin=NULL,$title=NULL){
	?>
	<div class="search" id="searchBook">
		<div style="float: right; position:relative;">
			<?php 
			if($title=='prints') {
				echo '<label id="viewcolumns" style="float:right;font-size:24px;font-weight:bold;" title="Προσαρμόστε τις στήλες"><i class="fa fa-bars linkhover"></i></label><br>';
				$this->getcolumn('books');
			} ?>		
		</div>
		<?php
		if($title=='prints') {
			echo '<h3>Αναφορές Βιβλίων</h3>';
		}else{
			echo '<h3><i class="fa fa-book"></i> Αναζήτηση Βιβλίου</h3>';
		}
		?>
		<p>
			<?php 
			if(isset($admin)){ 
				echo '<input type="text" id="seekbarcode" placeholder="Barcode βιβλίου" title="Barcode βιβλίου" autofocus> <input type="text" id="startbarcode" placeholder="Από" title="Barcode βιβλίου" size=4> - <input type="text" id="endbarcode" placeholder="Εώς" title="Barcode βιβλίου" size=4> <i class="fa fa-sort-numeric-asc linkhover" id="orderBy" title="Αύξουσα ταξινόμηση Barcodes" style="font-size:20px;margin-left:10px;"></i>';
				echo '<input type="text" id="seekintro_date" placeholder="Ημερ εισαγωγής" title="Ημερ εισαγωγής" style="margin-left:20px;"> ';
				echo '<select style="margin-left:20px;" id="booksInLoan"><option value="">Κατάσταση βιβλίου</option><option value="inloan">Σε δανεισμό</option><option value="noloan">Αδύνατος δανεισμός</option></select> ';
				echo '<span class="linkhover" style="margin-left:20px;" id="booksFeatured"><i class="fa fa-thumbs-o-up"></i> Προτάσεις</span>';
			} ?> 
		</p>
		<p>
			<input type="text" id="seekisbn" placeholder="ISBN βιβλίου" title="ISBN βιβλίου"> 
			<input type="text" id="seektitle" placeholder="Τίτλος βιβλίου" title="Τίτλος βιβλίου"> 
			<input type="text" id="seekauthor" placeholder="Συγγραφέας" title="Αναζήτηση Συγγραφέα"> 
			<input type="text" id="seekkeywords" placeholder="Λέξεις κλειδιά" title="Αναζήτηση με Λέξεις κλειδιά">
			<?php $this->placeList(); ?> 
			<span class="linkhover" style="margin-left:20px;" id="allBooksLink" onclick="location.href='allBooks';"><i class="fa fa-book"></i> Προβολή καταλόγου</span>
		</p>
		<p>
			<input type="text" id="seekpublisher" placeholder="Εκδότης" title="Αναζήτηση Έκδότη"> 
			<select id="seekcategory" title="Θεματικές κατηγορίας" style="max-width:200px;">
			<option value="">Θεματικές κατηγορίες</option>
			<?php $this->categoryList(); ?>
			</select> <input type="text" id="seekcategory2" placeholder="Αναζήτηση Θεματικής Κατηγορίας" title="Αναζήτηση Θεματικής Κατηγορίας" style="width:250px;">
			<input type="text" id="seekcat_number" placeholder="Ταξιν. DDC" title="Αναζήτηση Ταξινομικού DDC" style="max-width:100px;"> σύνθετη: 
			<select id="seekoperator" title="Τελεστής αναζήτησης 'Η-ΚΑΙ">
			<option value="OR">Ή</option>
			<option value="AND">ΚΑΙ</option>
			<?php 
				if($title=='prints') {echo '<option value="tax" title="Εκτύπωση ταξιθετικών αρ">Ταξιθετικοί Αρ</option><option value="mybooks" title="Ιστορικό δανεισμών βιβλίου (barcode)">Ιστορικό βιβλίου</option>';}
			?>
			</select>&nbsp;&nbsp;<button id="seekbtn" title="Αναζήτηση" class="blueBtn" style="margin-left:30px;"><i class="fa fa-search"></i> Αναζήτηση</button>
		</p>		
	</div>
	<?php
	}
	public function placeList(){
		$placeList=$this->link->query("SELECT DISTINCT `place` FROM `books` WHERE `place`<>'' ORDER BY `place` ASC");
		if($placeList->num_rows>0){
			echo '<select id="seekplace"><option value="">Επιλέξτε Θέση/Ράφι:</option>';
			while ($row=$placeList->fetch_assoc()){
				echo '<option value="'.$row['place'].'">'.$row['place'].'</option>';
			}
			echo '</select>';
		}else{
			echo '';
		}
	}
	public function categoryList(){
		$categoryList=$this->link->query("SELECT `category`, count(*) as `categorytotal` FROM `books` GROUP BY `category` ORDER BY `category` ASC");
		while ($row=$categoryList->fetch_assoc()){
			echo '<option value="'.$row['category'].'">'.$row['category'].' ('.$row['categorytotal'].')</option>';
		}
	}
	public function displaySearchUser($title=NULL){
	?>
	<div class="search" id="searchUser">
		<div style="float: right;">
		<?php 
		if($title=='prints') {
			echo '<label id="viewcolumns" style="float:right;font-size:24px;font-weight:bold;" title="Προσαρμόστε τις στήλες"><i class="fa fa-bars linkhover"></i></label><br>';
			$this->getcolumn('users'); 
		} ?>		
		</div>
		<?php
		if($title=='prints') {
			echo '<h3>Αναφορές Μελών</h3>';
		}else{
			echo '<h3><i class="fa fa-user"></i> Αναζήτηση Μελών</h3>';
		}
		?>
		<p>
			<input type="text" id="seekuserid" placeholder="Userid Μέλους" title="Userid Μέλους" autofocus> 
			<input type="text" id="seekat" placeholder="ΑΤ ή Σχ. Τάξη" title="ΑΤ ή Σχ. Τάξη"> 
			<select id="seekcat_user" title="Κατηγορία Μέλους">
				<option value="">Κατηγορία Μέλους</option>
				<option value="Μαθητής">Μαθητής</option>
				<option value="Εργαζόμενος">Εργαζόμενος</option>
				<option value="Μέλος">Μέλος</option>
			</select>
		</p> 
		<p>
			<input type="text" id="seeklname" placeholder="Επώνυμο Μέλους" title="Επώνυμο Μέλους"> 
			<input type="text" id="seekfname" placeholder="Όνομα Μέλους" title="Όνομα Μέλους"> σύνθετη: 
			<select id="seekoperator" title="Τελεστής αναζήτησης 'Η-ΚΑΙ">
				<option value="OR">Ή</option>
				<option value="AND">ΚΑΙ</option>
				<option value="all">ΟΛΟΙ</option>
				<option value="active">Ενεργός</option>
				<option value="inactive">Ανενεργός</option>
				<option value="timeout">Έληξε</option>
			<?php 
				if($title=='prints'){
					echo '<option value="loanstory">Ιστορικό δανεισμών</option>';
				}
			?>
			</select>&nbsp;&nbsp;<button id="seekbtn" title="Αναζήτηση" class="blueBtn" style="margin-left:30px;"><i class="fa fa-search"></i> Αναζήτηση</button>
		</p>
	</div>
	<?php	
	}
	public function displaySearchLoan($title=NULL){
	?>
		<div class="search" id="searchLoan">
		<?php
		if($title=='prints') {
			echo '<h3>Αναφορές Δανεισμών</h3>';
		}else{
			echo '<h3><i class="fa fa-external-link"></i> Αναζήτηση Δανεισμών</h3>';
		}
		?>
		<p>
			<input type="text" id="seekbarcode" placeholder="Barcode βιβλίου" title="Barcode βιβλίου"> 
			<input type="text" id="seekuserid" placeholder="Userid Μέλους" title="Userid Μέλους"> 
			<input type="text" id="seekloanid" placeholder="Loanid δανεισμού" title="Loanid δανεισμού"> 
			<span class="linkhover" style="margin-left:20px;" id="booksInLoan"><i class="fa fa-external-link"></i> Σε δανεισμό</span>
		</p>  
		<p>
			<input type="text" id="seeklfname" placeholder="Επώνυμο Όνομα Μέλους" title="Επώνυμο Όνομα Μέλους"> 
			<input type="text" id="date_loan" placeholder="Ημερ. Δανεισμού" title="Ημερ. Δανεισμού"> 
			<select id="seekloanstatus" title="Κατάσταση δανεισμού">
				<option value="all">ΟΛΟΙ (δανεισμοί)</option>
				<option value="active">Ενεργοί</option>
				<option value="timeout">Εκπρόθεσμοι</option>
			</select> σύνθετη:   
			<select id="seekoperator" title="Τελεστής αναζήτησης 'Η-ΚΑΙ">
				<option value="AND">ΚΑΙ</option><option value="OR">Ή</option>
			</select>&nbsp;&nbsp;<button id="seekbtn" title="Αναζήτηση" class="blueBtn" style="margin-left:30px;"><i class="fa fa-search"></i> Αναζήτηση</button>
		</p>
		</div>
	<?php	
	}
	public function displayTaxNum($title=NULL){
		?>
			<div class="search" id="searchtax">
			<h3><i class="fa fa-tag"></i> Εκτύπωση Ταξιθετικών αριθμών</h3>
			<p><input type="text" id="frombarcode" placeholder="Από" title="Έναρξη αρίθμησης" size=4> - <input type="text" id="tobarcode" placeholder="Έως" title="Τέλος αρίθμησης" size=4> συνεχόμενοι αριθμοί (barcode) ή διακριτοί </p>
			<p><input type="text" id="distinctBarcodes" size=50 placeholder="Οι αριθμοί χωρισμένοι με κόμμα π.χ. 2,45,11" title="Οι αριθμοί χωρισμένοι με κόμμα π.χ. 2,45,11"> &nbsp;&nbsp;<a href="" target="_blank" id="printTax"><i class="fa fa-print linkhover" style="font-size:26px;" title="Εκτύπωση"></i></a></p>
			</div>
		<?php
		}
	public function displaySearchBarcode($title=NULL){
	?>
		<div class="search" id="searchbarcode">
		<h3><i class="fa fa-barcode"></i> Εκτύπωση αριθμών Barcodes</h3>
		<p><input type="text" id="frombarcode" placeholder="Από" title="Έναρξη αρίθμησης" size=4> - <input type="text" id="tobarcode" placeholder="Έως" title="Τέλος αρίθμησης" size=4> συνεχόμενοι αριθμοί (barcode) ή διακριτοί </p>
		<p><input type="text" id="distinctBarcodes" size=50 placeholder="Οι αριθμοί χωρισμένοι με κόμμα π.χ. 2,45,11" title="Οι αριθμοί χωρισμένοι με κόμμα π.χ. 2,45,11"> &nbsp;&nbsp;<a href="" target="_blank" id="printBarcodes"><i class="fa fa-print linkhover" style="font-size:26px;" title="Εκτύπωση"></i></a></p>
		<a href="barcode_gen/missingBarcode.php" target="_blank" class="linkhover"><i class="fa fa-barcode"></i> Ελεύθεροι Αριθμοί Barcode</a>
		 <a href="barcode_gen/nextBarcodes.php" target="_blank" class="linkhover" style="margin-left:10px;"> Επόμενοι (100) Αριθμοί Barcode</a>
		</div>
	<?php
	}
	public function displaySearchCard($title=NULL){
		?>
			<div class="search" id="searchcard">
			<h3><i class="fa fa-address-card"></i> Εκτύπωση Κάρτας Μέλους</h3>
			<p><input type="text" id="fromuserid" placeholder="Από" title="Έναρξη αρίθμησης" size=4> - <input type="text" id="touserid" placeholder="Έως" title="Τέλος αρίθμησης" size=4> συνεχόμενοι αριθμοί Μελών (userid) ή διακριτοί </p>
			<p><input type="text" id="distinctuserid" size=50 placeholder="Οι αριθμοί χωρισμένοι με κόμμα π.χ. 2,45,11" title="Οι αριθμοί χωρισμένοι με κόμμα π.χ. 2,45,11"> &nbsp;&nbsp;<a href="" target="_blank" id="printCards"><i class="fa fa-print linkhover" style="font-size:26px;" title="Εκτύπωση"></i></a></p>
			</div>
		<?php
	}
	public function news($limit=NULL){
		if(isset($_SESSION['library_admin'])){
			$edit='<i class="fa fa-cog linkhover" id="editnews" title="Επεξεργασία" style="font-size:22px;margin-left:20px"></i>';
			$delete='<i class="fa fa-trash linkhover" id="deletenews" title="Διαγραφή" style="font-size:22px;"></i>';
		}else{
			$edit='';
			$delete='';
		}
		if(!isset($limit)){
			$result=$this->link->query("SELECT * FROM `news` ORDER BY `newsid` DESC");
			
		}else{
			$result=$this->link->query("SELECT * FROM `news` ORDER BY `newsid` DESC LIMIT $limit");
			if($result->num_rows>$limit){
				$viewall='<small><i><a href="/news" target="_self" class="linkhover">Προβολή όλων</a></i></small>';
			}
		}
		while ($row=$result->fetch_assoc()){
			echo <<<OUTPUT
			<p newsid="$row[newsid]" > <span title="Προβολή" id="viewnews" onmouseover="this.style.color='#dddddd';" onmouseout="this.style.color='';">$row[title]</span> <span style="margin-left:20px;"> $edit $delete </span></p>	
OUTPUT;
		}
		echo $viewall;
	}
	public function viewnews($newsid){
		$result=$this->link->query("SELECT * FROM `news` WHERE `newsid`='$newsid'");
		$row=$result->fetch_assoc();
		echo <<<OUTPUT
			<h3>$row[title]</h3>
			<p>$row[message]</p>
			<small><i>Δημιουργία: $row[created]</i></small>
OUTPUT;
	}
	public function editnews($newsid){
		$result=$this->link->query("SELECT * FROM `news` WHERE `newsid`='$newsid'");
		$row=$result->fetch_assoc();
		echo <<<OUTPUT
			<script>$("#newsmessage").jqte();</script>
			<span id="errornews"></span><input type="hidden" id="newsid" value="$row[newsid]">
			<p><label>Τίτλος:</label><br><input type="text" id="newstitle" value="$row[title]" size="39"></p>
			<p><label>Ανακοίνωση:</label><br><textarea id="newsmessage" cols="40" rows="10">$row[message]</textarea></p>
OUTPUT;
	}
	//$fieldname=forms input file, var name value
	//$path folders only path no filename
	//$properexts pass a value ['ext1','ext2','ext3',...] array
public function uploadFile($fieldname,$path=NULL,$properexts=NULL,$filesize=NULL){
	if(isset($_FILES[$fieldname])){
		$filename = $_FILES[$fieldname]['name'];
		$filetmp =$_FILES[$fieldname]['tmp_name'];
		if(!isset($path)){
			$path='';			
		}
		if(isset($filesize)){
			if($_FILES[$fieldname]['size'] > $filesize){
				echo "Error file size msg";					
				exit();
			}
		}
		if (file_exists($path.$filename)) {
			unlink($path.$filename);
		}
      if(isset($properexts)){
   		$fileexte=strtolower(end(explode(".", $filename)));
			if( !in_array($fileexte, $properexts)) {
				echo "Invalid file format";
        		exit();
			}
		}
		$loaded=move_uploaded_file($filetmp,$path.$filename);
		if($loaded){
			$this->message($path.$filename.' uploaded to '.APP_SCHOOL,'success',true);
		}else{
			$this->message('ERROR '.$path.$filename.' not uploaded to '.APP_SCHOOL,'alert',true);
		}			
	}
}
public function getcolumn($table){
	$result=$this->link->query("SELECT * FROM `columns` WHERE `table`='$table' ORDER BY `order`");
	echo '<ul id="sortable" class="columns">';
	while ($row=$result->fetch_assoc()){
		echo <<<OUTPUT
		<li class="ui-state-default" columnName="$row[td]" title="Σύρετε για αλλάξετε τη σειρά εμφάνισης των επιλεγμένων"><input type="checkbox"> $row[th]</li>	
OUTPUT;
	}
	echo '</ul>';
}
public function loginTimeout(){
	echo '<script>alert("Παρακαλώ συνδεθείτε ξανά."); window.location.href="'.APP_DOMAIN.'; </script>';
}
public function tag($width,$height,$text){
	$tr1=$width-$height/2;
	$tr2x=$tr1+$height/2;
	$tr2y=$height/2;
	$textY=$height*2/3;
	$output='<svg height="'.$height.'" width="'.$width.'" style="margin-top:20px;">';
	$output.='<polygon points="0,0 '.$tr1.',0 '.$tr2x.','.$tr2y.' '.$tr1.','.$height.' 0,'.$height.'" style="fill:'.APP_COLOR2.';" />';
	$output.='<text x="20" y="'.$textY.'" fill="#fff" font-weight="bold" font-size="1.2em" >'.$text.'</text>';
	$output.=$text.'</svg>';
	echo $output;
}

}//end class

//-----------------------------------------------------------------------------------------
include 'class.Book.php';

//-------------------------------------------------------------------------------------------------

include 'class.User.php';
//--------------------------------------------------------------------------------------------

include 'class.Loan.php';
//--------------------------------------------------------------------------------------------
?>
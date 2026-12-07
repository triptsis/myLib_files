<?php
class Book extends DBconnect{

public function __construct($pdo=NULL) {
	parent::__construct($pdo);	
}
public function selectBook($query,$admin=NULL, $term=NULL){
	$result=$this->link->query($query)->fetch_all(MYSQLI_ASSOC);
	if(count($result)>0) {	
		$this->booktable($result, $admin, $term);
	}else{
		echo "<p>Αποτέλεσμα αναζήτησης: <span class=badge>0</span> βιβλία</p>";
	}
}
// $result must be an Array
public function booktable($result, $admin=NULL, $term=NULL){
	if(count($result)>0){
		echo "<div style='margin-bottom:5px;'>Αποτέλεσμα αναζήτησης: <span class=badge>".count($result)."</span> βιβλία </div>";
	}else{
		echo "<p>Αποτέλεσμα αναζήτησης: <span class=badge>0</span> βιβλία</p>";
		return false;
	}
	echo '<span style="float:right;font-size:20px;"><i class="fa fa-print linkhover" id="printlist" title="Εκτύπωση Λίστας"></i></span>';
	echo '<table class="noborder">';
	foreach($result as $row){
		if($row['loan']=='free'){ 
			$loancolor='<span style="color:green;font-weight:bold;"><i class="fa fa-circle"></i> Διαθέσιμο</span>';			
		}else if($row['loan']=='inloan'){
			$returnDate=$this->returnDate($row['barcode']);
			$resultLoan=$this->link->query("SELECT `loanid` FROM `loans` WHERE `barcode1`='$row[barcode]' OR `barcode2`='$row[barcode]' OR `barcode3`='$row[barcode]' OR `barcode4`='$row[barcode]'");
			$loanid=$resultLoan->fetch_assoc();
			if($admin){
				$loancolor='<span id="printloan" printloanid="'.$loanid['loanid'].'" style="color:red;font-weight:bold;" title="'.$returnDate.'"><i class="fa fa-circle"></i> <span class="linkhover">Σε Δανεισμό</span></span>';
			}else{
				$loancolor='<span style="color:red;font-weight:bold;" title="'.$returnDate.'"><i class="fa fa-circle"></i> <span class="linkhover">Σε Δανεισμό</span></span>';
			}
		}else {
			$loancolor='<span style="color:blue;font-weight:bold;"><i class="fa fa-circle"></i> Αδύνατος Δανεισμός</span>';
		}
		//admins View
		if($admin){
			//featured status
			if($row['featured']==0){
				$featured='<i class="fa fa-thumbs-o-up linkhover" id="featured" featuredbarcode="'.$row['barcode'].'" title="Μη Προτεινόμενο"></i>';
			}else{
				$featured='<i class="fa fa-thumbs-o-up linkhover" id="featured" featuredbarcode="'.$row['barcode'].'" title="Προτεινόμενο" style="color:rgb(0, 0, 255);"></i>';
			}
			//icons view
			$icons=<<<ICONS
			<div class="icons"><span style="display:none;">
			<i class="fa fa-cog linkhover" id="editbook" editbarcode="$row[barcode]" title="Επεξεργασία"></i>
			<i class="fa fa-upload linkhover" id="loadbookimg" loadbarcode="$row[barcode]"  loadbookimg="$row[bookimg]"  loadtitle="$row[title]" title="Ανεβάστε εξώφυλλο"></i>  
			<i class="fa fa-trash linkhover" id="deletebook" deletebarcode="$row[barcode]" deletebookimg="$row[bookimg]" title="Διαγραφή"></i>
			<i class="fa fa-clone linkhover" id="copybook" editbarcode="$row[barcode]" title="Δημιουργία αντιγράφου"></i>
			<i class="fa fa-external-link linkhover" id="historybook" barcode="$row[barcode]" title="Ιστορικό δανεισμών"></i> 
			$featured </span> 
			<i class="fa fa-bars linkhover" id="options" title="Επιλογές"></i></div> 
ICONS;
			//img add atrributes for upload
			$imgattr=' id="loadbookimg" title="Ανέβασε εικόνα" loadbarcode="'.$row['barcode'].'"  loadbookimg="'.$row['bookimg'].'"  loadtitle="'.$row['title'].'" ';
			//highLight barcode if in quickSearch term
			if($row['barcode']==$term){
				$barcode='<mrkd>'.$row['barcode'].'</mrkd>';
			}else{
				$barcode=$row['barcode'];
			}
			//show Barcode value for admin
			$showBarcode='<label>Barcode (AM)</label>: '.$barcode.'<br>';
		}else{
			//Geust view
			$imgattr='id="printbook" printbarcode="'.$row['barcode'].'" title="Εμφάνιση βιβλίου" ';
			$showBarcode='<label>Barcode (AM)</label>: '.$row['barcode'].'<br>';
			$icons='';
		}
		//Check term with db values in order to highlight them
		if(isset($term)){
			$row['title']=$this->highLight($row['title'], $term);
			$row['author']=$this->highLight($row['author'], $term);
			$row['publisher']=$this->highLight($row['publisher'], $term);
			$row['category']=$this->highLight($row['category'], $term);
			$row['keywords']=$this->highLight($row['keywords'], $term);
			if($row['isbn']==$term){
				$row['isbn']=$this->highLight($row['isbn'], $term);
			}
		}
		$filetime=rand(1,100);
		$src=APP_DOMAIN.'/'.$row['bookimg'].'?'.$filetime;
		
		//Show five stars
		$starsRank='<span id="viewcomments" barcode="'.$row['barcode'].'" title="Εμφάνιση βιβλίου" style="cursor:pointer;">'.$this->stars($row['barcode']).'</span>';
		
	echo <<<BOOKTABLE
		<tr><td style="width:110px;"><img src="$src" class="cover" style="cursor:pointer;" alt="Μη διαθέσιμο εξώφυλλο" onerror="this.src='images/default.png'" $imgattr></td>
		<td class="first_cell" style="width:30%;">$loancolor<br>$showBarcode
		<label>ISBN</label>: $row[isbn]<br><label>Ταξ Αρ</label>: $row[cat_number] $row[author_letters] <br>$row[category]<br>$starsRank $icons</td>
		<td><span style="color:red;font-weight:bold;font-size:17px;" id="printbook" printbarcode="$row[barcode]" title="Εμφάνιση βιβλίου"><span class="linkhover">$row[title]</span></span> 
		(<span class="linkhover" id="searchForAuthor">$row[author]</span>)
		<br><label>Δεύτερος τίτλος</label>: $row[subtitle] <label>Τίτλος πρωτοτύπου</label>: $row[title_prototype]
		<br><label>Εκδόσεις</label>: <span class="linkhover" id="searchForPublisher">$row[publisher]</span> $row[year_publish] <label>Σελ</label>: $row[pages]
		<br><label>Γλώσσα</label>: $row[language] <label>Τρόπος κτήσης</label>: $row[origin] <label>Ράφι</label>: $row[place]
		<br><label>Λοιποί συντελεστές</label>: $row[copyrights] <br><label>Λέξεις κλειδιά</label>: <i>$row[keywords]</i> <label>Συνοδ. Υλικό</label>: $row[extras]</td></tr>
BOOKTABLE;
	}
	echo "</table>";
}
public function highLight($str, $term){
	//Convert to utf8 greek strings
	$term=mb_substr($term, 0);
	$testStr=mb_substr($str, 0); //create a test string for checking

	$term=mb_strtolower($term, 'UTF-8'); //convert term to lowerCase for checking
	$testStr=mb_strtolower($testStr, 'UTF-8'); //convert testStr to lowerCase for checking
	
	//clean from tonos and sigma greek letters, term and testString
	$term=$this->greekLetters($term);
	$testStr=$this->greekLetters($testStr);

	//$term2 = mb_strtoupper(mb_substr($term1, 0, 1)).mb_substr($term, 1); //convert term to first letter upper for checking
	if(preg_match("/{$term}/i", $testStr)){
		$str='<mrkd>'.$str.'</mrkd>';
	}
	return $str;
}
public function greekLetters($str){
	$str=str_replace('έ','ε',$str);
	$str=str_replace('ά','α',$str);
	$str=str_replace('ή','η',$str);
	$str=str_replace('ί','ι',$str);
	$str=str_replace('ϊ','ι',$str);
	$str=str_replace('ΐ','ι',$str);
	$str=str_replace('ό','ο',$str);
	$str=str_replace('ύ','υ',$str);
	$str=str_replace('ώ','ω',$str);
	$str=str_replace('ς','σ',$str);
	return $str;
}
public function stars($barcode){
	//Show five stars
	$votes=$this->select("SELECT `rateid` FROM `rates` WHERE `barcode`=$barcode AND `status`=1");
	if($votes>0){
		$avg=0;
		$rank=$this->link->query("SELECT * FROM `rates` WHERE `barcode`=$barcode AND `status`=1");
		while ($rowrank=$rank->fetch_assoc()){
			$avg+=$rowrank['rate'];
		}
		$avg=round($avg/$votes);
		$stars='';
		for($i=1;$i<=5;$i++){
			if($i<=$avg){
				$stars.='<i class="fa fa-star star"></i> ';
			}else{
				$stars.='<i class="fa fa-star"></i> ';
			}
		}
		return $starsRank=$stars.' <small>('.$votes.')</small>';
	}else{
		return $starsRank='';
	}
}
public function listComments($barcode){
	//Rates, comments and Votes
	$listcomments='<div class="listcomments" id="listComments">';
	$votes=$this->select("SELECT `rateid` FROM `rates` WHERE `barcode`=$barcode AND `status`=1");
	if($votes>0){
		$rank=$this->link->query("SELECT * FROM `rates` WHERE `barcode`=$barcode AND `status`=1");
		while ($rowrank=$rank->fetch_assoc()){
			$stars='';
			for($i=1;$i<=5;$i++){
				if($i<=$rowrank['rate']){
					$stars.='<i class="fa fa-star star"></i> ';
				}else{
					$stars.='<i class="fa fa-star"></i> ';
				}
			}
			//list of comments
			$lfname=$this->link->query("SELECT `lname`, `fname` FROM `users` WHERE `userid`=$rowrank[userid]");
			$rowlfname=$lfname->fetch_assoc();
			//delete btn for admin
			if(isset($_SESSION['library_admin'])){
				$deleteRate='<div class="icons"><i class="fa fa-trash linkhover" id="deleteRate" rateid="'.$rowrank['rateid'].'" title="Διαγραφή"></i></div>';               
			}else{
				$deleteRate='';
			}

			$listcomments.='<div class="infoalert" style="font-size:12px;">'.mb_substr($rowlfname['lname'], 0, 1).'** '.mb_substr($rowlfname['fname'], 0, 1).'** '.$stars.' ('.$rowrank['created'].')<p style="font-style:italic;">'.$rowrank['comment'].'</p>'.$deleteRate.'</div>';
		}
	}
	$listcomments.='</div>';
	return $listcomments;
}
public function returnDate($barcode){
	$returnDate='Ημερ. επιστροφής: ';
	$result=$this->link->query("SELECT `end_date` FROM `loans` WHERE `barcode1`='$barcode' OR `barcode2`='$barcode' OR `barcode3`='$barcode' OR `barcode4`='$barcode' ");
	$row=$result->fetch_assoc();
	$returnDate.=$row['end_date'];
	return $returnDate;
}
//Block preview for books, takes SQL Query OR array results for input
public function block($result){
	//check if $result is query string
	if(!is_array($result)){
		$query=$result;
		$result=$this->link->query($query)->fetch_all(MYSQLI_ASSOC);
	}
	foreach ($result as $row){
		//Show five stars
		$starsRank=$this->stars($row['barcode']);

		echo <<<OUTPUT
		<div class="block" id="slide" printbarcode="$row[barcode]">
		<img src="$row[bookimg]" alt="Μη διαθέσιμο εξώφυλλο" onerror="this.src='images/default.png'"><p style="color:#2e6da4;">$row[title]</p><small>$row[author]<br>$starsRank</small></div>
OUTPUT;
	}
}	
public function booksstats(){
	$allbooks=$this->select("SELECT `barcode` FROM `books`");
	$countcat=$this->select("SELECT DISTINCT `category` FROM `books`");
	$inloanbooks=$this->select("SELECT `barcode` FROM `books` WHERE `loan`='inloan'");
	echo "<h2><i class='fa fa-book'></i> <i>Βιβλία</i></h2>";
	echo "<p><label>Θεματικές Κατ :</label> ".$countcat."</p>";
	echo "<p><label>Σε δανεισμό :</label> ".$inloanbooks."</p>";
	echo "<p><label>Σύνολο βιβλίων :</label> ".$allbooks."</p>";
}
public function uploadImg(){
	if(isset($_FILES['image'])){
		$allowedExts = ["png","jpg","jpeg","gif"];
		$extension = strtolower( pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION) );
		$filename='bookimg/'.$_POST['loadbarcode'].'.'.$extension;
			
		if( in_array($extension, $allowedExts)) {
			if(move_uploaded_file($_FILES['image']['tmp_name'], $filename)){
				$this->exec("UPDATE `books` SET `bookimg`='$filename' WHERE `barcode`=$_POST[loadbarcode]");
				$admin=1;
				$this->selectBook("SELECT * FROM books WHERE `barcode`=$_POST[loadbarcode]",$admin);
				//post cover to cloud
				echo '<script>$.ajax({type: "POST",url: "'.CLOUD_DOMAIN.'/pages/cloudbook.php",crossDomain: true,data: {method:"saveCover",barcode:'.$_POST['loadbarcode'].',cover:"'.$filename.'",school:'.APP_SCHOOLID.'} })</script>';
			}else{
				$this->message('Αδύνατη η μεταφόρτωση της εικόνας','alert');
			}
		}else{
			$this->message('Λάθος επέκταση αρχείου, επιτρέπονται μόνο αρχεία εικόνας','alert');
		}	
	}	
}
// $result must be an Array
public function printBook($result,$columns=NULL){
	if(count($result)>0) {
		echo '<table>';
		if(is_array($columns)) {
			echo '<tr>';
			foreach($columns as $th){
				$result2=$this->link->query("SELECT * FROM `columns` WHERE `table`='books' AND `td`='$th'");
				while($row2=$result2->fetch_assoc()){
					echo '<th>'.$row2['th'].'</th>';
				}
			}
			echo '</tr>';
			foreach($result as $row){
				echo '<tr>';
				foreach($columns as $td){ 
					echo '<td>'.$row[$td].'</td>';
				}
			echo '</tr>';
			}	
		}else{
			echo '<tr><th style="width:80px;">Barcode</th><th>Isbn</th><th>ΤΙΤΛΟΣ</th><th>ΣΥΓΓΡΑΦΕΑΣ</th><th>ΕΚΔΟΣΕΙΣ</th></tr>';
			foreach($result as $row){
				echo <<<PRINT
				<tr><td>$row[barcode]</td><td>$row[isbn]</td><td><span id="printbook" printbarcode="$row[barcode]" style="cursor:pointer">$row[title]</span></td><td>$row[author]</td><td>$row[publisher]</td></tr>
PRINT;
			}
		}
		echo '</table>';
	}else{
		$this->message('Δεν υπάρχουν δεδομένα','alert',true);
	}
}
// $result must be an Array
public function taxBook($result){
	if(!$result) {
		$this->message('Δεν επιτρέπονται συνδυαστικά κριτήρια στην αναζήτηση Ταξ. Αρ.','alert');
		return;
	}
	$html='';
	foreach($result as $row){		
		$html.= <<<PRINT
		<div class="taxNum">$row[cat_number]<br>$row[author_letters] ($row[barcode])</div>
PRINT;
	}
	echo $html;
}
public function printmyBooks($barcode){ //history of loans books for admin 
	$result=$this->link->query("SELECT * FROM `mybooks` WHERE `barcode`='$barcode'");
	$result2=$this->link->query("SELECT `isbn`,`title` FROM `books` WHERE `barcode`=$barcode");
	$row2=$result2->fetch_assoc();
	echo '<p><label>Ιστορικό βιβλίου:</label> ('.$barcode.') '.$row2['title'].' ISBN: '.$row2['isbn'].' </p>';
	echo '<table><tr><th>ΧΡΗΣΤΗΣ</th><th>ΕΠΙΚΟΙΝΩΝΙΑ</th><th>ΗΜΕΡ ΕΠΙΣΤΡΟΦΗΣ</th></tr>';
	while ($row=$result->fetch_assoc()){
		$resultusers=$this->link->query("SELECT * FROM `users` WHERE `userid`=$row[userid]");
		$rowusers=$resultusers->fetch_assoc();			
		echo <<<OUTPUT
			<tr><td>$rowusers[lname] $rowusers[fname] ($rowusers[userid])</td><td>$rowusers[tel]-$rowusers[mobile]<br>$rowusers[email]</td><td>$row[returned_at]</td></tr>
OUTPUT;
		
	}
	echo '</table>';
}
public function myBooks($userid){ //history of books loaned by member
	$result=$this->link->query("SELECT * FROM `mybooks` WHERE `userid`='$userid' ORDER BY `returned_at` DESC");
	$result2=$this->link->query("SELECT * FROM `users` WHERE `userid`=$userid");
	$row2=$result2->fetch_assoc();
	echo '<p><label>Ιστορικό δανεισμών μέλους: </label> ('.$userid.') '.$row2['lname'].' '.$row2['fname'].'</p>';
	echo '<p><label>Σύνολο δανεισμών:</label> '.$result->num_rows.'</p>';
	echo '<table class="noborder"><tr><th>ISBN</th><th>ΤΙΤΛΟΣ</th><th>ΣΥΓΓΡΑΦΕΑΣ</th><th>ΕΚΔΟΣΕΙΣ</th><th>ΗΜΕΡ ΕΠΙΣΤΡΟΦΗΣ</th><th>ΑΞΙΟΛΟΓΗΣΗ</th></tr>';
	while ($row=$result->fetch_assoc()){
		$resultbooks=$this->link->query("SELECT * FROM `books` WHERE `barcode`=$row[barcode]");
		while ($rowbooks=$resultbooks->fetch_assoc()){
			$israte=$this->select("SELECT `rateid` FROM `rates` WHERE `barcode`=$row[barcode] AND `userid`=$userid");
			if($israte>0){
				$newrate='';
			}else{
				$newrate='<i class="fa fa-pencil linkhover" id="newRate" style="font-size:20px;" barcode="'.$rowbooks['barcode'].'" titlebook="'.$rowbooks['title'].'" userid="'.$userid.'" title="Γράψτε αξιολόγηση"></i>';
			}
			echo <<<OUTPUT
				<tr><td>$rowbooks[isbn] ($rowbooks[barcode])</td><td><span id="printbook" printbarcode="$rowbooks[barcode]" style="cursor:pointer">$rowbooks[title]</span></td>
				<td>$rowbooks[author]</td><td>$rowbooks[publisher]</td><td>$row[returned_at]</td><td style="text-align:center;">$newrate</td></tr>
OUTPUT;
		}
	}
	echo '</table>';
}
public function refresh_myBooks(){
	$this->link->query("DELETE FROM `mybooks` WHERE `returned_at`<(NOW() - INTERVAL 6 YEAR)");
	$deletedrows=$this->link->affected_rows;
	if($deletedrows>0){
		$this->message('Διαγράφηκαν '.$deletedrows.' εγγραφές (6 χρόνων) από το ιστορικό δανεισμών','infoalert',true);
	}
}

} //end class	
?>
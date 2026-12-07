<?php
class Loan extends DBconnect{
	public function __construct($pdo=NULL) {
		parent::__construct($pdo);	
	}
	public function selectLoan($query){
		$result=$this->link->query($query)->fetch_all(MYSQLI_ASSOC);
		if(count($result)>0) {
			$this->loantable($result);
		}else{
			echo "<p>Αποτέλεσμα αναζήτησης: <span class=badge>0</span> δανεισμοί</p>";
		}
	}
	//$result must be an Array
	public function loantable($result){
		if(count($result)>0){
			echo "<div style='margin-bottom:5px;'>Αποτέλεσμα αναζήτησης: <span class=badge>".count($result)."</span> δανεισμοί </div>";
		}else{
			echo "<p>Αποτέλεσμα αναζήτησης: <span class=badge>0</span> δανεισμοί</p>";
			return false;
		}
		echo '<span style="float:right;font-size:20px;"><i class="fa fa-print linkhover" id="printlist" title="Εκτύπωση Λίστας"></i></span>';
		echo '<table class="noborder">';
		foreach($result as $row){
			$today = strtotime(date('d-m-Y'));
			$end = strtotime($row['end_date']);
			if($today<=$end){
				$days_between = ceil(abs($end - $today) / 86400); 
				$statuscolor='<span style="color:green;font-weight:bold;"><i class="fa fa-circle"></i> Ενεργός ('.$days_between.' μέρες)</span>';			
			}else{
				$days_between = ceil(abs($today - $end) / 86400);
				$statuscolor='<span style="color:red;font-weight:bold;"><i class="fa fa-circle"></i> Έληξε ('.$days_between.' μέρες)</span>';	
			}
			$booksInloanArr=[];
			if($row['barcode1']!=''){
				$book1=$this->blockBook($row['barcode1'], $row['title1']);
				array_push($booksInloanArr,$row['barcode1']);
			}else{
				$book1='';
			}
			if($row['barcode2']!=''){
				$book2=$this->blockBook($row['barcode2'], $row['title2']);
				array_push($booksInloanArr,$row['barcode2']);
			}else{
				$book2='';
			}
			if($row['barcode3']!=''){
				$book3=$this->blockBook($row['barcode3'], $row['title3']);
				array_push($booksInloanArr,$row['barcode3']);
			}else{
				$book3='';
			}
			if($row['barcode4']!=''){
				$book4=$this->blockBook($row['barcode4'], $row['title4']);
				array_push($booksInloanArr,$row['barcode4']);
			}else{
				$book4='';
			}
			if($row['details']!=''){
				$details='<br><label>Παρ/σεις: </label>'.$row['details'];
			}else{
				$details='';
			}
			$booksinLoan=implode(',',$booksInloanArr);
			echo <<<LOANTABLE
		 <tr><td class="first_cell" style="width:30%;">$statuscolor <i class="fa fa-refresh linkhover" id="addTime" loanid="$row[loanid]" title="Παράταση δανεισμού"></i><br>
		 <label>Loanid:</label> $row[loanid]<br>
		 <label>Userid: </label><span id="printuser" printuserid="$row[userid]" class="linkhover" title="Εμφάνισε τα στοιχεία του χρήστη">($row[userid]) $row[lfname]</span>
		 <br><label>Λήξη Δανεισμού: </label>$row[end_date] $details
		 <div class="icons"><span style="display:none;">
		 <i class="fa fa-trash linkhover" id="deleteloan" deleteloanid="$row[loanid]" deletebarcode1="$row[barcode1]" deletebarcode2="$row[barcode2]" title="Διαγραφή Δανεισμού"></i>
		 <i class="fa fa-cog linkhover" id="editloan" editloanid="$row[loanid]" title="Επεξεργασία Δανεισμού"></i>
		 <i class="fa fa-star linkhover" id="emailRate" userid="$row[userid]"  booksinLoan="$booksinLoan" title="Στείλτε email αξιολόγησης"></i>
		 <i class="fa fa-print linkhover" id="printloan" printloanid="$row[loanid]" title="Κάρτα Δανεισμού"></i></span> 
		 <i class="fa fa-bars linkhover" id="options" title="Επιλογές"></i>
		 </div></td>
		 <td><div style="display:flex;">$book1 $book2 $book3 $book4</div></td></tr>
LOANTABLE;
		}
		echo "</table>";
	}
	public function blockBook($barcode, $title){
		$result=$this->link->query("SELECT `bookimg` FROM `books` WHERE `barcode`=$barcode");
		$row=$result->fetch_assoc();
		return '<div class="blockLoans" id="slide" printbarcode="'.$barcode.'">
		<img src="'.$row['bookimg'].'" alt="Μη διαθέσιμο εξώφυλλο" onerror="this.src=\'images/default.png\'"><p style="color:#2e6da4;">('.$barcode.')<br>'.$title.'</p></div>';
	}
	public function deleteLoan($loanid){
		$result=$this->link->query("SELECT * FROM `loans` WHERE `loanid`=$loanid");
		$row=$result->fetch_assoc();
		
		$this->statusFree($row['barcode1'],$row['userid']);
		$this->statusFree($row['barcode2'],$row['userid']);
		$this->statusFree($row['barcode3'],$row['userid']);
		$this->statusFree($row['barcode4'],$row['userid']);
		
		$this->link->query("DELETE FROM `loans` WHERE `loanid`=$loanid");
		return $this->link->affected_rows;
	}
	public function statusFree($barcode=NULL,$userid=NULL){
		if($barcode!=''){
			$free=$this->exec("UPDATE `books` SET `loan` = 'free' WHERE `barcode` = $barcode");
			if($free){
				$this->link->query("INSERT INTO `mybooks` (`userid`,`barcode`) VALUES ('$userid','$barcode')");
			}else{
				$this->message('Το βιβλίο ('.$barcode.') παραμένει σε κατάσταση δανεισμού, αλλάξτε σε <i>Διαθέσιμο</i> από την επεξεργασία <i class="fa fa-cog"></i> του βιβλίου.','alert');
			}		
		}
	}
	public function createbarcode($userid){
		$createbarcode=$this->link->query("SELECT `loanid` FROM loans WHERE `userid`='$userid'");
		while ($rowbarcode=$createbarcode->fetch_assoc()){
			return $rowbarcode['loanid'];
		}
	}
	public function dailyUpdate(){
		$this->link->query("DELETE FROM `loanStats` WHERE `created`<(CURRENT_DATE() - INTERVAL 5 YEAR)"); //Delete loan stats before 3 years
		//Update loans status 
		$loans=$this->link->query("SELECT `loanid`, `end_date` FROM `loans`");
		$loantimeout=0;
		$today=strtotime(date('d-m-Y'));
		while ($rowloans=$loans->fetch_assoc()){
			$loan_end_date=strtotime($rowloans['end_date']);
			$loanid=$rowloans['loanid'];
			if($today>$loan_end_date) {
				$this->link->query("UPDATE `loans` SET `status`='timeout' WHERE `loanid`=$loanid");
				$loantimeout+=1;	
			}
		}
		return $loantimeout;
	}
	public function loansstats(){
		$countallloans=$this->select("SELECT * FROM loans");
		$loantimeout=$this->dailyUpdate();
		$activeloans=$countallloans-$loantimeout;
		echo "<h2><i class='fa fa-external-link'></i> <i>Δανεισμοί</i></h2>";
		echo "<p><label>Ενεργοί :</label> ".$activeloans."</p>";
		echo "<p><label>Εκπρόθεσμοι :</label> ".$loantimeout."</p>";
		echo "<p><label>Σύνολο :</label> ".$countallloans."</p>";		
	}
	public function monthlystats(){
		$currentMonth = date("n");
		$months = array( "", "Ιανουάριος", "Φεβρουάριος", "Μάρτιος", "Απρίλιος", "Μάιος", "Ιούνιος", "Ιούλιος", "Αύγουστος", "Σεπτέμβριος", "Οκτώβριος", "Νοέμβριος", "Δεκέμβριος" );
		$monthnumber=date("m");
		$year=date('Y');
		$monthUsers=$this->select("SELECT * FROM `loanStats` WHERE Month(created)='$monthnumber' AND Year(created)='$year'");
		$monthLoanedBooks=$this->link->query("SELECT sum(`booksTotal`) as `totals` FROM `loanStats` WHERE Month(created)='$monthnumber' AND Year(created)='$year'");
		$totals=$monthLoanedBooks->fetch_assoc();
		if($totals['totals']===NULL){
			$totals['totals']=0;
		}
		echo "<h2><i class='fa fa-exchange'></i> <i>Κυκλοφορία</i></h2>";
		echo "<p><label>".$months[$currentMonth]."</label></p>";
		echo "<p><label><i class='fa fa-users'></i> Επισκέπτες :</label> ".$monthUsers."</p>";
		echo "<p><label><i class='fa fa-book'></i> Βιβλία :</label> ".$totals['totals']."</p>";		
	}
	public function yearStats($year){
		$months = array( "", "Ιαν", "Φεβ", "Μάρ", "Απρ", "Μάι", "Ιούν", "Ιούλ", "Αύγ", "Σεπ", "Οκτ", "Νοέ", "Δεκ" );
		echo '<table id="'.$year.'"><tr><th colspan=14>'.$year.'</th></tr>';
		echo '<tr><td></td>';
		for($i=1;$i<=12;$i++){
			echo '<td>'.$months[$i].'</td>';
		}
		echo '<td>Σύνολα</td>';
		echo '</tr><tr><td><label><i class="fa fa-users"></i> Επισκέπτες:</label></td>';
		$sum1=0;
		for($x=1;$x<=12;$x++){
			$monthTotal=$this->select("SELECT * FROM `loanStats` WHERE Year(`created`)='$year' AND Month(`created`)='$x'");
			if($monthTotal==0){
				$monthTotal='-';
			}else{ 
				$sum1+=$monthTotal;
			}
			echo '<td>'.$monthTotal.'</td>';
		}
		echo '<td>'.$sum1.'</td>';
		echo '</tr><tr><td><label><i class="fa fa-book"></i> Βιβλία:</label></td>';
		$sum2=0;
		for($y=1;$y<=12;$y++){
			$totals=$this->link->query("SELECT sum(`booksTotal`) as `totals` FROM `loanStats` WHERE Year(`created`)='$year' AND Month(`created`)='$y'");
			$bookTotals=$totals->fetch_assoc();
			if($bookTotals['totals']===NULL){
				$bookTotals['totals']='-';
			}else{
				$sum2+=$bookTotals['totals'];
			}
			echo '<td>'.$bookTotals['totals'].'</td>';
		}
		echo '<td>'.$sum2.'</td>';
		echo '</tr></table>';
	} 
	public function userList(){
		$list='<select id="userslist"><option value="">Επώνυμο Όνομα</option>';
		$userList=$this->link->query("SELECT `userid`,`lname`,`fname` FROM `users` ORDER BY `lname` ASC");
		while ($row=$userList->fetch_assoc()){
			$list.='<option value="'.$row['userid'].'">'.$row['lname'].' '.$row['fname'].' ('.$row['userid'].')</option>';
		}
		$list.='</select>';
		return $list;
	}
	public function loanPrint($loanid){
		$result=$this->link->query("SELECT * FROM loans WHERE loanid='$loanid'");
		while ($row=$result->fetch_assoc()){
			$html='<img src="'.APP_DOMAIN.'/barcode_gen/barcodegen.php?barcodetext='.$loanid.'" width="120" height="80">';
			$html.='<br>'.$row['lfname'].' (<span>'.$row['userid'].'</span>)<p><label>Βιβλία δανεισμού:</label></p>';
			if($row['barcode1']!=''){
				$html.='('.$row['barcode1'].') '.$row['title1'].'<br>';
			}
			if($row['barcode2']!=''){
				$html.='('.$row['barcode2'].') '.$row['title2'].'<br>';
			}
			if($row['barcode3']!=''){
				$html.='('.$row['barcode3'].') '.$row['title3'].'<br>';
			}
			if($row['barcode4']!=''){
				$html.='('.$row['barcode4'].') '.$row['title4'].'<br>';
			}
			$html.='<p><label>Λήξη δανεισμού:</label> '.$row['end_date'].'</p><p><label>Παρ/σεις:</label> '.$row['details'].'</p>';
			$html.='<p><label>Τηλ.:</label> '.CONTACT_TEL.'<br><label>email:</label> '.MAIL_CARD.'</p><p>Βιβλιοθήκη '.APP_SCHOOL.'<br><small>'.APP_DOMAIN.'</small></p>';
		}
		return $html;
	}
	public function loanEmail($userid,$message){
		$result=$this->link->query("SELECT `email` FROM `users` WHERE `userid`='$userid'");
		$row=$result->fetch_assoc();
		$this->sendEmail('Κάρτα Δανεισμού',$message,$row['email']);
	}
	public function loansMember($userid){ //view loan in members page
		$result=$this->link->query("SELECT * FROM loans WHERE `userid`='$userid'");
		echo '<h3><label>Οι δανεισμοί μου:</label></h3>';
		if($result->num_rows==0) {
			echo "Δεν υπάρχουν δανεισμοί";
			return;
		}
		echo '<table><tr><th>LoanID</th><th>ΒΙΒΛΙΑ</th><th>ΗΜΕΡ ΛΗΞΗΣ</th><th>STATUS</th></tr>';
		while ($row=$result->fetch_assoc()){
			$today = strtotime(date('d-m-Y'));
			$end = strtotime($row['end_date']);
			if($today<=$end){
				$days_between = ceil(abs($end - $today) / 86400); 
				$statuscolor='<span style="color:green;font-weight:bold;">Ενεργός ('.$days_between.' μέρες)</span>';			
			}else{
				$days_between = ceil(abs($today - $end) / 86400);
				$statuscolor='<span style="color:red;font-weight:bold;">Έληξε ('.$days_between.' μέρες)</span>';	
			}

			if($row['barcode1']!=''){
				$israte=$this->select("SELECT `rateid` FROM `rates` WHERE `barcode`=$row[barcode1] AND `userid`=$userid");
				if($israte>0){
					$newrate='';
				}else{
					$newrate='<i class="fa fa-pencil linkhover" id="newRate" style="font-size:20px;" barcode="'.$row['barcode1'].'" titlebook="'.$row['title1'].'" userid="'.$userid.'" title="Γράψτε αξιολόγηση"></i>';
				}
				$book1='('.$row['barcode1'].') <span id="printbook" printbarcode="'.$row['barcode1'].'" class="linkhover">'.$row['title1'].'</span> '.$newrate.'<br>';
			}else{
				$book1='';
			}
			if($row['barcode2']!=''){
				$israte=$this->select("SELECT `rateid` FROM `rates` WHERE `barcode`=$row[barcode2] AND `userid`=$userid");
				if($israte>0){
					$newrate='';
				}else{
					$newrate='<i class="fa fa-pencil linkhover" id="newRate" style="font-size:20px;" barcode="'.$row['barcode2'].'" titlebook="'.$row['title2'].'" userid="'.$userid.'" title="Γράψτε αξιολόγηση"></i>';
				}
				$book2='('.$row['barcode2'].') <span id="printbook" printbarcode="'.$row['barcode2'].'" class="linkhover">'.$row['title2'].'</span> '.$newrate.'<br>';
			}else{
				$book2='';
			}
			if($row['barcode3']!=''){
				$israte=$this->select("SELECT `rateid` FROM `rates` WHERE `barcode`=$row[barcode3] AND `userid`=$userid");
				if($israte>0){
					$newrate='';
				}else{
					$newrate='<i class="fa fa-pencil linkhover" id="newRate" style="font-size:20px;" barcode="'.$row['barcode3'].'" titlebook="'.$row['title3'].'" userid="'.$userid.'" title="Γράψτε αξιολόγηση"></i>';
				}
				$book3='('.$row['barcode3'].') <span id="printbook" printbarcode="'.$row['barcode3'].'" class="linkhover">'.$row['title3'].'</span> '.$newrate.'<br>';
			}else{
				$book3='';
			}
			if($row['barcode4']!=''){
				$israte=$this->select("SELECT `rateid` FROM `rates` WHERE `barcode`=$row[barcode4] AND `userid`=$userid");
				if($israte>0){
					$newrate='';
				}else{
					$newrate='<i class="fa fa-pencil linkhover" id="newRate" style="font-size:20px;" barcode="'.$row['barcode4'].'" titlebook="'.$row['title4'].'" userid="'.$userid.'" title="Γράψτε αξιολόγηση"></i>';
				}
				$book4='('.$row['barcode4'].') <span id="printbook" printbarcode="'.$row['barcode4'].'" class="linkhover">'.$row['title4'].'</span> '.$newrate.'<br>';
			}else{
				$book4='';
			}
			echo <<<OUTPUT
				<tr><td>$row[loanid]</td><td>$book1 $book2 $book3 $book4</td>
				<td>$row[end_date]<br>$row[details]</td><td>$statuscolor</td></tr>		
OUTPUT;
		}
		echo '</table>';
	}
	public function printLoan($result){
		if(count($result)>0) {	
			echo '<table>';
			echo '<tr><th style="width:80px;">LoanID</th><th>ΒΙΒΛΙΑ</th><th>STATUS</th><th>Α.Τ.</th><th>ΜΕΛΟΣ</th><th>ΔΙΕΥΘΥΝΣΗ</th><th>ΣΤΟΙΧΕΙΑ ΕΠΙΚΟΙΝΩΝΙΑΣ</th><th>ΠΑΡ/ΣΕΙΣ</th></tr>';
			foreach($result as $row){
				$userid=$row['userid'];
				if($row['barcode1']!=''){
					$book1='('.$row['barcode1'].') '.$row['title1'].'<br>';
				}else{
					$book1='';
				}
				if($row['barcode2']!=''){
					$book2='('.$row['barcode2'].') '.$row['title2'].'<br>';
				}else{
					$book2='';
				}
				if($row['barcode3']!=''){
					$book3='('.$row['barcode3'].') '.$row['title3'].'<br>';
				}else{
					$book3='';
				}
				if($row['barcode4']!=''){
					$book4='('.$row['barcode4'].') '.$row['title4'].'<br>';
				}else{
					$book4='';
				}
				$today = strtotime(date('d-m-Y'));
				$end = strtotime($row['end_date']);
				if($today<=$end){
					$status='Ενεργός';
				}else{
					$status='Έληξε';
				}
				$result2=$this->link->query("SELECT * FROM `users` WHERE `userid`='$userid'");
				while ($row2=$result2->fetch_assoc()){
					echo <<<PRINT
					<tr><td>$row[loanid]</td><td>$book1 $book2 $book3 $book4</td>
					<td>$row[end_date]<br>$status</td><td>$row2[at]</td><td>$row[lfname] ($row[userid])</td><td>$row2[address] $row2[city]</td><td>$row2[tel] - $row2[mobile]<br>$row2[email]</td><td>$row[details]</td></tr>		
PRINT;
				}
			}
			echo '</table>';
		}else{
			$this->message('Δεν υπάρχουν δεδομένα','alert',true);
		}
	}
} //end class
?>
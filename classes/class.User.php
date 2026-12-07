<?php
class User extends DBconnect{
	public function __construct($pdo=NULL) {
		parent::__construct($pdo);	
	}
	public function selectUser($query){
		$result=$this->link->query($query)->fetch_all(MYSQLI_ASSOC);
		if(count($result)>0) {
			$this->usertable($result);
		}else{
			echo "<p>Αποτέλεσμα αναζήτησης: <span class=badge>0</span> μέλη</p>";
		}
	}
	//$result must be an Array
	public function usertable($result){
		if(count($result)>0){
			echo "<div style='margin-bottom:5px;'>Αποτέλεσμα αναζήτησης: <span class=badge>".count($result)."</span> μέλη </div>";
		}else{
			echo "<p>Αποτέλεσμα αναζήτησης: <span class=badge>0</span> μέλη</p>";
			return false;
		}
		echo '<span style="float:right;font-size:20px;"><i class="fa fa-print linkhover" id="printlist" title="Εκτύπωση Λίστας"></i> <i class="fa fa-user-times" linkhover" id="deleteGroupUsersBtn" title="Ομαδική διαγραφή μελών" style="margin-left:20px;"></i></span>';
		echo '<table class="noborder">';
		foreach($result as $row){
			if($row['status']=='active'){ 
				$statuscolor='<span style="color:green;font-weight:bold;">Ενεργός</span>';
				$loanBtn='<i class="fa fa-plus-circle linkhover" id="newloan" loanuserid="'.$row['userid'].'" loanlname="'.$row['lname'].'" loanfname="'.$row['fname'].'" title="Νέος δανεισμός"></i>';			
			}else if($row['status']=='inactive'){
				$statuscolor='Ανενεργός';	
			}else{
				$statuscolor='<span style="color:red;font-weight:bold;">Λήξη συνδρομής</span>';
			}
			echo <<<USERTABLE
			<tr><td class="first_cell" style="width:30%;">$statuscolor<br><label>Userid:</label> $row[userid]<br>
			<label>Α.Τ.:</label> $row[at]<br>$row[lname] $row[fname]<br><label>Πατρώνυμο: </label>$row[fathers_name]
			<div class="icons"><span style="display:none;">
			$loanBtn
			<i class="fa fa-pencil linkhover" id="addComment" userid="$row[userid]" title="Προσθέστε σχόλια-παρατηρήσεις"></i>
			<i class="fa fa-cog linkhover" id="edituser" edituserid="$row[userid]" title="Επεξεργασία Στοιχείων Μέλους"></i>
			<i class="fa fa-print linkhover" id="printuser" printuserid="$row[userid]" title="Προβολή Στοιχεία Μέλους"></i>
			<a href="cards_gen/printcard.php?distinctuserid=$row[userid]" target="_blank"><i class="fa fa-address-card linkhover" title="Εκτύπωση Κάρτας Μέλους"></i></a>
			<i class="fa fa-at linkhover" id="emailuser" email="$row[email]" title="Αποστολή Email"></i>
			<i class="fa fa-external-link linkhover" id="loanstory" userid="$row[userid]" title="Ιστορικό δανεισμών μέλους"></i> 	
			<i class="fa fa-trash linkhover" id="deleteuser" deleteuserid="$row[userid]" title="Διαγραφή Μέλους"></i></span> 
			 <i class="fa fa-bars linkhover" id="options" title="Επιλογές"></i>
			</div></td>
			<td><input type="checkbox" class="deleteUserCheckbox" userid="$row[userid]" style="float:right;" title="Επιλέξτε τη διαγραφή του χρήστη">
			<label>Διέυθυνση: </label>$row[address] - $row[city] - $row[tk] - $row[country]<br><label>Τηλέφωνα:</label> $row[tel] - $row[mobile]<br>
			<label>Email:</label> $row[email]<br><label>Ημερ εγγραφης:</label> $row[intro_date] - <label>Ημερ λήξης:</label> $row[end_date]<br>
			<label>Κατηγορία χρήστη:</label> $row[cat_user]<br>
			<label>Παρατηρήσεις:</label> $row[comments]
			</td></tr>
USERTABLE;
		}
	echo "</table>";
	}
	public function userpreview($userid){
		$query="SELECT * FROM `users` WHERE userid='$userid'";
		$result=$this->link->query($query);
		if(!$result){
			echo "No user found!!!";
			return false;	
		}
		while ($row=$result->fetch_assoc()){
			echo <<<USERPREVIEW
		<table class="noborder"><tr><td><label>Userid:</label> $row[userid]</td><td><label>Α.Τ.:</label> $row[at]</td></tr>
		<tr><td><label>Επώνυμο:</label> $row[lname]</td><td><label>Όνομα:</label> $row[fname]</td></tr>
		<tr><td><label>Πατρώνυμο:</label> $row[fathers_name]</td><td><label>Ημερ. Γέννησης:</label> $row[date_birth]</td></tr>
		<tr><td><label>Διεύθυνση:</label> $row[address]</td><td><label>Πόλη:</label> $row[city]</td></tr>
		<tr><td><label>Ταχ. κώδ.:</label> $row[tk]</td><td><label>Χώρα:</label> $row[country]</td></tr>
		<tr><td><label>Email:</label> $row[email]</td><td><label>Τηλέφωνο:</label> $row[tel]<br><label>Κιν. Τηλ.:</label> $row[mobile]</td></tr>
		<tr><td><label>Ημερ. Εγγραφής:</label> $row[intro_date]</td><td><label>Ημερ. Λήξης.:</label> $row[end_date]</td></tr>
		<tr><td><label>Status:</label> $row[status]</td><td><label>Κατηγορία χρήστη:</label> $row[cat_user]</td></tr>
		<tr><td colspan=2><label>Παρατηρήσεις:</label> $row[comments]</td></tr>
		</table>
USERPREVIEW;
		}
	}
	public function onchange($userid){
		//check if has loan
		$isloan=$this->select("SELECT * FROM `loans` WHERE `userid`='$userid'");
		if($isloan>0){
			$this->message('Το μέλος έχει ήδη δανεισμό','alert',true);
			exit();
		}
		//return lfname
			$query="SELECT * FROM `users` WHERE `userid`=$userid";
			$result=$this->link->query($query);
			while ($row=$result->fetch_assoc()){
				echo $row['lname']." ".$row['fname'];
			}
	}
	public function dailyUpdate(){
		$users=$this->link->query("SELECT `userid`, `end_date` FROM users");
		$today=strtotime(date('d-m-Y'));
		while ($rowusers=$users->fetch_assoc()){
			$user_end_date=strtotime($rowusers['end_date']);
			$userid=$rowusers['userid'];
			if($today>$user_end_date) {
				$this->link->query("UPDATE `users` SET `status`='timeout' WHERE `userid`=$userid");
			}
		}
		$usertimeout=$this->select("SELECT * FROM `users` WHERE `status`='timeout'");
		return $usertimeout;
	}
	public function usersstats(){
		$countallusers=$this->select("SELECT `userid` FROM `users`");
		$usertimeout=$this->dailyUpdate();
		$inactiveusers=$this->select("SELECT `userid` FROM `users` WHERE `status`='inactive'");
		$activeusers=$countallusers-$usertimeout-$inactiveusers;
		echo "<h2><i class='fa fa-user'></i> <i>Αρ. Μελών</i></h2>";
		echo "<p><label>Ενεργοί :</label> ".$activeusers."</p>";
		echo "<p><label>Ανενεργοί :</label> ".$inactiveusers."</p>";
		echo "<p><label>Λήξη συνδρομής :</label> ".$usertimeout."</p>";
		echo "<p><label>Σύνολο :</label> ".$countallusers."</p>";
	}
	
	public function resetPassword($email){
		$result=$this->link->query("SELECT * FROM `users` WHERE `email`='$email'");
		if($result->num_rows>0) {
			$row=$result->fetch_assoc();
			$userid=$row['userid'];
			$message='Ο κωδικός σας στη βιβλιοθήκη είναι: '.$userid;
			$this->sendEmail('Υπενθύμιση κωδικού',$message,$email);
		}else{
			$this->message	('Λάθος email','alert');
		}
	}
	public function userDialog($userid,$admin=NULL){
		if($userid=='new'){
			$flag="newuser";
			$student='';
			$teacher='';
			$member='';
		}else{
			$result=$this->link->query("SELECT * FROM `users` WHERE `userid`=$userid");
			$row=$result->fetch_assoc();
			if($result->num_rows>0) {
				$flag="updateuser";
				if($row['status']=='active'){
					$active='checked';
				}else{ 
					$active='';
				}
			}
			if($row['cat_user']=='Μαθητής'){
				$student='selected';
			}elseif($row['cat_user']=='Εργαζόμενος'){
				$teacher='selected';
			}elseif($row['cat_user']=='Μέλος'){
				$member='selected';
			}
		}
		$this->message('* Υποχρεωτικά πεδία προς συμπλήρωση','warning',true);
		echo <<<DIALOG
		<script>$(function(){	
			$("#userDialog, #memberDialog").find('#date_birth').datepicker({
      		changeMonth: true,
     		changeYear: true,
      		dateFormat: 'dd-mm-yy',
      		yearRange: "1940:2040"
    		})
    	})</script>
		<div id="newusererror"></div><input type="hidden" id="flag" value="$flag"><input type="hidden" id="userid" value="$userid">
		<table class="noborder">
		<tr><td><label>ΑΤ ή Σχ. Τάξη:</label><br><input type="text" id="at" value="$row[at]" placeholder="ΑΤ ή Σχ. Τάξη" title="Αριθμός δελτίου Α.Τ. ή Σχολική τάξη"></td><td><label>Επώνυμο*:</label><br><input type="text" id="lname" value="$row[lname]" placeholder="Επώνυμο" title="Επώνυμο Χρήστη"></td></tr>
		<tr><td><label>Όνομα*:</label><br><input type="text" id="fname" value="$row[fname]" placeholder="Όνομα" title="Όνομα"></td><td><label>Γονέας/Κηδεμόνας*:</label><br><input type="text" id="fathers_name" value="$row[fathers_name]" placeholder="Γονέας/Κηδεμόνας" title="Γονέας/Κηδεμόνας"></td></tr>
		<tr><td><label>Ημερ. Γεν.*:</label><br><input type="text" id="date_birth" value="$row[date_birth]" placeholder="HH-MM-EEEE" title="Ημερομηνία γεννήσεως"></td><td><label>Email*:</label><br><input type="text" value="$row[email]" id="email" placeholder="email" title="email χρήστη"></td></tr></table>

		<table class="noborder"><tr><td><label>Διεύθυνση:</label><br><input type="text" id="address" value="$row[address]" placeholder="Διεύθυνση" title="Διεύθυνση κατοικίας"></td><td><label>Πόλη:</label><br><input type="text" id="city" value="$row[city]" placeholder="Πόλη" title="Πόλη"></td></tr>
		<tr><td><label>Ταχ. κώδ.:</label><br><input type="text" id="tk" value="$row[tk]" maxlength="5" placeholder="Ταχ. κώδικας" title="Ταχ. κώδικας"></td><td><label>Χώρα:</label><br><input type="text" id="country" value="Ελλάδα" title="Χώρα" ></td></tr>
		<tr><td><label>Κινητό:</label><br><input type="text" id="mobile" value="$row[mobile]" placeholder="Κινητό τηλ." title="Αρ. κιν. τηλεφώνου"></td><td><label>Τηλέφωνο*:</label><br><input type="text" value="$row[tel]" id="tel" placeholder="Τηλέφωνο" title="Αρ. τηλεφώνου" ></td></tr>
		<tr><td style="text-align:right;"><label>Κατηγορία χρήστη:</label> </td><td><select id="cat_user" title="Κατηγορία χρήστη">
		<option value="Μαθητής" $student>Μαθητής</option>
		<option value="Εργαζόμενος" $teacher>Εργαζόμενος</option>
		<option value="Μέλος" $member>Μέλος</option>
		</select> </td></tr></table>
DIALOG;
		if($flag=="updateuser") {
			echo 'Ενεργοποίηση: <input type="checkbox" id="status" '.$active.'>';
		}
	}
	public function activation(){			
			$email=$this->clean($_GET['token']);
			$lname=$this->clean($_GET['lname']);
			$fname=$this->clean($_GET['fname']);
			$update=$this->exec("UPDATE `users` SET `status`='active' WHERE `email`='$email' AND `lname`='$lname' AND `fname`='$fname'");
			if($update){
				$result=$this->link->query("SELECT `userid` FROM `users` WHERE `email`='$email' AND `lname`='$lname'");
				while($row=$result->fetch_assoc()){
					$userid=$row['userid'];	
				}
				$_SESSION['member_email']=$email;
				$_SESSION['member_userid']=$userid;
				$_SESSION['member_lfname']=$row['lname'].' '.$row['fname'];
				$this->message('Αγαπητέ/ή '.$_SESSION['member_lfname'].', ενεργοποιήσατε επιτυχώς τη συνδρομή σας στη Βιβλιοθήκη του '.APP_SCHOOL.'.<br> Στοιχεία σύνδεσης Username: '.$email.' - Password: '.$userid,'success',true);
			}else{
				$this->message('Αδύνατη επιβεβαίωση του email: '.$email,'alert');
				exit();
			}
	}
	//$result must be an Array
	public function printUser($result,$columns=NULL){
		if(count($result)>0) {	
			echo '<table>';
			if($columns) {
				echo '<tr>';
				foreach($columns as $th){
					$result2=$this->link->query("SELECT * FROM `columns` WHERE `table`='users' AND `td`='$th'");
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
				echo '<tr><th style="width:80px;">UserID</th><th>AT</th><th>ΕΠΙΘΕΤΟ</th><th>ΟΝΟΜΑ</th></tr>';
				foreach($result as $row){
					echo <<<PRINT
					<tr><td>$row[userid]</td><td>$row[at]</td><td>$row[lname]</td><td>$row[fname]</td></tr>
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
<?php

	$table=$_POST['dbtable2'];
	include 'classes/excel_reader.php'; // include the class
	function clean($str){
		$str=str_replace("'", '', $str);
		$str=str_replace('"', '', $str);
		$str=str_replace('>', '', $str);
		$str=str_replace('<', '', $str);
		$str=str_replace('`', '', $str);
		return $str;
	}
	$extension=strtolower(end(explode(".", $_FILES["file"]["name"]))); // file uploaded extension
	
	switch ($table) {
		case 'books':
			$today=date('d-m-Y');

			if ($extension == "xls" || $extension == "xlsx"){
				$excel = new PhpExcelReader; // creates object instance of the class
				$excel->setOutputEncoding('UTF-8');
				$excel->read($_FILES["file"]["tmp_name"]);
				$column=[];
				unset($excel->sheets[0]['cells'][1]); //remove first row with labels
				foreach($excel->sheets[0]['cells'] as $column){
					$column[2]=str_replace("-","",$column[2]);
					$column=array_map('clean',$column);
					$column[16]=strtoupper($column[16]); //author_letters
					if($column[13]==''){
						$column[13]='free';
					}
					if($column[7]==''){
						$column[7]='0000';
					}
					if($column[10]==''){
						$column[10]=0;
					}
					if($column[23]==''){
						$column[23]=0;
					}
					if($column[24]==''){
						$column[24]=0;
					}

					$isbook=$page->select("SELECT `barcode` FROM `books` WHERE `barcode`=$column[1]");
					if($isbook>0){
						$query = "UPDATE `books` SET `isbn`='$column[2]', `title`='$column[3]', `subtitle`='$column[4]', `author`='$column[5]', `publisher`='$column[6]', `year_publish`='$column[7]', `language`='$column[8]', `title_prototype`='$column[9]',`pages`='$column[10]',`copyrights`='$column[11]',`info`='$column[12]', `loan`='$column[13]', `category`='$column[14]', `cat_number`='$column[15]', `author_letters`='$column[16]',`origin`='$column[17]',`intro_date`='$today',`bookimg`='$column[19]',`place`='$column[20]',`keywords`='$column[21]',`extras`='$column[22]', `featured`=$column[23], `invStatus`=$column[24] WHERE `barcode`=$column[1]";
					}else{
						$query = "INSERT into `books` (`barcode`, `isbn`, `title`, `subtitle`, `author`, `publisher`, `year_publish`, `language`, `title_prototype`,`pages`,`copyrights`,`info`, `loan`, `category`, `cat_number`, `author_letters`,`origin`,`intro_date`,`bookimg`,`place`,`keywords`,`extras`,`featured`,`invStatus`) values ($column[1],'$column[2]','$column[3]','$column[4]','$column[5]','$column[6]','$column[7]','$column[8]','$column[9]','$column[10]','$column[11]','$column[12]','$column[13]','$column[14]','$column[15]','$column[16]','$column[17]','$today','$column[19]','$column[20]','$column[21]','$column[22]',$column[23],$column[24])";
					}
					$result=$page->exec($query);
					if (!$result) {
						$page->message("Αδύνατη μεταφόρτωση βιβλίων ".$column[1],"alert");
						return;
					}
				}
			} // End excel file

			if ($extension == "json"){
				$file = file_get_contents($_FILES["file"]["tmp_name"]) or die("Failed to load");
				$json=json_decode($file,true);
				foreach($json as $book) {
					if($book['loan']==''){
						$book['loan']=='free';
					}
					if($book['year_publish']==''){
						$book['year_publish']='0000';
					}
					if($book['pages']==''){
						$book['pages']=0;
					}
					if($book['featured']==''){
						$book['featured']=0;
					}
					if($book['invStatus']==''){
						$book['invStatus']=0;
					}
					$isbook=$page->select("SELECT `barcode` FROM `books` WHERE `barcode`='$book[barcode]");        
					if($isbook>0){
						$query = "UPDATE `books` SET `isbn`='$book[isbn]', `title`='$book[title]', `subtitle`='$book[subtitle]', `author`='$book[author]', `publisher`='$book[publisher]', `year_publish`='$book[year_publish]', `language`='$book[language]', `title_prototype`='$book[title_prototype]',`pages`='$book[pages]',`copyrights`='$book[copyrights],`info`='$book[info]', `loan`='$book[loan]', `category`='$book[category]', `cat_number`='$book[cat_number]', `author_letters`='$book[author_letters]',`origin`='$book[origin]',`intro_date`='$book[intro_date]',`bookimg`='$book[bookimg]',`place`='$book[place]',`keywords`='$book[keywords]',`extras`='$book[extras]', `featured`=$book[featured] , `invStatus`=$book[invStatus] WHERE `barcode`='$book[barcode]'";
					}else{
						$query = "INSERT into `books` (`barcode`, `isbn`, `title`, `subtitle`, `author`, `publisher`, `year_publish`, `language`, `title_prototype`,`pages`,`copyrights`,`info`, `loan`, `category`, `cat_number`, `author_letters`,`origin`,`intro_date`,`bookimg`,`place`,`keywords`,`extras`,`featured`,`invStatus`) values ('$book[barcode]','$book[isbn]','$book[title]','$book[subtitle]','$book[author]','$book[publisher]','$book[year_publish]','$book[language]','$book[title_prototype]','$book[pages]','$book[copyrights]','$book[info]','$book[loan]','$book[category]','$book[cat_number]','$book[author_letters]','$book[origin]','$book[intro_date]','$book[bookimg]','$book[place]','$book[keywords]','$book[extras]',$book[featured],$book[invStatus])";
					}
					$result=$page->exec($query);
					if (!$result) {
						$page->message("Αδύνατη μεταφόρτωση βιβλίων ".$book['barcode'],"alert");
						return;
					}     
				}
			}// End JSON file

			$page->message("Επιτυχής μεταφόρτωση βιβλίων","success");

			break;
		case 'users':
			$intro_date=date('d-m-Y');
			$end_date=date('d-m-Y', strtotime($intro_date. ' +6 years'));

			if ($extension == "xls" || $extension == "xlsx"){
				$excel = new PhpExcelReader; // creates object instance of the class
				$excel->setOutputEncoding('UTF-8');
				$excel->read($_FILES["file"]["tmp_name"]);
				$column=[];
				unset($excel->sheets[0]['cells'][1]); //remove first row
				foreach($excel->sheets[0]['cells'] as $column){
					$column=array_map('clean',$column);
					$isuser=$page->select("SELECT `userid` FROM `users` WHERE `userid`=$column[1]");
					if($isuser>0){
						$query = "UPDATE `users` SET `at`='$column[2]', `lname`='$column[3]', `fname`='$column[4]', `fathers_name`='$column[5]', `date_birth`='$column[6]', `address`='$column[7]', `city`='$column[8]', `tk`='$column[9]', `country`='$column[10]', `tel`='$column[11]', `mobile`='$column[12]', `email`='$column[13]', `intro_date`='$intro_date', `end_date`='$end_date',`status`='active', `cat_user`='$column[17]',`password`='$column[18]' WHERE `userid`=$column[1]";	
					}else{
						$query = "INSERT into `users` (`at`, `lname`, `fname`, `fathers_name`, `date_birth`, `address`, `city`, `tk`, `country`, `tel`, `mobile`, `email`, `intro_date`, `end_date`,`status`, `cat_user`,`password`) values ('$column[2]','$column[3]','$column[4]','$column[5]','$column[6]','$column[7]','$column[8]','$column[9]','$column[10]','$column[11]','$column[12]','$column[13]','$intro_date','$end_date','active','$column[17]','$column[18]')";
					}
					$result=$page->exec($query);
					if (!$result) {
						$page->message("Αδύνατη μεταφόρτωση μελών ".$column[3],"alert");
						return;
					}
				}
			} // End excel file

			if ($extension == "json"){
				$file = file_get_contents($_FILES["file"]["tmp_name"]) or die("Failed to load");
				$json=json_decode($file,true);
				foreach($json as $user) {
					$isuser=$page->select("SELECT `barcode` FROM `users` WHERE `userid`='$user[userid]");        
					if($isuser>0){
						$query = "UPDATE `users` SET `at`='$user[at]', `lname`='$user[lname]', `fname`='$user[fname]', `fathers_name`='$user[fathers_name]', `date_birth`='$user[date_birth]', `address`='$user[address]', `city`='$user[city]', `tk`='$user[tk]', `country`='$user[country]', `tel`='$user[tel]', `mobile`='$user[mobile]', `email`='$user[email]', `intro_date`='$user[intro_date]', `end_date`='$user[end_date]',`status`='$user[status]', `cat_user`='$user[cat_user]',`password`='$user[password]' WHERE `userid`=$user[userid]";	
					}else{
						$query = "INSERT into `users` (`at`, `lname`, `fname`, `fathers_name`, `date_birth`, `address`, `city`, `tk`, `country`, `tel`, `mobile`, `email`, `intro_date`, `end_date`,`status`, `cat_user`,`password`) values ('$user[at]','$user[lname]','$user[fname]','$user[fathers_name]','$user[date_birth]','$user[address]','$user[city]','$user[tk]','$user[country]','$user[tel]','$user[mobile]','$user[email]','$intro_date','$end_date','active','$user[cat_user]','$user[password]')";
					}
					$result=$page->exec($query);
					if (!$result) {
						$page->message("Αδύνατη μεταφόρτωση μελών ".$user['lname']." ".$user['fname'],"alert");
						return;
					}    
				}
			}// End JSON file

			$page->message("Επιτυχής μεταφόρτωση μελών","success");
			break;
		case 'loans':
			
			if ($extension == "xls" || $extension == "xlsx"){
				$excel = new PhpExcelReader; // creates object instance of the class
				$excel->setOutputEncoding('UTF-8');
				$excel->read($_FILES["file"]["tmp_name"]);
				$column=[];
				unset($excel->sheets[0]['cells'][1]); //remove first row
				foreach($excel->sheets[0]['cells'] as $column){
					$column=array_map('clean',$column);
					$isloan=$page->select("SELECT `loanid` FROM `loans` WHERE `loanid`=$column[1]");
					if($isloan>0){
						$query = "UPDATE `loans` SET `userid`='$column[2]', `barcode1`='$column[3]', `barcode2`='$column[4]',  `barcode3`='$column[5]', `barcode4`='$column[6]', `start_date`='$column[7]', `end_date`='$column[8]',`status`='$column[9]', `lfname`='$column[10]', `title1`='$column[11]', `title2`='$column[12]', `title3`='$column[13]', `title4`='$column[14]', `details`='$column[15]' WHERE `loanid`=$column[1]";
					}else{
						$query = "INSERT into `loans` (`loanid`,`userid`, `barcode1`, `barcode2`, `barcode3`, `barcode4`, `start_date`, `end_date`,`status`, `lfname`, `title1`, `title2`, `title3`, `title4`, `details`) values ($column[1],'$column[2]','$column[3]','$column[4]','$column[5]','$column[6]','$column[7]','$column[8]','$column[9]','$column[10], '$column[11]','$column[12]','$column[13]','$column[14]','$column[15]')";
					}
					$result=$page->exec($query);
					if (!$result) {
						$page->message("Αδύνατη μεταφόρτωση δανεισμών ".$column[1],"alert");
						return;
					}
				}
			} // End excel file

			if ($extension == "json"){
				$file = file_get_contents($_FILES["file"]["tmp_name"]) or die("Failed to load");
				$json=json_decode($file,true);
				foreach($json as $loan) {
					$isloan=$page->select("SELECT `loanid` FROM `loans` WHERE `loanid`=$loan[loanid]");
					if($isloan>0){
						$query = "UPDATE `loans` SET `userid`='$loan[userid]', `barcode1`='$loan[barcode1]', `barcode2`='$loan[barcode2]', `barcode3`='$loan[barcode3]', `barcode4`='$loan[barcode4]', `start_date`='$loan[start_date]', `end_date`='$loan[end_date]',`status`='$loan[status]', `lfname`='$loan[lfname]', `title1`='$loan[title1]', `title2`='$loan[title2]', `title3`='$loan[title3]', `title4`='$loan[title4]', `details`='$loan[details]' WHERE `loanid`='$loan[loanid]'";
					}else{
						$query = "INSERT into `loans` (`loanid`,`userid`, `barcode1`, `barcode2`, `barcode3`, `barcode4`, `start_date`, `end_date`,`status`, `lfname`, `title1`, `title2`, `title3`, `title4`, `details`) values ($loan[loanid], '$loan[userid]', '$loan[barcode1]', '$loan[barcode2]', '$loan[barcode3]', '$loan[barcode4]','$loan[start_date]','$loan[end_date]','$loan[status]','$loan[lfname]','$loan[title1]','$loan[title2]','$loan[title3]','$loan[title4]','$loan[details]')";
					}
					$result=$page->exec($query);
					if (!$result) {
						$page->message("Αδύνατη μεταφόρτωση δανεισμών ".$loan['userid'],"alert");
						return;
					}   
				}
			}// End JSON file

			$page->message("Επιτυχής μεταφόρτωση δανεισμών","success");
			break;
		case 'mybooks':
			
			if ($extension == "xls" || $extension == "xlsx"){
				$excel = new PhpExcelReader; // creates object instance of the class
				$excel->setOutputEncoding('UTF-8');
				$excel->read($_FILES["file"]["tmp_name"]);
				$column=[];
				unset($excel->sheets[0]['cells'][1]); //remove first row
				foreach($excel->sheets[0]['cells'] as $column){
					$column=array_map('clean',$column);
					$query = "INSERT into `mybooks` (`userid`, `barcode`, `returned_at`) values ('$column[1]','$column[2]','$column[3]')";
					$result=$page->exec($query);
					if (!$result) {
						$page->message("Αδύνατη μεταφόρτωση ιστορικού δανεισμών ".$column[1]." ".$column[2]." ".$column[3],"alert");
						return;
					}
				}
			} // End excel file

			if ($extension == "json"){
				$file = file_get_contents($_FILES["file"]["tmp_name"]) or die("Failed to load");
				$json=json_decode($file,true);
				foreach($json as $mybook) {
					$query = "INSERT into `mybooks` (`userid`, `barcode`, `returned_at`) values ('$mybook[mybook]','$mybook[barcode]','$mybook[returned_at]')";
					$result=$page->exec($query);
					if (!$result) {
						$page->message("Αδύνατη μεταφόρτωση ιστορικού δανεισμών ".$mybook['userid']." ".$mybook['barcode']." ".$mybook['returned_at'],"alert");
						return;
					}   
				}
			}// End JSON file

		$page->message("Επιτυχής μεταφόρτωση ιστορικού δανεισμών","success");
		break;
	}

?>
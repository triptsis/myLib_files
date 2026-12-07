<?php
session_start();
if(time()>$_SESSION['expire']){ //if the page is inactive for 30 minutes
    session_destroy(); // destroy session. 
}else {        
	$_SESSION['expire'] =time()+3600; // update 'login_time' to the last time a page containing this code was accessed.
}

include '../classes/class.php';
$page=new Page();
$option=array_map(array($page,'clean'),$_POST);

if($_POST['method']=='viewnews'){
    $page->viewnews($_POST['newsid']);
    exit();
}
//SESSION ADMIN
if(isset($_SESSION['library_admin']) ){

    if($_POST['method']=='writerules'){
        $myFile = "../pages/rules.txt";
        $fileLink = fopen($myFile, 'w+') or die("Can't open file.");
        $newContents = $_POST['rulestext'];
        if(fwrite($fileLink, $newContents)){
            fclose($fileLink);
            $page->message('Επιτυχής ενημέρωση του κανονισμού της βιβλιοθήκης.','success',true);
        }
        exit();
    }
    
    if($_POST['method']=='newnews'){
        $newstitle=$_POST['newstitle'];
        $newsmessage=$_POST['newsmessage'];
        $created=date('d-m-Y');        
        try{
            $stmt=$pdo->prepare("INSERT INTO `news` (`title`,`message`,`created`) VALUES (?,?,'$created')");
            $stmt->execute([$newstitle, $newsmessage]);
            $page->message('Επιτυχής εισαγωγή του "'.$newstitle.'"','success');
        }catch(Exception $e){
            $page->message('Αδύνατη εισαγωγή','alert');
        }
        exit();
    }

    if($_POST['method']=='editnews'){
        $page->editnews($_POST['newsid']);
        exit(); 
    }
    if($_POST['method']=='updatenews'){
        $newsid=$_POST['newsid'];
        $newstitle=$_POST['newstitle'];
        $newsmessage=$_POST['newsmessage'];
        $created=date('d-m-Y');        
        try{
            $stmt=$pdo->prepare("UPDATE `news` SET `title`=?,`message`=?,`created`='$created' WHERE `newsid`='$newsid'");
            $stmt->execute([$newstitle, $newsmessage]);
            $page->message('Επιτυχής τροποποίηση του "'.$newstitle.'"','success');
        }catch(Exception $e){
            $page->message('Αδύνατη τροποποίηση του "'.$newstitle.'"','alert');
        }
        exit();
    }
    if($_POST['method']=='deletenews'){
        $newsid=$_POST['newsid'];
        $news=$page->exec("DELETE FROM `news` WHERE `newsid`='$newsid'");
        if($news){
            $page->message('Η ανακοίνωση με id:'.$newsid.' διαγράφηκε.','success');      
        }else{
            $page->message('Η ανακοίνωση με id:'.$newsid.' δεν διαγράφηκε.','alert'); 
        }
        exit(); 
    }
    
    if($_POST['method']=='backupcover'){
        $zip = new ZipArchive();
        $filename = "zipcovers.zip";
        $zip->open($filename, ZipArchive::CREATE|ZipArchive::OVERWRITE);
        foreach (glob("../bookimg/*.*") as $file){
            $zip->addFile($file);
        }
        $zip->close();
        echo 'ctrl/'.$filename;
        exit(); 
    }

    if($_POST['method']=='userReg'){
        $status=$_POST['status'];
        if($status=='yes'){
            $status='no';
        }else{
            $status='yes';
        }
        $userReg=$page->exec("UPDATE `admins` SET `userRegistration`='$status' WHERE `adminid`=1");
        if($userReg){
            echo $status;
        }
		  exit();
    }
    //save category
    if($_POST['method']=='saveCategory'){
      $newCat=$pdo->prepare("INSERT INTO `bookCategories` (`catNumber`, `catName`) VALUES (?, ?)");
		$newCat->execute([$option['catDDC'], $option['catName']]);
		if($newCat){
			$response=['status'=>true, 'msg'=>'<div class="success">Επιτυχής εισαγωγή θεματικής κατηγορίας</div>'];
			echo json_encode($response);
		}else{
			$response=['status'=>false, 'msg'=>'<div class="alert">Ανεπιτυχής εισαγωγή θεματικής κατηγορίας</div>'];
			echo json_encode($response);
		}
		exit();
    }
    //Save User Years
    if($_POST['method']=='saveUserYears'){
       if($option['userYears']==0 || $option['userYears']=='' ){
            $response=['status'=>false, 'msg'=>'<div class="alert">Μη αποδεκτή τιμή.</div>'];
            echo json_encode($response);
            exit();
       }
        $option['userYears']=(int)$option['userYears'];
        try {
            $userYears=$pdo->prepare("UPDATE `admins` SET `userYears`=? WHERE `adminid`=1");
            $userYears->execute([$option['userYears']]);
            $response=['status'=>true, 'msg'=>'<div class="success">Επιτυχής ορισμός διάρκειας ενεργοποίησης μελών </div>'];
            echo json_encode($response);
        } catch (Throwable $th) {
            $response=['status'=>false, 'msg'=>'<div class="alert">Ανεπιτυχής ορισμός διάρκειας ενεργοποίησης μελών</div>'];
            echo json_encode($response);
        }
        exit();
      }
      //Save Loan Days
    if($_POST['method']=='saveLoanDays'){
        if($option['loanDays']==''){
            $option['loanDays']=null;
        }else{
            $option['loanDays']=(int)$option['loanDays'];
        }
        try {
            $loanDay=$pdo->prepare("UPDATE `admins` SET `loanDays`=? WHERE `adminid`=1");
            $loanDay->execute([$option['loanDays']]);
            $response=['status'=>true, 'msg'=>'<div class="success">Επιτυχής ορισμός ημερών δανεισμού </div>'];
            echo json_encode($response);
        } catch (Throwable $th) {
            $response=['status'=>false, 'msg'=>'<div class="alert">Ανεπιτυχής ορισμός ημερών δανεισμού</div>'];
            echo json_encode($response);
        }
        exit();
      }
      //Save Admin details
    if($_POST['method']=='saveAdmin'){
        if($option['adminName']==''){
            $option['adminName']=null;
        }
        if($option['adminEmail']==''){
            $option['adminEmail']=null;
        }else{
            if(!filter_var($option['adminEmail'],FILTER_VALIDATE_EMAIL)){
                $response=['status'=>false, 'msg'=>'<div class="alert">'.$option['adminEmail'].' Μη έγκυρη διεύθυνση ηλεκτρονικού ταχυδρομείου, παρακαλώ δώστε μόνο <b>μία</b> διεύθυνση ηλεκτρονικού ταχυδρομείου.</div>'];
                echo json_encode($response);
                exit();
            }
        }
        //Update DB
        try {
            $stmt=$pdo->prepare("UPDATE `admins` SET `adminName`=?, `adminEmail`=? WHERE `adminid`=1");
            $stmt->execute([$option['adminName'],$option['adminEmail']]);
            $response=['status'=>true, 'msg'=>'<div class="success">Επιτυχής αποθήκευση στοιχείων διαχειριστή </div>'];
            echo json_encode($response);
        } catch (Throwable $th) {
            $response=['status'=>false, 'msg'=>'<div class="alert">Ανεπιτυχής ορισμός ημερών δανεισμού</div>'];
            echo json_encode($response);
        }
        exit();
      }
}else{
	$page->loginTimeout();
}
?>
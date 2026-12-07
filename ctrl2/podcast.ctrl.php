<?php
@session_start();
if(time()>$_SESSION['expire']){ //if the page is inactive for 30 minutes
    session_destroy(); // destroy session. 
}else {        
	$_SESSION['expire'] =time()+3600; // update 'login_time' to the last time a page containing this code was accessed.
}

include '../classes/class.php';
$page=new Page();


if(isset($_SESSION['library_admin'])){
    $max=rtrim(ini_get('upload_max_filesize'),'M');
    $max=(int)$max;
    
    //check for podcast upload
    if(isset($_FILES['podcastFile'])){
            //upload podcast file
            if($_FILES['podcastFile']['size']>0){
                //check file size bytes 2ΜΒ
                if($_FILES['podcastFile']['size']<$max*1048576){
                    $filename = $_FILES['podcastFile']['name'];
                    $file_tmp =$_FILES['podcastFile']['tmp_name'];
                    if(file_exists('../audio/'.$filename)) {
                        unlink('../audio/'.$filename);
                    }
                    $allowedExts = ["mp3"];
                    $exts=explode(".", $filename);
                    $extension = strtolower($exts[count($exts)-1]);
                    if(in_array($extension, $allowedExts)) {
                        if(move_uploaded_file($file_tmp,"../audio/".$filename)){
                            //Save podcast data in cloud db
                            $response=['status'=>true, 'msg'=>'<div class="success">Επιτυχής μεταφόρτωση του αρχείου ήχου</div>'];
                        }else{
                            //Error Upload response
                            $response=['status'=>false, 'msg'=>'<div class="success">Αδύνατη μεταφόρτωση του αρχείου ήχου</div>'];
                        }
                    }else{
                        //Error extension file
                        $response=['status'=>false, 'msg'=>'<div class="success">Λάθος τύπος αρχείου. Αποδεκτοί τύποι .'.implode(' .',$allowedExts).'</div>'];
                    }
                }else{
                    //Error Upload file size
                    $response=['status'=>false, 'msg'=>'<div class="success">Αδύνατη μεταφόρτωση αρχείου λόγω μεγέθους >'.$max.'ΜΒ</div>'];
                }
            }else{
                $response=['status'=>true, 'msg'=>'<div class="success">Δεν ανεβάσατε αρχείο, ανεβαίνουν τα στοιχεία στο <span style="font-family:Chewy;">Podcast Cloud</span></div>'];
            }
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
        exit();		
    }

    //DELETE Podcast
    //check for podcast delete
    if($_POST['method']=='deletePodcast'){
        //unset file from local storage
        $fileArr=explode('/',$_POST['src']);
        $file=$fileArr[count($fileArr)-1];
        if(file_exists('../audio/'.$file)) {
            unlink('../audio/'.$file);
        }
        exit();
    }

}
?>
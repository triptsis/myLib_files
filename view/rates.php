<?php
include 'pages/session.php';

if(isset($_SESSION['library_admin'])){
include 'classes/class.php';
$page=new Page();
$booki=new Book();
$title='rates';
$pagetitle='Αξιολογήσεις';
include 'pages/header.php';
?>

<div class="wrapper">
<div class="left"></div>

<div class="right">
<?php 
$page->backPage();
$page->displayLogo($title);
?>
<div class="main">
    <h2 style="margin-top:50px;"><i class="fa fa-star"></i> <?php echo $pagetitle; ?></h2>
    <div class="warning">Οι αξιολογήσεις των μελών για να δημοσιευθούν θα πρέπει να τις αποθηκεύσετε, καλό είναι πρώτα να ελεγθούν.
    <br>Εάν κρίνετε απρεπές το περιεχόμενό τους θα πρέπει να τις διαγράψετε. Το ονοματεπώνυμο του μέλους δεν θα εμφανίζεται στο σχολιασμό.</div>
    <div id="sms"></div>
    <div id="results"> </div>
 <?php
    /// ADMIN VIEW ALL Lists
    
        //Open rate List
        $result=$pdo->query("SELECT * FROM `rates` WHERE `status`=0")->fetchAll();
        echo '<p id="ratesForPublish">Προς δημοσίευση: <span class="badgered">'.count($result).'</span></p>';
        foreach($result as $row){
            $title=$pdo->query("SELECT `title`, `bookimg` FROM `books` WHERE `barcode`=$row[barcode]")->fetch();
            $lfname=$pdo->query("SELECT concat(`lname`,' ',`fname`) `lfname` FROM `users` WHERE `userid`=$row[userid]")->fetch();
            //Stars rank
			$stars='';
			for($i=1;$i<=5;$i++){
				if($i<=$row['rate']){
					$stars.='<i class="fa fa-star star"></i> ';
				}else{
					$stars.='<i class="fa fa-star"></i> ';
				}
            }
            $src=APP_DOMAIN."/".$title['bookimg'];
            $output=<<<OUTPUT
            <div class="infoalert">
                <div class="icons">
                    <i class="fa fa-floppy-o linkhover" id="publishRate" rateid="$row[rateid]" title="Δημοσίευση"></i> 
                    <i class="fa fa-trash linkhover" id="deleteRate" rateid="$row[rateid]" title="Διαγραφή"></i> 
                </div>
                <p><img src="$src" width=50 height=50 style="valign:middle;border-radius:50%;" onerror="this.src='images/default.png'">
                <span style="color:red;font-weight:bold;font-size:17px;" id="printbook" printbarcode="$row[barcode]" title="Εμφάνιση βιβλίου"><span class="linkhover">$title[title]</span></span> ($row[barcode]) $stars </p>
                <p style="font-style:italic;">$row[comment]</p>
                <div style="text-align:right;font-style:italic;">($row[userid]) <span id="printuser" printuserid="$row[userid]" class="linkhover" title="Προβολή Στοιχεία Μέλους">$lfname[lfname]</span>, $row[created]</div>
            </div>
OUTPUT;
            echo $output;
        } 
 ?>
</div>

<?php include 'pages/footer.php';?>
</div>

</div>
<?php 
    include 'pages/copyrights.php';
	include 'pages/modals.php';
}else{
	include_once 'noValidUser.php';
}
?>
</body></html>

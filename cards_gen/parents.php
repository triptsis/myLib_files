<?php
session_start();
include '../classes/class.php';
$page=new Page();
?>
<!DOCTYPE html>
<html><meta charset="UTF-8"><meta name="viewport" content="width=950">
<style>
body{
    font-size:13px;
}
@media print {
* {
    -webkit-print-color-adjust: exact !important; /*Chrome, Safari */
    color-adjust: exact !important;  /*Firefox*/
  }
}
</style>
<body>
<?php 
try {
    $adminResults=$pdo->query("SELECT `adminName` FROM `admins` WHERE `adminid`=1")->fetch();
    if($adminResults['adminName']==NULL || $adminResults['adminName']==''){
        $adminName=ADMIN_ΝΑΜΕ;
    }else{
        $adminName=$adminResults['adminName'];
    }
} catch (Throwable $th) {
    $adminName=ADMIN_ΝΑΜΕ;
}

function parents($adminLFname){ ?>
    <div style="text-align:center;font-weight:bold;">
    <h3>Σχολική Δανειστική Βιβλιοθήκη <?php echo APP_SCHOOL; ?></h3>
    Ενημέρωση – Υπεύθυνη δήλωση γονικής συναίνεσης.
    </div>
    <p>
    Η δανειστική βιβλιοθήκη είναι χώρος μάθησης και κοινωνικοποίησης, όπου συγκεντρώνονται τεκμήρια της παγκόσμιας πνευματικής κληρονομιάς. 
    Χώρος προαγωγής της φιλαναγνωσίας και εργαλείο εμπλουτισμού και επέκτασης των προγραμμάτων σπουδών. 
    Αποθετήριο μορφωτικού υλικού και κέντρο γνωστικών πηγών, χώρος αλληλόδρασης και συνεργασίας εκπαιδευτικών και μαθητών/τριών.
    </p>
    <p>
    Στο σχολείο μας λειτουργεί δανειστική βιβλιοθήκη με ηλεκτρονικό περιβάλλον διαχείρισης στον παγκόσμιο ιστό στην διεύθυνση:
    <div style="text-align:center;font-weight:bold;margin-top:5px;margin-bottom:5px;"><?php echo APP_DOMAIN; ?></div>
    για να λειτουργήσει η Σχολική Βιβλιοθήκη ως δανειστική, απαιτείται η εγγραφή και έκδοση κάρτας μέλους στους μαθητές/τριες διότι η καταχώρηση του δανεισμού στα μέλη της γίνεται μόνο ηλεκτρονικά.
    Για τους μαθητές/τριες είναι απαραίτητη η ενυπόγραφη συγκατάθεση του Γονέα/Κηδεμόνα. Γι' αυτό, παρακαλούμε να υπογράψετε το κείμενο συγκατάθεσης που ακολουθεί, για να μπορούν τα παιδιά σας να γίνουν μέλη της Σχολικής Δανειστικής Βιβλιοθήκης και να διαβάζουν, δανείζονται και χρησιμοποιούν το έντυπο και ηλεκτρονικό υλικό της.
    <p style="font-weight:bold;">
    Ο/η υπογραφόμενος/η γονέας/κηδεμόνας ___________________________________________ συμφωνώ 
    ο γιος/ η κόρη μου _____________________________________ να γίνει μέλος της σχολικής βιβλιοθήκης στο <?php echo APP_SCHOOL; ?> και να εκδοθεί κάρτα-μέλους με το ονοματεπώνυμό του/της μέχρι την αποφοίτηση ή μετεγγραφή του/της από το σχολείο.
    </p>
    <p style="font-weight:bold;">Email: _______________________________________________<br>
    (Θα ενημερώνεστε μέσω ηλεκτρονικής αλληλογραφίας για τους δανεισμούς)
    </p>
    <div style="text-align:right;font-weight:bold;margin-right:100px;">Υπογραφή</div>
    <div style="text-align:left;font-weight:bold;">
    Υπεύθυνος Σχολικής Βιβλιοθήκης
    <p><?php echo $adminLFname; ?></p> 
    </div>
<?php 
} 

parents($adminName);
?>
<p style="margin-top:30px;">
<hr>
</p>
<?php parents($adminName); ?>
</body></html>
<script>

window.print();

</script>
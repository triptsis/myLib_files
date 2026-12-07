<div class="copyright">
    <div style="flex:20%">
    <?php
        //look for email address in db	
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
        
    ?>
        <small>Υπεύθυνος: <?php echo $adminName; ?>
        <p><?php echo APP_SCHOOL; ?></p>
        <p><i class="fa fa-map"></i> <?php echo CONTACT_ADDRESS.'<br>'.CONTACT_CITY.' '.CONTACT_NOMOS.' '.CONTACT_TK; ?></p>
        <p><i class="fa fa-phone"></i> <?php echo CONTACT_TEL; ?></p>
        <p><i class="fa fa-envelope"></i> <?php echo MAIL_CARD; ?></p>
        </small>
    </div>
    <div style="flex:60%">
        <small>Βιβλιοθήκη ΕΠΑΛ Έδεσσας | myLib <i class="fa fa-creative-commons"></i> 2018-<?php echo date('Y'); ?> | Διαχείριση: Τρίπτσης Βασίλειος ΠΕ86 (triptsis@sch.gr myLib@sch.gr openLib@sch.gr)  
        <br>Το έργο <span xmlns:dct="http://purl.org/dc/terms/" property="dct:title" style="font-family: Chewy;">myLib</span> διατίθεται υπό την 
        <a rel="license" href="http://creativecommons.org/licenses/by-nc-sa/4.0/"><img alt="Άδεια Creative Commons" style="border-width:0" src="https://i.creativecommons.org/l/by-nc-sa/4.0/80x15.png" /></a> χορηγείται με άδεια <a rel="license" href="http://creativecommons.org/licenses/by-nc-sa/4.0/">Creative Commons Αναφορά Δημιουργού - Μη Εμπορική Χρήση - Παρόμοια Διανομή 4.0 Διεθνές </a>.
        </small>
    </div>
    <div style="flex:20%">
        <a href="rules" target="_self"><i class="fa fa-sticky-note-o"></i> Κανονισμός βιβλιοθήκης</a>
        <p><a href="stats" target="_self"><i class="fa fa-bar-chart"></i> Στατιστικά</a></p>
        <p><a href="https://mylib.gr/help.php" target="_blank"><i class="fa fa-sticky-note-o"></i> Οδηγός χρήσης</a></p>
        <p><a href="https://www.facebook.com/groups/2226812370798096" target="_blank"><i class="fa fa-facebook-square"></i> Ακολουθήστε μας</a></p>
        <p><a href="https://www.youtube.com/channel/UC1zAl-psg1Yl3tQ2oZS9Rxw" target="_blank"><i class="fa fa-youtube-play"></i> Το κανάλι μας</a></p>
        
    </div>
</div>
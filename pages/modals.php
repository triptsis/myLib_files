<div id="overlay"> 

<div class='modal' id="loginDialog"><div class="close-modal" id="close-modal2" title=""></div>
        <div id="modal-title">Είσοδος Μέλους</div>
        <div id='modal-content'>
        <?php 
            if(!isset($_SESSION['logintimeout'])){ ?>
                    <div id="login_form">
                        <p id="login_response"></p>
                        <p><input type="text" id="username" placeholder="&#xf1fa; Όνομα χρήστη" autofocus></p>
                        <p><input type="password" id="password" placeholder="&#xf023; Κωδικός" >
                        <br><span id="resetpassword" style="float:left;font-size:10px;" class="linkhover">Ξέχασες τον κωδικό;</span></p> 
                    </div>
            <?php
            }else{
                $page->message('Αδύνατη πρόσβαση','alert');
            }
            ?>
        </div>
        <div class="modal-buttons"><button id="submit_login" class="blueBtn"><i class="fa fa-key"></i> Είσοδος</button> <button id="close-modal" title="" class="redBtn"></button></div>
    </div>

    <div class='modal' id="printbookDialog"><div class="close-modal" id="close-modal2" title=""></div>
        <div id="modal-title">Εμφάνιση στοιχείων βιβλίου</div>
        <div id='modal-content'>
            <span id="addToWishSms"></span>
            <div id="previebook"></div>
        </div>
        <div class="modal-buttons"><button id="printbook-modal" class="blueBtn"><i class="fa fa-print"></i> Εκτύπωση</button> <button id="close-modal" title="" class="redBtn"></button></div>
    </div>

    <div class='modal' id="memberDialog"><div class="close-modal" id="close-modal2" title=""></div>
        <div id="modal-title">Εισαγωγή Μέλους</div>
        <div id='modal-content'><span id="userForm"></span>
            <p><span id="captchaSumText"></span> <input type="text" id="membercaptcha" placeholder="Άθροισμα captcha *"></p>
            <input type="checkbox" name="Iagree" value="Yes" id="Iagree"> <i>Συμφωνώ με τους όρους χρήσης και συναινώ να διατηρούνται τα προσωπικά μου στοιχεία στη βάση δεδομένων της βιβλιοθήκης</i>
        </div>
        <div class="modal-buttons"><button id="insertMember-modal" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> <button id="reset-modal"></button> <button id="close-modal" title="" class="redBtn"></button></div>
    </div>

    <div class='modal' id="resetDialog"><div class="close-modal" id="close-modal2" title=""></div>
        <div id="modal-title">Επαναφορά κωδικού</div>
        <div id='modal-content'>
            <label>Συμπληρώστε το email σας</label>
            <p><i class="fa fa-at"></i> <input type="text" id="resetemail" placeholder="email..."></p>
        </div>
        <div class="modal-buttons"><button id="resetpwd-modal" class="blueBtn">Επαναφορά</button> <button id="close-modal" title="" class="redBtn"></button></div>
    </div>

    <div class='modal' id="viewnewsDialog"><div class="close-modal" id="close-modal2" title=""></div>
        <div id="modal-title">Νέα - Ανακοινώσεις</div>
        <div id='modal-content' style="font-weight:normal;">
        </div>
        <div class="modal-buttons"><button id="close-modal" title="" class="redBtn"></button></div>
    </div>

    <div class='modal' id="emailDialog"><div class="close-modal" id="close-modal2" title=""></div>
        <div id="modal-title">Αποστολή Email</div>
        <div id='modal-content'>
            <div id="emailresult"></div>
            <p><input type="text" id="mailname" placeholder="Όνομα..." size=40 autofocus></p>
            <p><input type="text" id="mailemail" placeholder="Email επικοινωνίας..." size=40></p>
            <p><textarea cols=40 rows=10 id="message" placeholder="Μήνυμα..."></textarea></p>
            <p><span id="captchaSumText"></span> <input type="text" id="mailcaptcha" placeholder="Άθροισμα captcha *"></p>
        </div>
        <div class="modal-buttons"><button id="submitmail" class="blueBtn"><i class="fa fa-at"></i> Αποστολή</button> <button id="reset-modal"></button> <button id="close-modal" title="" class="redBtn"></button></div>
    </div>

    <div class='modal' id="wishDialog"><div class="close-modal" id="close-modal2" title=""></div>
        <div id="modal-title"><i class="fa fa-heart"></i> Wish List</div>
        <div id='modal-content'>
            <span id="wishSms"></span>
            <div id="wishlist"></div>
            <div id="WishForm">
                <h3>Αποθήκευση λίστας</h3>
                <div class="warning">Η λίστα ΔΕΝ είναι κράτηση βιβλίων, κανένα βιβλίο δεν θα κρατηθεί από τον διαχειριστή της βιβλιοθήκης. 
                <br>Εάν αποθηκευτεί, θα είναι διαθέσιμη στο myLib για τις επόμενες πέντε (5) ημέρες.</div>
                <input type="text" id="lfname" value="<?php echo $_SESSION['member_lfname']; ?>" placeholder="Επώνυμο Όνομα *"> 
                <input type="text" id="email" value="<?php echo $_SESSION['member_email']; ?>" placeholder="Email*" <?php echo (isset($_SESSION['member_email']))?'disabled':false; ?> > <input type="text" id="tel" value="" placeholder="Τηλέφωνο*"> 
                <p><textarea id="details" size=40 placeholder="Παρατηρήσεις..." cols=40 rows=2></textarea></p>
            </div>
        </div>
        <div class="modal-buttons"><button id="saveWish" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> <button id="reset-modal"></button> <button id="close-modal" title="" class="redBtn"></button></div>
    </div>

    <div class='modal' id="rateDialog"><div class="close-modal" id="close-modal2" title=""></div>
        <div id="modal-title"><i class="fa fa-star"></i> Αξιολόγηση βιβλίου</div>
        <div id='modal-content'>
            <span id="rateSms"></span>
            <p id="bookTitle"></p>
            <p id="starRate">
                <i class="fa fa-star linkhover"></i> <i class="fa fa-star linkhover"></i> <i class="fa fa-star linkhover"></i> <i class="fa fa-star linkhover"></i> <i class="fa fa-star linkhover"></i><br>
                <small>0 of 5</small>
            </p>
            <div id="rateForm">
                <input type="hidden" id="barcode" value=""><input type="hidden" id="userid" value="<?php echo $_SESSION['member_userid'];?>">
                <textarea id="comment" size=40 placeholder="Γράψτε λίγα λόγια..." cols=40 rows=2></textarea>
                <p><input type="checkbox" id="rateAgree" value="yes"> Συμφωνείτε ότι ο σχολιασμός σας δεν θα δημιοσιευθεί εάν περιέχει απρεπές περιεχόμενο.
                <br> Το ονοματεπώνυμό σας δεν θα εμφανίζεται.</p>
            </div>
        </div>
        <div class="modal-buttons"><button id="saveRate" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> <button id="close-modal" title="" class="redBtn"></button></div>
    </div>
    
    <div class='modal' id="commentsDialog"><div class="close-modal" id="close-modal2" title=""></div>
        <div id="modal-title"><i class="fa fa-star"></i> Αξιολογήσεις βιβλίου</div>
        <div id='modal-content'>
            
        </div>
        <div class="modal-buttons"> <button id="close-modal" title="" class="redBtn"></button></div>
    </div>
    
<?php 
//Dialogs for Admin
if(isset($_SESSION['library_admin']) ){ 
    include 'modalsAdmin.php';        
} //END Admin Dialogs
?>

</div>


<div class='modal' id="bookDialog" style="width:1000px;" school="<?php echo APP_SCHOOLID; ?>"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">Επεξεργασία βιβλίου</div>
    <div id='modal-content'>
        <?php $booki->message('* Υποχρεωτικά πεδία προς συμπλήρωση','warning',true); ?>
        <script>$(function(){
            $("#bookDialog #author").autocomplete({
                source: "https://mylib.gr/pages/authors.php",
                minLength:3,
                crossDomain: true,
            })
            $("#bookDialog #publisher").autocomplete({
                source: "https://mylib.gr/pages/publishers.php",
                minLength:3,
                crossDomain: true,
            })
            $("#bookDialog #place").autocomplete({
                source: "ctrl/places.php",
                minLength:1,
                crossDomain: true,
            })
        })</script>
        <input type="hidden" id="flag" value="new">
        <div id="newbookerror"></div>
        <table class="noborder">
        <tr>
            <td style="width:40%"><label>Barcode* (AM):</label> 
            <i class="fa fa-plus linkhover" id="emptyBarcode" title="Επόμενο Barcode"><i class="fa fa-barcode"></i></i>
            <br><input type="number" id="barcode" placeholder="Barcode* (AM)" title="Barcode Αριθμός Μητρώου"> </td>
            <td style="width:30%"><label>ISBN (ISSN):</label> <a href="http://www.biblionet.gr" id="biblionet" class="linkhover" target="_blank">biblionet.gr</a><br><input type="text" id="isbn" placeholder="ISBN" title="ISBN" size=25></td>
            <td style="width:30%"><label>Δανεισμός:</label><br><select id="loan"><option value="free" >Διαθέσιμο</option><option value="noloan" >Αδύνατος Δανεισμός</option><option value="inloan" >Σε δανεισμό</option></select></td>				
        </tr>
        <tr>
            <td><label>Τίτλος Βιβλίου*:</label><br><input type="text" id="title" placeholder="Τίτλος Βιβλίου" title="Τίτλος Βιβλίου" size=40></td>
            <td><label>Συγγραφέας*:</label><br><input type="text" id="author" placeholder="Επίθετο, Όνομα Συγγραφέα" title="Επίθετο, Όνομα Συγγραφέα" size=25></td>
            <td><label>Εκδόσεις*:</label><br><input type="text" id="publisher" placeholder="Εκδόσεις" title="Εκδόσεις" size=25></td>
        </tr>
        <tr>
            <td><label>Θεματική κατηγορία*:</label><br><input type="text" id="category" placeholder="Θεματική κατηγορία" title="Θεματική κατηγορία" size=40><br><select id="category2" title="Θεματική κατηγορία" style="width:300px;"></select> <i class="fa fa-sort-numeric-asc linkhover" id="orderCatNum" title="DDC ταξινόμηση"></i></td>
            <td><label>Ταξ αρ*:</label><br><input type="text" id="cat_number" placeholder="Ταξιν αρ" title="Ταξινομικός αριθμός" size=10></td>
            <td><label>Συγγραφέας 3 πρώτα*:</label><br><input type="text" id="author_letters" maxlength="3" placeholder="Συγγ(3) *" title="Συγγραφέας 3 πρώτα γράμματα" size=10></td>
        </tr>
            <td><label>Δεύτερος τίτλος:</label><br><input type="text" id="subtitle" placeholder="Δεύτερος τίτλος" title="Δεύτερος τίτλος" size=40></td>
            <td><label>Τίτλος πρωτοτύπου:</label><br><input type="text" id="title_prototype" placeholder="Τίτλος πρωτοτύπου" title="Τίτλος πρωτοτύπου" size=25></td>
            <td><label>Θέση/Ράφι/Συλλογή:</label><br><input type="text" id="place" placeholder="Θέση/Συλλογή" title="Θέση/Συλλογή" size=25></td>
        </tr>
        <tr>
            <td><label>Λέξεις κλειδιά:</label><br><input type="text" id="keywords" placeholder="Λέξεις κλειδιά" title="Λέξεις κλειδιά" size=40></td>
            <td><label>Χρονιά έκδοσης:</label><br><input type="text" id="year_publish" maxlength="4" placeholder="Χρονιά" title="Χρονιά έκδοσης" size=10 ></td>
            <td><label>Σελίδες:</label><br><input type="number" id="pages" placeholder="Σελ" title="Αρ σελίδων" size=10></td>
        </tr>
        <tr>
            <td><label>Γλώσσα βιβλίου:</label><br><input type="text" id="language" title="Γλώσσα Βιβλίου" size=25></td>
            <td><label>Τρόπος κτήσης:</label><br><input type="text" id="origin" title="Τρόπος κτήσης βιβλίου" size=25></td>
            <td><label>Συνοδ. Υλικό:</label><br><input type="text" id="extras" placeholder="Συνοδ. Υλικό" title="Συνοδ. Υλικό" size=25></td>
        </tr>
        <tr>
            <td colspan=3><label>Πνευματικά δικαιώματα:</label><br><textarea id="copyrights" rows=2 style="width:90%;" placeholder="Πνευματικά δικαιώματα, λοιποί συντελεστές" title="Πνευματικά δικαιώματα, λοιποί συντελεστές"></textarea></td>
        </tr>
        <tr>
            <td colspan=3><label>Πληροφορίες περιγραφή:</label><br><textarea id="info" rows=4 style="width:90%;" placeholder="Πληροφορίες περιγραφή" title="Επιπλέον πληροφορίες, περιγραφή"></textarea></td>
        </tr>
        </table>
    </div>
    <div class="modal-buttons"><button id="insertBook-modal" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> <button id="reset-modal"></button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="loadDialog"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">Ανέβασε εξώφυλλο</div>
    <div id='modal-content'>
        <div style="text-align:center;"><span id="spanloadbookimg"></span></div>
        <h3 id="h3loadbarcode"></h3>
        <form method="post" action="" enctype="multipart/form-data"> 
        <label class="uploadBtn" for="upload">Επιλέξτε εξώφυλλο</label>
        <input type="file" name="image" id="upload" style="display:none" accept=".png, .gif, .jpeg, .jpg"> 
        <span id="filename"></span>
        <input type="hidden" name="loadbarcode" id="loadbarcode">
        <p><label> Επιθυμητές διαστάσεις εικόνας 160x230(px)</label></p>	
        <?php $booki->message('Αποδεκτοί τύποι αρχείων εικόνας png, jpg(jpeg), gif','infoalert'); ?>
    </div>
    <div class="modal-buttons"><button type="submit" class="blueBtn"><i class="fa fa-upload linkhover"></i> Αποθήκευση</button></form> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="historyDialog"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">Ιστορικό δανεισμών Βιβλίου</div>
    <div id='modal-content'></div>
    <div class="modal-buttons"><button id="close-modal" title=""></button></div>
</div>

<div class='modal' id="returnbookDialog"><div class="close-modal" id="close-modal2" title="" class="redBtn"></div>
    <div id="modal-title">Επιστροφή Βιβλίου</div>
    <div id='modal-content'>
        <label>Συμπληρώστε το Barcode του βιβλίου:</label>
        <p>
            <input type="number" id="returnbarcode" placeholder="Barcode" > 
            <i class="fa fa-search linkhover" style="font-size:25px" title="Αναζήτηση"></i> 
            <span id="returntitle"></span>
        </p>
        <p id="returnresult"></p>
    </div> 
    <div class="modal-buttons"><button id="returnbutton" class="blueBtn"><i class="fa fa-reply"></i> Επιστροφή</button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="loanDialog"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">Εισαγωγή/Τροποποίηση Δανεισμού</div>
    <div id='modal-content'></div>
    <div class="modal-buttons"><button id="insertLoan-modal" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="printloanDialog"><div class="close-modal" id="close-modal2" title="">&times;</div>
    <div id="modal-title">Εκτύπωση Κάρτας Δανεισμού</div>
    <div id='modal-content'>
        <div style="width:300px;"></div>
    </div>
    <div class="modal-buttons"><button id="emailloan-modal" class="blueBtn"><i class="fa fa-at"></i> Αποστολή email</button> <button id="printloan-modal"><i class="fa fa-print"></i> Εκτύπωση</button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="printuserDialog"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">Εμφάνιση στοιχείων Μέλους</div>
    <div id='modal-content'></div>
    <div class="modal-buttons"><button id="printuser-modal" class="blueBtn"><i class="fa fa-print"></i> Εκτύπωση</button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="userDialog"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">Επεξεργασία στοιχείων</div>
    <div id='modal-content'></div>
    <div class="modal-buttons"><button id="insertUser-modal" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> <button id="reset-modal"></button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="historyLoanDialog"><div class="close-modal" id="close-modal2" title="">&times;</div>
    <div id="modal-title">Ιστορικό δανεισμών Μέλους</div>
    <div id='modal-content'></div>
    <div class="modal-buttons"><button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="viewbookDialog"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">OpenLib Εμφάνιση στοιχείων βιβλίου</div>
    <div id='modal-content'></div>
    <div class="modal-buttons"><button id="viewbook-modal" class="blueBtn"><i class="fa fa-print"></i> Εκτύπωση</button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="newnewsDialog"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">Δημιουργία Ανακοίνωσης</div>
    <div id='modal-content'>
        <span id="errornews"></span>
        <p><label>Τίτλος:</label><br><input type="text" id="newstitle" placeholder="Τίτλος *" size="39"></p>
        <p><label>Ανακοίνωση:</label><br><textarea id="newsmessage" cols="40" rows="10" placeholder="Κείμενο ανακοίνωσης"></textarea></p>
    </div>
    <div class="modal-buttons"><button id="insertNews-modal" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="changepasswordDialog"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">Αλλαγή κωδικού</div>
    <div id='modal-content'>
        <span id="errorpassword"></span>
        <p><label>Κωδικός</label>:<br><input type="password" id="oldpassword" placeholder="Κωδικός" size=30></p>
        <p><label>Νέος κωδικός</label>:<br><input type="password" id="newpassword" placeholder="Νέος κωδικός" size=30></p>
        <p><label>Επιβεβαίωση κωδικού</label>:<br><input type="password" id="newpassword2" placeholder="Επιβεβαίωση κωδικού" size=30></p>
    </div>
    <div class="modal-buttons"><button id="changePwd-modal" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="smsDialog"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">Αποστολή Email</div>
    <div id='modal-content'>
        <div id="smsresult"></div>
        <p><label>Προς: <span id="labelemail"></span></label><br>
        <input type="text" id="subject" placeholder="Θέμα..." size=40></p>
        <p><textarea cols=40 rows=5 id="message" placeholder="Μήνυμα..."></textarea></p>
        <input type="hidden" id="recipient" value="">
    </div>
    <div class="modal-buttons"><button id="submitsms" class="blueBtn"><i class="fa fa-at"></i> Αποστολή</button> <button id="reset-modal"></button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="commentDialog"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">Εισαγωγή Παρατήρησης-Σχόλιο</div>
    <div id='modal-content'>
        <?php $booki->message('Πατώντας αποθήκευση το νέο κείμενο θα αντικαταστήσει το παλιό ή αν το αφήσετε κενό τότε θα το διαγράψει.','infoalert'); ?>
        <p><label>Για το μέλος με UserID: (<span id="useridlabel"></span>)</label></p>
        <input type="hidden" id="userid" value="">
        <p><textarea cols=120 rows=5 id="commentText" placeholder="Παρατήρηση-Σχόλιο"></textarea></p>
    </div>
    <div class="modal-buttons"><button id="saveComment" class="blueBtn"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> <button id="reset-modal"></button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<div class='modal' id="newsletterDialog"><div class="close-modal" id="close-modal2" title=""></div>
    <div id="modal-title">Αποστολή <i class="fa fa-at"></i> Newsletter</div>
    <div id='modal-content'>
        <div id="smsNewsletter"></div>
        <p><label>Προς:*</label> 
            <select id="letterList">
                <option value="">Επιλέξτε κατηγορία:</option>
                <option value="toUser">Συγκεκριμένο μέλος (userid)</option> 
                <option value="expireLoan">Δανεισμός έχει λήξει</option>
                <option value="allLoans">Έχουν δανεισμό</option>
                <option value="teachers">Κατηγορία εργαζόμενοι</option>
                <option value="students">Κατηγορία Μαθητές</option>
                <option value="simpleUsers">Κατηγορία μέλος</option>
                <option value="all">Όλοι οι συνδρομητές</option>
            </select></p>
            <p>
                <?php 
                echo $loani->userList(); //<select #userslist 
                ?>
            </p>
            <p><label>Θέμα:*</label><br><input type="text" id="subjectNewsletter" placeholder="Θέμα *" size="40"></p>
            <p><label>Μήνυμα:*</label><br><textarea id="msgNewsletter" cols="40" rows="10" placeholder="Κείμενο Newsletter"></textarea></p>
    </div>
    <div class="modal-buttons"><button id="submitNewsletter" class="blueBtn"><i class="fa fa-at"></i> Αποστολή</button> <button id="reset-modal"></button> <button id="close-modal" title="" class="redBtn"></button></div>
</div>

<?php
session_start();
include 'classes/class.php';
$page=new Page();
$booki=new Book();
$loani=new Loan();

$title='intro';
$pagetitle='Inventory';
include 'pages/header.php';
?>
<style>
.right{
	margin-left:20px;
}
#inventory{
    display:flex;
    flex-wrap: wrap;
}
.divFlex{
    display:flex;
    flex-wrap: wrap;
    margin-top:20px;
}
.invItem{
    padding:5px;
    text-align:center;
    border:1px solid #000;
    color:#fff;
    border-radius:5px;
    margin:3px;
    
}
.invItem:hover{
    cursor:pointer;
}
@media only screen and (max-width: 650px) {
	.divFlex{
		flex-direction:column;
	}
}
</style>

<div class="wrapper">

<div class="right">
<?php
//buttον επιστροφή and flag for admin login for admin or guest
if(isset($_SESSION['library_admin'])){
	$back='admin';
	$adminFlag=1;
}else{
	$back='intro';
	$adminFlag=0;
}
echo '<label class="linkhover" onclick="location.href=\''.$back.'\';" style="float:right;cursor:pointer;">Επιστροφή <i class="fa fa-sign-out"></i></label>'; 
$page->displayLogo($title);
?>
<div class="main" >
	<h2 style="font-family: Chewy;font-size: 1.5em;">
		 Περιοδική Απογραφή βιβλίων
	</h2>
	
	<?php
	//Admin SESSION 
	if(isset($_SESSION['library_admin'])){
        //Start  inventory
        $books=$pdo->query("SELECT `barcode`, `title`, `loan`, `invStatus` FROM `books` ORDER BY `barcode` ASC")->fetchAll();
        
        //first time
        $isInv=$pdo->query("SELECT `invid` FROM `inventory`")->rowCount();
        if($isInv==0){
            $invTitle='Απογραφή_'.date('d-m-Y');
            $totalBooks=count($books);
            $pdo->query("INSERT INTO `inventory` (`invTitle`,`bookTotal`) VALUES ('$invTitle', $totalBooks)");
        }
        
        //count books not in inventory
        $invTotal=$pdo->query("SELECT `barcode` FROM `books` WHERE `invStatus`=0 ")->rowCount();

        //info message
        $page->message('Η διαδικασία απογραφής των τίτλων της βιβλιοθήκης σας είναι μια διαδικασία η οποία παραμένει ενεργή και ολοκληρώνεται μόνο όταν θα καταγράψετε όλα τα διαθέσιμα (πράσινα) βιβλία θα εμφανιστεί η επιλογή "<i class="fa fa-plus"></i> Έναρξη Νέας Απογραφής"','infoalert',true);
        
        //Select open inventory
        $openInv=$pdo->query("SELECT * from `inventory` WHERE `status`=0")->fetch();
        ?>
    <div style="text-align:left;margin:10px 0;font-size:16px;"> <label>Σύνολα:</label> 
        <span style="color:green;margin-right:20px;"><i class="fa fa-circle"></i> Διαθέσιμα <span id="booksFree"></span> </span> 
        <span style="color:red;margin-right:20px;"><i class="fa fa-circle"></i> Σε δανεισμό <span id="booksInloan"></span> </span> 
        <span style="color:blue;margin-right:20px;"><i class="fa fa-circle"></i> Αδύνατος δανεισμός <span id="booksNoloan"></span> </span>
    </div>
    <div class="divFlex">
        <div style="flex:20%;"><label><?php echo $openInv['invTitle']; ?></label></div>
        <div style="flex:20%;"><label>Έναρξη απογραφής:</label><br><?php echo $openInv['startDate']; ?></div>
        <div style="flex:20%;"><label>Τελευταία ενημέρωση:</label><br><?php echo $openInv['endDate']; ?></div>
        <div style="flex:5%;"></div>
        <div style="flex:20%;text-align:right;">
        <?php
        //count books not IN inventory and loan status free
        $greenBlocks=$pdo->query("SELECT `barcode` FROM `books` WHERE `invStatus`=0 AND `loan`='free'")->rowCount();
        if($greenBlocks==0){
            //button will apear only when all the available (green) books get in inventory
            echo '<button class="blueBtn" onclick="startOver()"><i class="fa fa-plus"></i> Έναρξη Νέας Απογραφής</button>';
        }
        ?>
        </div>
	</div>
	<!-- Barcode  form -->
	<div class="divFlex">
        <div style="flex:20%;">
            <label>Απογραφή Barcode βιβλίου</label><br>
            <input type="number" style="font-size:16px;background-color:#fff;width:250px;" id="barcodeTerm" placeholder="Barcode (Enter)" title="Πατήστε Enter">
        </div>
        <div style="flex:15%;text-align:center;"><label>Σύνολο Βιβλίων:</label><br><span class="badge"><?php echo count($books); ?></span></div>
        <div style="flex:15%;text-align:center;"><label>Έχουν απογραφεί:</label><br><span class="badge" id="invBooks"><?php echo count($books)-$invTotal; ?></span></div>
        <div style="flex:15%;text-align:center;"><label>Τρέχουσα απογραφή:</label><br><span class="badge" id="countInv"></span></div>
        <div style="flex:5%;"></div>
       <div style="flex:20%;">
            <label>Αναίρεση απογραφής Barcode</label><br>
            <input type="number" style="font-size:16px;background-color:pink;width:250px;" id="undoBarcode" placeholder="Αναίρεση Barcode (Enter)" title="Πατήστε Enter">
        </div>
        
	</div>
    <div style="text-align:left;margin:10px 0;font-size:16px;"><label>Απομένουν: </label>
        <span style="color:green;margin-right:20px;"><i class="fa fa-circle"></i> Διαθέσιμα <span id="invFree"></span> </span> 
        <span style="color:red;margin-right:20px;"><i class="fa fa-circle"></i> Σε δανεισμό <span id="invInloan"></span> </span> 
        <span style="color:blue;margin-right:20px;"><i class="fa fa-circle"></i> Αδύνατος δανεισμός <span id="invNoloan"></span> </span>
    </div>
    <div id="sms"></div>
    <div id="results"></div>
    <div id="inventory">
        <?php
        //display books 
        if($books){
            foreach($books as $book){
                $color='green';
                if($book['loan']=='inloan'){
                    $color='red';  
                }
                if($book['loan']=='noloan'){
                    $color='blue';  
                }
                
                if($book['invStatus']!=0){
                    $display='display:none;';  
                }else{
                    $display='';
                }
                echo '<div class="invItem '.$color.'" id="printbook" printbarcode="'.$book['barcode'].'" style="background-color:'.$color.';'.$display.'" title="'.$book['title'].'">'.$book['barcode'].'</div>';
            }
        }else{
            //finished
            echo '<div class="success">Όλα τα βιβλία έχουν απογραφεί, μπορείτε να ξεκινήστε νέα απογραφή</div>';
        }
        ?>
	</div>

    <?php
} //END SESSION ADMIN
    ?>

</div>

<?php include 'pages/footer.php';?>
</div>
</div> 
<?php 
    include 'pages/copyrights.php';
    include 'pages/modals.php';
?>
</body></html>



<script>
$('#toggleMenu').hide() 
var audioAlert = new Audio('./audio/alert.mp3')

var invBooks=Number($('#invBooks').text())

var counter=0
$('#countInv').html(counter)

var invHistory=[]
//div class invItems
var invItems=$('.invItem')

//count books free, inloan, noloan
$('#booksFree').text($('.green').length)
$('#booksInloan').text($('.red').length)
$('#booksNoloan').text($('.blue').length)

//visible books lefts for inventory
function invVisible(refresh){
    $('#invFree').text($('.green:visible').length)
    $('#invInloan').text($('.red:visible').length)
    $('#invNoloan').text($('.blue:visible').length)
}
invVisible()

//check book
$('#barcodeTerm').keypress(function(e) {
    $('#sms').html('')
	if(e.which == 13) {
        let barcode=$('#barcodeTerm').val()
        //check for integer value
        if(barcode==''){
            $('#sms').html('<div class="alert">Το barcode πρέπει να είναι ακέραιος αριθμός</div>')
            return
        }
        //Ajax call to change invStatus
        $.ajax({
            type:'POST',
            url:'ctrl/inventory.ctrl.php',
            data:{
                method:'addBook',
                barcode:barcode
            }
        }).done((response)=>{
            response=JSON.parse(response)
            if(response.status){
                let bookTitle=''
                for(key in invItems){
                    if(invItems[key].innerText==barcode){
                        $(invItems[key]).hide()
                        invBooks++
                        counter++
                        $('#invBooks').html(invBooks)
                        $('#countInv').html(counter)
                        bookTitle=$(invItems[key]).attr('title')
                    }
                }
                //push barcode to invHistory array
                invHistory.push(barcode)
                $('#sms').html(`<div class="infoalert">"${bookTitle}"</div>${response.msg}`) 
                $('#barcodeTerm').val('')

                invVisible()
            }else{
                $('#sms').html(response.msg)
                $('#barcodeTerm').val('')
                audioAlert.play()
            }
        }).fail(()=>{
            $('#sms').html(`<div class="alert">Η σελίδα δεν λειτουργεί σωστά, δοκιμάστε ξανά</div>`)
        })
    } 
})
//Undo check book
$('#undoBarcode').keypress(function(e) {
    $('#sms').html('')
	if(e.which == 13) {
        let barcode=$('#undoBarcode').val()
        //check for integer value
        if(barcode==''){
            $('#sms').html('<div class="alert">Το barcode πρέπει να είναι ακέραιος αριθμός</div>')
            return
        }
        if(confirm(`Θέλετε να γίνει αναίρεση καταγραφής βιβλίου;`)){
            //Ajax call to change invStatus
            $.ajax({
                type:'POST',
                url:'ctrl/inventory.ctrl.php',
                data:{
                    method:'undoBook',
                    barcode:barcode
                }
            }).done((response)=>{
                response=JSON.parse(response)
                if(response.status){
                    for(key in invItems){
                        if(invItems[key].innerText==barcode){
                            $(invItems[key]).show()
                            invBooks--
                            counter--
                            $('#invBooks').html(invBooks)
                            $('#countInv').html(counter)
                        }
                    }
                    //push barcode to invHistory array
                    $('#sms').html(response.msg)
                    $('#undoBarcode').val('')

                    invVisible()
                }else{
                    $('#sms').html(response.msg)
                    $('#undoBarcode').val('')
                    audioAlert.play()
                }
            }).fail(()=>{
                $('#sms').html(`<div class="alert">Η σελίδα δεν λειτουργεί σωστά, δοκιμάστε ξανά</div>`)
            })
        }else{
            return false
        }
    }
})

//start Over
function startOver(){
    if(confirm(`Δημιουργία νέας απογραφής; Προηγούμενη απογραφή θα ολοκληρωθεί.`)){
        $('#sms').html('')
        $.ajax({
            type:'POST',
            url:'ctrl/inventory.ctrl.php',
            data:{
                method:'startOver'
            }
        }).done((response)=>{
            response=JSON.parse(response)
            if(response.status){
                location.reload()
            }else{
                $('#sms').html(response.msg) 
            } 
        }).fail(()=>{
            $('#sms').html(`<div class="alert">Η σελίδα δεν λειτουργεί σωστά, δοκιμάστε ξανά</div>`)
        })
    }else{
        return false
    }
}
//Copy to clipboard
function copyToClip(str) {
    let el = $('<textarea>')
    el.css('position','absolute').css('left','-9999px')
    $('body').append(el)
    el.val(str).select()
    document.execCommand("copy");
}
//clean data to POST
function clean(str){
	return str.replace(/'/g, "\'").replace(/"/g, '\"').replace(/>/g, '').replace(/</g, '')
}

</script> 

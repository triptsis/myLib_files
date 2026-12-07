<?php
session_start();
include '../classes/class.php';
$page=new Page();
$useri=new User();
?>
<!DOCTYPE html>
<html><meta charset="UTF-8"><meta name="viewport" content="width=950">
<style>
@media print {
* {
    -webkit-print-color-adjust: exact !important; /*Chrome, Safari */
    color-adjust: exact !important;  /*Firefox*/
  }
}
</style>
<body>
<?php
if(isset($_SESSION['library_admin'])){

    function printCard($userid, $pdo){
        $poems=['Ένα καλό βιβλίο είναι ένας καλός φίλος','Αν έχεις έναν κήπο και μια Βιβλιοθήκη, έχεις όλα όσα σου χρειάζονται','Το διάβασμα είναι όπως η τροφή και το νερό','Το διάβασμα είναι για το μυαλό ό,τι η γυμναστική για το σώμα','Το μεγαλύτερο χάρισμα είναι το πάθος για διάβασμα','Υπάρχουν μηχανές του χρόνου που λέγονται βιβλία','Ένα βιβλίο είναι ένας κήπος που μπορείς να κουβαλήσεις στην τσέπη σου','Διαβάζω όπως η φλόγα διαβάζει το ξύλο'];
        $user=$pdo->query("SELECT * FROM `users` WHERE `userid`=$userid")->fetch();
        
        $html='<div style="width:580px;height:150px;background-image:url(../images/card-bg.png);display:inline-block;border:1px dashed black;margin-right:5px;font-weight:bold;font-size:11px;">';
        $html.='<table style="width:100%;"><tr><td style="width:50%;border-right:1px dashed black;"><div style="text-align:center;font-size:14px;">Δανειστική Βιβλιοθήκη<br>'.APP_SCHOOL.'</div>';
        $html.='<p style="text-align:center;font-size:12px;">ΚΑΡΤΑ ΜΕΛΟΥΣ</p>';
        $html.='<table><tr style="vertical-align:top;"><td style="text-align:center;"><img src="../barcode_gen/barcodegen.php?barcodetext='.$userid.'" width="100" height="30"><br>('.$userid.')</td>';
        $html.='<td>'.$user['lname'].'<br>'.$user['fname'].'<br>'.$user['email'].'<br>'.$user['end_date'].'</td></tr></table></td>';
        $html.='<td style="width:50%;text-align:center;vertical-align:top;"><p style="font-weight:bold;font-size:12px;margin-bottom:10px;">'.$poems[array_rand($poems)].'</p>'.CONTACT_ADDRESS.'<br>'.CONTACT_CITY.' '.CONTACT_TK.'<br>Tηλ: '.CONTACT_TEL.'<br>'.MAIL_CARD.'</p>';
        $html.='<div style="font-weight:normal">'.APP_DOMAIN.'<br>mylib.gr</div></td></tr></table></div>';
        echo $html;
        
    }
    if(!isset($_GET['distinctuserid'])){
        if($_GET['touserid']==''){
            $_GET['touserid']=$_GET['fromuserid'];
        }
        for($i=$_GET['fromuserid'];$i<=$_GET['touserid'];$i++){
            printCard($i, $pdo);
        }
    }else{
        $distinctuserid=str_replace(" ","",$_GET['distinctuserid']);
        $cards=explode(",",$distinctuserid);
        foreach($cards as $card){
            printCard($card, $pdo); 
        }
    }

}
?>
</body></html>
<script>

window.print();

</script>
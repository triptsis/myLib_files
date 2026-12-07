<?php
include 'pages/session.php';

include 'classes/class.php';
$page=new Page();
$booki=new Book();
$title='wish';
$pagetitle='Wish List';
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
        <h2 style="margin-top:50px;"><i class="fa fa-heart"></i> <?php echo $pagetitle; ?></h2>
        <div id="sms"></div>
        <div class="warning">Η λίστα ΔΕΝ είναι κράτηση βιβλίων, θα είναι διαθέσιμη για τις επόμενες πέντε (5) ημέρες.</div>
    <?php
        /// ADMIN VIEW ALL Lists
        if(isset($_SESSION['library_admin'])){      
            //Saved wish Lists
            $AllWishList=$pdo->query("SELECT * FROM `wish` WHERE `created`>(NOW() - INTERVAL 5 DAY)")->fetchAll();
            echo '<h3>Αποθηκευμένες λίστες: <span class="badgered">'.count($AllWishList).'</span></h3>';
            if(count($AllWishList)>0){
                foreach($AllWishList as $row){
                    if($row['list']!=''){
                        echo '<div class="wishlist linkhover" id="viewList" title="Προβολή λίστας"><label>Wish List</label> ('.$row['wishid'].') => '.$row['lfname'].' - '.$row['email'].' - '.$row['tel'].' - <i>created: '.$row['created'].'</i>
                        <p><label></label>'.$row['details'].'</p></div>';
                        echo '<div style="display:none;" id="results">';
                        $booki->selectBook("SELECT * FROM `books` WHERE `barcode` IN ($row[list])");
                        echo '</div>';
                    }else{
                        echo '<div class="wishlist linkhover" id="viewList" title="Προβολή λίστας"><label>Wish List</label> ('.$row['wishid'].') => '.$row['lfname'].' - '.$row['email'].' - '.$row['tel'].' - <i>created: '.$row['created'].'</i>
                        <p><label></label>'.$row['details'].'</p></div>';
                        echo '<div style="display:none;" id="results">';
                        echo '<div class="alert">Η λίστα ΔΕΝ περιέχει βιβλία.</div>';
                        echo '</div>';
                    } 
                }
            }  
        }  
    ?>
    </div>

    <?php include 'pages/footer.php'; ?>
</div>

</div>

<?php 
include 'pages/copyrights.php';
include 'pages/modals.php'; ?>
</body></html>




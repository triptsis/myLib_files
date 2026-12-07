<?php
include 'pages/session.php';

$_SESSION['logincounter']=1;
include 'classes/class.php';
$booki=new Book();
$page=new Page();
$useri=new User();
$loani=new Loan();
$title='intro';
$pagetitle='Βιβλιοθήκη';
include 'pages/header.php';

//check for GET request book preview
if(isset($_GET['barcode'])){
    $getBarcode=$_GET['barcode'];
}else{
    $getBarcode='';
}

//check for member registration
$registration=$useri->linkQuery("SELECT `userRegistration` FROM `admins` WHERE `adminid`=1");
$rowRegi=$registration->fetch_assoc();
if($rowRegi['userRegistration']=='yes'){
    define('USER_REG','yes');
}else{
    define('USER_REG','no');   
}// END CHECK
 
?>

<div class="wrapper"> 
    <div class="left">
        <?php include 'pages/menu.php'; ?>
    </div>

    <div class="right"> 
        <?php $page->displayLogo($title);?>
        <?php if(isset($_GET['token'])) { $useri->activation(); } ?>
        <div class="main">
            <div class="stats_wrapper">
                <div class="stats" id="booksstatsindex"><?php $booki->booksstats();?></div>
                <div class="stats" id="loansstats2"><?php $loani->monthlystats();?></div>
                <?php if($page->select("SELECT * FROM `news`")>0){ ?>
                    <div class="stats" id="newsstats"><h2><i><i class="fa fa-rss-square"></i> Ανακοινώσεις</i></h2><?php $page->news(4);?></div>
                <?php } ?>
            </div>

            <?php $page->quickSearch(); ?>

            <div class="info">
                <div style="margin-bottom:20px;font-size:16px;">
                    <a href="rules" target="_self" class="linkhover"><i class="fa fa-sticky-note-o"></i> Κανονισμός βιβλιοθήκης</a>
                </div>
                <?php $page->displayInfo();?>
            </div>
            <div id="sms"></div>

            <div id="results"></div>
            <div id="loadmore"></div>

            <?php $page->tag('150','35','Προτάσεις'); ?>
            <div class="featured"></div>
            
            <?php $page->tag('150','35','Νέα Βιβλία'); ?>
            <div class="latest">
                <?php $booki->block("SELECT * FROM `books` ORDER BY STR_TO_DATE(intro_date, '%d/%m/%Y') DESC, `barcode` DESC LIMIT 40"); ?>
            </div>
        
        </div>
        <?php include 'pages/footer.php';?>
    </div>

</div> 
<?php 
    include 'pages/copyrights.php';
    include 'pages/modals.php'; 
?>

</body></html>
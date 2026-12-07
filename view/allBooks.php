<?php
include 'pages/session.php';

include 'classes/class.php';
$page=new Page();
$booki=new Book();
$title='allBooks';
$pagetitle='Συνολικός κατάλογος βιβλιοθήκης';
include 'pages/header.php';
?>
<style>
    .spinner{
        top:10%;
    }
</style>
<div class="wrapper">
    <div class="left"></div>

    <div class="right">
        <?php 
        $page->backPage();
        $page->displayLogo($title);
        ?>
        <div class="main">
            <h2 style="margin-top:50px;"><?php echo $pagetitle; ?></h2>
            <?php 
            if(!isset($_SESSION['library_admin'])){
                $page->displaySearchBook();
            }
            ?>
            <div id="sms"></div>
            <div id="results"></div>
            <div id="resultsAll"></div>
        </div>

        <?php include 'pages/footer.php';?>
    </div>

</div>
<?php 
include 'pages/copyrights.php';
include 'pages/modals.php';
?>


</body></html>




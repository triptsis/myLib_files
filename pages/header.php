<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Σχολική Δανειστική Βιβλιοθήκη myLib">
    <meta name="keywords" content="σχολική βιβλιοθήκη,σχολικές βιβλιοθήκες,δανειστική,βιβλιοθήκη,σχολικό δίκτυο,library,school,mylib,βιβλίο,δανεισμός,σχολείο,mylib.mysch.gr">
    <meta name="author" content="Τρίπτσης Βασίλειος triptsis@sch.gr" >
    <title><?php echo $pagetitle; ?> myLib</title>
    
    <link rel='shortcut icon' type='image/x-icon' href='/favicon.ico' />
    <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.13.2/themes/smoothness/jquery-ui.css" rel="stylesheet">
    <!-- text editor -->
    <link href="css/jquery-te.css" rel="stylesheet">

    <style><?php include 'css/style.css'; ?></style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Chewy|Permanent+Marker" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js" charset="utf-8"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js" charset="utf-8"></script>
    <script src="js/jquery-te.min.js" charset="utf-8"></script>
    <script src="js/jquery.ui.datepicker-gr.js" charset="utf-8"></script>
    <script src="js/printThis.js"></script>

<script>
$(function(){
    <?php 
        include 'js/site.inc.js';
        include 'js/site2.inc.js';
        // $Titles=['books','users','loans','cloud','wish','rates','allBooks'];

        if(isset($_SESSION['library_admin'])){
            include 'js/admin.inc.js';
            include 'js/admin2.inc.js';
        }
        if($title!='admin'){
            @include 'js/'.$title.'.inc.js';  
        }
    ?>

//end javascript
})
</script> 
<style>
    body, .left, .modal{
        background-color: <?php echo APP_COLOR; ?>;
    }
    .search, .stats, .tag{
        background-color: <?php echo APP_COLOR2; ?>;
    }
    label{
        color: <?php echo APP_LABEL; ?>;		
    }
    hr{
        border:1px solid <?php echo APP_COLOR; ?>;
    }		
</style>
</head> 
<body>
<div class="spinner"><i class="fa fa-spinner fa-pulse" style="font-size:40px;color:<?php echo APP_COLOR; ?>;" id="preloadimg"></i></div>
<div id="topBtn" title="Go to top" style="font-family: Chewy;color:<?php echo APP_COLOR; ?>;"><span class="linkhover" ><i class="fa fa-arrow-circle-up" ></i> Top</span></div>
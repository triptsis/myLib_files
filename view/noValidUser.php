
<?php
include 'classes/config.php';
echo '<meta charset="UTF-8"><link href="https://fonts.googleapis.com/css?family=Chewy|Permanent+Marker" rel="stylesheet"><body style="background-color:white;"><div style="margin-bottom:20px;font-family: Chewy, cursive;font-weight: normal;color:'.APP_COLOR.';"><span style="font-size: 70px;">'.APP_LOGO.'</span></div>';
echo '<h2>Δεν έχετε δικαίωματα πρόσβασης στη σελίδα</h2>';
echo '<h4><a href="'.APP_DOMAIN.'">Παρακαλώ συνδεθείτε ξανά</a></h4></body>';
echo "<script>setTimeout(function(){window.location.href ='".APP_DOMAIN."';}, 2000);</script>";

?>
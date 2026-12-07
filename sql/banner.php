<?php
include '../classes/class.php';
?>

<link href="https://fonts.googleapis.com/css?family=Chewy|Permanent+Marker" rel="stylesheet">
<div style="margin:10px;display:inline-block;text-align:center;" >
    <a href="<?php echo APP_DOMAIN;?>" target="_blank" style="text-decoration:none;color:<?php echo APP_COLOR;?>;" onmouseover="this.style.color='#cccccc';" onmouseout="this.style.color='rgba(79,7,37,.7)';">
    <span style="font-size:50px;font-family: Chewy, cursive;font-weight:normal;" >myLib</span>
    <br><span style="font-size: 14px;font-weight:bold;" >Σχολική Βιβλιοθήκη</span></a>
</div>

<p style="font-weight:bold">Χρησιμοποιήστε τον παρακάτω HTML κώδικα</p>
<?php
$code='<link href="https://fonts.googleapis.com/css?family=Chewy|Permanent+Marker" rel="stylesheet">
<div style="margin:10px;display:inline-block;text-align:center;" >
    <a href="'.APP_DOMAIN.'" target="_blank" style="text-decoration:none;color:'.APP_COLOR.';" onmouseover="this.style.color=#cccccc;" onmouseout="this.style.color='.APP_COLOR.';">
    <span style="font-size:50px;font-family: Chewy, cursive;font-weight:normal;" >myLib</span>
    <br><span style="font-size: 14px;font-weight:bold;" >Σχολική Βιβλιοθήκη</span></a>
</div>';
$code=htmlspecialchars($code);
echo $code;
?>
<hr>
<p style="font-weight:bold">Για τη σελίδα σας στο blogs.sch.gr xρησιμοποιήστε τον παρακάτω HTML κώδικα σε απλούστερη έκδοση για να αποφύγουμε τους περιορισμούς.</p>

<?php
$code='<div style="margin:10px;display:inline-block;text-align:center;" >
    <a href="'.APP_DOMAIN.'" target="_blank" style="text-decoration:none;color:'.APP_COLOR.';">
    <span style="font-size:50px;font-family: Chewy, cursive;font-weight:normal;" >myLib</span>
    <br><span style="font-size: 14px;font-weight:bold;" >Σχολική Βιβλιοθήκη</span></a>
</div>';
$code=htmlspecialchars($code);
echo $code;
?>
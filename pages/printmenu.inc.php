<style>
.topnav {
  list-style-type: none;
  margin: 0;
  padding: 0;
  overflow: hidden;
 background: <?php echo APP_COLOR; ?>;
 border-radius:5px;
}

.topnav li {
  float: left;
}

.topnav li a {
  display: block;
  color: white;
  text-align: center;
  padding: 10px 20px;
  text-decoration: none;
}

.topnav li a:hover:not(.title) {
  background-color: #cec8b8;
}
.topnav .title{
	cursor:default;
}
.topnav .active{
	background-color: #cec8b8;
}
</style>
<?php
//Open Wish Lists
$totalWish=$booki->select("SELECT `wishid` FROM `wish` WHERE `created`>(NOW() - INTERVAL 5 DAY)");
if($totalWish>0){
  $totalWish='<sup class="badgered">'.$totalWish.'</sup>';
}else{
  $totalWish='';
}
//Unpublished Rates
$totalRates=$booki->select("SELECT `rateid` FROM `rates` WHERE `status`=0");
if($totalRates>0){
  $totalRates='<sup class="badgered">'.$totalRates.'</sup>';
}else{
  $totalRates='';
}

if($title=='prints'){ ?>
  <ul class="topnav">
    <li><a href="javascript:void(0)" class="title" style="font-weight:bold;"><i class="fa fa-th-list" title="Αναφορές Εκτυπώσεις"></i></a></li>
    <li><a class="active" href="javascript:void(0)" id="printbooks"><i class="fa fa-book"></i> Βιβλία</a></li>
    <li><a href="javascript:void(0)" id="printusers"><i class="fa fa-user"></i> Μέλη</a></li>
    <li><a href="javascript:void(0)" id="printloans"><i class="fa fa-external-link"></i> Δανεισμοί</a></li>
    <li><a href="javascript:void(0)" id="printtax"><i class="fa fa-tag"></i> Ταξιθετικοί Αριθμοί</a></li>
    <li><a href="javascript:void(0)" id="printbarcodes"><i class="fa fa-barcode"></i> Αριθμοί Barcodes</a></li>
    <li><a href="javascript:void(0)" id="printcards"><i class="fa fa-address-card"></i> Κάρτες Μελών</a></li>
  </ul>
<?php }else{ ?>
  <ul class="topnav">
      <li><a href="javascript:void(0)" onclick="location.href='inventory'"><i class="fa fa-th-list"></i> Απογραφή</a></li>
      <li><a href="javascript:void(0)" id="newbook"><i class="fa fa-book"></i> Νέο Βιβλίο</a></li>
      <li><a href="javascript:void(0)" id="newuser"><i class="fa fa-user-plus"></i> Νέο Μέλος</a></li>
      <li><a href="javascript:void(0)" id="newloan"><i class="fa fa-external-link"></i> Νέος Δανεισμός</a></li>
      <li><a href="javascript:void(0)" id="returnbook"><i class="fa fa-reply"></i> Επιστροφή Βιβλίου</a></li>
      <li><a href="wish" id="menuwish2"><i class="fa fa-heart"></i> Wish List<?php echo $totalWish; ?></a></li>
      <li><a href="rates" id="menurate"><i class="fa fa-star"></i> Αξιολογήσεις<?php echo $totalRates; ?></a></li>
      <li><a href="javascript:void(0)" id="menunewsletter"><i class="fa fa-at"></i> Newsletter</a></li>
      <li><a href="podcast"><i class="fa fa-podcast"></i> Podcasts</a></li>
      <li><a href="stats"><i class="fa fa-bar-chart"></i> Στατιστικά</a></li>
</ul>
<?php } ?>


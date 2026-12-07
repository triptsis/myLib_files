<div id="menu">
    <div class="app_logo">
        <?php echo APP_LOGO; ?>
    </div>		
<?php
if(!isset($_SESSION['library_admin'])){
    if(!isset($_SESSION['member_userid'])){
        echo '<a class="menuitem" id="menusearch" href="allBooks"><i class="fa fa-book"></i><br><small>Αναζήτηση</small></a>';
    }
    echo '<div class="menuitem" id="menuinfo"><i class="fa fa-map-o"></i><br><small>Πληροφορίες</small></div>';
    echo '<div class="menuitem" id="menucontact"><i class="fa fa-at"></i><br><small>Επικοινωνία</small></div>';
    echo '<a class="menuitem" href="podcast"><i class="fa fa-podcast"></i><br><small>Podcast</small></a>';
    if(!isset($_SESSION['member_userid']) && USER_REG=='yes'){
        echo '<div class="menuitem" id="menusignin"><i class="fa fa-user"></i><br><small>Εγγραφή</small></div>';
    }
    if(!isset($_SESSION['member_userid'])){
        echo '<div class="menuitem" id="menulogin"><i class="fa fa-sign-out"></i><br><small>Είσοδος</small></div>';
    }
    if(isset($_SESSION['member_userid'])){
        echo '<div class="menuitem" id="menumyloans"><i class="fa fa-external-link"></i><br><small>Δανεισμοί</small></div>';
        echo '<div class="menuitem" id="menumybooks"><i class="fa fa-book"></i><br><small>Ιστορικό</small></div>';
    }
    echo '<div class="menuitem" id="menuwish"><i class="fa fa-heart"></i><br><small>Wish List</small></div>';
}else {
    echo '<a class="menuitem" id="menuhome" href="admin"><i class="fa fa-home"></i><br><small>Home</small></a>';
    echo '<a class="menuitem" id="menubooks" href="books"><i class="fa fa-book"></i><br><small>Βιβλία</small></a>';
    echo '<a class="menuitem" id="menuusers" href="users"><i class="fa fa-user"></i><br><small>Μέλη</small></a>';
    echo '<a class="menuitem" id="menuloans" href="loans"><i class="fa fa-external-link"></i><br><small>Δανεισμοί</small></a>';
    echo '<a class="menuitem" id="menucloud" href="cloud"><i class="fa fa-cloud-download"></i><br><small>openLib</small> </a>';
    echo '<a class="menuitem" id="menuprints" href="prints"><i class="fa fa-print"></i><br><small>Αναφορές</small></a>';
    echo '<a class="menuitem" id="menuoptions" href="options"><i class="fa fa-cog"></i><br><small>Ρυθμίσεις</small></a>';
}
?>

</div>
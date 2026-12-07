<?php
define('APP_NAME','Σχολική Βιβλιοθήκη');
define('APP_LOGO','myLib');
define('APP_SCHOOL',''); //school name
define('APP_SCHOOLID',''); //school id given by myLib admin for cloud μην το αλλάξετε είναι αρίθμηση που θα δίνει το myLib για το cloud 
define('APP_COLOR',''); //color of background, menus and logo
define('APP_COLOR2',''); // color of .search and .stats background
define('APP_LABEL','#ca125f');// <label> tag color
define('MAIL_CARD','');//users cards email, το εμαιλ που θα εμφανίζετε στο πίσω μέρος της κάρτας μέλους
define('APP_DOMAIN',''); //librarys url που βγαίνει η βιβλιοθήκη
// if myLib is in folder MUST CHANGE .httaccess file RewriteRule to e.g.   RewriteRule . /myLib/index.php [L]

//database details
define('DB_HOST','');
define('DB_NAME','');
define('DB_USER','');
define('DB_PASS','');

//admin 
define('ADMIN_ΝΑΜΕ',''); //Name of library administrator

//email system
define('MAIL_HOST',''); //mail host name
define('MAIL_USER',''); //mail server username
define('MAIL_PASS',''); //mail server password
define('MAIL_EMAIL','');//web server-school email
define('MAIL_NAME','Βιβλιοθήκη ΕΠΑΛ ΕΔΕΣΣΑΣ');//mail name sender
define('MAIL_ADMIN',''); // Administrators email to receive emails from library forms

//contact details
define('CONTACT_ADDRESS','');
define('CONTACT_CITY','');
define('CONTACT_NOMOS','');
define('CONTACT_TK','');
define('CONTACT_COUNTRY','');
define('CONTACT_TEL','');
define('CONTACT_FAX','');
define('CONTACT_URL',''); //schools url home page 
//Google map point π.χ. είναι του ΕΠΑΛ ΕΔΕΣΣΑΣ το αλλάζετε με το δικό σας
define('CONTACT_MAP','https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d2539.572907'); 


?>
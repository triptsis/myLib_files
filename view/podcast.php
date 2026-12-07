<?php
session_start();
include 'classes/class.php';
$page=new Page();
$booki=new Book();

$title='intro';
$pagetitle='Podcast';
include 'pages/header.php';
?>
<style>
.right{
	margin-left:20px;
}
#formPodcast{
	background-color: <?php echo APP_COLOR2; ?>;
	padding:20px;
	border-radius:5px;
	margin-bottom:10px;
}
#formPodcast input{
	background-color: #fff;
}
.track{
	position:relative;
    margin: 10px 10px;
    padding: 10px;
	border-bottom: 2px solid #fff;
}
.track:hover {
    background-color: #fff;
}
.active{
    background-color: #aaa;
}
.track .book{
	color:red;
	font-weight: bold;
	font-size: 17px;
}
.track .desc{
	color:#2e6da4;
	font-weight: bold;
	font-size: 15px;
}
.track #formDelete{
	display:inline;
	position:absolute;
	top:10px;
	right:5px;
}
#playTrack{
	font-size:28px;
}
/* Pcast Player */
.player{
	width:100%;
	position:fixed;
	bottom:0;
	left:0;
	z-index:10;
}
.player .title{
    padding: 5px;
    font-weight: bold;
    font-size: 20px;
} 
.player .controls{
    box-sizing: border-box;
    background: <?php echo APP_COLOR; ?>;
    color: #fff;
    font-size: 14px;
    height: auto;
    padding: 5px 80px 0 80px;
    border-top: 2px solid #fff;
}  
.player .controls button {
    color: #fff;
	background: <?php echo APP_COLOR; ?>;
    border: 0;
    border-radius: 2px;
    padding: 5px;
    width: 45px;
	font-size:20px;
    cursor: pointer;
}
.player .controls button:hover{
	background-color:#ccc;
}
progress {
    height: 13px;
    width: 100%;
    cursor: pointer;
}
progress[value]::-webkit-progress-bar {
    background-color: #555;
    border-radius: 0;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.25) inset;
}
progress[value]::-webkit-progress-value  {
    background: #fff; 
}
.player .time {
    display: inline-block;
    font-size: 15px;
    padding: 0 5px;
    text-align: center;
    width: 4em;
}
.player .speed {
    width: 2.5em;
}

/* progress Bar */
#progress-wrp {
    border: 1px solid #0099CC;
    padding: 1px;
    position: relative;
    border-radius: 3px;
    margin: 10px;
    text-align: left;
    background: #fff;
    box-shadow: inset 1px 3px 6px rgba(0, 0, 0, 0.12);
	display:none;
}
#progress-wrp .progress-bar{
	height: 20px;
    border-radius: 3px;
    background-color: #79f763;
    width: 0;
    box-shadow: inset 1px 1px 10px rgba(0, 0, 0, 0.11);
}
#progress-wrp .status{
	top:3px;
	left:50%;
	position:absolute;
	display:inline-block;
	color: #000000;
}
#descr, #extLink{
	width:650px;
}
@media only screen and (max-width: 800px) {
	.quickSearch{
		margin-left:0px;
		flex-direction:column;
	}
	#formPodcast input{
		width:100%
	}
	#descr{
		width:100%;
	}
}
</style>

<div class="wrapper">

<div class="right">
<?php
//buttον επιστροφή and flag for admin login for admin or guest
if(isset($_SESSION['library_admin'])){
	$back='admin';
	$adminFlag=1;
}else if(isset($_SESSION['member_userid'])){
	$back='members';
	$adminFlag=0;
}else{
	$back='intro';
	$adminFlag=0;
}
echo '<label class="linkhover" onclick="location.href=\''.$back.'\';" style="float:right;cursor:pointer;">Επιστροφή <i class="fa fa-sign-out"></i></label>'; 
$page->displayLogo($title);
?>
<div class="main" >
	<h2 style="font-family: Chewy;font-size: 1.5em;">
		<i class="fa fa-podcast"></i> myLib Podcast - Αφηγήσεις βιβλίων
	</h2>
	<div id="sms"></div>

<?php
//Podcast only for members
if(isset($_SESSION['library_admin']) || isset($_SESSION['member_userid'])){
	
	//Admin SESSION 
	if(isset($_SESSION['library_admin'])){
		
		?>
		<!-- Admin insert podcast form -->
		
		<form id="formPodcast" enctype="multipart/form-data">
			<label style="font-weight:bolder;">Ανεβάστε αφήγηση</label>
			<p>
				<label>Ανεβάστε αρχείο mp3 (< 100ΜΒ) ή συμπληρώστε διαδικτυακή διεύθυνση αρχείου ήχου mp3 ( http://domain.gr/fileName )</label><br> 
				<input name="podcastFile" id="podcastFile" onchange="validateFile()" type="file" class="w3-input w3-border" accept=".mp3" placeholder="Ανεβάστε Τοπικό αρχείο"/> ή 
				<input type="text" name="extLink" id="extLink" placeholder="Εξωτερικό url αρχείου mp3">
			</p>
			<p>
				<label>Πληροφορίες Podcast</label><br>
				<input type="text" name="book" id="book" placeholder="* Τίτλος βιβλίου" title="* Τίτλος βιβλίου"> 
				<input type="text" name="author" id="author" placeholder="Συγγραφέας" title="Συγγραφέας"> 
				<input type="text" name="isbn" id="isbn" placeholder="* Τύπος Podcast" title="* Τύπος Podcast" list="typeList"><datalist id="typeList"></datalist> 
				<input type="text" name="category" id="category" placeholder="Θεματική" title="Θεματική">
				<select id="category2" title="Θεματική κατηγορία" style="width:300px;"></select>
				<br>
				<textarea name="descr" id="descr" placeholder="* Περιγραφή Podcast" title="* Περιγραφή Podcast"></textarea> 
				<br><button class="blueBtn" name="submit"><i class="fa fa-floppy-o"></i> Save Podcast</button>
			</p>
		</form>
		<div id="progress-wrp">
			<div class="progress-bar"></div >
			<div class="status">0%</div>
		</div>
		<?php
	} //END SESSION ADMIN
	?>

	<!-- Search podcast form -->
	<div class="quickSearch" style="display:flex">
		<input type="text" style="font-size:16px;flex:40%;" name="podcastTerm" id="podcastTerm" placeholder="&#xf002; Podcast Τίτλος, Συγγραφέας, Θέμα" title="Press Enter" list="catList">
		<datalist id="catList"></datalist>
		<select style="font-size:16px;flex:20%;" name="podcastType" id="podcastType"></select>
		<button class="blueBtn" id="searchBtn" style="flex:5%;"><i class="fa fa-search"></i></button>
		<div style="flex:10%;"></div>
		<button id="allPodcasts" style="flex:10%;" title="Όλες οι αφηγήσεις">Προβολή όλων</button>
		<button id="myPodcasts" style="flex:10%;" title="Οι αφηγήσεις μου"><i class="fa fa-podcast"></i> myPodcasts</button>
	</div>
	<!-- Podcast player -->
	<div class="player"> 
        <div class="controls"><span style="float:right;font-size:20px;" id="hidePlayer" class="linkhover"><i class="fa fa-times"></i></span>
        <div class="title" ><i class="fa fa-podcast"></i> Podcast: <span></span></div>
            <button class="play" title="Play"><i class="fa fa-play"></i></button>
            <button class="pause" title="Pause"><i class="fa fa-pause"></i></button>
            <button class="speed" title="Play speed">1x</button>
            <button class="mute" title="Mute/Unmute"><i class="fa fa-volume-up"></i></button>
            <button class="rewind" title="Rewind"><i class="fa fa-backward"></i></button>
            <button class="forward" title="Forward"><i class="fa fa-forward"></i></button>
            <span class="currenttime time" title="Current time">00:00</span> / <span class="duration time" title="Total time">00:00</span><br>
            <progress class="progress" value="0"></progress>
        </div>
        <audio src="" type="audio/mp3"></audio>
    </div>
	<!-- Audio List -->
    <div class="audioList"></div>
</div>

<?php include 'pages/footer.php';?>
</div>

</div>
<?php include 'pages/copyrights.php';?>
</body></html>

<script >
	<?php include './js/podcast.inc.js'; ?>
</script> 
<?php
}else{
	$page->message("Υπηρεσία μόνο για μέλη.","alert");
	include_once 'noValidUser.php';
}
?>

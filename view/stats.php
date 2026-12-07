<?php
session_start();
include 'classes/class.php';
$page=new Page();
$booki=new Book();
$useri=new User();
$loani=new Loan();
$title='intro';
$pagetitle='Στατιστικά Κυκλοφορίας υλικού';
include 'pages/header.php';
?>
<style>
.main table,.main th,.main td {
  border: 1px solid;
  border-collapse: collapse;
}
.main td:not(:first-child){
	text-align: center;
}
.main table{
	width: 80%;
}
tr:last-child td{
	vertical-align:bottom;
}
#resultsBooksPerUser tr:nth-child(odd){
	background: #fff;
}
</style>

<div class="wrapper">
<div class="left">
</div>

<div class="right">
<?php 
$page->backPage();
$page->displayLogo($title);
?>
<div class="main" >
<h2 style="margin-top:50px;">Στατιστικά Κυκλοφορίας Υλικού</h2>
<?php
if(isset($_SESSION['library_admin'])){
	echo <<<HTML
		<label>Βιβλία/μέλος:</label> 
		Ημερομηνία επιστροφής βιβλίων από: <input type="date" id="dateBooksPerUser"> 
		<button class="blueBtn" onclick="BooksPerUser()" title="Αναζήτηση"><i class="fa fa-search"></i></button>
		<div id="resultsBooksPerUser"></div>
		<hr>
HTML;
}
?>
<?php
if(isset($_SESSION['library_admin'])){
	echo <<<HTML
		<label>Σύνολο δανεισμών/βιβλίο - Τα πιο δημοφιλή:</label> 
		 <button class="blueBtn" onclick="BookTotalLoans()" title="Αναζήτηση"><i class="fa fa-search"></i></button>
		<div id="resultsBookTotalLoans"></div>
		<hr>
HTML;
}
?>
<label>Ετήσια κυκλοφορία υλικού</label>
<?php 
    $year=date('Y');
    $loani->yearStats($year);
    $loani->yearStats($year-1);
	$loani->yearStats($year-2);
	$loani->yearStats($year-3);
	$loani->yearStats($year-4);
    
?>

</div>

<?php include 'pages/footer.php';?>
</div>

</div> 
<?php 
	include 'pages/copyrights.php';
	include 'pages/modals.php';
?>
</body></html>
<script>
//BooksPerUser
async function BooksPerUser(){
	let startDate=document.querySelector('#dateBooksPerUser').value
		
	let response=await fetch(`./ctrl/processloan.php?method=BooksPerUser&startDate=${startDate}`)
	let stats=await response.json()
	console.log(stats)
	let html=`<table class="noborder">
			<tr><th>Μέλος</th><th>Σύνολο βιβλίων</th></tr>`
	for(let val of stats){
		html+=`<tr><td><span class="linkhover" id="printuser" printuserid="${val.user.userid}" title="Προβολή Στοιχεία Μέλους">${val.user.lname} ${val.user.fname} (${val.user.userid})</span></td><td>${val.totalBooks}</td></tr>`
	}
	html+=`</table>`
	document.querySelector('#resultsBooksPerUser').innerHTML=html
}
//BookTotalLoans
async function BookTotalLoans(){
	let response=await fetch(`./ctrl/processloan.php?method=BookTotalLoans`)
	let stats=await response.json()
	console.log(stats)
	let html=`<table class="noborder">
			<tr><th>Βιβλίο</th><th>Σύνολο δανεισμών</th></tr>`
	for(let val of stats){
		html+=`<tr><td><span class="linkhover" id="printbook" printbarcode="${val.barcode}" title="Προβολή Βιβλίου">${val.title} (${val.barcode})</span></td><td>${val.totalLoans}</td></tr>`
	}
	html+=`</table>`
	document.querySelector('#resultsBookTotalLoans').innerHTML=html
}


	var currentYear = new Date().getFullYear()
	Year(currentYear)
	Year(currentYear-1)
	Year(currentYear-2)
	Year(currentYear-3)
	Year(currentYear-4)
	
function Year(year){
	var id='#'+year
	var sumBooks=$(id).find('tr:eq(3)').find('td:eq(13)')
	var perc1=($(id).find('tr:eq(3)').find('td:eq(1)').text()/sumBooks.text())*100
	if (isNaN(perc1)) {
		perc1=''
	}else{
		perc1=perc1.toFixed(2)+'%'	
	}
	var perc2=($(id).find('tr:eq(3)').find('td:eq(2)').text()/sumBooks.text())*100
	if (isNaN(perc2)) {
		perc2=''
	}else{
		perc2=perc2.toFixed(2)+'%'	
	}
	var perc3=($(id).find('tr:eq(3)').find('td:eq(3)').text()/sumBooks.text())*100
	if (isNaN(perc3)) {
		perc3=''
	}else{
		perc3=perc3.toFixed(2)+'%'	
	}
	var perc4=($(id).find('tr:eq(3)').find('td:eq(4)').text()/sumBooks.text())*100
	if (isNaN(perc4)) {
		perc4=''
	}else{
		perc4=perc4.toFixed(2)+'%'	
	}
	var perc5=($(id).find('tr:eq(3)').find('td:eq(5)').text()/sumBooks.text())*100
	if (isNaN(perc5)) {
		perc5=''
	}else{
		perc5=perc5.toFixed(2)+'%'	
	}
	var perc6=($(id).find('tr:eq(3)').find('td:eq(6)').text()/sumBooks.text())*100
	if (isNaN(perc6)) {
		perc6=''
	}else{
		perc6=perc6.toFixed(2)+'%'	
	}
	var perc7=($(id).find('tr:eq(3)').find('td:eq(7)').text()/sumBooks.text())*100
	if (isNaN(perc7)) {
		perc7=''
	}else{
		perc7=perc7.toFixed(2)+'%'	
	}
	var perc8=($(id).find('tr:eq(3)').find('td:eq(8)').text()/sumBooks.text())*100
	if (isNaN(perc8)) {
		perc8=''
	}else{
		perc8=perc8.toFixed(2)+'%'	
	}
	var perc9=($(id).find('tr:eq(3)').find('td:eq(9)').text()/sumBooks.text())*100
	if (isNaN(perc9)) {
		perc9=''
	}else{
		perc9=perc9.toFixed(2)+'%'	
	}
	var perc10=($(id).find('tr:eq(3)').find('td:eq(10)').text()/sumBooks.text())*100
	if (isNaN(perc10)) {
		perc10=''
	}else{
		perc10=perc10.toFixed(2)+'%'	
	}
	var perc11=($(id).find('tr:eq(3)').find('td:eq(11)').text()/sumBooks.text())*100
	if (isNaN(perc11)) {
		perc11=''
	}else{
		perc11=perc11.toFixed(2)+'%'	
	}
	var perc12=($(id).find('tr:eq(3)').find('td:eq(12)').text()/sumBooks.text())*100
	if (isNaN(perc12)) {
		perc12=''
	}else{
		perc12=perc12.toFixed(2)+'%'	
	}
	
$(id+' tr:last').after('<tr><td style="vertical-align:top;"><label>Βιβλία (%) συνόλου</label></td><td>'+bar(perc1)+perc1+'</td><td>'+bar(perc2)+perc2+'</td><td>'+bar(perc3)+perc3+'</td><td>'+bar(perc4)+perc4+'</td><td>'+bar(perc5)+perc5+'</td><td>'+bar(perc6)+perc6+'</td><td>'+bar(perc7)+perc7+'</td><td>'+bar(perc8)+perc8+'</td><td>'+bar(perc9)+perc9+'</td><td>'+bar(perc10)+perc10+'</td><td>'+bar(perc11)+perc11+'</td><td>'+bar(perc12)+perc12+'</td><td></td></tr>')
}
function bar(percent){
	barHeight=Number(percent.slice(0, -1))*1.5
	var barColor='<?php echo APP_COLOR; ?>'
	return '<svg width="60" height="'+barHeight+'"><rect x="0" y="0" width="60" height="'+barHeight+'" style="fill:'+barColor+';" /></svg><br>'
}

</script> 

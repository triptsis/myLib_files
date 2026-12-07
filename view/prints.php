<?php
include 'pages/session.php';

if(isset($_SESSION['library_admin'])){
	$admin=1;
	include 'classes/class.php';
	$booki=new Book();
	$useri=new User();
	$loani=new Loan();
	$page=new Page();
	$title='prints';
	$pagetitle='Αναφορές';
	include 'pages/header.php';
?>
<script src="js/table2excel.js"></script>
<script src="js/table2csv.js"></script>
<style type="text/css">
	#results table, #results td, #results th {
  		border: 1px solid;
	}
	#results table {
  		border-collapse: collapse;
  	}
	  #sortable { 
        list-style-type: none; 
        margin: 0; 
        padding: 0; 
        width: 200px;
		position: absolute;
    	right: 0;
    	margin-top: 5px; 
    }
    #sortable li { 
		margin:2px;
		padding: 3px; 
        font-size: 12px; 
		height: 20px; 
	}
    #sortable li:hover{
        cursor: pointer;
        background-color: #cccccc;
    }
    .ui-state-highlight { 
        height: 15px; 
        line-height: 15px; 
    }
    #sortable input{
        cursor: pointer;
		margin:0 10px 0 0;
		width: 12px;
		height: 12px;
	}
</style>

<div class="wrapper">

	<div class="left">
		<?php include 'pages/menu.php'; ?>
	</div>

	<div class="right">
		<?php $page->displayLogo($title);?>
		<div class="main">
			<div class="printmenu">
				<?php include 'pages/printmenu.inc.php'; ?>
			</div>
			<?php
			$page->displaySearchBook($admin,$title);
			$page->displaySearchUser($title);
			$page->displaySearchLoan($title);
			$page->displayTaxNum($title);
			$page->displaySearchBarcode($title);
			$page->displaySearchCard($title);
			?>
			<br><div id="sms"></div>

			<div class="export">
			<label>Εξαγωγή: </label> <select id="exportoutput">
			<option value="print">Εκτύπωση</option>
			<option value="xls">Excel Αρχείο</option>
			<option value="csv">Csv Αρχείο</option>
			</select> <i class="fa fa-sign-out linkhover" id="exportit" title="Εξαγωγή αποτελεσμάτων" style="font-size:30px;margin-left:20px;"></i>  
			</div>

			<div id="results"></div>

		</div>

		<?php include 'pages/footer.php';?>
	</div>

</div>
<?php 
	include 'pages/copyrights.php';
	include 'pages/modals.php';
}else{
	include_once 'noValidUser.php';
}
?>

</body></html>



$('#menuprints').addClass('menuover')
$('#searchUser, #searchLoan, #searchtax, #searchbarcode, #searchcard, .export').hide()
	
$('#printbooks').click(function(){
	$('#searchBook').toggle()
	$('#searchUser, #searchLoan, #searchtax, #searchbarcode, #searchcard').hide()
	$(this).addClass('active')
	$('#printusers,#printloans,#printtax,#printbarcodes,#printcards').removeClass('active')
})
$('#printusers').click(function(){
	$('#searchUser').toggle()
	$('#searchBook, #searchLoan, #searchtax, #searchbarcode, #searchcard').hide()
	$(this).addClass('active')
	$('#printbooks,#printloans,#printtax,#printbarcodes,#printcards').removeClass('active')
})
$('#printloans').click(function(){
	$('#searchLoan').toggle()
	$('#searchBook, #searchUser, #searchtax, #searchbarcode, #searchcard').hide()
	$(this).addClass('active')
	$('#printbooks,#printusers,#printtax,#printbarcodes,#printcards').removeClass('active')
})
$('#printtax').click(function(){
	$('#searchtax').toggle()
	$('#searchBook, #searchUser, #searchLoan, #searchbarcode, #searchcard').hide()
	$(this).addClass('active')
	$('#printbooks,#printusers,#printloans,#printbarcodes,#printcards').removeClass('active')
})
$('#printbarcodes').click(function(){
	$('#searchbarcode').toggle()
	$('#searchBook, #searchUser, #searchLoan, #searchtax, #searchcard').hide()
	$(this).addClass('active')
	$('#printbooks,#printusers,#printtax,#printloans,#printcards').removeClass('active')
})
$('#printcards').click(function(){
	$('#searchcard').toggle()
	$('#searchBook, #searchUser, #searchLoan, #searchtax, #searchbarcode').hide()
	$(this).addClass('active')
	$('#printbooks,#printusers,#printloans,#printtax,#printbarcodes').removeClass('active')
})
	
$('#searchBook .columns').hide()
$('#searchUser .columns').hide()
$('#searchLoan .columns').hide()
$('#searchBook #viewcolumns').click(function(){
	$('#searchBook .columns').toggle('3000')
})	
$('#searchUser #viewcolumns').click(function(){
	$('#searchUser .columns').toggle('3000')
})
$('#searchLoan #viewcolumns').click(function(){
	$('#searchLoan .columns').toggle('3000')
})

$('#exportit').click(function(){
	switch($('#exportoutput').val()) {		
	case "print":
		if($('#searchBook #seekoperator').val()=='tax'){
			$("#results").printThis({
				importStyle: true,
				importCSS: false,
				header: ""			
			})
		}else{
			$("#results table, #results #break_page").printThis()
		}
	break	
	case "xls":
		$("#results").html( $("#results").html().replace(/<br>/g,' ').replace(/<p>/g,'').replace(/<\/p>/g,'') )
		$("#results").table2excel({
			name: "sheet1",
			filename: "table.xls" 
		})
	break  		
	case "csv":
		$("#results").html( $("#results").html().replace(/<br>/g,' ').replace(/<p>/g,'').replace(/<\/p>/g,'') )  		
		$("#results table").table2csv({
			separator: ',',
			newline: '\n',
			quoteFields: true,
			excludeColumns: '',
			excludeRows: '',
			filename: 'table.csv'
		})
	}
})
//search book order by
$('#searchBook #orderBy').click(function(){
	if($(this).hasClass('fa fa-sort-numeric-asc')){
		$(this).removeClass().addClass('fa fa-sort-numeric-desc').attr('title','Φθίνουσα ταξινόμηση Barcodes')
		return
	}
	if($(this).hasClass('fa fa-sort-numeric-desc')){
		$(this).removeClass().addClass('fa fa-sort-numeric-asc').attr('title','Αύξουσα ταξινόμηση Barcodes')
	}
})
//search intro date
$("#seekintro_date").datepicker({
	changeMonth: true,
	changeYear: true,
	dateFormat: 'dd/mm/yy',
	yearRange: "1960:2040"
})
//Sort columns
$( "#searchBook #sortable, #searchUser #sortable" ).sortable({
	placeholder: "ui-state-highlight"
})
$( "#searchBook #sortable, #searchUser #sortable" ).disableSelection()
//
//Books in Loan
$('#booksInLoan').change(function(){
	var column=[]
	if($('#booksInLoan').val()!=''){
		$('#searchBook  #sortable li').each(function() {
			if($(this).find('input').is(':checked')){
				column.push($(this).attr('columnName'))
			}
		})
		if(column.length == 0){
			column=column.toString()
		}

		ajaxCall("ctrl/processbook.php",{
			method:'searchbook',
			inLoan:$('#booksInLoan').val(),
			columns:column	
		}).done((response)=>{
			$('#results, #sms, #loadmore').html('')
			if(response.trim()!='No data'){
				$('.export').show()
				$('#results').html(response)			
			}else{
				$('#sms').html(alertsms(response,'alert'))
				$('.export').hide()
			}
		})
	}
})
//Books Featured
$('#booksFeatured').click(function(){
	var column=[]
	$('#searchBook  #sortable li').each(function() {
		if($(this).find('input').is(':checked')){
			column.push($(this).attr('columnName'))
		}
	})
	if(column.length == 0){
		column=column.toString()
	}
	
	$('body #viewAll').remove()
	ajaxCall("ctrl/processbook.php",{
			method:'searchbook',
			featured:'books',
			columns:column	
		}).done((response)=>{
			$('#results').html()
			if(response.trim()!='No data'){
				$('.export').show()
				$('#results').html(response)
				$('#sms').html('')			
			}else{
				$('#sms').html(alertsms(response,'alert'))
				$('.export').hide()
			}
		})
})
//search form data post
$("#searchBook #seekcategory").change(function(){
	$("#searchBook #seekcategory2").focus().val($(this).val().trim())
})
	
//search button	
$('#searchBook #seekbtn').click(function(){
	searchBook()
}) 
//serach by enter	
$('#searchBook #seekbarcode,#searchBook  #startbarcode,#searchBook  #endbarcode,#searchBook  #seekisbn,#searchBook  #seektitle,#searchBook  #seekauthor,#searchBook  #seekpublisher,#searchBook  #seekkeywords, #searchBook  #seekcat_number,#searchBook  #seekcategory,#searchBook  #seekcategory2,#searchBook  #seekoperator').keypress(function(e) {
    if(e.which == 13) {
    	searchBook()
	} 
}) 
function searchBook(){
	$('.export').hide()
	$('#results').html('')
	if(($('#searchBook #seekoperator').val()=='tax' || $('#searchBook #seekoperator').val()=='mybooks') && ($('#seekbarcode').val()=='' && $('#startbarcode').val()=='' && $('#endbarcode').val()=='')){
		$('#results').html(alertsms('ΤΑΞ/ΑΡ και Ιστορικό δανεισμών αναζήτηση μόνο με Barcode βιβλίου','alert'))
		return	
	}
	if ($('#searchBook #seekoperator').val()=='tax' && $('#searchBook #seekbarcode').val()==''){
		if ($('#searchBook #endbarcode').val()=='' || $('#searchBook #startbarcode').val()=='') {	
			$('#results').html(alertsms('Παρακαλώ εισάγετε Αρχή και Τέλος barcode','alert'))
			return
		}
	}
	if ($('#searchBook #seekbarcode').val()!='') {
		$('#searchBook #endbarcode').val('')
		$('#searchBook #startbarcode').val('')
	}
	let desc=''
	if($('#searchBook #orderBy').hasClass('fa-sort-numeric-desc')){
		desc='DESC'
	}else{
		desc='ASC'
	}
	var column=[]
	$('#searchBook  #sortable li').each(function() {
		if($(this).find('input').is(':checked')){
			column.push($(this).attr('columnName'))
		}
	})
	var dataseek={
			method:'searchbook',
			seekbarcode:clean($('#searchBook #seekbarcode').val()),
			startbarcode:clean($('#searchBook #startbarcode').val()),
			endbarcode:clean($('#searchBook #endbarcode').val()),
			seekisbn:clean($('#searchBook #seekisbn').val()).replace(/-/g,''),
			seektitle:clean($('#searchBook #seektitle').val()),
			seekauthor:clean($('#searchBook #seekauthor').val()),
			seekpublisher:clean($('#searchBook #seekpublisher').val()),
			seekkeywords:clean($('#seekkeywords').val()),
			seekcategory:clean($('#searchBook #seekcategory2').val()),
			seekcat_number:clean($('#searchBook #seekcat_number').val()),
			seekintro_date:clean($('#searchBook #seekintro_date').val()).replace(/-/g,'/'),
			seekplace:$('#searchBook #seekplace').val(),
			seekoperator:clean($('#searchBook #seekoperator').val()),
			columns:column.toString(), //send column array as string with commas
			desc:desc 
		}
	ajaxCall("ctrl/processbook.php",dataseek).done((response)=>{
			$('#results').html('')
			$('.export').show()
			$('#results').html(response)
			$('#sms').html('')
		})
}
//end Book  search form data post
	
//search User button
$('#searchUser #seekbtn').click(function(){
	searchUser()
})
//search User by enter
$('#searchUser #seekuserid,#searchUser  #seekat,#searchUser  #seeklname,#searchUser  #seekfname,#searchUser  #seekcat_user,#searchUser  #seekoperator').keypress(function(e) {
    if(e.which == 13) {
    	searchUser()
	} 
}) 
function searchUser(){
	$('.export').hide()
	$('#results').html('')
	var column=[]
	$('#searchUser  #sortable li').each(function() {
		if($(this).find('input').is(':checked')){
			column.push($(this).attr('columnName'))
		}
	})
	if(column.length == 0){
		column=column.toString()
	}		
	var dataseek={
			method:'searchuser',
			seekuserid:clean($('#searchUser #seekuserid').val()),
			seekat:clean($('#searchUser #seekat').val()),
			seeklname:clean($('#searchUser #seeklname').val()),
			seekfname:clean($('#searchUser #seekfname').val()),
			seekcat_user:clean($('#searchUser #seekcat_user').val()),
			seekoperator:clean($('#searchUser #seekoperator').val()),
			columns:column
		}
	ajaxCall("ctrl/processuser.php",dataseek)
		.done((response)=>{
			$('#results').html('')
			$('.export').show()
			$('#results').html(response)
			$('#sms').html('')
		})
}
//end search form data post

//loan date picker
$("#date_loan").datepicker({
	changeMonth: true,
	changeYear: true,
	dateFormat: 'dd-mm-yy',
	yearRange: "2018:2030"
})	
	
//search form data post
$('#searchLoan #seekbtn').click(function(){
	searchLoan()
}) 
//Search Loan by enter
$('#searchLoan #seekloanid,#searchLoan  #seekuserid,#searchLoan  #seekbarcode,#searchLoan  #seekloanstatus, #searchLoan #seeklfname').keypress(function(e) {
    if(e.which == 13) {
    	searchLoan()
	} 
}) 
function searchLoan(){
	$('.export').hide()
	$('#results').html('')				
	var dataseek={
			method:'searchloan',
			seekloanid:clean($('#searchLoan #seekloanid').val()),
			seekuserid:clean($('#searchLoan #seekuserid').val()),
			seekbarcode:clean($('#searchLoan #seekbarcode').val()),
			seeklfname:clean($('#searchLoan #seeklfname').val()),
			seekdate_loan:clean($('#searchLoan #date_loan').val()),
			seekoperator:clean($('#searchLoan #seekoperator').val()),
			seekloanstatus:clean($('#searchLoan #seekloanstatus').val()),
			print:'print'
		}
	ajaxCall("ctrl/processloan.php",dataseek)
			.done((response)=>{
				$('#results').html('')
				$('.export').show()
				$('#results').html(response)
				$('#sms').html('')
			})	
}
//end search form data post

//Print tax	
$('#printTax').click(function(e){
	if($('#searchtax #distinctBarcodes').val()==''){
		if($('#searchtax #frombarcode').val()==''){
			e.preventDefault()
			$('#sms').html(alertsms('Πρέπει να συμπληρώθει το πεδίο "Από"','alert'))
			return
		}
		if(isNaN($('#searchtax #frombarcode').val()) || isNaN($('#searchtax #tobarcode').val())){
			e.preventDefault()
			$('#sms').html(alertsms('Πρέπει να συμπληρώσετε μόνο αριθμούς','alert'))
			return
		}
		if($('#searchtax #tobarcode').val()!='' && (Number($('#searchtax #frombarcode').val()) > Number($('#searchtax #tobarcode').val()))){
			e.preventDefault()
			$('#sms').html(alertsms('Το πεδίο "Από" δεν μπορει να είναι μεγαλύτερο','alert'))
			return
		}
	}
})
$('#searchtax #frombarcode, #searchtax #tobarcode').change(function(){
	$('#searchtax #distinctBarcodes').val('')
	$('#printTax').attr("href","pages/taxnum.php?frombarcode="+Number(clean($('#searchtax #frombarcode').val()))+"&tobarcode="+Number(clean($('#searchtax #tobarcode').val())))
})
$('#searchtax #distinctBarcodes').change(function(){
	$('#searchtax #frombarcode, #searchtax #tobarcode').val('')
	$('#printTax').attr("href","pages/taxnum.php?distinctBarcodes="+clean($('#searchtax #distinctBarcodes').val()))
})

$('#searchtax #frombarcode, #searchtax #tobarcode').keypress(function(e) {
    if(e.which == 13) {
		window.open("pages/taxnum.php?frombarcode="+Number(clean($('#searchtax #frombarcode').val()))+"&tobarcode="+Number(clean($('#searchtax #tobarcode').val())))
	}
})
$('#searchtax #distinctBarcodes').keypress(function(e) {
    if(e.which == 13) {
		window.open("pages/taxnum.php?distinctBarcodes="+clean($('#searchtax #distinctBarcodes').val()))
	}
})


//Print barcodes	
$('#printBarcodes').click(function(e){
	if($('#searchbarcode #distinctBarcodes').val()==''){
		if($('#searchbarcode #frombarcode').val()==''){
			e.preventDefault()
			$('#sms').html(alertsms('Πρέπει να συμπληρώθει το πεδίο "Από"','alert'))
			return
		}
		if(isNaN($('#searchbarcode #frombarcode').val()) || isNaN($('#searchbarcode #tobarcode').val())){
			e.preventDefault()
			$('#sms').html(alertsms('Πρέπει να συμπληρώσετε μόνο αριθμούς','alert'))
			return
		}
		if($('#searchbarcode #tobarcode').val()!='' && (Number($('#searchbarcode #frombarcode').val()) > Number($('#searchbarcode #tobarcode').val()))){
			e.preventDefault()
			$('#sms').html(alertsms('Το πεδίο "Από" δεν μπορει να είναι μεγαλύτερο','alert'))
			return
		}
	}
})
$('#searchbarcode #frombarcode, #searchbarcode #tobarcode').change(function(){
	$('#searchbarcode #distinctBarcodes').val('')
	$('#printBarcodes').attr("href","barcode_gen/printbarcode.php?frombarcode="+Number(clean($('#searchbarcode #frombarcode').val()))+"&tobarcode="+Number(clean($('#searchbarcode #tobarcode').val())))
})
$('#searchbarcode #distinctBarcodes').change(function(){
	$('#searchbarcode #frombarcode, #searchbarcode #tobarcode').val('')
	$('#printBarcodes').attr("href","barcode_gen/printbarcode.php?distinctBarcodes="+clean($('#searchbarcode #distinctBarcodes').val()))
})

$('#searchbarcode #frombarcode, #searchbarcode #tobarcode').keypress(function(e) {
	if(e.which == 13) {
		window.open("barcode_gen/printbarcode.php?frombarcode="+Number(clean($('#searchbarcode #frombarcode').val()))+"&tobarcode="+Number(clean($('#searchbarcode #tobarcode').val())))
	}
})
$('#searchbarcode #distinctBarcodes').keypress(function(e) {
	if(e.which == 13) {
		window.open("barcode_gen/printbarcode.php?distinctBarcodes="+clean($('#searchbarcode #distinctBarcodes').val()))
	}
})

//Print Cards
$('#printCards').click(function(e){
	if($('#distinctuserid').val()==''){
		if($('#fromuserid').val()==''){
			e.preventDefault()
			$('#sms').html(alertsms('Πρέπει να συμπληρώθει το πεδίο "Από"','alert'))
			return
		}
		if(isNaN($('#fromuserid').val()) || isNaN($('#touserid').val())){
			e.preventDefault()
			$('#sms').html(alertsms('Πρέπει να συμπληρώσετε μόνο αριθμούς','alert'))
			return
		}
		if($('#touserid').val()!='' && (Number($('#fromuserid').val()) > Number($('#touserid').val()) )){
			e.preventDefault()
			$('#sms').html(alertsms('Το πεδίο "Από" δεν μπορει να είναι μεγαλύτερο','alert'))
			return
		}
	}
})
$('#fromuserid, #touserid').change(function(){
	$('#distinctuserid').val('')
	$('#printCards').attr("href","cards_gen/printcard.php?fromuserid="+Number(clean($('#fromuserid').val()))+"&touserid="+Number(clean($('#touserid').val())))
})
$('#distinctuserid').change(function(){
	$('#fromuserid, #touserid').val('')
	$('#printCards').attr("href","cards_gen/printcard.php?distinctuserid="+clean($('#distinctuserid').val()))
})

$('#fromuserid, #touserid').keypress(function(e) {
	if(e.which == 13) {
		window.open("cards_gen/printcard.php?fromuserid="+Number(clean($('#fromuserid').val()))+"&touserid="+Number(clean($('#touserid').val())))
	}
})
$('#distinctuserid').keypress(function(e) {
	if(e.which == 13) {
		window.open("cards_gen/printcard.php?distinctuserid="+clean($('#distinctuserid').val()))
	}
})

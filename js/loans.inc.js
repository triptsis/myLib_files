	
$('#menuloans').addClass('menuover')

$("#date_loan").datepicker({
	changeMonth: true,
	changeYear: true,
	dateFormat: 'dd-mm-yy',
	yearRange: "2018:2030"
})	

//Books in Loan
$('#booksInLoan').click(function(){
	$('body #viewAll').remove()
	ajaxCall("ctrl/processbook.php",{
			method:'searchbook',
			inLoan:'inloan'	
		}).done((response)=>{
			$('#results, #sms, #loadmore').html('')
			$('#results').html(response)
		})
})

//search Loan button
$('#searchLoan #seekbtn').click(function(){	
	searchLoan()
}) 
//searchLoan by enter
$('#searchLoan #seekloanid, #seekuserid, #seekbarcode, #seekloanstatus, #seeklfname').keypress(function(e) {
    if(e.which == 13) {	
		searchLoan()	
	} 
}) 
function searchLoan(){
	$('body #viewAll').remove()
	$('#sms').html('')	
	var dataseek={
			method:'searchloan',
			seekloanid:clean($('#seekloanid').val()),
			seekuserid:clean($('#seekuserid').val()),
			seekbarcode:clean($('#seekbarcode').val()),
			seekdate_loan:clean($('#date_loan').val()),
			seeklfname:clean($('#seeklfname').val()),
			seekoperator:clean($('#searchLoan #seekoperator').val()),
			seekloanstatus:clean($('#searchLoan #seekloanstatus').val()) 
		}
	ajaxCall("ctrl/processloan.php",dataseek)
		.done((response)=>{
			$('#loadmore, #viewAll').html('')
			pageIndex=1
			$('#results').html('')
			$('#results').html(response)
			$("#results tr:gt("+trlength+")").hide()
			showMore()
		})
}

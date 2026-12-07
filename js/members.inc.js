//GET request booksinLoan
var booksinLoan="<?php echo $_GET['booksinLoan']; ?>"

if(booksinLoan!=''){
	$('#mybookresults').show()
	$('#loanresults').show()
}else{
	$('#mybookresults').hide()
	$('#loanresults').hide()
}

$('.info').hide()
$('#menumyloans').click(function(){
	$('#results').html('')
	$('.info').hide()
	$('#mybookresults').hide()
	$(this).toggleClass('menuover')
	$('#menuinfo').removeClass('menuover')
	$('#menumybooks').removeClass('menuover')
	$('#loanresults').toggle('3000')
})
$('#menumybooks').click(function(){
	$('#results').html('')
	$('.info').hide()
	$('#loanresults').hide()
	$(this).toggleClass('menuover')
	$('#menuinfo').removeClass('menuover')
	$('#menumyloans').removeClass('menuover')
	$('#mybookresults').toggle('3000')
})
$('#menuinfo').click(function(){
	$('.info').toggle('3000')
	$('#loanresults').hide()
	$('#mybookresults').hide()
	$('#results').html('')
	$(this).toggleClass('menuover')
	$('#menumyloans').removeClass('menuover')
	$('#menumybooks').removeClass('menuover')
})

//searchBook form data post
$("#seekcategory").change(function(){
	$("#seekcategory2").focus().val($(this).val().trim())
})	
//search button
$('#searchBook #seekbtn').click(function(){
	searchBook()
}) 
//search by enter	
$('#searchBook #seekisbn, #seektitle, #seekauthor, #seekpublisher, #seekkeywords, #seekcat_number, #seekcategory, #seekcategory2, #seekoperator').keypress(function(e) {
    if(e.which == 13) {
		searchBook()
	} 
}) 
function searchBook(){
	$('body #viewAll').remove()
	$('.info').hide()
	$('#menumyloans,#menuinfo').removeClass('menuover')
	if($('#searchBook #seektitle').val()!='' && $('#seektitle').val().length<4) {
		$('#results').html("<div class='alert alert-danger'>Γενικό κριτήριο αναζήτησης</div>")
		return
	}
	if($('#searchBook #seekauthor').val()!='' && $('#seekauthor').val().length<4) {
		$('#results').html("<div class='alert alert-danger'>Γενικό κριτήριο αναζήτησης</div>")
		return
	}
	if($('#searchBook #seekpublisher').val()!='' && $('#seekpublisher').val().length<4) {
		$('#results').html("<div class='alert alert-danger'>Γενικό κριτήριο αναζήτησης</div>")
		return
	}
	if($('#searchBook #seekcategory2').val()!='' && $('#seekcategory2').val().length<4) {
		$('#results').html("<div class='alert alert-danger'>Γενικό κριτήριο αναζήτησης</div>")
		return
	}			
	var dataseek={
			method:'searchbook',
			seekisbn:clean($('#seekisbn').val()).replace(/-/g, ''),
			seektitle:clean($('#seektitle').val()),
			seekauthor:clean($('#seekauthor').val()),
			seekpublisher:clean($('#seekpublisher').val()),
			seekkeywords:clean($('#seekkeywords').val()),
			seekcategory:clean($('#seekcategory2').val()),
			seekcat_number:clean($('#seekcat_number').val()),
			seekplace:$('#seekplace').val(),
			seekoperator:clean($('#searchBook #seekoperator').val()) 
		}
	ajaxCall("ctrl/processbook.php",dataseek)
			.done((response)=>{
				pageIndex=1   
				$('#results').html("")
				$('#loadmore').html('')
				$('#results').html(response)	
				$("#results tr:gt("+trlength+")").hide()
				showMore()
			})
}

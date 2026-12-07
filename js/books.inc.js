
$('#menubooks').addClass('menuover')

$('#searchBook #orderBy').click(function(){
	if($(this).hasClass('fa fa-sort-numeric-asc')){
		$(this).removeClass().addClass('fa fa-sort-numeric-desc').attr('title','Φθίνουσα ταξινόμηση Barcodes')
		return
	}
	if($(this).hasClass('fa fa-sort-numeric-desc')){
		$(this).removeClass().addClass('fa fa-sort-numeric-asc').attr('title','Αύξουσα ταξινόμηση Barcodes')
	}
})
$("#seekintro_date").datepicker({
	changeMonth: true,
	changeYear: true,
	dateFormat: 'dd/mm/yy',
	yearRange: "1980:2040"
})

//Books loan status
$('#booksInLoan').change(function(){
	$('body #viewAll').remove()
	if($('#booksInLoan').val()!=''){
		ajaxCall("ctrl/processbook.php",{
			method:'searchbook',
			inLoan:$('#booksInLoan').val()	
		}).done((response)=>{
			$('#results, #sms, #loadmore').html('')
			$('#results').html(response)
		})
	}
})
//Books Featured
$('#booksFeatured').click(function(){
	$('body #viewAll').remove()
	ajaxCall("ctrl/processbook.php",{
				method:'searchbook',
				featured:'books'	
			}).done((response)=>{
				$('#results, #sms, #loadmore').html('')
				$('#results').html(response)
			})
})
	
//searchBook form data post
$("#seekcategory").change(function(){
	$("#seekcategory2").focus().val($(this).val().trim())
})
//search button
$('#searchBook #seekbtn').click(function(){
	searchBook()
}) 	
//Search with Enter
$('#searchBook #seekbarcode, #startbarcode, #endbarcode, #seekisbn, #seektitle, #seekauthor, #seekpublisher, #seekkeywords, #seekcat_number, #seekcategory, #seekcategory2, #seekoperator').keypress(function(e) {
    if(e.which == 13) {
		searchBook()
	} 
}) 
function searchBook(){
	$('body #viewAll').remove()
	let desc=''
	if($('#searchBook #orderBy').hasClass('fa-sort-numeric-desc')){
		desc='DESC'
	}else{
		desc='ASC'	
	}
	var dataseek={
			method:'searchbook',
			seekbarcode:clean($('#seekbarcode').val()),
			startbarcode:clean($('#startbarcode').val()),
			endbarcode:clean($('#endbarcode').val()),
			seekisbn:clean($('#seekisbn').val()).replace(/-/g, ''),
			seektitle:clean($('#seektitle').val()),
			seekauthor:clean($('#seekauthor').val()),
			seekpublisher:clean($('#seekpublisher').val()),
			seekkeywords:clean($('#seekkeywords').val()),
			seekcategory:clean($('#seekcategory2').val()),
			seekcat_number:clean($('#seekcat_number').val()),
			seekintro_date:clean($('#seekintro_date').val()).replace(/-/g,'/'),
			seekplace:$('#seekplace').val(),
			seekoperator:clean($('#searchBook #seekoperator').val()),
			desc:desc
	}
	ajaxCall("ctrl/processbook.php",dataseek)
			.done((response)=>{
				pageIndex=1
				$('#results, #sms').html('')
				$('#loadmore, #viewAll').html('')
				$('#results').html(response)
				$('#seekbarcode').val('')
				$('#seekisbn').val('')
				$("#results tr:gt("+trlength+")").hide()
				showMore()
			})
}
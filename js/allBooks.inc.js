//All books
$('#allBooksLink').hide()
var allBooksObj={}
var allBooksHtml=''

function getAllBooks(){
	$.ajax({
		type:'post',
		url:'./ctrl/processbook.php',
		data:{
			method:'allBooks'
		}
	}).done((response)=>{
		allBooksObj=JSON.parse(response)
		console.log(allBooksObj)

        allBooksHtml=blockBook(allBooksObj, true)
		$('#resultsAll').html(allBooksHtml)
	})
	.fail((error)=>{
		console.log(error)
	})
}
getAllBooks()

function blockBook(data, allBooks){
	let html =``
	if(allBooks){
		html+=`<div style='margin-bottom:5px;'><label>Συνολικός κατάλογος:</label> <span class=badge>${data.length}</span> βιβλία </div>`
	}else{
		html+=`<div style='margin-bottom:5px;'>Αποτέλεσματα αναζήτησης: <span class=badge>${data.length}</span> βιβλία </div>`
	}
    if(data.length>0){
        for(book of data){
            html+=`<div class="block" id="slide" printbarcode="${book.barcode}">
            <img src="${book.bookimg}" alt="Μη διαθέσιμο εξώφυλλο" onerror="this.src='images/default.png'"><p style="color:#2e6da4;">${book.title}</p>
            <small>${book.author}</small></div>`
        }
		return html
    } 
}

//search Book
$("#seekcategory").change(function(){
	$("#seekcategory2").focus().val($(this).val().trim())
})	
//search button
$('#searchBook #seekbtn').click(function(){
	searchBook()
}) 
//serach by enter
$('#searchBook #seekbarcode, #seekisbn, #seektitle, #seekauthor, #seekpublisher, #seekkeywords, #seekcat_number, #seekcategory, #seekcategory2, #seekoperator').keypress(function(e) {
    if(e.which == 13) {
		searchBook()
	} 
}) 

function searchBook(){
	$('body #viewAll').remove()
	if($('#searchBook #seektitle').val()!='' && $('#seektitle').val().length<4) {
		$('#results').html("<div class='alert alert-danger'>Μικρό κριτήριο αναζήτησης</div>")
		return
	}
	if($('#searchBook #seekauthor').val()!='' && $('#seekauthor').val().length<4) {
		$('#results').html("<div class='alert alert-danger'>Μικρό κριτήριο αναζήτησης</div>")
		return
	}
	if($('#searchBook #seekpublisher').val()!='' && $('#seekpublisher').val().length<4) {
		$('#results').html("<div class='alert alert-danger'>Μικρό κριτήριο αναζήτησης</div>")
		return
	}
	if($('#searchBook #seekcategory2').val()!='' && $('#seekcategory2').val().length<4) {
		$('#results').html("<div class='alert alert-danger'>Μικρό κριτήριο αναζήτησης</div>")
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
			seekoperator:clean($('#searchBook #seekoperator').val()),
		}
	
	ajaxCall("ctrl/processbook.php",dataseek)
			.done((response)=>{
				pageIndex=1   
				$('#results').html("")
				$('#loadmore, #viewAll').html('')
				$('#results').html(response)	
				$("#results tr:gt("+trlength+")").hide()
				showMore()
			})
}

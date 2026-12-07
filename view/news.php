<?php
session_start();
include 'classes/class.php';
$page=new Page();
$title='intro';
$pagetitle='Νέα Ανακοινώσεις Βιβλιοθήκης';
include 'pages/header.php';
?>
<style>
.modal {
	background-color:<?php echo APP_COLOR; ?>;
} 
.news p{
	cursor:pointer;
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
<div class="main">
<h3 style="margin-top:50px;"><label>Νέα Ανακοινώσεις Σχολικής Δανειστικής Βιβλιοθήκης</label></h3>
<div id="sms"></div>
<div class="news"><?php $page->news();?></div> 
</div>

<?php include 'pages/footer.php';?>
</div>

</div>
<?php include 'pages/copyrights.php';?>
</body></html>


<div id='overlay'>

<div class='modal' id="editnewsDialog" ><div class="close-modal" id="close-modal2" title="Κλέισιμο (Esc)">&times;</div>
    <div id="modal-title">Τροποποίηση Ανακοίνωσης</div>
    <div id='modal-content' style="font-weight:normal;">
    </div>
    <div class="modal-buttons"><button id="updateNews-modal" class="enterBtn-modal"><i class="fa fa-floppy-o"></i> Αποθήκευση</button> <button id="close-modal" title="Κλέισιμο (Esc)">close</button></div>
</div></div>

<div id='overlay'>
<div class='modal' id="viewnewsDialog" ><div class="close-modal" id="close-modal2" title="Κλέισιμο (Esc)">&times;</div>
    <div id="modal-title">Νέα - Ανακοινώσεις</div>
    <div id='modal-content' style="font-weight:normal;">
    </div>
    <div class="modal-buttons"><button id="close-modal" title="Κλέισιμο (Esc)">close</button></div>
</div>
</div>
<script>
$(function(){
	$("#editnewsDialog #newsmessage").jqte()

	$(document).on('keyup',function(evt) {
		if (evt.keyCode == 27) {
			$(".modal, #overlay").hide()
		}
	})
	$('#close-modal,#close-modal2').attr('title','Κλείσιμο (Esc)')
	$('button#close-modal').html('<i class="fa fa-times"></i> Κλείσιμο')
	$('button#reset-modal').html('Καθαρισμός πεδίων')
	$('div#close-modal2').html('<i class="fa fa-times"></i>')

	$('#close-modal,#close-modal2').click(function(){
		$(".modal, #overlay").hide()
	})

	$('#updateNews-modal').click(function(){
	if($('#editnewsDialog #newstitle').val()==''){
		$('#editnewsDialog #errornews').html(alertsms("Πρέπει να συμπληρώσετε τον Τίτλο.","alert",true))
			return
		}  
		$.ajax({
			type:"POST",
			url:"ctrl/processoptions.php",
			data:{
				method:'updatenews',
				newsid:$('#editnewsDialog #newsid').val(),
				newstitle:$('#editnewsDialog #newstitle').val(),
				newsmessage:$('#editnewsDialog #newsmessage').val()
			}
		}).done((response)=>{
			$('#sms').html()
				$(".modal, #overlay").hide()
				$('#sms').html(response)	
				setTimeout(function(){
					location.reload()
				}, 4000)
		}).fail(()=>{
			alert('Δοκιμάστε ξανά') 
		}) 	  
	})	

	$('.news #editnews').click(function(){
		$.ajax({
			type:"POST",
			url:"ctrl/processoptions.php",
			data:{
				method:'editnews',
				newsid:$(this).closest('p').attr('newsid')		
			}
		}).done((response)=>{
			$("#editnewsDialog #modal-content").html(response)
			$("#editnewsDialog").parent("#overlay").show()
			$("#editnewsDialog").slideDown(500)
		}).fail(()=>{
			alert('Δοκιμάστε ξανά') 
		})
	})
	$('.news #deletenews').click(function(){
		var deleteconfirm=confirm("Θέλετε να διαγράψετε την ανακοίνωση με id="+$(this).closest('p').attr('newsid')+";")
		if(deleteconfirm){
			$.ajax({
				type:"POST",
				url:"ctrl/processoptions.php",
				data:{
					method:'deletenews',
					newsid:$(this).closest('p').attr('newsid')		
				}
			}).done((response)=>{
				$("#sms").html(response)
				setTimeout(function(){
					location.reload()
				}, 2000)
			}).fail(()=>{
				alert('Δοκιμάστε ξανά') 
			})
		}else{
			return
		}
	})

	function alertsms(alerttext,alertclass,alertclose) {
        if (alertclose) {
            alertclose='<span class="close">&times</span>'	
        }else {
            alertclose=''	
        }
        if(alertclass=='success') {
			var fa='<i class="fa fa-check-circle"></i> '
		}else {
			var fa=''
		}
		return '<div class="'+alertclass+'">'+fa+alerttext+alertclose+'</div>'	
    }
})
</script>

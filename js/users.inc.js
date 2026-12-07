
$('#menuusers').addClass('menuover')
	
//search User button
$('#searchUser #seekbtn').click(function(){
	searchUser()
}) 
//Search User by enter
$('#searchUser #seekuserid, #seekat, #seeklname, #seekfname, #seekoperator').keypress(function(e) {
    if(e.which == 13) {
		searchUser()
	} 
}) 
function searchUser(){
	$('body #viewAll').remove()	
	var dataseek={
			method:'searchuser',
			seekuserid:clean($('#seekuserid').val()),
			seekat:clean($('#seekat').val()),
			seeklname:clean($('#seeklname').val()),
			seekfname:clean($('#seekfname').val()),
			seekcat_user:clean($('#seekcat_user').val()),
			seekoperator:clean($('#searchUser #seekoperator').val()) 
		}
	ajaxCall("ctrl/processuser.php",dataseek)
		.done((response)=>{
			$('#loadmore, #viewAll').html('')
			pageIndex=1
			$('#results').html()
			$('#results').html(response)
			$('#loanresults').html('')
			$('#sms').html('')
			$("#results tr:gt("+trlength+")").hide()
			showMore()
		})
}

//delete Group of users
var deleteList=[]
//add userid to list
$('#results').on('click','.deleteUserCheckbox',function(){
	deleteList.push($(this).attr('userid'))
})

$('#results').on('click','#deleteGroupUsersBtn',function(){
	if(confirm('Επιβεβαιώστε τη διαγραφή των μελών;')){
		ajaxCall('ctrl/processuser.php',{
			method:'deleteGroupUsers',
			deleteList:deleteList.toString()
		})
		.done((response)=>{
			response=JSON.parse(response)
			deleteList=[]
			$('#loadmore, #viewAll, #results').html('')
			$('#sms').html(response.msg)
		})
	}else{
		//uncheck delete user checkboxes
		document.querySelectorAll('.deleteUserCheckbox').forEach(el=>el.checked=false)
		deleteList=[]
	}
})


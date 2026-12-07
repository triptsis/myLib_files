
const token="<?php echo APP_DOMAIN; ?>"
$('.info').hide()

$('#menuinfo').click(function(){
	if($('#menuinfo').hasClass('menuover')){
		$('.info').hide()
		$('#menuinfo').removeClass('menuover')
		return
	}
	$('.info').slideDown('3000')
	$(this).addClass('menuover')
})
$('#menulogin').click(function(){
	$("#loginDialog").parent("#overlay").show()
	$("#loginDialog").slideDown(500)
	$('#username').focus()
})
//intro page stats links
$('#booksstatsindex').click(function(){
	window.location.href="allBooks"
})

//new Member dialog
$('#insertMember-modal').click(function(){
	var inputArr=[memberD.find('#lname'), memberD.find('#fname'), memberD.find('#fathers_name'), memberD.find('#date_birth'), memberD.find('#tel'), memberD.find('#email'), memberD.find('#fathers_name'), memberD.find('#captcha')]
	if(!memberD.find('#Iagree').is(':checked')){
		memberD.find('#newusererror').html(alertsms('Πρέπει να συμφωνήσετε με τους Όρους χρήσης','alert'))
		return	
	}
	if(noInput(inputArr)){
		memberD.find('#newusererror').html(alertsms('Παρακαλώ συμπληρώστε τα υποχρωτικά πεδία','alert'))
		return		
	}
	if(memberD.find('#membercaptcha').val()!=captchaSum){
		memberD.find('#newusererror').html(alertsms('Συμπληρώστε σωστό άθροισμα','alert'))
		return
	}

	$(this).prop("disabled",true)
	var datauser={
			method:'newmember',
			at:clean(memberD.find('#at').val()),
			lname:clean(memberD.find('#lname').val()),
			fname:clean(memberD.find('#fname').val()),
			fathers_name:clean(memberD.find('#fathers_name').val()),
			date_birth:clean(memberD.find('#date_birth').val()),
			address:clean(memberD.find('#address').val()),
			city:clean(memberD.find('#city').val()),
			tk:clean(memberD.find('#tk').val()),
			country:clean(memberD.find('#country').val()),
			tel:clean(memberD.find('#tel').val()),
			mobile:clean(memberD.find('#mobile').val()),
			email:clean(memberD.find('#email').val()),
			cat_user:clean(memberD.find('#cat_user').val()),
			token:token
		}
	ajaxCall("ctrl/processuser.php",datauser)
		.done((response)=>{
			$('#sms').html(response)
			$(".modal, #overlay").hide()
		})
})	
//Open new member Dialog
	$('#menusignin').click(function(){
		memberD.find('input').val('')
		memberD.find('#Iagree').prop('checked', false)
		let a=anyNum()
		let b=anyNum()
		captchaSum=a+b
		memberD.find('#captchaSumText').html(`Άθροισμα: ${a}+${b}=`)

		ajaxCall("ctrl/processuser.php",{
			method:'memberdialog',
			userid:'new'		
		}).done((response)=>{
			memberD.find('#modal-content #userForm').html(response)	
			memberD.parent("#overlay").show()
			memberD.slideDown(500)
			$('#insertMember-modal').prop("disabled",false)
		})
	}) //end new user dialog open 

//login system
var logincounter=1
$('#submit_login').click(function(){
	$("#login_response").text('').removeClass()
	if($('#username').val()=='' || $('#password').val()==''){
		$("#login_response").html(alertsms('Συμπληρώστε τα πεδία','alert'))
		return
	}
	
	ajaxCall("ctrl/log.php",{
		username:clean($('#username').val()),
		password:clean($('#password').val()),
		token:token		
	}).done((response)=>{
		if (response.trim()=='admin') {
			logincounter=1				
			window.location.href="admin"
		}else if(response.trim()=='member'){
			logincounter=1
			window.location.href="members"
		}else{
			logincounter++
			if(logincounter>3){
				$("#login_form input, #submit_login").prop('disabled', true)
				$("#login_response").html(alertsms('Αδύνατη πρόσβαση','alert'))
				return
			}
			$("#login_response").html(response)
		}
	}) 
}) 
$('#password, #username').keypress(function(e){
	if(e.which == 13) {
		$("#login_response").text('').removeClass()
		if($('#username').val()=='' || $('#password').val()==''){
			$("#login_response").html(alertsms('Συμπληρώστε τα πεδία','alert'))
			return
		}
		ajaxCall("ctrl/log.php",{
			username:clean($('#username').val()),
			password:clean($('#password').val()),
			token:token		
		}).done((response)=>{
			if (response.trim()=='admin') {
				logincounter=1				
				window.location.href="admin"
			}else if(response.trim()=='member'){
				logincounter=1
				window.location.href="members"
			}else{
				logincounter++
				if(logincounter>3){
					$("#login_form input, #submit_login").prop('disabled', true)
					$("#login_response").html(alertsms('Αδύνατη πρόσβαση','alert'))
					return
				}
				$("#login_response").html(response)
			}
		})
	} 
})	
//end login system

//reset password dialog
$('#resetpwd-modal').click(function(){
	ajaxCall("ctrl/processuser.php",{
				method:'resetpassword',
				email:clean($('#resetemail').val()),
				token:token
			}).done((response)=>{
				$('#sms').html(response)
				$(".modal, #overlay").hide()
			})	
})			
$('#resetpassword').click(function(){
	$(".modal, #overlay").hide()
	$("#resetDialog").parent("#overlay").show()
	$("#resetDialog").slideDown(500)
})
	
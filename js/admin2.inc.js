
////// LOAN dialog
	//on change userid change UserList
	loanD.on('change',"#userid",function(){
		var userid=$(this).val()
		loanD.find("#userslist").val($(this).val())
		ajaxCall("ctrl/processloan.php",{
					method:'isloan',
					userid:userid		
				}).done((response)=>{
					if(response.trim()!='No'){
						loanD.find('#isLoanAlert').html('<div class="alert">Υπάρχει δανεισμός στο μέλος '+userid+'<span class="close">&times;</span></div>')
					}else{
						loanD.find('#isLoanAlert').html('')
					}
				})		
	})
	//on change UserList change userid
	loanD.on('change',"#userslist",function(){
		loanD.find("#userid").val($(this).val())
		var userid=$(this).val()
		ajaxCall("ctrl/processloan.php",{
					method:'isloan',
					userid:userid		
				}).done((response)=>{
					if(response.trim()!='No'){
						loanD.find('#isLoanAlert').html('<div class="alert">Υπάρχει δανεισμός στο μέλος '+userid+'<span class="close">&times;</span></div>')
					}else{
						loanD.find('#isLoanAlert').html('')
					}
				})
	})
	//on change Loans barcode field return book title
	loanD.on('change',"#barcode1,#barcode2,#barcode3,#barcode4",function() {
		var loanBarc=$(this)
		var data={
			method:"onchange",
			barcodechange:Math.abs($(this).val())	
		}
		ajaxCall("ctrl/processloan.php",data).done((response)=>{
			if(response==''){
				loanBarc.val('')
				response='<span style="color:red">Λάθος Barcode</span>'
			}
			loanBarc.next('span').html(response)
		})
	})

	//Insert Loan
	$('#insertLoan-modal').click(function(){
		var inputArr=[loanD.find('#userid'), loanD.find('#period')]
		var inputBooks=[ loanD.find('#barcode1'), loanD.find('#barcode2'), loanD.find('#barcode3'), loanD.find('#barcode4')]
		if (noInput(inputArr)) {
			loanD.find('#loanerror').html(alertsms('Παρακαλώ συμπληρώστε τα υποχρωτικά πεδία','alert'))
			return				
		}else if(inputBooks[0].val()=="" && inputBooks[1].val()=="" && inputBooks[2].val()=="" && inputBooks[3].val()==""){
			loanD.find('#loanerror').html(alertsms('Παρακαλώ συμπληρώστε ένα βιβλίο τουλάχιστον','alert'))
			return			
		}else {
			var period=Number(clean(loanD.find('#period').val()))
			if(!Number.isInteger(period)){
				loanD.find('#loanerror').html(alertsms('Μόνο ακέραιους αριθμούς ημερών','alert'))
				return
			}
			$('#insertLoan-modal').prop("disabled",true) //disable insert button
			var alterloan={
				method:clean(loanD.find('#flag').val()),
				loanid:clean(loanD.find('#loanid').text()),
				userid:clean(loanD.find('#userid').val()),
				barcode1:clean(loanD.find('#barcode1').val()),
				barcode2:clean(loanD.find('#barcode2').val()),
				barcode3:clean(loanD.find('#barcode3').val()),
				barcode4:clean(loanD.find('#barcode4').val()),
				period:period,
				details:clean(loanD.find('#details').val())
			}
			//ajax Save loan
			$.ajax({
				type:'post',
				url:'ctrl/processloan.php',
				data:alterloan
			}).done((response)=>{
				$('#results').html('')
				$(".modal, #overlay").hide()
				$('#insertLoan-modal').prop("disabled",false) //enable insert button
				var newloan=JSON.parse(response)
				if(newloan.status){
					$('#results').append(alertsms('Επιτυχής δανεισμός loanid: ('+newloan.loanid+')','success',true))
					$('#results').append('<div style="margin-left:300px;font-size:20px;"><i class="fa fa-print linkhover" id="printloanCard" title="Εκτύπωση Κάρτας Δανεισμού"></i></div>')
					$('#results').append('<div id="loanCard" style="width:300px;">'+newloan.message+'</div>')
					if(newloan.bookStatus!=''){
						$('#results').append(alertsms(newloan.bookStatus,'alert',true))
					}
					$('#loadmore, #viewAll').html('')
					pageIndex=1	

					//Send Loan card in email
					$("#sms").html(alertsms('Αποστολή κάρτας δανεισμού... ','warning',true))
					//books in loan for user rate
					var booksinLoan=[]
					if(loanD.find('#barcode1').val()!=''){
						booksinLoan.push(loanD.find('#barcode1').val())
					}
					if(loanD.find('#barcode2').val()!=''){
						booksinLoan.push(loanD.find('#barcode2').val())
					}
					if(loanD.find('#barcode3').val()!=''){
						booksinLoan.push(loanD.find('#barcode3').val())
					}
					if(loanD.find('#barcode4').val()!=''){
						booksinLoan.push(loanD.find('#barcode4').val())
					}
					var rateMsg=`<p>Η γνώμη σας μετράει, παρακαλούμε αξιολογήστε τα βιβλία του δανεισμού σας στον σύνδεσμο: <a href="${domain}/members?email=${newloan.email}&userid=${loanD.find('#userid').val()}&booksinLoan=${booksinLoan.join(',')}" target="_blank">Αξιολογήστε</a><p>`
					//Send email 
					$.ajax({
						type:"POST",
						url:"ctrl/processuser.php",
						data:{
							method:'sendsms',
							subject:'Κάρτα δανεισμού',
							recipient:newloan.email,
							message:newloan.message+rateMsg 		
						}
					}).done((response)=>{
						$("#sms").html(response)
					}).fail(()=>{
						$("#sms").html(alertsms('Αδυναμία αποστολής κάρτας δανεισμού '+newloan.email,'alert',true)) 
					})

				}else{
					$("#sms").html(alertsms(newloan.message,'alert'))
				}
			}).fail(()=>{
				alert('Δοκιμάστε ξανά')
				$('#insertLoan-modal').prop("disabled",false) //enable insert button
			})	
		}		
	})
	//Print loan card in Loan results
	$('#results, #loanresults').on('click','#printloanCard',function(){
		var loanCard=$('#results, #loanresults').find('#loanCard')
		printElem(loanCard)
	})

	//EDIT LOAN
	$('#results, #loanresults').on('click','#editloan',function(){
		ajaxCall("ctrl/processloan.php",{
					method:'loandialog',
					loanid:$(this).attr('editloanid')		
				}).done((response)=>{
					loanD.find('#modal-content').html(response)	
					loanD.parent("#overlay").show()
					loanD.slideDown(500)
					$('#sms').html('')
					loanD.find("#userslist").val(loanD.find("#userid").val()) //select user from list by userid val
					loanD.find("#userid, #userslist" ).prop("disabled",true) //disable loan user input and list
					$('#insertLoan-modal').prop("disabled",false)	//enable insert button
				})
	})//end  dialog	

	//NEW LOAN
	$('#newloan').click(function(){
		ajaxCall("ctrl/processloan.php",{
					method:'loandialog',
					loanid:'new'		
				}).done((response)=>{
					loanD.find('#modal-content').html(response)	
					loanD.parent("#overlay").show()
					loanD.slideDown(500)
					$('#sms').html('')
					$('#insertLoan-modal').prop("disabled",false)	//enable insert button
				})	
	})
	
	$('#results').on('click','#newloan',function(){
		var loanlfname=$(this).attr('loanlname')+' '+$(this).attr('loanfname')
		var loanuserid=$(this).attr('loanuserid')
		ajaxCall("ctrl/processloan.php",{
					method:'loandialog',
					userid:loanuserid,
					loanid:'new'		
				}).done((response)=>{
					loanD.find('#modal-content').html(response)	
					loanD.parent("#overlay").show()
					loanD.slideDown(500)	
					loanD.find('#useridlabel').text(loanlfname)
					loanD.find("#userslist").val(loanD.find("#userid").val()) //select user from list by userid val
					loanD.find("#userid, #userslist" ).prop("disabled",true) //disable loan user input and list
					$('#insertLoan-modal').prop("disabled",false)	//enable insert button
				})			
	}) 
	//end  NEW LOAN dialog

	//ADD TIME LOAN
	$('#results').on('click','#addTime',function(){
		if($(this).next('input').is(":visible")){
			var period=Number(clean($(this).next('input').val()))
			if(!Number.isInteger(period)){
				$('#sms').html(alertsms('Μόνο ακέραιους αριθμούς ημερών','alert'))
				return
			}
			ajaxCall("ctrl/processloan.php",{
						method:'addTime',
						period:period,
						loanid:$(this).attr('loanid')
					}).done((response)=>{
						$('#results').html('')
						$('#sms').html('')
						$('#results').html(response)
					})
		}else{
			$(this).after(' <input type="text" id="period" title="Περίοδος δανεισμού" value="20" size=2 style="margin-left:10px;display:none"> <i class="fa fa-times linkhover" title="Ακύρωση" style="margin-right:5px;display:none"></i> ')
			$(this).next('input').slideToggle()
			$(this).next('input').next('.fa-times').slideToggle()
			$(this).removeClass().addClass('fa fa-check linkhover')
		}
	})

	$('#results').on('click','.fa-times',function(){
		$(this).prev('input').slideToggle(function() {
			remove() 
		})
		$(this).prev('input').prev('#addTime').removeClass().addClass('fa fa-refresh linkhover')
		$(this).remove()
		$('#sms').html('')
	})
//END ADD TIME

//DELETE LOAN
$('#results, #loanresults').on('click','#deleteloan',function(){
	var deleteloan=$(this).attr('deleteloanid')
	var deleteconfirm=confirm("Θέλετε να ολοκληρώσετε τον δανεισμό "+deleteloan+";")
	if (deleteconfirm==true){
		ajaxCall("ctrl/processloan.php",{
					method:'deleteloan',
					deleteloan:deleteloan
				}).done((response)=>{
					$('#results').html(response)
					$('#sms, #loanresults').html('')
				})    	
	}
})//end delete loan

////// USER DIALOG
$('#insertUser-modal').click(function(){
	var inputArr=[userD.find('#lname'), userD.find('#fname'), userD.find('#fathers_name'), userD.find('#date_birth'), userD.find('#tel'), userD.find('#email'), userD.find('#fathers_name')]
	if(noInput(inputArr)){
		userD.find('#newusererror').html(alertsms('Παρακαλώ συμπληρώστε τα υποχρωτικά πεδία','alert'))
		return			
	}else {
		if(userD.find('#status').is(':checked')){
			var status='active'
		}else{
			var status='inactive'
		}
		$('#insertUser-modal').prop( "disabled", true ) //disable insert button
		var datauser={
			method:clean(userD.find('#flag').val()),
			userid:clean(userD.find('#userid').val()),
			at:clean(userD.find('#at').val()),
			lname:clean(userD.find('#lname').val()),
			fname:clean(userD.find('#fname').val()),
			fathers_name:clean(userD.find('#fathers_name').val()),
			date_birth:clean(userD.find('#date_birth').val()),
			address:clean(userD.find('#address').val()),
			city:clean(userD.find('#city').val()),
			tk:clean(userD.find('#tk').val()),
			country:clean(userD.find('#country').val()),
			tel:clean(userD.find('#tel').val()),
			mobile:clean(userD.find('#mobile').val()),
			email:clean(userD.find('#email').val()),
			cat_user:clean(userD.find('#cat_user').val()),
			status:status
		}

		//ajax save user
		$.ajax({
			type:'post',
			url:'ctrl/processuser.php',
			data:datauser
		}).done((response)=>{
			$(".modal, #overlay").hide()
			$('#results').html(response)
			$('#loanresults').html('')
			$('#sms').html('')
			$('#loadmore, #viewAll').html('')
			$('#insertUser-modal').prop( "disabled", false ) //enable insert button
			pageIndex=1
		}).fail(()=>{
			alert('Δοκιμάστε ξανά')
			$('#insertUser-modal').prop( "disabled", false ) //enable insert button
		})
	}
})
//EDIT USER
$('#results').on('click','#edituser',function(){
	ajaxCall("ctrl/processuser.php",{
				method:'userdialog',
				userid:$(this).attr('edituserid')		
			}).done((response)=>{
				userD.find('#modal-content').html(response)	
				userD.parent("#overlay").show()
				userD.slideDown(500)
				$('#insertUser-modal').prop("disabled",false)	//enable insert button
			})
})	
//NEW USER		
$('#newuser').click(function(){
	ajaxCall("ctrl/processuser.php",{
				method:'userdialog',
				userid:'new'		
			}).done((response)=>{
				userD.find('#modal-content').html(response)	
				userD.parent("#overlay").show()
				userD.slideDown(500)
				$('#insertUser-modal').prop("disabled",false)		//enable insert button
			})
}) //enduser dialog open 

//Users Loan history 
$('#results').on('click','#loanstory',function(){
	ajaxCall("ctrl/processuser.php",{
				method:'searchuser',
				seekuserid:$(this).attr('userid'),
				seekoperator:'loanstory'		
			}).done((response)=>{
				$('#loanresults').html(response)
			})
})	
//DELETE USER 
$('#results').on('click','#deleteuser',function(){
	var deleteuserid=$(this).attr('deleteuserid')
	var deleteconfirm=confirm("Θέλετε να διαγράψετε τον χρήστη με userid="+deleteuserid+";")
	if (deleteconfirm==true){
		ajaxCall("ctrl/processuser.php",{
					method:'deleteuser',
					deleteuserid:deleteuserid		
				}).done((response)=>{
					$('#results').html(response)	
					$('#sms').html('')
				})    	
	}
})//end delete user	

//add user comment	
$('#results').on('click','#addComment',function(){
	let userid=$(this).attr('userid')
	$("#commentDialog").find('#commentText').val('')
	$('#commentDialog').find('#userid').val(userid)
	$('#commentDialog').find('#useridlabel').html(userid)
	$('#commentDialog').parent("#overlay").show()
	$("#commentDialog").slideDown(500)
})
$('#saveComment').click(function(){
	let comment=$('#commentDialog').find('#commentText').val()
	//check if comment is more than 1000 chars
	if(comment.length>999){
		alert(`Το κείμενό σας πρέπει να έχει λιγότερους από 1000 χαρακτήρες. (${comment.length})`)
		return
	}
	ajaxCall("ctrl/processuser.php",{
				method:'addComment',
				comment:comment,
				userid:$('#commentDialog').find('#userid').val()		
			}).done((response)=>{
				$("#commentDialog").find('#commentText').val('')
				$(".modal, #overlay").hide()
				$('#results').html(response)	
				$('#sms').html('')
			}) 
}) //end add user comment

//sms system	
$('#results').on('click','#emailuser',function(){
	var recipient=$(this).attr('email')
	$('#smsDialog').find('#labelemail').text(recipient)
	$('#smsDialog').find('#recipient').val(recipient)
	$("#smsDialog").find('#smsresult').text('')
	$('#smsDialog').parent("#overlay").show()
	$("#smsDialog").slideDown(500)
})
$('#submitsms').click(function(){
	$("#smsDialog").find('#smsresult').text('')
	var subject=clean($('#smsDialog').find('#subject').val())	
	var message=clean($('#smsDialog').find('#message').val())
	if (message=='') {
		$('#smsDialog').find('#smsresult').html(alertsms('Δεν έχει κείμενο το μήνυμά σας','alert'))
		return
	}
	
	ajaxCall("ctrl/processuser.php",{
				method:'sendsms',
				subject:subject,
				recipient:$('#smsDialog').find('#recipient').val(),
				message:message		
			}).done((response)=>{
				$("#smsDialog").find('#smsresult').html(response)
			}) 
}) //end send sms

//print user Dialog
$('#printuser-modal').click(function(){
	$("#printuserDialog #modal-content").printThis({
		importStyle: true,
		header: "<h3>ΣΤΟΙΧΕΙΑ ΧΡΗΣΤΗ</h3>"			
	})
	$(".modal, #overlay").hide()
})

$('body').on('click','#printuser',function(){
	ajaxCall("ctrl/processuser.php",{
				method:'userpreview',
				userid:$(this).attr('printuserid')		
			}).done((response)=>{
				$("#printuserDialog #modal-content").html(response)
				$("#printuserDialog").parent("#overlay").show()
				$("#printuserDialog").slideDown(500)
			})
})//end print user dialog

//print loan Dialog
$('#printloan-modal').click(function(){
	printElem('#printloanDialog #modal-content')
	$(".modal, #overlay").hide()
})
$('#emailloan-modal').click(function(){
	var userid=$("#printloanDialog #userid").text()
	var message=$("#printloanDialog #modal-content").html()
	ajaxCall("ctrl/processloan.php",{
				method:'emailloan',
				userid:userid,
				message:message		
			}).done((response)=>{
				$("#sms").html(response)
				$(".modal, #overlay").hide()
			})
})
$('body').on('click','#printloan',function(){
	ajaxCall("ctrl/processloan.php",{
				method:'printloan',
				loanid:$(this).attr('printloanid')	
			}).done((response)=>{
				$("#printloanDialog #modal-content").find('div').html(response)
				$("#printloanDialog").parent("#overlay").show()
				$("#printloanDialog").slideDown(500)
			})				
}) //end print loan dialog

//Email Rate for Book In Loan
$('body').on('click','#emailRate',function(){
	ajaxCall("ctrl/processloan.php",{
				method:'emailRate',
				booksinLoan:$(this).attr('booksinLoan'),
				userid:$(this).attr('userid')
			}).done((response)=>{
				response=JSON.parse(response)		
				$("#sms").html(response.msg)
			})
})

//Newsletter system

//editors buttons
$("#msgNewsletter").jqte()
//Hide user list
$('#newsletterDialog #userslist').hide()
$('#newsletterDialog #userslist').attr('size','15').attr('multiple','true').attr('title','(Ctrl ή Shift)')
$('#newsletterDialog #userslist').find('option').eq(0).remove()
//show hide userlist
$('#newsletterDialog').on('change','#letterList',function(){
	if($('#letterList').val()=='toUser'){
		$('#newsletterDialog #userslist').show()
	}else{
		$('#newsletterDialog #userslist').hide()
	}
})
//Send Newsletter
$('#submitNewsletter').click(function(){
	var inputArr=[$('#letterList'), $('#subjectNewsletter'), $('#msgNewsletter')]
	if(noInput(inputArr)){
		$("#smsNewsletter").html(alertsms('Παρακαλώ συμπληρώστε τα υποχρωτικά πεδία','alert'))
		return			
	}else {
		$('#submitNewsletter').prop('disabled',true)
		
		if($('#newsletterDialog #userslist').val() != null){
			var userid=$('#newsletterDialog #userslist').val().join(',')
		}else{
			var userid=''
		}		
		ajaxCall("ctrl/processuser.php",{
					method:'newsletter',
					letterList:$('#letterList').val(),
					userid:userid,
					subject:clean($('#subjectNewsletter').val()),
					message:$('#msgNewsletter').val()
				}).done((response)=>{
					response=JSON.parse(response)		
					$("#smsNewsletter").html(response.msg)
					$('#submitNewsletter').prop('disabled',false)
				})
	}
})

//View List 
$('.main #viewList').click(function(){
    $(this).next('#results').slideToggle()
    if($(this).css('background-color')!='rgb(255, 255, 255)'){
        $(this).css('background-color','rgb(255, 255, 255)')
    }else{
        $(this).css('background-color','rgb(240, 204, 230)')
    }
})

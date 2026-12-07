	
$('#menuoptions').addClass('menuover')

// RULES dialog
$('#changeRules-modal').click(function(){
    var rulestext=$('#rulestext').val()
    ajaxCall("ctrl/processoptions.php",{
            method:'writerules',
            rulestext:rulestext	
        }).done((response)=>{
            $('#sms').html()
            $('#sms').html(response)	
            $(".modal, #overlay").hide()
        })
})
$("#rulestext").jqte()
    
$('#editrules').click(function(){	
    $("#rulesDialog").parent("#overlay").show()
    $("#rulesDialog").slideDown(500)							
})			
//END RULES

// News system
$('#insertNews-modal').click(function(){
    if($('#newstitle').val()==''){
        $('#errornews').html(alertsms("Πρέπει να συμπληρώσετε τον Τίτλο.","alert",true))
        return
    }  
    ajaxCall("ctrl/processoptions.php",{
            method:'newnews',
            newstitle:$('#newstitle').val(),
            newsmessage:$('#newsmessage').val()
        }).done((response)=>{
            $('#sms').html()
            $('#sms').html(response)	
            $(".modal, #overlay").hide()
            $('#newstitle').val('')
            $('#newsmessage').val('') 
        })
})

$('#newnews').click(function(){
    $("#newnewsDialog").parent("#overlay").show()
    $("#newnewsDialog").slideDown(500)
})
$("#newsmessage").jqte()   
 //NEWS system end

//Reset password
$('#resetpassword').click(function(){
    var deleteconfirm=confirm("Θέλετε επαναφορά του κωδικού στις αρχικές ρυθμίσεις")
    if (deleteconfirm==true){
        ajaxCall("ctrl/log.php",{method:'resetpassword'})
            .done((response)=>{
                $('#sms').html()
                $('#sms').html(response) 
            })
    }
})
//END Reset password

//Change password system
$('#changePwd-modal').click(function(){
    if($('#oldpassword').val()==''){
        $('#errorpassword').html(alertsms("Παρακαλώ εισάγετε σωστό κωδικό","alert",true))
            return
    }
    if(($('#newpassword').val()!=$('#newpassword2').val()) || $('#newpassword').val()==''){
            $('#errorpassword').html(alertsms("Παρακαλώ εισάγετε σωστό κωδικό","alert",true))
            return
    } 
    ajaxCall("ctrl/log.php",{
            method:'changepassword',
            newpassword:clean($('#newpassword').val()),
            oldpassword:clean($('#oldpassword').val())
        }).done((response)=>{
            $('#sms').html()
            $('#sms').html(response)	
            $(".modal, #overlay").hide()
            $('#newpassword').val('')
            $('#newpassword2').val('')
            $('#oldpassword').val('') 
        })
})

$('#changepassword').click(function(){
    $("#changepasswordDialog").parent("#overlay").show()
    $("#changepasswordDialog").slideDown(500)
})
// END Change password

//Backup system
$('#backupresults').hide()

$('#backupcover').click(function(){
    ajaxCall("ctrl/processoptions.php",{method:'backupcover'}).done((response)=>{
        window.location = response
    })
})

// END Backup

// User Reg
$('#userReg').click(function(){
    ajaxCall("ctrl/processoptions.php",{
            method:'userReg',
            status:$(this).attr('status')	
        }).done((response)=>{
            if(response.trim()=='yes'){ 
                $('#userReg').html('<i class="fa fa-toggle-on linkhover"></i>').attr('status','yes').attr('title','Κλικ απενεργοποίηση').css("color", "blue")												
            }else{
                $('#userReg').html('<i class="fa fa-toggle-off linkhover">').attr('status','no').attr('title','Κλικ ενεργοποίηση').css("color", "#665874")
            }
        })
})	
// END User Reg

//Save Category
$('#saveCat').click(function(){
	var inputArr=[$('#catName'), $('#catDDC')]
	if(noInput(inputArr)){
		$("#sms").html(alertsms('Παρακαλώ συμπληρώστε τα υποχρωτικά πεδία','alert'))	
		return		
	}
    $('#saveCat').prop('disabled',true)
    ajaxCall("ctrl/processoptions.php",{
                method:'saveCategory',
                catName:$('#catName').val(),
                catDDC:$('#catDDC').val()	
            }).done((response)=>{
                response=JSON.parse(response)		
                $("#sms").html(response.msg)
                if (response.status) {
                    $('#catName, #catDDC').val('')
                }
                $('#saveCat').prop('disabled',false) 
            })
})

//Upload rules
$('#rulesFile').change(function(){
    let fileUpload=document.querySelector('#rulesFile').files[0]
    $('#rulesFilename').html(fileUpload.name)

})
//Save loanDays
$('#saveLoanDays').click(function(){
    $('#saveLoanDays').prop('disabled',true)
    ajaxCall("ctrl/processoptions.php",{
                method:'saveLoanDays',
                loanDays:$('#loanDays').val().trim()	
            }).done((response)=>{
                response=JSON.parse(response)		
                $("#sms").html(response.msg)
                if (response.status) {
                    
                }
                $('#saveLoanDays').prop('disabled',false) 
            })
})
//Save user Years
$('#saveUserYears').click(function(){
    //check for empty values
	if(noInput([$('#userYears')])){
		$("#sms").html(alertsms('Παρακαλώ συμπληρώστε τα υποχρωτικά πεδία','alert'))	
		return		
	}
    if($('#userYears').val()==0){
        $("#sms").html(alertsms('Όχι μηδενικές τιμές στα έτη ενεργοποίησης','alert'))	
		return
    }

    $('#saveUserYears').prop('disabled',true)
    ajaxCall("ctrl/processoptions.php",{
                method:'saveUserYears',
                userYears:$('#userYears').val().trim()
            }).done((response)=>{
                response=JSON.parse(response)		
                $("#sms").html(response.msg)
                if (response.status) {
                    
                }
                $('#saveUserYears').prop('disabled',false) 
            })
})

//Save Administrator details
$('#saveAdmin').click(function(){
    //check for empty values
	if(noInput([$('#adminName'), $('#adminEmail')])){
		$("#sms").html(alertsms('Παρακαλώ συμπληρώστε τα υποχρωτικά πεδία','alert'))	
		return		
	}
    $('#saveAdmin').prop('disabled',true)
    ajaxCall("ctrl/processoptions.php",{
                method:'saveAdmin',
                adminName:$('#adminName').val().trim(),
                adminEmail:$('#adminEmail').val().trim()	
            }).done((response)=>{
                response=JSON.parse(response)		
                $("#sms").html(response.msg)
                if (response.status) {
                    
                }
                $('#saveAdmin').prop('disabled',false) 
            })
})

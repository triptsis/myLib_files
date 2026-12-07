
//email system
var captchaSum=0
function anyNum(){
	return Math.floor((Math.random() * 10) + 1)
}

$('#menucontact').click(function(){
	$('#emailDialog').parent("#overlay").show()
	$("#emailDialog").slideDown(500)
	$("#emailDialog").find('#emailresult').text('')
	$('#emailDialog input').val('')
	$('#emailDialog textarea').val('')
	let a=anyNum()
	let b=anyNum()
	captchaSum=a+b
	$("#emailDialog").find('#captchaSumText').html(`Άθροισμα: ${a}+${b}=`)	
})
$('#submitmail').click(function(){
	if($('#emailDialog').find('#mailcaptcha').val()!=captchaSum){
		$("#emailDialog").find('#emailresult').html(alertsms('Συμπληρώστε σωστό άθροισμα','alert'))
		return
	}
	$("#emailDialog").find('#emailresult').text('')
	var mailname=clean($('#emailDialog').find('#mailname').val())	
	var mailemail=clean($('#emailDialog').find('#mailemail').val())
	var messageText=clean($('#emailDialog').find('#message').val())
	var mailfilter = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/
	if (mailfilter.test(mailemail)) {			
		ajaxCall("ctrl/mail.php",
				{
					mailname:mailname,
					mailemail:mailemail,
					mailmessage:messageText		
				}).done((response)=>{
					$("#emailDialog").find('#emailresult').html(response)
				})
	}else{
		$("#emailDialog").find('#emailresult').html(alertsms('Συμπληρώστε email','alert'))		
	}// end if mailfilter validation
})//end send mail
	
$('body').on('click','.close',function(){
	$(this).parent('div').remove()
})
	
// News system
$('body').on('click','#viewnews',function(){
	var newsid=$(this).parent('p').attr('newsid')
	ajaxCall("ctrl/processoptions.php",
			{
				method:'viewnews',
				newsid:newsid		
			}).done((response)=>{
				$("#viewnewsDialog #modal-content").html(response)
				$("#viewnewsDialog").parent("#overlay").show()
				$("#viewnewsDialog").slideDown(500)
			})
})
	
//end news system	

//Wish List menu
$('#menuwish').hide()
var wishlist="<?php echo $_SESSION['wishlist']; ?>"
var wishlistArr=[]
if(wishlist===''){
	//check localSorage
	wishlist=localStorage.getItem('wishlist')
	if(wishlist==null){
		$('#menuwish').hide()
	}else{
		$('#menuwish').show()
		wishlistArr=wishlist.split(",")
	}
}else{
	$('#menuwish').show()
	wishlistArr=wishlist.split(",")
}
// ADD to Wish List
$('#printbookDialog').on('click','#addToWish',function(){
	var barcode=$(this).attr('barcode')
	if(wishlistArr.indexOf(barcode)!=-1){
		$('#printbookDialog #addToWishSms').html(alertsms("Το βιβλίο υπάρχει ήδη στη λίστα σας","alert"))
		return
	}
	wishlistArr.push(barcode)
	wishlistArr.sort(function(a, b){return a-b})
	$('#menuwish').show()
	ajaxCall("ctrl/processbook.php",
			{
				method:'addToWish',
				wishlist:wishlistArr.join(',')
			}).done((response)=>{
				if(response!=''){
					$('#printbookDialog #addToWishSms').html(alertsms("Το βιβλίο ("+barcode+") προστέθηκε στη λίστα σας","success"))
				}else{
					$('#printbookDialog #addToWishSms').html(alertsms("Το βιβλίο ("+barcode+") δεν προστέθηκε στη λίστα σας","alert"))
				}
			})

	//save to local storage
	localStorage.setItem('wishlist',wishlistArr.join(','))
})
//SAVE Wish List
$('#saveWish').click(function(){
	var inputArr=[$('#WishForm #lfname'), $('#WishForm #email'), $('#WishForm #tel')]
	if(noInput(inputArr)){
		$('#wishSms').html(alertsms('Παρακαλώ συμπληρώστε τα υποχρωτικά πεδία','alert'))
		return		
	}
	$('#saveWish').prop('disabled',true)
	wishlistArr.sort(function(a, b){return a-b})
	
	ajaxCall("ctrl/processbook.php",
			{
				method:'saveWish',
				list:wishlistArr.join(','),
				lfname:clean($('#WishForm #lfname').val()),
				email:clean($('#WishForm #email').val()),
				tel:clean($('#WishForm #tel').val()),
				details:clean($('#WishForm #details').val())
			}).done((response)=>{
				response=JSON.parse(response)
				$('#wishSms').html(response.msg)
				if(response.status===true){
					$('#saveWish').prop('disabled',false)
					wishlistArr.length=0
					wishlist=''
					$('#menuwish').hide()
					$('#wishDialog #wishlist').html('')
				}else{
					$('#saveWish').prop('disabled',false)
				}
			})

	//remove local storage wishlist
	localStorage.removeItem('wishlist') 
})

//Wish menuitem click
$('#menuwish').click(function(){
	//open wish dialog
	$("#wishDialog").parent("#overlay").show()
	$("#wishDialog").slideDown(500)

	//fetch wishlist
	wishlistArr.sort(function(a, b){return a-b})
	ajaxCall("ctrl/processbook.php",
			{
				method:'wishlist',
				wishlist:wishlistArr.join(',')
			}).done((response)=>{
				var output=`<h3><i class="fa fa-heart"></i> Wish List</h3> ${response}`
				$('#wishDialog #wishlist').html(output)
				addRemoveInList(wishlistArr) //wishlist to array
			})
})
//Add remove button in list of books, list argument is an array
function addRemoveInList(list){
	for (index in list){
		$('#wishDialog #wishlist').find('tr').eq(index).append(`<td><i class="fa fa-trash linkhover" id="rmvBook" barcode="${list[index]}" title="Αφαίρεση"></i></td>`)
	}
}
//REMOVE from WishLIst
$('#wishDialog #wishlist').on('click','#rmvBook', function(){
	$(this).closest('tr').remove()
	//remove book from wishlist array
	var index = wishlistArr.indexOf($(this).attr('barcode'))
	wishlistArr.splice(index, 1) 
	$('#wishDialog #wishlist').find('.badge').text(wishlistArr.length) //new badge value
	//remove from SESSION
	ajaxCall("ctrl/processbook.php",
			{
				method:'addToWish',
				wishlist:wishlistArr.join(',')
			}).done((response)=>{
				$('#sms').html(alertsms("Το βιβλίο αφαιρέθηκε από τη λίστα σας","success"))
				if(wishlistArr.length==0){
					$('#wishDialog #wishlist').html('')
					$('#menuwish').hide()
					//clear local storage
					localStorage.removeItem('wishlist')
					//close wishDialog
					$(".modal, #overlay").hide()			
				}
			})
	//save to local storage
	localStorage.setItem('wishlist',wishlistArr.join(','))
})

//New book rate
$('body').on('click','#newRate',function(){
	$('#sms').html('')
	$('#starRate i').removeClass('star')
	$('#starRate small').html('0 of 5')
	$('#rateForm #barcode').val($(this).attr('barcode'))
	$('#rateForm #userid').val($(this).attr('userid'))
	$('#rateForm #comment').val('')
	$('#rateForm #rateAgree').prop('checked', false)
    $("#rateDialog #bookTitle").html($(this).attr('titlebook')+' ('+$(this).attr('barcode')+')')
    $("#rateDialog").parent("#overlay").show()
    $("#rateDialog").slideDown(500)
})
//star rating, new rate
var rate=0
$('#starRate i').hover(function(){
    $(this).addClass('star')
    $(this).prevAll('i').addClass('star')
    $(this).nextAll('i').removeClass('star')
    rate=$('#starRate .star').length
    $('#starRate small').html(rate+' of 5')
})
//Save rate
$('#saveRate').click(function(){
	if(!$('#rateForm #rateAgree').is(':checked')){
		$('#rateSms').html(alertsms('Πρέπει να συμφωνήσετε με τους Όρους χρήσης','alert'))
		return	
	}
	if($('#rateForm #comment').val()==''){
		$('#rateSms').html(alertsms('Η γνώμη σας μετράει','alert'))
		return		
    }
    if(rate===0){
		$('#rateSms').html(alertsms('Παρακαλώ αξιολογήστε από 1 έως 5','alert'))
		return		
	}
	$('#saveRate').prop('disabled',true)
	
	ajaxCall("ctrl/processbook.php",
			{
				method:'saveRate',
				userid:clean($('#rateForm #userid').val()),
				barcode:clean($('#rateForm #barcode').val()),
				comment:clean($('#rateForm #comment').val()),
				rateAgree:clean($('#rateForm #rateAgree').val()),
				rate:rate
			}).done((response)=>{
				response=JSON.parse(response)
				if(response.status===true){
					$(".modal, #overlay").hide()
					$('#sms').html(response.msg)
					$('#saveRate').prop('disabled',false)
				}else{
					$('#saveRate').prop('disabled',false)
					$('#rateSms').html(response.msg)
				}
			})
})
//Show book comments
$('#printbookDialog').on('click','#rankBook',function(){
	$('#printbookDialog').find('.listcomments').show()
})

//Show book comments
$('body').on('click','#viewcomments',function(){
	var barcode=$(this).attr('barcode')
	
	ajaxCall("ctrl/processbook.php",
			{
				method:'viewcomments',
				barcode:barcode
			}).done((response)=>{
				$("#commentsDialog #modal-content").html(response)
				$("#commentsDialog").parent("#overlay").show()
				$("#commentsDialog").slideDown(500)
			})	
})

//Ajax calls function
function ajaxCall(url,data){
	return $.ajax({
				type:'post',
				url:url,
				data:data
			}).fail((error)=>{
				alert('Δοκιμάστε ξανά')
				console.log(error)
			})
}

//show 50 tr results and load more 50tr
var pagelength=2000
var trlength=pagelength-1
var pageIndex=1
var totals=0
var moreResults='<label><span class="linkhover" style="margin-left:20px;">Περισσότερα... </span></label>'

$('#loadmore').click(function(){
	var itemsCount=((pageIndex*pagelength)+pagelength)
	$("#results tr:lt("+itemsCount+")").show()
	totals=$("#results tr").length
	$('#loadmore').html(itemsCount+' από '+totals+' '+moreResults)
	if(itemsCount>=totals){
		$('#loadmore').html('')
		$('#loadmore').prev('#viewAll').remove()
	}
	pageIndex++
})
function showMore(){
	totals=$("#results tr").length
	if(totals>pagelength){
		$('#loadmore').html(pagelength+' από '+totals+' '+moreResults)
		$('#loadmore').before('<label style="float:right;" class="linkhover" id="viewAll""><small>Προβολή όλων</small></label>')
	}
}
$('body').on('click','#viewAll',function(){
	$("#results tr").show()
	$('#loadmore').html('')
	$(this).remove()
})

// END Search limits

function alertsms(alerttext,alertclass,alertclose) {
	if (alertclose) {
		alertclose='<span class="close">&times;</span>'	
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
//clean data to POST
function clean(str){
	return str.replace(/'/g, "").replace(/"/g, '').replace(/>/g, '').replace(/</g, '').trim()
}
function titleCase(str){
	return str.toLowerCase().split(' ').map(function(word){
		return word.replace(word[0],word[0].toUpperCase())
	}).join(' ')
}

var bgcolor=$('input').css('background-color')
function noInput(inputArr){
	var flag=false
	for(val of inputArr){
		if(val.val()==''){
			val.css('background-color','rgb(240, 204, 230)')
			flag=true
		}else{
			val.css('background-color',bgcolor)
		}
	}
	return flag	
}
//Print in New window specific element
function printElem(elem){
	var prtContent = $(elem).html()
	var WinPrint = window.open('', '', 'left=0,top=0,width=800,height=900,toolbar=0,scrollbars=0,status=0')
	WinPrint.document.write(prtContent)
	WinPrint.document.close()
	WinPrint.focus()
	WinPrint.print()
	WinPrint.close()
}
//Copy Book Link 
$('body').on('click','#copyLink',function(){
	let link=$(this).attr('link')
	copyToClip(link)
})
//Copy to clipboard
function copyToClip(str) {
    let el = $('<textarea>')
    el.css('position','absolute').css('left','-9999px')
    $('body').append(el)
    el.val(str).select()
    document.execCommand("copy");
  }

//Modals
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
$(document).on('click','#reset-modal',function(){
	$('#overlay input').val('')
	$('#overlay textarea').val('')
})

//Autocomplete fields
$("#searchBook #seektitle").autocomplete({
	source: "ctrl/titles.php",
	minLength:2
})
$("#searchBook #seekauthor").autocomplete({
	source: "ctrl/authors.php",
	minLength:2
})
$("#searchBook #seekpublisher").autocomplete({
	source: "ctrl/publishers.php",
	minLength:2
})
$("#searchUser #seeklname").autocomplete({
	source: "ctrl/lastnames.php",
	minLength:2
})
$("#searchLoan #seeklfname").autocomplete({
	source: "ctrl/lastnames.php",
	minLength:2
})

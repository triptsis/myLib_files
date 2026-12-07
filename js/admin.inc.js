const crossdomain='<?php echo CLOUD_DOMAIN; ?>'

//myLibNews from cloud only for admin page
var title='<?php echo $title; ?>'
if(title=='admin'){
	$.ajax({
		type: 'POST',
		url: crossdomain+'/pages/cloudbook.php',
		crossDomain: true,
		data: {
			method:'mylibNews'									
		}
	}).done(response=>{
			$('#mylibNews').append(response)
	}).fail(()=> {
		$('#mylibNews').html(alertsms('Αδυναμία σύνδεσης με το <i class="fa fa-cloud-download"></i> openLib Cloud','alert'))
	})
}	 
///////BOOK dialog
	//Barcode check if is Number or exists 
	bookD.on('change','#barcode',function () {
		var barcodeonchange={
			method:"onchange",
			barcodeonchange:Number($(this).val())	
		}
		ajaxCall('ctrl/Book.ctrl.php',barcodeonchange)
				.done((response)=>{
					if(response.trim()!="free barcode"){		
						bookD.find("#newbookerror").html("")
						bookD.find("#newbookerror").html(response)
						bookD.find("#barcode").val("")		  	
					}else{
						bookD.find("#newbookerror").html("")
					}
				})
	})
	//Category proposals 
	bookD.on('change',"#category2",function(){
		if($(this).val()==""){
			bookD.find("#category").val("")
			bookD.find("#cat_number").val("")
		}else{
			bookD.find("#category").val(bookD.find("#category2 option:selected").text().split("] ").pop())
			bookD.find("#cat_number").val($(this).val())
		}
	})
	
	// Change Order By catNumber
	var orderCatNum=0
	bookD.on('click',"#orderCatNum",function(){
		if(orderCatNum==0){
			ajaxCall("ctrl/Book.ctrl.php",{method:'bookCategories2'})
					.done((response)=>{
							bookD.find("#category2").html(response)
							orderCatNum=1
					})
		}else{
			ajaxCall("ctrl/Book.ctrl.php",{method:'bookCategories'})
					.done((response)=>{
							bookD.find("#category2").html(response)
							orderCatNum=0
					})
		} 
	})

	//New empty Barcode
	bookD.on('click', "#emptyBarcode",function(){
		ajaxCall("./ctrl/Book.ctrl.php",{
			method:"emptyBarcode"
		})
		.done((response)=>{
			console.log(response)
			bookD.find('#barcode').val(Number(response))
		})
	})

	var biblionetImg='' //to get CoverImage from biblionet in cloud
	
	//Insert Book
	$('#insertBook-modal').click(function(){
		var inputArr=[bookD.find('#barcode'), bookD.find('#title'), bookD.find('#author'), bookD.find('#publisher'), bookD.find('#category'), bookD.find('#cat_number'), bookD.find('#author_letters')]
		if(noInput(inputArr)){
			bookD.find('#newbookerror').html(alertsms('Παρακαλώ συμπληρώστε τα υποχρωτικά πεδία','alert'))
			return		
		}else {
			$(this).prop("disabled",true) 
			var databook={
				method:bookD.find('#flag').val(),
				barcode:Number(clean(bookD.find('#barcode').val())),
				isbn:clean(bookD.find('#isbn').val()).replace(/-/g,''),
				title:clean(bookD.find('#title').val()),
				author:clean(bookD.find('#author').val()),
				publisher:clean(bookD.find('#publisher').val()),
				category:clean(bookD.find('#category').val()),
				cat_number:clean(bookD.find('#cat_number').val()),
				author_letters:clean(bookD.find('#author_letters').val()).toUpperCase(),
				subtitle:clean(bookD.find('#subtitle').val()),
				language:clean(bookD.find('#language').val()),
				title_prototype:clean(bookD.find('#title_prototype').val()),
				pages:clean(bookD.find('#pages').val()),
				year_publish:clean(bookD.find('#year_publish').val()),
				origin:clean(bookD.find('#origin').val()),
				copyrights:bookD.find('#copyrights').val().replace(/\r?\n/g, '<br>').replace(/'/g,''),
				info:bookD.find('#info').val().replace(/\r?\n/g, '<br>').replace(/'/g,''),
				place:clean(bookD.find('#place').val()),
				keywords:clean(bookD.find('#keywords').val()),
				extras:clean(bookD.find('#extras').val()),
				loan:clean(bookD.find('#loan').val()),
				biblionetImg:biblionetImg,
				school:'<?php echo APP_SCHOOLID; ?>' 
			}
			//Ajax save book
			$.ajax({
				type:'post',
				url:'ctrl2/saveBook.ctrl.php',
				data:databook
			}).done((response)=>{
					$(".modal, #overlay").hide()
					$('#results').html(response)
					$('#loadmore, #viewAll').html('')
					$('#insertBook-modal').prop("disabled",false)
					pageIndex=1
					//Not saved
					if(response.trim().slice(-5)=='NOBOOK'){
						//Book NOT saved
						bookD.find("#newbookerror").html(response)
						$('#insertBook-modal').prop("disabled",false)
						return
					}
					//ajax insert book in cloud
					$.ajax({
						type: 'POST',
						url: crossdomain+'/pages/cloudbook.php',
						crossDomain: true,
						data: databook
					}).fail(()=>{
						$('#sms').html(alertsms('Αδύνατη η ενημέρωση του νέφους openLib','alert',true))
					})
					//End ajax book to cloud					
			}).fail((error)=>{
				alert('Δοκιμάστε ξανά')
				$('#insertBook-modal').prop("disabled",false)
				bookD.find("#barcode").val("")
				console.log(error)
			})
		}
	})  ////END BOOK DIALOG

	// EDIT BOOK
	$('#results, #printbookDialog').on('click','#editbook',function(){
		$(".modal, #overlay").hide()
		ajaxCall("ctrl/Book.ctrl.php",{
					method:'bookdialog',
					barcode:$(this).attr('editbarcode')		
				}).done((response)=>{
					console.log(response)
					openBookDialog(JSON.parse(response), 'updatebook')
				})
	})
	//COPY BOOK
	$('#results').on('click','#copybook',function(){
		ajaxCall("ctrl/Book.ctrl.php",{
					method:'bookdialog',
					barcode:$(this).attr('editbarcode')		
				}).done((response)=>{
					console.log(response)
					openBookDialog(JSON.parse(response), 'copybook')
				})
	})
	//NEW BOOK
	$('#newbook').click(function(){
		$('#insertBook-modal').prop("disabled",false)
		openBookDialog()
	})
	//OPEN BOOK Dialog and load proposal list of categories
	function openBookDialog(book, type){
		biblionetImg=''
		console.log(book, type, biblionetImg)
		bookD.find('#barcode').prop("disabled",false)
		bookD.find('#newbookerror').html('')
		bookD.find('input').css('background-color',bgcolor)

		//null values, get keys of book obj
		if(book!=null){
			let keys = Object.keys(book)
			for (let i = 0; i < keys.length; i++) {
				if(book[keys[i]]===null){
					book[keys[i]]=''
				}
			}
		}
		//check if update or copy book
		if(type!=null){
			//fill bookDialog input values
			bookD.find('#flag').val(type)
			if(type==='updatebook'){
				bookD.find('#barcode').val(book.barcode)
				bookD.find('#barcode').prop("disabled",true)
			}else{
				bookD.find('#barcode').val('')
			}
			bookD.find('#isbn').val(book.isbn)
			bookD.find('#title').val(book.title)
			bookD.find('#author').val(book.author)
			bookD.find('#publisher').val(book.publisher)
			bookD.find('#category').val(book.category)
			bookD.find('#cat_number').val(book.cat_number)
			bookD.find('#author_letters').val(book.author_letters)
			bookD.find('#subtitle').val(book.subtitle)
			bookD.find('#language').val(book.language)
			bookD.find('#title_prototype').val(book.title_prototype)
			bookD.find('#pages').val(book.pages)
			bookD.find('#year_publish').val(book.year_publish)
			bookD.find('#origin').val(book.origin)
			bookD.find('#copyrights').val(book.copyrights.replace(/<br>/g, ''))
			bookD.find('#info').val(book.info)
			bookD.find('#place').val(book.place)
			bookD.find('#keywords').val(book.keywords)
			bookD.find('#extras').val(book.extras)
			bookD.find('#loan').val(book.loan)
		}else{
			bookD.find('input').val('')
			bookD.find('#copyrights').val('')
			bookD.find('#info').val('')
			bookD.find('#loan').val('free')
			bookD.find('#flag').val('newbook')
			bookD.find('#year_publish').val('0000')
			bookD.find('#pages').val(0)
			bookD.find('#language').val('Ελληνικά')
			bookD.find('#origin').val('Δωρεά')
		}
		
		bookD.parent("#overlay").show()
		bookD.slideDown(500)
		$('#insertBook-modal').prop("disabled",false) //enable insert button

		//Load book categories
		ajaxCall("ctrl/Book.ctrl.php",{method:'bookCategories'})
				.done((response)=>{
					bookD.find('#category2').html(response)
				})
	}
	//END OPEN BOOK Dialog
	
	//FEATURED BOOK
	$('#results').on('click','#featured',function(){
		var like=$(this)
		var barcode=$(this).attr('featuredbarcode')
		if($(this).css('color') == 'rgb(0, 0, 255)'){
			var featured='yes'
		}else{
			var featured='no'	
		}
		
		ajaxCall("ctrl/Book.ctrl.php",{
					method:'featured',
					barcode:barcode,
					featured:featured		
				}).done((response)=>{
					if(response.trim()=='yes'){
						if(featured=='no'){
							$('#sms').html(alertsms('Το βιβλίο ('+barcode+') προστέθηκε στις προτάσεις','success'))	
							$(like).css('color','rgb(0, 0, 255)').attr('title','Προτεινόμενο')

						}else{
							$('#sms').html(alertsms('Το βιβλίο ('+barcode+') αφαιρέθηκε από τις προτάσεις','warning'))	
							$(like).css('color','').attr('title','Μη Προτεινόμενο')
						}
					}else{
						$('#sms').html(alertsms('Το βιβλίο ('+barcode+') δεν προστέθηκε/αφαιρέθηκε από τις προτάσεις','alert'))
					}
				})
	})

	//load BOOK COVER
	var loadbookimg=''
	$('#results').on('click','#loadbookimg',function(){
		var loadbarcode=$(this).attr('loadbarcode')
		loadbookimg=$(this).attr('loadbookimg')
		var loadtitle=$(this).attr('loadtitle')
		$("#loadDialog").parent("#overlay").show()
		$("#loadDialog").slideDown(500)
		$('#loadbarcode').val(loadbarcode)
		$('#spanloadbookimg').html(`<img src="${loadbookimg}" width=160 height=230 onerror="this.src='./images/default.png'">`)
		$('#h3loadbarcode').text(`${loadtitle} (${loadbarcode})`)
		$('#loadmore').html('')
		pageIndex=1
	})
	//upload cover on change
	$('#loadDialog #upload').change(function(){
		let fileUpload=document.querySelector('#loadDialog #upload').files[0]
		if(fileUpload!=null){
			$('#loadDialog #filename').html(fileUpload.name)

			let fileReader = new FileReader()
			fileReader.onload = function(e){ 
				$('#spanloadbookimg').html(`<img src="${e.target.result}" width=160 height=230 onerror="this.src='./images/default.png'">`)
			  }
			fileReader.readAsDataURL(fileUpload)
		}else{
			$('#loadDialog #filename').html('')
			$('#spanloadbookimg').html(`<img src="${loadbookimg}" width=160 height=230 onerror="this.src='./images/default.png'">`)
		}
		
	})
	
	//history Book Dialog
	$('#results').on('click','#historybook',function(){
		ajaxCall("ctrl/processbook.php",{
					method:'searchbook',
					seekbarcode:$(this).attr('barcode'),
					seekoperator:'mybooks'		
				}).done((response)=>{
					$('#historyDialog #modal-content').html(response)	
					$("#historyDialog").parent("#overlay").show()
					$("#historyDialog").slideDown(500)
				})
	})

	//DELETE book 
	$('#results').on('click','#deletebook',function(){
		var deleteconfirm=confirm("Θέλετε να διαγράψετε το βιβλίο με barcode="+$(this).attr('deletebarcode')+";")
		if (deleteconfirm==true){
			deletedata={
				method:'deletebook',
				deletebarcode:$(this).attr('deletebarcode'),
				deletebookimg:$(this).attr('deletebookimg'),
				school:'<?php echo APP_SCHOOLID; ?>'  
			}
			//Ajax to delete
			ajaxCall("ctrl/Book.ctrl.php",deletedata)
					.done((response)=>{
						$('#results').html(response)
						//ajax to delete for cloud
						$.ajax({
							type: 'POST',
							url: crossdomain+'/pages/cloudbook.php',
							crossDomain: true,
							data: deletedata
						}).fail(()=>{
							$('#sms').html(alertsms('Αδύνατη η ενημέρωση του νέφους openLib','alert',true))
						})
					})	
		}
	})//end delete book		

//return book dialog
$('#returnbookDialog #returnbutton').click(function(){
	var barcode=clean($('#returnbarcode').val())
	if(barcode==''){
		$('#returnresult').html(alertsms('Συμπληρώστε Barcode βιβλίου','alert'))
		return
	}

	ajaxCall("ctrl/Book.ctrl.php",{
				method:'returnbook',
				barcode:barcode		
			}).done((response)=>{
				$('#returnbarcode').val('')
				$('#returnresult').html(response)
			})
})

$('#returnbookDialog #returnbarcode').focus(function(){
	$('#returnresult').html('')							
})

$("#returnbookDialog #returnbarcode").change(function(){
	ajaxCall("ctrl/processloan.php",{
				method:"onchange",
				barcodechange:$(this).val()		
			}).done((response)=>{
				if(response==''){
					$("#returnbookDialog #returnbarcode").val('')
					response='<span style="color:red">Λάθος Barcode</span>'
				}
				$("#returnbookDialog #returntitle").html(response)
			})
})

$('#returnbook').click(function(){
	$("#returnbookDialog").parent("#overlay").show()
	$("#returnbookDialog").slideDown(500)
}) 
//Publish Rate
$('.infoalert').on('click','#publishRate',function(){
	let rate=$(this)
    var rateid=$(this).attr('rateid')
    var publishconfirm=confirm("Θέλετε να δημοσιεύσετε την αξιολόγηση με rateid="+rateid+";")
    if (publishconfirm){
		ajaxCall("ctrl/Book.ctrl.php",{
					method:'publishRate',
					rateid:rateid
				}).done((response)=>{
					response=JSON.parse(response)
					if(response.status){
						$('#sms').html(response.msg)
						$(rate).closest('.infoalert').remove()
						$('#ratesForPublish span').text($('.main .infoalert').length)
					}else{
						$('#sms').html(response.msg)
					}
				})
    }
})
//Delete Rate
$('.infoalert, #commentsDialog').on('click','#deleteRate',function(){
	let rate=$(this)
	var rateid=$(this).attr('rateid')
	var deleteconfirm=confirm("Θέλετε να διαγράψετε την αξιολόγηση με rateid="+rateid+";")
    if (deleteconfirm){
		ajaxCall("ctrl/Book.ctrl.php",{
					method:'deleteRate',
					rateid:rateid
				}).done((response)=>{
					response=JSON.parse(response)
					if(response.status){
						$('#sms').html(response.msg)
						$(rate).closest('.infoalert').remove()
						$('#ratesForPublish span').text($('.main .infoalert').length)
						$(".modal, #overlay").hide()
					}else{
						$('#sms').html(response.msg)
					}			
				})  	
    }
})

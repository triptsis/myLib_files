var cloudbook=[] //keep books data from cloud
var biblionet=null
var username=''
var password=''
$('#menucloud').addClass('menuover')

//stats from cloud
$.ajax({
	type: 'POST',
	url: crossdomain+'/pages/cloudbook.php',
	crossDomain: true,
	data: {
		method:'cloudstats'									
	}
}).done((response)=>{
	response=JSON.parse(response)
	$('.cloudstats').html(`<label>Σύνολο βιβλίων</label> <span class="badge" style="margin-right:20px;">${response.stats[0]+response.stats[1]}</span>
	<label>Βιβλιοθήκες</label> <span class="badge" style="margin-right:20px;">${response.stats[1]}</span>
	<label><span style="font-family: Chewy;font-weight: normal;font-size: 20px;">openLib</span> </label> <span class="badge">${response.stats[0]}</span>
	<label><span style="font-family: Chewy;font-weight: normal;font-size: 20px;margin-left:20px;">Σύνδεση με βιβλιοnet</span></label>`)

	username=response.username
	password=response.password
}).fail(()=>{
	$('.cloudstats').html(alertsms('Αδυναμία σύνδεσης με το <i class="fa fa-cloud-download"></i> openLib Cloud','alert'))
})

//cloud search
function callToCloud(term){
	$.ajax({
		type:"POST",
		url: crossdomain+'/pages/cloudbook.php',
		crossDomain: true,
		data:{
			method:'JSONquickSearch',
			term:term	
		}
	}).done((response)=>{
		pageIndex=1   
		$('#results').html("")
		$('#loadmore').html('')
		if(response!=''){
			response=JSON.parse(response)
			cloudbook=response

			if(biblionet!=null){
				cloudbook.unshift(biblionet)							
			}
			console.log(cloudbook)
			$('#results').html(cloudTable(cloudbook,term))
		}

		$("#results tr:gt("+trlength+")").hide()
		showMore()
	}).fail(()=>{
		$('.cloudstats').html(alertsms('Αδυναμία σύνδεσης με το <i class="fa fa-cloud-download"></i> openLib Cloud','alert'))
	})
}


	//Quick Search Book in Cloud
	$('#cloudterm').keypress(function(e) {
		if(e.which == 13) {
			let term=clean($('#cloudterm').val())

			$('#results').html('')
			cloudbook=[]
			biblionet=null
			$('body #viewAll').remove()

			if(hitsCounter==0){
				var startTime=new Date()
				firstHit=startTime.getTime()
			}
			hitsCounter+=1
			
			var hits = new Date()
			hitNow=hits.getTime()
			timediff=hitNow-firstHit
	
			if(hitsCounter>5 && timediff<3000){
				$('#results').html(alertsms("Δεν επιτρέπεται αναζήτηση","alert"))
				$('#cloudterm').remove()
				return
			}
			if(term=='' || term.length<5){
				$('#results').html(alertsms("Μικρό κριτήριο αναζήτησης","alert"))
				return
			}
			//call to openLib cloud
			callToCloud(term)

			//biblionet search if is isbn
			if(term[0]=='9'){
				
				let biblionetBook=[]
				let ddc=[]
				let copyrights=[]

				$.ajax({
					type: 'POST',
					url: 'https://biblionet.gr/webservice/get_title',
					crossDomain: true,
					data: {
						username: username,
						password: password,
						isbn:term
					}
				}).done((response)=>{
					if(Array.isArray(response)){
						biblionetBook=response[0][0]

						//search for caregory
						$.ajax({
							type: 'POST',
							url: 'https://biblionet.gr/webservice/get_title_subject',
							crossDomain: true,
							data: {
								username: username,
								password: password, 
								title:biblionetBook.TitlesID
							}
						}).done((response)=>{
							ddc=response[0][0]
							
							//Search for copyrights
							$.ajax({
								type: 'POST',
								url: 'https://biblionet.gr/webservice/get_contributors',
								crossDomain: true,
								data: {
									username: username,
									password: password, 
									title:biblionetBook.TitlesID
								}
							}).done((response)=>{
								copyrights=response[0]
								
								let copyrightsArr=[]
								for(val of copyrights){
									copyrightsArr.push(`${val.ContributorType}: ${val.ContributorFullName}`)
								}

								//fill biblionet object
								biblionet={
									CoverImage:biblionetBook.CoverImage,
									barcode:biblionetBook.TitlesID,
									isbn:biblionetBook.ISBN.replace(/-/g,''),
									title:biblionetBook.Title,
									subtitle:biblionetBook.Subtitle,
									author:biblionetBook.Writer,
									publisher:biblionetBook.Publisher,
									year_publish:biblionetBook.FirstPublishDate.substr(0,4),
									language:biblionetBook.Language,
									title_prototype:biblionetBook.OriginalTitle,
									pages:biblionetBook.PageNo,
									copyrights:copyrightsArr.join(', '),
									info:biblionetBook.Summary,
									category:ddc.SubjectTitle,
									cat_number:ddc.SubjectDDC,
									author_letters:biblionetBook.Writer.substr(0,3),
									keywords:'',
									extras:'',
									school:'0',
									schoolname:'openLib - βιβλιοnet',
									color:'rgba(79,7,37,.8)',
									schoolurl:'https://biblionet.gr/titleinfo/?titleid='+biblionetBook.TitlesID
								}
								//push biblionet object to cloudbook array
								cloudbook.unshift(biblionet)
								console.log(cloudbook)								
								$('#results').html(cloudTable(cloudbook,term))
								
							})//end copyrights call
						})//end category call
					}//if Δεν υπάρχουν αποτελέσματα
				})//end biblionet ajax call
			}//if isbn term
		}//if press enter (13)
	})
	
	//Ask book dialog
	$('#results').on('click','#insertbook',function(){
		var index=$(this).attr('bookid')
		$('#insertBook-modal').prop("disabled",false)
		openBookDialog()
		bookDialog(index) 
	})
	
	function cloudTable(data, term){
		if(data.length==0){
			return `<p style="padding-left:15px;margin-top:15px;">Αποτέλεσμα αναζήτησης για <i>"${term}"</i> : <span class=badge> ${data.length} </span> βιβλία</p>`
		}
		var output=''
		if(data.length==1000){
			var limit=' <label><small>* μέγιστο όριο αναζήτησης</small></label>'
		}else{
			var limit=''
		}
		output+=`<p style="padding-left:15px;margin-top:15px;">Αποτέλεσμα αναζήτησης για <i>"${term}"</i> : <span class=badge> ${data.length} </span> βιβλία ${limit}</p>`
		output+=alertsms("Πρώτα αποθηκεύστε το εξώφυλλο του βιβλίου (δεξί κλικ), μετά την επιτυχή εισαγωγή του βιβλίου, ανεβάστε το εξώφυλλο.","infoalert")
		output+='<table class="noborder">'
		var index=0
			for(val of data) {
				var img=''
				if(val.school>0){
					img=`<img src="${val.schoolurl}/${val.cover}" id="viewBookCloud" bookid="${index}" style="cursor:pointer;" alt="Μη διαθέσιμο εξώφυλλο" onerror="this.src='images/default.png'">`
				}else{
					//biblionet or openlib
					if(val.CoverImage===undefined){
						if(val.cover!=''){
							img=`<img src="https://biblionet.gr${val.cover}" id="viewBookCloud" bookid="${index}" style="cursor:pointer;" width=90 height=120 onerror="this.src='images/default.png'">`
						}else{
							img=`<span>openLib<br>cloud</span>`
						}
					}else{
						img=`<img src="https://biblionet.gr${val.CoverImage}" id="viewBookCloud" bookid="${index}" style="cursor:pointer;" width=90 height=120 onerror="this.src='images/default.png'">`
					}
				}
				output+= `<tr><td id="cloudSlide">${img}</td>
				<td class="first_cell" style="width:40%;"><label>Βιβλιοθήκη:</label> <a class="linkhover" href="${val.schoolurl}" target="_blank" style="color:${val.color};font-weight:bold;">${val.schoolname}</a><br>
				<label>ISBN</label>: ${val.isbn}<br><label>Ταξ Αρ</label>: [${val.cat_number}] ${val.category}
				<div class="icons"><i class="fa fa-plus linkhover" id="insertbook" bookid="${index}" title="Εισαγωγή"></i></div></td>
				<td style="width:60%;"><span style="color:red;font-weight:bold;font-size:17px;" id="viewBookCloud" bookid="${index}"><span class="linkhover">${val.title}</span></span> (${val.author})
				<br>${val.subtitle}<br><label>Εκδόσεις</label>: ${val.publisher} ${val.year_publish} <label>Σελ</label>: ${val.pages}</td></tr>`
				index+=1;
			}
		
		output+='</table>'
		return output
	}

	//fill bookDialog fields with JSON cloudbook
	function bookDialog(index){
		bookD.find('#isbn').val(cloudbook[index].isbn)
		bookD.find('#title').val(cloudbook[index].title)
		bookD.find('#author').val(cloudbook[index].author)
		bookD.find('#publisher').val(cloudbook[index].publisher)
		bookD.find('#category').val(cloudbook[index].category)
		bookD.find('#cat_number').val(cloudbook[index].cat_number)
		bookD.find('#author_letters').val(cloudbook[index].author_letters)
		bookD.find('#subtitle').val(cloudbook[index].subtitle)
		bookD.find('#title_prototype').val(cloudbook[index].title_prototype)
		bookD.find('#pages').val(cloudbook[index].pages)
		bookD.find('#year_publish').val(cloudbook[index].year_publish)
		bookD.find('#language').val(cloudbook[index].language)
		bookD.find('#copyrights').val(cloudbook[index].copyrights)
		bookD.find('#info').val(cloudbook[index].info)
		bookD.find('#keywords').val(cloudbook[index].keywords)
		bookD.find('#extras').val(cloudbook[index].extras)

		let bookDetails={}
		biblionetImg=''
		//if is books from openlib or biblionet
		if(cloudbook[index].school==0){
			bookD.find('#biblionet').attr('href','https://biblionet.gr/titleinfo/?titleid='+cloudbook[index].barcode)
			//biblionet cover img url
			if(cloudbook[index].CoverImage!=undefined){
				biblionetImg=`@http://biblionet.gr${cloudbook[index].CoverImage}@${cloudbook[index].CoverImage}`
				console.log(biblionetImg)
			}else{
				//get category, ddc from biblionet
				if(cloudbook[index].category=='' && cloudbook[index].cat_number==''){
					//search for caregory
					$.ajax({
						type: 'POST',
						url: 'https://biblionet.gr/webservice/get_title_subject',
						crossDomain: true,
						data: {
							username: username,
							password: password, 
							title:cloudbook[index].barcode
						}
					}).done((response)=>{
						bookD.find('#category').val(response[0][0].SubjectTitle)
						bookD.find('#cat_number').val(response[0][0].SubjectDDC)
					})
				}
				//Search for book details
				$.ajax({
					type: 'POST',
					url: 'https://biblionet.gr/webservice/get_title',
					crossDomain: true,
					data: {
						username: username,
						password: password, 
						title:cloudbook[index].barcode
					}
				}).done((response)=>{
					bookDetails=response[0][0]
					bookD.find('#info').jqteVal(bookDetails.Summary)
					//biblionet or school library cover img url
					biblionetImg=`@http://biblionet.gr${bookDetails.CoverImage}@${bookDetails.CoverImage}`
					console.log(biblionetImg)
				})	
				//Search for copyrights
				$.ajax({
					type: 'POST',
					url: 'https://biblionet.gr/webservice/get_contributors',
					crossDomain: true,
					data: {
						username: username,
						password: password, 
						title:cloudbook[index].barcode
					}
				}).done((response)=>{
					let copysArr=[]
					for(val of response[0]){
						copysArr.push(`${val.ContributorType}: ${val.ContributorFullName}`)
					}
					bookD.find('#copyrights').val(copysArr.join(', '))
				})
			}
		}else{
			bookD.find('#biblionet').attr('href','https://biblionet.gr')
			if(cloudbook[index].cover!=''){
				biblionetImg=`@${cloudbook[index].schoolurl}/covers.php?barcode=${cloudbook[index].barcode}@${cloudbook[index].cover}`	
			}
			console.log(biblionetImg)
		}
		
	}


	//preview book from cloud
	$('#viewbook-modal').click(function(){
		$("#viewbookDialog #modal-content").printThis({
			importStyle: true,
			header: "<h3>ΣΤΟΙΧΕΙΑ ΒΙΒΛΙΟΥ</h3>"				
		})
		$(".modal, #overlay").hide()
	})
	$('#results').on('click','#viewBookCloud',function(){
		var index=$(this).attr('bookid')
		var src=''
		if(cloudbook[index].CoverImage!=undefined){
			src=`https://biblionet.gr${cloudbook[index].CoverImage}`
		}else{
			if(cloudbook[index].cover!=''){
				if(cloudbook[index].school>0){
					src=`${cloudbook[index].schoolurl}/${cloudbook[index].cover}`
				}else{
					src=`https://biblionet.gr${cloudbook[index].cover}`
				}
			}
		}	  
		var view=`<table class="noborder"><tr><th colspan=2>OpenLib Cloud</th></tr>
		<tr><td rowspan=16><img src="${src}" onerror="this.src='images/default.png'"></td><td><label>Βιβλιοθήκη:</label> <span style="color:${cloudbook[index].color};font-weight:bold;">${cloudbook[index].schoolname}</span></td></tr>
		<tr><td><label>ISBN:</label> ${cloudbook[index].isbn}</td></tr>
		<tr><td><label>Τιτλός:</label> ${cloudbook[index].title}</td></tr><tr><td><label>Συγγραφέας:</label> ${cloudbook[index].author.replace('<mrkd>','').replace('</mrkd>','')}</td></tr>
		<tr><td><label>Εκδόσεις:</label> ${cloudbook[index].publisher}</td></tr><tr><td><label>Χρονιά Έκδοσης:</label> ${cloudbook[index].year_publish}</td></tr>
		<tr><td><label>Θεμ. Κατ.:</label> ${cloudbook[index].category}</td></tr><tr><td><label>Ταξ. Αρ.:</label> <span>${cloudbook[index].cat_number} ${cloudbook[index].author_letters}</span></td></tr>
		<tr><td><label>Δεύτερος Τίτλος:</label> ${cloudbook[index].subtitle}</td></tr><tr><td><label>Τίτλος Πρωτοτύπου:</label> ${cloudbook[index].title_prototype}</td></tr>
		<tr><td><label>Γλώσσα Βιβλίου:</label> ${cloudbook[index].language}</td></tr><tr><td><label>Σελίδες:</label> ${cloudbook[index].pages}</td></tr>
		<tr><td><label>Λοιποί συντελεστές:</label> ${cloudbook[index].copyrights}</td></tr><tr><td><label>Περιγραφή:</label> <span style="font-weight:normal;">${cloudbook[index].info}</span></td></tr>
		<tr><td><label>Λέξεις κλειδιά</label>: <i>${cloudbook[index].keywords}</i></td></tr><tr><td><label>Συνοδ. Υλικό</label>: ${cloudbook[index].extras}</td></tr></table>`

		$('#viewbookDialog #modal-content').html(view)
		$("#viewbookDialog").parent("#overlay").show()
		$("#viewbookDialog").slideDown(500)
	})

//autocomplete
$("#seekauthor").autocomplete({
	source: crossdomain+"/pages/authors.php",
	minLength:4,
	crossDomain: true,
})
$("#seekpublisher").autocomplete({
	source: crossdomain+"/pages/publishers.php",
	minLength:4,
	crossDomain: true,
})
$("#seekcategory").autocomplete({
	source: crossdomain+"/pages/categorys.php",
	minLength:4,
	crossDomain: true,
})


$('[tittle]').tooltip() 
//Get domains folder
const domain='<?php echo APP_DOMAIN; ?>'
//admin flag
const adminFlag="<?php echo (isset($_SESSION['library_admin']))?'admin':''; ?>"
//book, loan, user Dialogs holders
const bookD=$('#bookDialog')
const loanD=$('#loanDialog')
const userD=$('#userDialog')
const memberD=$('#memberDialog')

//Admin menu
$('#booksstats').click(function(){
	window.location.href="books"
})
$('#usersstats').click(function(){
	window.location.href="users"
})
$('#loansstats').click(function(){
	window.location.href="loans"
})
$('#loansstats2').click(function(){
	window.location.href="stats"
})

//printmenu Newsletter page
$('#menunewsletter').click(function(){
	$("#smsNewsletter").html('')
	$('#letterList,#msgNewsletter,#subjectNewsletter').val('')
	$('#newsletterDialog').parent("#overlay").show()
	$('#newsletterDialog').slideDown(500)
})
	
//top Btn
$('#topBtn').hide()
window.onscroll = function() {
	if (document.body.scrollTop > 30 || document.documentElement.scrollTop > 30) {
		$('#topBtn').css('display','inline-block')
	} else {
		$('#topBtn').hide()
	}
}

// When the user clicks on the button, scroll to the top of the document
$('#topBtn').click(function(){
	document.body.scrollTop = 0; // For Safari
	document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
})

//Hide modals overlay
$(".modal, #overlay").hide() 

//print results list of books
$('body').on('click','#printlist',function(){
	$(this).parent().next('table').printThis({
		importStyle: true			
	})
})

//logout
$('#menulogout').click(function(){		
	ajaxCall("ctrl/log.php",{logout:1})
		.done((response)=>{
		if (response.trim()=='logout') {
			window.location.href=domain
		}
	})
}) //end logout	

//preloader image
$('.spinner').hide()
$(document).ajaxStart(function(){
	$('.spinner').show()
})
$(document).ajaxStop(function(){
	$('.spinner').hide()
})

//3 bars options click toggle icons
$('#results, #loanresults').on('click','#options',function(){
	$(this).prev('span').toggle('4000')
})


var hitsCounter=0
var timediff=0
var hitNow=0
//Quick Search Book
$('#term').keypress(function(e) {
	if(e.which == 13) {
		if(hitsCounter==0){
			var startTime=new Date()
			firstHit=startTime.getTime()
		}
		hitsCounter+=1
		
		var hits = new Date()
		hitNow=hits.getTime()
		timediff=hitNow-firstHit

		if(hitsCounter>10 && timediff<3000){
			$('#results').html(alertsms("Δεν επιτρέπεται αναζήτηση","alert"))
			$('#term').remove()
			return
		}
		if($('#term').val()==''){
			$('#results').html(alertsms("Μικρό κριτήριο αναζήτησης","alert"))
			return
		}
		var term=clean($('#term').val())
		
		ajaxCall("ctrl/processbook.php",
			{
				method:'quickSearch',
				term:term
			}).done((response)=>{
				pageIndex=1   
				$('#results').html("")
				$('#loadmore, #viewAll').html('')
				$('#results').html(response)	
				$("#results tr:gt("+trlength+")").hide()
				showMore()
			})
	}
})

//search for Author
$('#results').on('click','#searchForAuthor',function(){
	let term=$(this).text()
	ajaxCall("ctrl/processbook.php",
		{
			method:'quickSearch',
			term:term
		}).done((response)=>{
			pageIndex=1   
			$('#results').html("")
			$('#loadmore, #viewAll').html('')
			$('#results').html(response)	
			$("#results tr:gt("+trlength+")").hide()
			showMore()
		})
})
//search for Publisher
$('#results').on('click','#searchForPublisher',function(){
	let term=$(this).html()
	ajaxCall("ctrl/processbook.php",
		{
			method:'quickSearch',
			term:term
		}).done((response)=>{
			pageIndex=1   
			$('#results').html("")
			$('#loadmore, #viewAll').html('')
			$('#results').html(response)	
			$("#results tr:gt("+trlength+")").hide()
			showMore()
		})
})

//featured System
	$( ".featured" ).load( "pages/featured.php" )
	setInterval(function(){
		$( ".featured" ).load( "pages/featured.php" )
	},360000)
 //end featured System
	
//print book button
$('#printbook-modal').click(function(){
	$("#printbookDialog #previebook").printThis({
		importStyle: true			
	})
	$(".modal, #overlay").hide()
})

//Book view function
function bookView(view){
	let html=''
	//loan status color
	let loancolor=''
	if(view.book.loan=='free'){
		loancolor=`<span style="color:green;font-weight:bold;"><i class="fa fa-circle"></i> Διαθέσιμο</span>`
	}else if(view.book.loan=='inloan'){
		loancolor=`<span style="color:red;font-weight:bold;" title="${view.loanEnd}" class="linkhover"><i class="fa fa-circle"></i> Σε Δανεισμό</span>`
	}else{
		loancolor=`<span style="color:blue;font-weight:bold;"><i class="fa fa-circle"></i> Αδύνατος Δανεισμός</span>`
	}
	//img and link
	let src=`${domain}/${view.book.bookimg}`;
	let link=`${domain}?barcode=${view.book.barcode}`
	let editBook=''
	if(adminFlag=='admin'){
		editBook=`<span class="linkhover" id="editbook" editbarcode="${view.book.barcode}" title="Επεξεργασία"><i class="fa fa-pencil"></i> Επεξεργασία</span>`
	}
	//Show five stars
	let totalStars=''
	let listcomments=''

	if(view.comments.length>0){
		let total=0
		listcomments='<div class="listcomments" id="listComments">'
		for(val of view.comments){
			total+=val.star
			let starsStr=''
			for($i=1;$i<=5;$i++){
				if($i<=val.star){
					starsStr+='<i class="fa fa-star star"></i> '
				}else{
					starsStr+='<i class="fa fa-star"></i> '
				}
			}
			listcomments+=`<div class="infoalert" style="font-size:12px;">${val.user} ${starsStr} (${val.created})<p style="font-style:italic;">${val.comment}</p></div>`
		}
		listcomments+='</div>'

		//total stars
		for($i=1;$i<=5;$i++){
			if($i<=total){
				totalStars+='<i class="fa fa-star star"></i> '
			}else{
				totalStars+='<i class="fa fa-star"></i> '
			}
		}
		totalStars+=` <small>(${view.comments.length})</small>`
	}

	//clean \n \r from book info
	// view.book.info =view.book.info.replace(/\n/g,'<br>').replace(/\r/g,'<br>')

	//null values, get keys ob view.book obj
	let keys = Object.keys(view.book)
	for (let i = 0; i < keys.length; i++) {
		if(view.book[keys[i]]===null){
			view.book[keys[i]]=''
		}
	}

	//Second title
	if(view.book.subtitle!=''){
		view.book.subtitle='- '+view.book.subtitle
	}

	//create output
	html+=`<div class="bookview">
			<div class="bookview-flex1">
				<img src="${src}" onerror="this.src='images/default.png'">
				<p id="rankBook" title="Δείτε τις αξιολογήσεις"><a href="#listComments">${totalStars}</a></p>
			</div>
			<div class="bookview-flex2">
				<table class="noborder">
					<tr style="border-bottom:1px solid;"><td style="width:150px;">${loancolor}</td>
					<td>
					<div style="display:flex;flex-wrap: wrap;justify-content: space-evenly;">
						${editBook}
						<span id="copyLink" class="linkhover" link="${link}"><i class="fa fa-link" style="font-weight:bold;"></i> <small>Αντιγραφή συνδέσμου</small></span>
						<span id="addToWish" class="linkhover" barcode="${view.book.barcode}"><i class="fa fa-heart"></i> <small>Προσθήκη στη λίστα μου</small></span>
					</div>
					</td></tr>
					<tr><td><label>ISBN (Barcode):</label></td><td>${view.book.isbn} (${view.book.barcode})</td></tr>
					<tr><td><label>Τίτλος:</label></td><td>${view.book.title} ${view.book.subtitle}</td></tr>
					<tr><td><label>Συγγραφέας:</label></td><td>${view.book.author}</td></tr>
					<tr><td><label>Εκδόσεις:</label></td><td>${view.book.publisher} ${view.book.year_publish}, ${view.book.pages} σελ</td></tr>
					<tr><td><label>Θεματική [Dewey]:</label></td><td>${view.book.category} [${view.book.cat_number}]</td></tr>
					<tr><td><label>Τίτλος πρωτοτύπου:</label></td><td>${view.book.title_prototype}</td></tr>
					<tr><td><label>Ράφι/Συλλογή:</label></td><td>${view.book.place}</td></tr>
					<tr><td><label>Λοιποί συντελεστές:</label></td><td>${view.book.copyrights}</td></tr>
					<tr><td colspan=2><label>Περιγραφή:</label> <br>${view.book.info}</td></tr>
					<tr><td><label>Λέξεις κλειδιά:</label></td><td><i>${view.book.keywords}</i></td></tr>
					<tr><td><label>Είσοδος-Συνοδευτικό:</label></td><td>${view.book.intro_date} ${view.book.origin} ${view.book.extras}</td></tr>
				</table>
			</div>
		</div>
		${listcomments}`
	return html
}

$('body').on('click','#printbook, #slide',function(){
	$('#printbookDialog #addToWishSms').html('')
	$(".modal, #overlay").hide()
	
	ajaxCall('ctrl/processbook.php',
		{
			method:'bookview',
			barcode:$(this).attr('printbarcode')		
		}).done((response)=>{
			console.log(JSON.parse(response))
			let bookview = bookView(JSON.parse(response))
			$("#printbookDialog").find('#previebook').html(bookview)	
			$("#printbookDialog").parent("#overlay").show()
			$("#printbookDialog").slideDown(500)
		})
}) //end print book dialog

//Preview book after GET request
var GETbarcode='<?php if(isset($_GET["barcode"])){echo $_GET["barcode"];}else{echo "";} ?>'
if(GETbarcode!=''){
	ajaxCall('ctrl/processbook.php',
		{
			method:'bookview',
			barcode:GETbarcode		
		}).done((response)=>{
			let bookview = bookView(JSON.parse(response))
			$("#printbookDialog").find('#previebook').html(bookview)	
			$("#printbookDialog").parent("#overlay").show()
			$("#printbookDialog").slideDown(500)
		})
}

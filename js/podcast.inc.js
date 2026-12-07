
$('#toggleMenu').hide()

var adminFlag='<?php echo $adminFlag; ?>'
var trackIndex=0
var audioList=[]
var domain='<?php echo APP_DOMAIN; ?>'
var school='<?php echo APP_SCHOOLID; ?>'
const cloudDomain='<?php echo CLOUD_DOMAIN; ?>'

//sticky top player
$(".player").hide()
$('#hidePlayer').click(function(){
	$(".player").slideUp()
	pause.style.display = 'none';
	play.style.display = 'inline-block';
	play.focus();
	audio.pause();
	$('.soundIcon').hide()
})

//latest podcast
function latestPodcast(){
	$.ajax({
		type:"POST",
		url:cloudDomain+'/pages/cloudpodcast.php',
		crossDomain: true,
		data:{
			method:'latestPodcast'
		}
	}).done((response)=>{
		audioList=JSON.parse(response)
		console.log(audioList)
		createAudioList()
		$('.audioList').prepend(`<p><label>Πρόσφατες αφηγήσεις</label></p>`)
	}).fail(()=>{
		$('#sms').html(`<div class="alert">Αδυναμία σύνδεσης openLib cloud</div>`)
		$('.spinner').hide()
	})
}
latestPodcast()

//category search datalist
function catList(){
	$.ajax({
		type:"POST",
		url:cloudDomain+'/pages/cloudpodcast.php',
		crossDomain: true,
		data:{
			method:'catList'
		}
	}).done((response)=>{
		response=JSON.parse(response)
		console.log(response)
		let list=''
		for(cat of response.list){
			list+=`<option value="${cat.category}">`
		}
		$('#catList').html(list)

		let type=''
		let type2='<option value="">Τύπος Podcast</option>'
		for(cat of response.type){
			type+=`<option value="${cat.isbn}">`
			type2+=`<option value="${cat.isbn}">${cat.isbn}</option>`
		}
		//output podcast type lists
		$('#typeList').html(type)
		$('#podcastType').html(type2)
	})
}
catList()

//allPodcasts
function allPodcasts(){
	$.ajax({
		type:"POST",
		url:cloudDomain+'/pages/cloudpodcast.php',
		crossDomain: true,
		data:{
			method:'allPodcasts'
		}
	}).done((response)=>{
		audioList=JSON.parse(response)
		console.log(audioList)
		createAudioList()
		$('.audioList').prepend(`<p><label>Όλες οι αφηγήσεις</label></p>`)
	}).fail(()=>{
		$('#sms').html(`<div class="alert">Αδυναμία σύνδεσης openLib cloud</div>`) 
	})
} 

$('#allPodcasts').click(function(){
	allPodcasts()
})

//myPodcasts
function myPodcasts(){
	$.ajax({
		type:"POST",
		url:cloudDomain+'/pages/cloudpodcast.php',
		crossDomain: true,
		data:{
			method:'myPodcasts',
			school:school
		}
	}).done((response)=>{
		audioList=JSON.parse(response)
		console.log(audioList)
		createAudioList()
		$('.audioList').prepend(`<p><label>Οι αφηγήσεις μου</label></p>`)
	}).fail(()=>{
		$('#sms').html(`<div class="alert">Αδυναμία σύνδεσης openLib cloud</div>`) 
	})
} 

$('#myPodcasts').click(function(){
	myPodcasts()
})

//Podcast Search
$('#podcastTerm').keypress(function(e) {
	if(e.which == 13) {
		searchPodcast()	
	}
})
$('#searchBtn').click(function(){
	if($('#podcastTerm').val().length==0 && $('#podcastType').val().length>0){
		$.ajax({
			type:"POST",
			url:cloudDomain+'/pages/cloudpodcast.php',
			crossDomain: true,
			data:{
				method:'podcastSearchType',
				podcastType:$('#podcastType').val()
			}
		}).done((response)=>{
			audioList=JSON.parse(response)
			console.log(audioList)
			createAudioList()
		}).fail(()=>{
			$('#sms').html(`<div class="alert">Αδυναμία σύνδεσης openLib cloud</div>`) 
		})
	}else{
		searchPodcast()
	}
})
function searchPodcast(){
	if($('#podcastTerm').val().length>2){
		$.ajax({
			type:"POST",
			url:cloudDomain+'/pages/cloudpodcast.php',
			crossDomain: true,
			data:{
				method:'podcastSearch',
				podcastTerm:$('#podcastTerm').val().replace(/-/g,''),
				podcastType:$('#podcastType').val()
			}
		}).done((response)=>{
			audioList=JSON.parse(response)
			console.log(audioList)
			createAudioList()
		}).fail(()=>{
			$('#sms').html(`<div class="alert">Αδυναμία σύνδεσης openLib cloud</div>`) 
		})
	}else{
		$('.audioList').html('<div class="alert">Μικρός όρος αναζήτησης <3 χαρακτήρες</div>')
	}
}

//Podcast Delete
$(".audioList").on('click','#podcastDelete',function(){
	if(confirm('Επιβεβαιώστε τη διαγραφή του Podcast')){
		let index=$(this).attr('trackIndex')
		let id=audioList[index].id
		let src=audioList[index].src
		let school=audioList[index].school
		$.ajax({
			url: cloudDomain+'/pages/cloudpodcast.php',
			crossDomain: true,
			type: 'POST',
			data:{
				method:'deletePodcast',
				id:id,
				school:school
			}
		}).done((response)=>{
			$('#sms').html(response)
			latestPodcast()
			//delete file from local server if exists
			$.ajax({
				url: 'ctrl/podcast.ctrl.php',
				type: 'POST',
				data:{
					method:'deletePodcast',
					src:src
				}
			}).fail(()=>{
				$('#sms').html(`<div class="alert">Το αρχείο δεν διαγράφηκε, δοκιμάστε ξανά.</div>`) 
			})
		}).fail(()=>{
			$('#sms').html(`<div class="alert">Το Podcast δεν διαγράφηκε, δοκιμάστε ξανά.</div>`) 
		})
	}else{
		return false
	}
})

//Podcast Upload 
$("#formPodcast").submit(function(e){
	$('#sms').html('')
    e.preventDefault()
	if(!validate()){
		return false
	}

	//if is file upload
	if($('#podcastFile').val()!=''){
		let podcast=new FormData(this);
		$.ajax({
			url: 'ctrl2/podcast.ctrl.php',
			type: 'POST',
			xhr: function() {
				var xhr = new window.XMLHttpRequest()
				xhr.upload.addEventListener("progress", function(evt) {
					if (evt.lengthComputable) {
						var percent = Math.round((evt.loaded / evt.total) * 100)
						//Do something with upload progress here
						//update progressbar
						$("#progress-wrp").show()
						$("#progress-wrp .progress-bar").css("width", + percent +"%")
						$("#progress-wrp .status").text(percent.toFixed(0) +"%")
					}
				}, true)
				return xhr
			}, 
			processData: false,
			contentType : false,
			data: podcast
		}).done((response)=>{
			response=JSON.parse(response)
			if(response.status==true){
				$("#progress-wrp").hide()
				$('#sms').html(response.msg)
				//file uploaded ajax to cloudpodcast
				let file=$('#podcastFile')
				let src=domain+'/audio/'+file[0].files[0].name
				savePodcastToCloud(src)
			}else{
				$('#sms').html(response.msg)
			}
		}).fail(()=>{
			$('#sms').html(`<div class="alert">Το αρχείο δεν ανέβηκε, δοκιμάστε ξανά.</div>`) 
		})
   
	}else{
		//Save to cloudpodcast
		let src=$('#extLink').val()
		savePodcastToCloud(src)
	} 
})
function savePodcastToCloud(src){
	$.ajax({
		type:"POST",
		url:cloudDomain+'/pages/cloudpodcast.php',
		crossDomain: true,
		data:{
			method:'newPodcast',
			descr:clean($('#descr').val()),
			book:clean($('#book').val()),
			src:src,
			author:clean($('#author').val()),
			isbn:clean($('#isbn').val()).replace(/-/g,''),
			category:clean($('#category').val()),
			school:school
		}
	}).done((response)=>{
		$("#formPodcast input").val('')
		latestPodcast()
		$('#sms').html(response)	
	}).fail(()=>{
		$('#sms').html(`<div class="alert">Το podcast δεν ανέβηκε, δοκιμάστε ξανά.</div>`) 
	})
}

//Copy to clipboard
function copyToClip(str) {
    let el = $('<textarea>')
    el.css('position','absolute').css('left','-9999px')
    $('body').append(el)
    el.val(str).select()
    document.execCommand("copy");
}
//clean data to POST
function clean(str){
	return str.replace(/'/g, "").replace(/"/g, '').replace(/>/g, '').replace(/</g, '')
}

function validateFile(){
	let file=$('#podcastFile')
	
	if(file[0].files[0].size>100*1048576){
		alert('Αδύνατη μεταφόρτωση αρχείου λόγω μεγέθους >'+max+'ΜΒ')
		file.val('')
	}else if(file[0].files[0].type!='audio/mpeg'){
		alert('Λάθος τύπος αρχείου. Αποδεκτοί τύποι mp3')
		file.val('')
	}
}
function validate(){
	if($('#podcastFile').val()=='' && $('#extLink').val()==''){
		alert('Πρέπει ή να ανεβάσετε αρχείο ήχου ή να συμπληρώσετε τη διαδικτυακή διεύθυνση του αρχείου')
		return false
	}
	if($('#book').val()=='' || $('#descr').val()=='' || $('#isbn').val()==''){
		alert('Παρακαλώ συμπληρώστε τίτλο, τύπο και περιγραφή του podcast')
		return false
	}
	return true
}

//create audio html list
function createAudioList(){
	$('.audioList').html('')
	if(audioList.length>0){
		let html=''
		
		for(key in audioList){
			let playLink=''
			let del=''	
			if(adminFlag==1 && audioList[key].school==school){
				del=`<div id="formDelete">
						<button name="delete" id="podcastDelete" trackIndex=${key} class="redBtn"><i class="fa fa-trash-o"></i></button>
					</div>`
			}
			if(audioList[key].src.substr(-3)=='mp3'){
				playLink=`<i class="fa fa-play-circle-o linkhover" id="playTrack" trackIndex=${key} title="Play"></i> `
			}else{
				playLink=`<a href="${audioList[key].src}" target="_blank"><i class="fa fa-link linkhover" title="Play link"></i></a> `
			}
			
			html+=  `<div class="track" trackIndex=${key}> ${del}
						<span class="book">${audioList[key].book}</span> : <span class="desc">${audioList[key].descr}</span> <i class="fa fa-volume-up soundIcon" style="display:none; margin-left:40px;"></i><br>
						<span style="margin-left:10px;font-style:italic;">${audioList[key].author}</span> 
						<small style="margin-left:20px;font-style:italic;">${audioList[key].isbn} - ${audioList[key].category}</small> 
						<small style="margin-left:20px;font-style:italic;color:${audioList[key].color}">${audioList[key].schoolname} - ${audioList[key].created}</small>
						<div style="margin-top:5px;margin-left:30px;font-size:24px;">
							${playLink} 
							<i class="fa fa-clone linkhover" style="margin-left:20px;" title="Αντιγραφή συνδέσμου" onclick="copyToClip(\'${audioList[key].src}\')"></i> 	
						</div>
					</div>`
		}
		$('.audioList').html(html)
	}else{
		$('.audioList').html('<div class="alert">Δεν βρέθηκαν Podcats</div>')
	}
}

//click on list track
$('.audioList').on('click','#playTrack',function(){
	$(".player").slideDown()
	$('.audioList .track').removeClass('active')
	$('.soundIcon').hide()
	trackIndex=parseInt($(this).attr('trackIndex'))
	$(audio).attr('src',audioList[trackIndex].src)
	play.style.display = 'none'
	pause.style.display = 'inline-block'
	pause.focus()
	audio.play()
	$('.player .title span').html(`${audioList[trackIndex].book} - ${audioList[trackIndex].descr}`)
	$(this).parent().parent().addClass('active')
	$(this).parent().prev().prev().prev().prev('.soundIcon').show()
})

// myLib Podcast Player 
var player = document.querySelector('.player');
var speeds = [ 1, 1.5, 2, 2.5, 3 ]    
var audio = player.querySelector('audio');
var play = player.querySelector('.play');
var pause = player.querySelector('.pause');
var rewind = player.querySelector('.rewind');
var forward = player.querySelector('.forward');
var progress = player.querySelector('.progress');
var speed = player.querySelector('.speed');
var mute = player.querySelector('.mute');
var currentTime = player.querySelector('.currenttime');
var duration = player.querySelector('.duration');

var currentSpeedIdx = 0;

pause.style.display = 'none';

var toHHMMSS = function ( totalsecs ) {
	var sec_num = parseInt(totalsecs, 10); // don't forget the second param
	var hours   = Math.floor(sec_num / 3600);
	var minutes = Math.floor((sec_num - (hours * 3600)) / 60);
	var seconds = sec_num - (hours * 3600) - (minutes * 60);

	if (hours   < 10) {hours   = "0"+hours; }
	if (minutes < 10) {minutes = "0"+minutes;}
	if (seconds < 10) {seconds = "0"+seconds;}
	
	var time = hours+':'+minutes+':'+seconds;
	return time;
}

$(audio).on('loadedmetadata', function(){
	progress.setAttribute('max', Math.floor(audio.duration));
	duration.textContent  = toHHMMSS(audio.duration);
})
$(audio).on('loadstart', function(){
	$('#preloadimg').show()
})
$(audio).on('loadeddata', function(){
	$('#preloadimg').hide()
})
$(audio).on('timeupdate', function(){
	progress.setAttribute('value', audio.currentTime);
	currentTime.textContent  = toHHMMSS(audio.currentTime);
})

$(audio).on('ended', function(){
	trackIndex+=1
	$(this).attr('src',folder+audioList[trackIndex].src)
	audio.play()
	$('.player .title span').html(`${audioList[trackIndex].book} - ${audioList[trackIndex].title}`)
	$('.audioList .track').removeClass('active')
	$('.soundIcon').hide()
	$('.audioList .track').eq(trackIndex).addClass('active')
	$('.audioList .track').eq(trackIndex).find('.soundIcon').show()
})

$(play).click(function(){
	this.style.display = 'none';
	pause.style.display = 'inline-block';
	pause.focus();
	audio.play();
})

$(pause).click(function(){
	this.style.display = 'none';
	play.style.display = 'inline-block';
	play.focus();
	audio.pause();
})

$(rewind).click(function(){
	audio.currentTime -= 30;
})
$(forward).click(function(){
	audio.currentTime += 30;
})

$(progress).click(function(e){
	audio.currentTime = Math.floor(audio.duration) * (e.offsetX / e.target.offsetWidth);
})

$(speed).click(function(){
	currentSpeedIdx = currentSpeedIdx + 1 < speeds.length ? currentSpeedIdx + 1 : 0;
	audio.playbackRate = speeds[currentSpeedIdx];
	this.textContent  = speeds[currentSpeedIdx] + 'x';
	return true;
})

$(mute).click(function() {
	if(audio.muted) {
		audio.muted = false;
		this.querySelector('.fa').classList.remove('fa-volume-off');
		this.querySelector('.fa').classList.add('fa-volume-up');
	} else {
		audio.muted = true;
		this.querySelector('.fa').classList.remove('fa-volume-up');
		this.querySelector('.fa').classList.add('fa-volume-off');
	}
})
//Load book categories
$.ajax({
	type:"POST",
	url:'./ctrl/Book.ctrl.php',
	data:{
		method:'bookCategories',
	}
}).done((response)=>{
	$('#category2').html(response)
})

$('#category2').change(function(){
	$('#category').val($('#category2 option:selected').text())
})

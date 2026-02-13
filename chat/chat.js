const chatBoxs = document.querySelector('.msg-body');
$(document).on('keyup','.input-field',function(){
    if($(this).val() != ""){
        $('button').removeAttr("disabled");
    }else{
        $('button').attr('disabled', 'disabled');
    }

})

// Example using JavaScript
function validateMessage(message) {
  const phoneRegex = /\+?[\d\s\-\(\)]{7,}/;
  const emailRegex = /[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/;
  //const urlRegex = /\b(https?:\/\/|www\.)[a-zA-Z0-9\-.]+\.[a-zA-Z]{2,}(\/\S*)?/;
  const urlRegex = /\b((https?:\/\/)?(www\.)?[a-zA-Z0-9\-.]+\.[a-zA-Z]{2,}(\/\S*)?)/gi;
  
  if (phoneRegex.test(message) || emailRegex.test(message) || urlRegex.test(message)) {
    $(".input-field").val('')
    alert('This message cannot be sent with your contact information. Try again.');
    return false;
  }
  
  return true;
}


sendMessage = async (e)=>{
  try {
    e.preventDefault();
    // let formData = new FormData(form);
    let data = {
        "reciverId":$(".reciver_id").val(),
        'msg':$(".input-field").val()
    };

    if (!validateMessage(data.msg))
      return;

    const response = await fetch(site_url+'/insert-chat',{
        method: "POST",
        body: JSON.stringify(data),
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            'Content-Type': 'application/json',
        }
    });
    const results = await response.json();
    if(results.status){
        $(".input-field").val('');
        scrollToBottom();
    }
  } catch (error) {
    console.log(error.message);
  }
    
}


setInterval(async()=>{
	let data = {
		'id':$(".reciver_id").val()
	};
	const response = await fetch(site_url+'/get-chat',{
        method: "POST",
        body: JSON.stringify(data),
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            'Content-Type': 'application/json',
        }
    });
	const results = await response.json();
	if(results.status){
		$("#msg-body").html(results.data);
        if($('button').is('[disabled=disabled]')){
            scrollToBottom();
        }
        
	}
},500)

function getMessages() {
	// Prior to getting your messages.
  shouldScroll = messages.scrollTop + messages.clientHeight === messages.scrollHeight;
  /*
   * Get your messages, we'll just simulate it by appending a new one syncronously.
   */
  //appendMessage();
  // After getting your messages.
  if (!shouldScroll) {
    scrollToBottom();
  }
}
function scrollToBottom(){
    $("#msg-body").animate({ scrollTop: $('#msg-body').prop("scrollHeight")}, 10);
  }
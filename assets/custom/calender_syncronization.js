$(".sync_now").on("click",function () {
    showLoader();
    
    let import_calender_url = $("input[name=import_calender_url]").val();
    let next_import_calender_url = $("input[name=next_import_calender_url]").val();
    let property_listing_id = $("input[name=property_listing_id]").val() !=""?$("input[name=property_listing_id]").val():1;
    let formData = {
        property_listing_id:property_listing_id,
        import_calender_url:import_calender_url,
        next_import_calender_url:next_import_calender_url,
    };
    $.ajaxSetup({
		headers: {
		'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});
    $.ajax({
		type:'POST',
		url: site_url+"/admin/property-listing/calender-synchronization",
		data: formData,
		cache:false,
		dataType: 'json',
		success:(res) => {
			hideLoader();
			if(res.status=='1'){
                toastr.success(res.msg)
                getEvent();
		/*
                window.setTimeout(() => {
                    window.location.href=res.url; 
                 }, 2000);
		*/
			}else{
                toastr.error(res.msg)
            }
		}

		
	})
})


// $(".calender_syncronization").on("click",function(){
//     var curStep = $(this).closest(".setup-content"),curStepBtn = curStep.attr("id"),
//     nextStepWizard = $('div.setup-panel div a[href="#' + curStepBtn + '"]').parent().next().children("a");
//     nextStepWizard.removeAttr('disabled').trigger('click');
// })
$(".calender_syncronization").on("click",function(e){
    e.preventDefault();
    var $parent = $(this).parents('.tab-pane');
    $parent.removeClass('show active');
    $parent.next().addClass('show active');
    $parent.find('.collapsible').removeClass('show');
    $parent.next().find('.collapsible').addClass('show');
    var id = $parent.attr('id');
    var $nav_link = $('a[href="#' + id + '"]');
    $nav_link.removeClass('active');
    $nav_link.find('.number').html($nav_link.data('number'));
    var $prev = $nav_link.parent().next();
    $prev.find('.nav-link').addClass('active');
    $nav_link.find('.number').html('<i class="fal fa-check text-primary"></i>');
    $parent.find('.number').html('<i class="fal fa-check text-primary"></i>');
})
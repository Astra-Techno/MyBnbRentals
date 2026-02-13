// Date Picker intilizition
// function DisableSpecificDates(date) {
//     var string = jQuery.datepicker.formatDate('dd-mm-yy', date);
//     return [disableddates.indexOf(string) == -1];
// }
// function checkRatesIsAvailable(date) {
//     var string = jQuery.datepicker.formatDate('dd-mm-yy', date);
//     return [ratesIsAvailable.indexOf(string) == -1];
// }
$(function() {
    $('#check_in').datepicker({ 
        defaultDate: "-1w",
        beforeShowDay: function (date) {
            var string = jQuery.datepicker.formatDate('dd-mm-yy', date);
    
            // Check if the date is in available dates
            if(disableddates.indexOf(string) == -1 && ratesIsAvailable.indexOf(string) != -1) {
                return [true, 'available-date', 'Available'];
            } else {
                return [false, "disabled-date", "Not Available"];
            }
        },
        changeYear: true,
        minDate: 0,
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function(selectedDate) {
            let checkInDate = $('#check_in').datepicker('getDate');
            let checkOutDate = $('#check_out').datepicker('getDate');

            if (checkInDate) {
                highlightSelectedDateInCalendar(jQuery.datepicker.formatDate('dd-mm-yy', checkInDate));
                let minCheckoutDate = getValidMinCheckoutDate(new Date(checkInDate));
    
                // Reset check-out if it is before minCheckoutDate or undefined
                if (!checkOutDate || checkOutDate < minCheckoutDate) {
                    $('#check_out').datepicker("setDate", null); // Reset check-out
                    $(".calendar_checked_out").removeClass("calendar_checked_out");
                }
    
                $("#check_out").datepicker("option", "minDate", selectedDate);
                $("#check_out").datepicker("refresh");
            }
        }
    });
    
    $('#check_out').datepicker({ 
        changeYear: true,
        defaultDate: "-1w",
        beforeShowDay: function (date) {
            var string = jQuery.datepicker.formatDate('dd-mm-yy', date);
            let checkInDate = $('#check_in').datepicker('getDate');
    
            if (checkInDate == null) {
                return [false, '', 'Please select Check-In date!'];
            }
    
            let minCheckoutDate = getValidMinCheckoutDate(new Date(checkInDate));
            if (date < minCheckoutDate) {
                return [false, '', 'Select at least 7 available days after Check-in'];
            }
            
            // Check if the date is in available dates
            if(disableddates.indexOf(string) == -1 && ratesIsAvailable.indexOf(string) != -1) {
                return [true, '', 'Available'];
            } else {
                return [false, '', ''];
            }
        },
        minDate: 0,
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function(selectedDate) {
            let checkOutDate = $('#check_out').datepicker('getDate');
            if (checkOutDate) {
                highlightCheckoutDateInCalendar(jQuery.datepicker.formatDate('dd-mm-yy', checkOutDate));
            }
        }
    });

    // Handle Click on Big Calendar Dates
    $(document).on("click", ".calendar_days_available:not(.checkout_date)[date]", function () {
        let selectedDate = $(this).attr("date");
        highlightSelectedDateInCalendar(selectedDate);
        let checkOutDate = $('#check_out').datepicker('getDate');
        if (checkOutDate)
            calcuateRate();
    });

    // Handle Click on Big Calendar Dates
    $(document).on("click", ".checkout_date", function () {
        let selectedDate = $(this).attr("date");
        let parts = selectedDate.split("-");
        let formattedDate = new Date(parts[2], parts[1] - 1, parts[0]); // yyyy, mm-1, dd
        $("#check_out").datepicker("setDate", formattedDate);
        highlightCheckoutDateInCalendar(selectedDate);
        calcuateRate();
    });

    function highlightSelectedDateInCalendar(date) {
        $(".calendar_checked_id").removeClass("calendar_book_first");
        $(".calendar_checked_id").removeClass("calendar_checked_id"); // Remove previous selection
        $('.calendar_days_available[date="' + date + '"]').addClass("calendar_book_first calendar_checked_id");
        $(".calendar_checked_id").removeClass("calendar_days_available"); // Highlight selected date

        let parts = date.split("-");
        let formattedDate = new Date(parts[2], parts[1] - 1, parts[0]); // yyyy, mm-1, dd
        $("#check_in").datepicker("setDate", formattedDate);
        updateMinCheckoutDate(new Date(formattedDate));
    }

    function highlightCheckoutDateInCalendar(date) {
        $(".calendar_checked_out").removeClass("calendar_book_last");
        $(".calendar_checked_out").removeClass("calendar_checked_out"); // Remove previous selection
        $('.checkout_date[date="' + date + '"]').addClass("calendar_book_last calendar_checked_out");
        $(".calendar_checked_out").removeClass("check_out"); // Highlight selected date
    }

    function updateMinCheckoutDate(checkInDate) {
        if (!checkInDate) return;
    
        checkInDate = new Date(checkInDate);
        let minimumDays = getMinimumDays(checkInDate);
       
        string = jQuery.datepicker.formatDate('dd-mm-yy', checkInDate);
        minimumDays = parseInt(minimumStays[string]) > 0 ? parseInt(minimumStays[string]) : 1;
        $(".calendar_days:not(.calendar_days_unavailable)[date]").each(function () {
            $(this).attr("title", '');
            $(this).removeClass("checkout_date");
            $(this).css("opacity", "1");

            let dateStr = $(this).attr("date"); // Get date from div attribute
            let dateParts = dateStr.split("-");
            let dateObj = new Date(dateParts[2], dateParts[1] - 1, dateParts[0]); // Convert to Date object
    
            if (dateObj <= checkInDate)// Ensure it's after check-in date
                return;

            let minCheckoutDate = getValidMinCheckoutDate(checkInDate);
            if (dateObj < minCheckoutDate) {
                $(this).attr("title", 'minimum '+minimumDays+' nights');
                $(this).css("opacity", ".34");
            } else 
                $(this).addClass("checkout_date");
        });
    }    

    $(document).on("click", ".disabled-date", function(event) {
        event.preventDefault();
    });

    
    $(document).on("click", "#bookNowToggle", function(event) {
        console.log('toogell');
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('expanded');
        
        // Scroll to bottom when expanding to ensure form is visible
        if (sidebar.classList.contains('expanded')) {
            setTimeout(() => {
                window.scrollTo({
                    top: document.body.scrollHeight,
                    behavior: 'smooth'
                });
            }, 10);
        }
    });

    function getMinimumDays(date)
    {
        let minimumDays = 1;
        var string = jQuery.datepicker.formatDate('dd-mm-yy', date);
        if (minimumStays[string] != null)
            minimumDays = parseInt(minimumStays[string]) > 0 ? parseInt(minimumStays[string]) : 1;
        return minimumDays;
    }
    
    function getValidMinCheckoutDate(startDate) {
        let count = 0;
        let minCheckoutDate = new Date(startDate);
        let minimumDays = getMinimumDays(startDate);

        while (count < minimumDays) {
            minCheckoutDate.setDate(minCheckoutDate.getDate() + 1);
            let dateString = jQuery.datepicker.formatDate('dd-mm-yy', minCheckoutDate);
    
            if (ratesIsAvailable.indexOf(dateString) !== -1 && disableddates.indexOf(dateString) === -1) {
                count++;
            }
        }
        return minCheckoutDate;
    }

    $('#start_date').datepicker({ 
        defaultDate: "-1w",
        dateFormat: "mm/dd/yy",
        minDate: 0,
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function(selectedDate) {
            $("#end_date").datepicker("option", "minDate", selectedDate);
        }
    });
    $('#end_date').datepicker({ 
        dateFormat: "mm/dd/yy",
        defaultDate: "-1w",
        minDate: 0,
        changeMonth: true,
        numberOfMonths: 1,
        onClose: function(selectedDate) {
            $("#end_date").datepicker("option", "maxDate", selectedDate);
        }
    });

    let checkInDate = $('#check_in').datepicker('getDate');
    let checkOutDate = $('#check_out').datepicker('getDate');
    if (checkInDate && checkOutDate)
        calcuateRate();
});

// Rate Summery 
calcuateRate = async () => {
    showLoader();
    if($("#check_in").val() ==''){
        $(".check_in").text("Please first select check in date");
        hideLoader();
        return false;
    }
    let data = {
        start_date: $("#check_in").val(),
        end_date: $("#check_out").val(),
        adult: $("#guests").val(),
        child: $("#children").val(),
        pet_fees: $("input[name=pet]:checked").val(),
        pool_heating:$("input[name=pool_heating]:checked").val(),
        property_id: $("input[name=property_id]").val(),
    };
    const response = await fetch(site_url+'/calculte-rate', {
        method: "POST",
        body: JSON.stringify(data),
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            "Content-Type": "application/json",
        },
    });
    const result = await response.json();
    if (response.status == 200) {
        $(".extralisting").html("");
        $(".extralisting").append(result.data);
        $(".comment-btn").find('button').removeAttr('disabled');
        hideLoader();
    }else if(result.status=='500'){
        hideLoader();
        $("#result").html("");
        toastr.error(result.msg);
    }
};


// Request inquiry
$("#request-enquiry").on("submit",function(e){
    e.preventDefault();
    showLoader();
    $.ajax({
        url:site_url+"/property-enquiry-store",
        type: "POST",
        data:new FormData(this),
        contentType: false,
        cache: false,
        processData:false,
        success:function(res){
            hideLoader();
            console.log(res);
            if(res.status=='1'){
                toastr.success(res.msg);
                window.setTimeout(() => {
                    window.location.reload(); 
                }, 2000);

            }else{
                toastr.error(res.msg);
            }
        },error: function(xhr, ajaxOptions, thrownError){
            hideLoader();
            if(xhr.status ==401){
                $("#login-register-modal").modal('show');
            }   
        }
    })
})

// Reviews Store 

$("#reviews").on("submit",function(e){
    e.preventDefault();
    showLoader();
    $.ajax({
        url:site_url+"/store-reviews-rating",
        type: "POST",
        data:new FormData(this),
        contentType: false,
        cache: false,
        processData:false,
        success:function(res){
            hideLoader();
            console.log(res);
            if(res.status=='1'){
                toastr.success(res.msg);
                window.setTimeout(() => {
                    window.location.reload(); 
                }, 2000);

            }else{
                toastr.error(res.msg);
            }
        },error: function(xhr, ajaxOptions, thrownError){
            hideLoader();
        }
    })
})


// Store Booking Information

bookingInformation.onsubmit = async (e)=>{
    e.preventDefault();
    showLoader();
    const response = await fetch(site_url+"/store-booking-information",{
        method:"POST",
        body: new FormData(bookingInformation),
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    })

    const result = await response.json();
    if(result.status==500){
        hideLoader();
        toastr.error(result.msg);
        return false;
    }
    if(response.status==401){
        hideLoader();
        $("#login-register-modal").modal('show');
    }
    if(response.status==500) {
        hideLoader();
        toastr.error(response.statusText);
    }

    if(response.status==422){
        hideLoader();
        $("#getQuote").find("span").text('');
        for(let index in result.errors){
            $("."+index).text(result.errors[index]);
        }
    }
    if(response.status ==200){
        
        window.setTimeout(() => {
            hideLoader();
            window.location.href = result.url; 
        }, 2000);
    }

    if(!result.status && response.status !=401){
        hideLoader();
        toastr.error(result.msg);
        window.setTimeout(() => {
            window.location.reload(); 
        }, 2000);
    }

}
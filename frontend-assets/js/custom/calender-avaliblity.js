calenderAvailability = async (date='',property_id) => {
  //  showLoader()

  let checkInDate = $('#check_in').datepicker('getDate');
  let checkOutDate = $('#check_out').datepicker('getDate');

  checkInDate = checkInDate ? jQuery.datepicker.formatDate('dd-mm-yy', checkInDate) : '';
  checkOutDate = checkOutDate ? jQuery.datepicker.formatDate('dd-mm-yy', checkOutDate) : '';

    let data = {
        'date':date,
        'property_id':property_id,
        'check_in':checkInDate,
        'check_out':checkOutDate
    };
    const response = await fetch(site_url+"/calender", {
        method: "POST",
        body: JSON.stringify(data),
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            'Content-Type': 'application/json',
        }
    });
    const results = await response.json();
    if(response.status==200){
        hideLoader();
        $("#Calendars").html('');
        $("#Calendars").append(results.data);
    }
    
}
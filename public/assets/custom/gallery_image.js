let count = 0
function previewFiles(input) {
  const preview = document.getElementById('preview')
  const {
    files
  } = input

  Array.from(files).forEach(file => {
    const reader = new FileReader()
    reader.onload = e => {
      const div = document.createElement('div')
      div.setAttribute("class","image")
      const img = document.createElement('img')
      const button = document.createElement('span')
      img.src = e.target.result
      img.width = 200
      img.height = 200
      img.alt = `file-${++count}`

      button.textContent = "X"
      button.addEventListener('click', () => {
        preview.removeChild(div)
      })

      div.appendChild(img)
      div.appendChild(button)

      preview.appendChild(div)
    }
    reader.readAsDataURL(file)
  })
}

$(".upload_gellery_image").on("click",function() {
	showLoader();
	var curStep = $(this).closest(".setup-content"),curStepBtn = curStep.attr("id"),
    nextStepWizard = $('div.setup-panel div a[href="#' + curStepBtn + '"]').parent().next().children("a");
	var formData = new FormData();
	let TotalFiles = $('#upload_galery_image')[0].files.length;
	let files = $('#upload_galery_image')[0];
	for (let i = 0; i < TotalFiles; i++) {
		formData.append('files' + i, files.files[i]);
	}
	formData.append('TotalFiles', TotalFiles);
	formData.append("property_listing_id",$("input[name=property_listing_id]").val())
	$.ajaxSetup({
		headers: {
		'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});
	$.ajax({
		type:'POST',
		url: site_url+"/admin/property-listing/store-gallery-image",
		data: formData,
		cache:false,
		contentType: false,
		processData: false,
		dataType: 'json',
		success: (res) => {
			hideLoader();
			if(res.status=='1'){
				 nextStepWizard.removeAttr('disabled').trigger('click')
			}else{
				nextStepWizard.removeAttr('disabled').trigger('click')
			}
		},
		error: function(data){
		console.log(data.responseJSON.errors.files[0]);
		console.log(data.responseJSON.errors);
		}
	})
})

async function deleteAdminImage(properyId,imageId) {
	showLoader();
    try {
        const response = await fetch(site_url+"/admin/property-listing/delete-property-image",{
            method:"POST",
            body:JSON.stringify({"id":imageId}),
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                'Content-Type': 'application/json',
            }
        });
        const results = await response.json();
        if(response.status==500){
            hideLoader();
            toastr.error(response.statusText);
        }
        if(results.status==500) {
            hideLoader();
            toastr.error(results.message);
            
        }
        if(response.status==200){
            document.getElementById("container").innerHTML ="";
            document.getElementById("container").innerHTML = await showImage(properyId);
            hideLoader();
            toastr.success(results.message);
        }
    } catch (error) {
        hideLoader();
        toastr.error(error.message);
    }
	
}
showImage = async (property_id)=>{
    showLoader();
    try {
        const response = await fetch(site_url+"/admin/property-listing/get-property-gallery-image",{
            method:"POST",
            body:JSON.stringify({"property_id":property_id}),
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                'Content-Type': 'application/json',
            }
        })
        const results = await response.json();
        if(response.status==500){
            hideLoader();
            toastr.error(response.statusText);
        }
        if(results.status==500) {
            hideLoader();
            toastr.error(results.message);
            console.log(results);
        }
        if(response.status==200){
            var img = '';
            for(let index in results.data){
                img +=`<div class="image_container" id='${results.data[index].id}'>
                <img src="${results.data[index].url}" alt="Image" srcset="">
                <span class="position-absolute" onclick=deleteAdminImage(${results.data[index].property_id},${results.data[index].id})>&times;</span>
                </div>` 
            }
            
            hideLoader();
            return img;
        }
    } catch (error) {
        hideLoader();
        toastr.error(error.message);
    }
}


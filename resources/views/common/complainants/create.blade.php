<style>
    :root {
        --primary-color: #57a79e;
        --hover-color: rgb(100 197 186);
        --bg-light: #f8f9fa;
    }

    .form-section {
        background: white;
        padding: 1.5rem;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .form-section:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.08);
    }

    .form-section-title h4 {
        color: #2c3e50;
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 0.5rem;
        display: inline-block;
    }

    .form-control, .form-select {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 0.6rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(46, 204, 113, 0.25);
    }

    .btn-submit {
        background: var(--primary-color);
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        background: var(--hover-color);
        transform: translateY(-1px);
    }

    .document-boxes {
        position: relative;
        cursor: pointer;
        background: white;
        padding: 1rem;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .document-boxes:hover {
        border-color: var(--primary-color);
    }

  

    .document-boxes .action-btns {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        display: flex;
        gap: 0.5rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .document-boxes:hover .action-btns {
        opacity: 1;
    }

    .document-boxes .action-btns a i {
        color: #fff;
        background: var(--primary-color);
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .document-boxes .action-btns a i:hover {
        background: var(--hover-color);
        transform: scale(1.1);
    }

    .validation-message {
        font-size: 0.875rem;
        margin-top: 0.25rem;
        color: #dc3545;
    }
    label.upload-file {
        padding: 10px 10px 0px;
        border-radius: 20px;
        border: 1px dashed #CCC;
    }
    
    @media (max-width:1024px) {
        .ms-4.col-xxl-7.col-xl-11.col-lg-11.col-md-11,.ms-4.col-xxl-4.col-xl-11.col-lg-11.col-md-11 {
            margin-left: 0px !important;
            width: 100%;
        }
        .col-lg-12.d-flex.flex-wrap {
            flex-direction: column;
        }
        .col-xxl-6.col-xl-12.col-lg-12.col-md-12 {
            width: 100%;
        }

        .d-flex.flex-wrap.col-xxl-12.col-xl-12.col-lg-12.col-md-12 {
            gap: 20px;
        }

        .col-lg-12.d-flex.flex-wrap {
            margin-top: 20px;
        }   
    }
    @media only screen and (max-width: 768px) {
        .page-content {
            padding: 1rem;
            margin: 1rem;
        }

        .form-section {
            padding: 1rem;
        }

        .btn-submit {
            width: 100%;
        }
    }
</style>  
<style>
    
    .document-boxes {
            position: relative;
            cursor: pointer;
        }

        .savedFiles {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            max-height: 300px;
            overflow-y: auto;
            padding: 15px 29px;
        }
        .file-attatchment-section .document-boxes img{
            margin-right: 0;
        }
        .savedFiles::-webkit-scrollbar {
            width: 5px;
            -webkit-box-shadow: inset 0 0 10px rgb(100 197 186);
            border-radius: 10px;
            /* background-color: #F5F5F5; */
        }

        /* Track */
        .savedFiles:-webkit-scrollbar-track {
            /* background: #f1f1f1; */
        }

        /* Handle */
        .savedFiles::-webkit-scrollbar-thumb {
            /* background: #fff; */
            background: #57a79e;
            border-radius: 10px;
        }

        /* Handle on hover */
        .savedFiles::-webkit-scrollbar-thumb:hover {
            background: rgb(100 197 186);
        }

        .document-boxes .action-btns {
            display: flex;
            justify-content: end;
            gap: 5px;
            align-self: end;
            margin-top: -20px;
            margin-right: -10px;
            position: absolute;
            top: 0;
            z-index: 1;
            right: 0;
        }

        .document-boxes .action-btns a i {
            color: #6c757d;
            background: #fff;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            border: 2px solid #6c757d;
            border-radius: 100%;
            text-align: center;
            justify-content: center;
            font-size: 12px;
        }
        .doc-icon {
            display: flex;
            align-items: center;
            justify-content: center;
        }

    @media only screen and (max-width: 600px) {
    .page-content {
        margin: -60px 20px 0 20px;
    }
}
</style>    

<!--Summer note -->
<link href="{!! url('assets/css/summernote/summernote-bs4.min.css') !!}" rel="stylesheet">
<script src="{!! url('assets/js/summernote/summernote-bs4.min.js') !!}"></script>
<script src="{!! url('assets/js/summernote/summernote-ext-rtl.js') !!}"></script>
<!--Summer note -->
<div
    class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">Complaint Information</h3>
    </div>

</div>
<div class="page-content bg-white p-lg-5 px-2">

    <div class="alert alert-danger" id="error" style="display:none"></div>
    <div class="alert alert-success" id="success" style="display:none"></div>
    <form class="form-horizontal p-4" autocomplete="off" id="complaintForm">
        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
        <input type="hidden" id="selected" name="selected" value="complaint" />

        <div class="row">

            <!-- Complainant Info -->
            @include('common.complainants.complainant-info')
            <!-- Complainant Info -->

            <!-- Complaint General Info -->
            <div class="col-lg-12 d-flex flex-wrap">
                <div class="form-section mb-3 col-xxl-6 col-xl-12 col-lg-12 col-md-12">
                    <div class="form-section-fields mb-3 form-section-title m-xl-0 mx-2 my-3">
                        <h4 class="fw-bold mt-0">Complaints Information<span style="color: red"> * </span></h4>
                    </div>
                    <div class="form-section-fields ms-4">
                        <div class="row mb-3 flex-column">
                            <label for="category_id" class="col-form-label col-form-label-sm fw-bold">Complaints Category</label>
                            <div class="">
                                <select class="mySelect form-select form-control-sm" id="category_id"  name="category_id" onchange="checkFieldValidation(this); toggleGrievanceFields(this);" >
                                    <option value=''>--Select--</option>
                                    @if(!empty($categories) )
                                        @foreach($categories as $row)
                                            <option value="{{ Arr::get($row,'id') }}" >{{ Arr::get($row,'name') }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <div id="CategoryErrorMsg" class="text-danger validation-message" style="display:none">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-section-fields ms-4">
                        <div class="row mb-3 flex-column">
                            <label for="title" class="col-form-label col-form-label-sm fw-bold">Subject</label>
                            <div class="">
                                <input type="text" class="form-control form-control-sm" maxlength="100"
                                    id="title" name="title" value=""
                                    onchange="checkFieldValidation(this);" placeholder="Subject">
                                <div id="TitleErrorMsg" class="text-danger validation-message" style="display:none">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-section mb-3 col-xxl-6 col-xl-12 col-lg-12 col-md-12">
                    <div class="form-section-fields mb-3 form-section-title m-xl-0 mx-2 my-3">
                        <h4 class="fw-bold mt-0">Attachments</h4>
                    </div>
                    <div class="form-section-fields ms-4">
                        <div class="row mb-3 flex-column">
                            
                            <div class="" id='complaintFileDiv'>
                                <label class="upload-file m-auto text-center cursor-pointer">
                                    <input class="form-control form-control-sm opacity-0" name="attachment[]" type="file"
                                        id="complaint" multiple />                                    
                                    <div><span class="fa fa-file-upload text-black-50 fa-2x"></span>Upload Video, Image or Supportive Document</div>
                                    <small><span class="text-danger">Supported Files
                                            ({{ config('constants.files_supported') }})</span></small>
                                    <div class="row mb-3 flex-column file-attatchment-section mx-auto">
                                        <label for="first_name" class="col-form-label col-form-label-sm fw-bold"></label>
                                        <div class="savedFiles">
                                        </div>
                                    </div>
                                </label>
                                <div class="text-danger" id="complaintForm-error" style="display:block"></div>
                            </div>
                        </div>
                        <div class="row mb-3 flex-column file-attatchment-section mx-auto d-none" id="uploading-files">
                            <label for="first_name" class="col-form-label col-form-label-sm fw-bold"></label>
                            <div class="savedFiles">
                            </div>
                        </div>
                         <div id="uploadProgress" style="display: none;">
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" style="width: 0%;" id="uploadProgressBar">0%</div>
                            </div>
                        </div>
                    </div>
                </div>

               
            </div>
            <!-- Complaint General Info -->

            <!-- Grievances Form -->
            <div class="grievance_fields" style="display:none">
                @include('common.complainants.grievance-form')
            </div>
            <!-- Grievance Form -->

            <!-- Complaint General Description -->
            <div class="col-lg-12">
                <div class="form-section mb-3">
                    <div class="form-section-fields mb-3 form-section-title m-xl-0 mx-2 my-3">
                        <h4 class="fw-bold mt-0">Complaint Description<span style="color: red"> * </span></h4>
                    </div>
                    <div class="form-section-fields ms-4">
                        <div class="row mb-3 flex-column">
                            <div class="col-sm-12 text-left">
                                <textarea class="summernote" name="description" id="description" onchange="checkFieldValidation(this);"></textarea>
                                <div id="DescriptionErrorMsg" class="text-danger validation-message"
                                    style="display:none"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Complaint General Description -->

            <div class="row mb-3 border-top py-4">
                <div class="form-btn text-end">
                    <button type="submit" id="submitComplaint"
                        class="btn bg-theme-green text-white d-inline-flex align-items-center gap-3" value="Submit">
                        <i class="fa fa-save"></i> Submit</button>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
$(document).ready(function (e) {
    var options =  {
        height: 160,
        placeholder: 'Start typing your text...',
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert',['ltr','rtl']],
            ['insert', ['link','picture', 'video', 'hr']],
            ['view', ['fullscreen', 'codeview']],
        ]
    };

    $('.summernote').summernote(options);
});

var maxFiles            = "{{config('constants.max_files')}}";
var maxFileSize         = "{{config('constants.max_file_size')}}"; 
var mbMaxFileSize       = maxFileSize / (1024 * 1024);
var uploadedFilesCount  = 0;
var uploadedFilesSize   = 0; // in MB

function checkUploadLimits() {
    if (uploadedFilesCount >= maxFiles || uploadedFilesSize >= maxFileSize) {
        $('#complaintFileDiv').hide();
        $('#uploading-files').removeClass("d-none");
    } else {
        $('#complaintFileDiv').show();
        $('#uploading-files').addClass("d-none");

    }
}

$(document).ready(function (e) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
    });

    var isFileUploadOnly = false;
    $("#complaint").on("change", function() {
        isFileUploadOnly = true;
        $("#complaintForm").submit();
    });

    //Complaint Form Submit via ajax
    $("#submitComplaint").on("click", function(e) {
        isFileUploadOnly = false;
    });

    //Upload file via ajax
    $('#complaintForm').on('submit',(function(e) {
        if(isFileUploadOnly)
        {
            $(".loader").addClass("show");
            e.preventDefault();
            var selectedFile = $('#selected').val();
            var formData = new FormData(this);
            let fileInput = $("#" + selectedFile)[0];
            let files = fileInput.files;
            let TotalFiles = files.length;

            // Check file limits BEFORE uploading
            let newFilesSizeMB = 0;
            for (let i = 0; i < TotalFiles; i++) {
                newFilesSizeMB += files[i].size;
            }

            // Show progress bar
            $("#uploadProgressBar").css("width", 0 + "%").text(0 + "%");
            $('#uploadProgress').show();

            if ((uploadedFilesSize + newFilesSizeMB) > maxFileSize) {
                $(".loader").removeClass("show");
                  $('#uploadProgress').hide();
                $('#complaintForm-error').show().html('<li>Total attachment size exceeds limit (' + mbMaxFileSize + 'MB).</li>');
                $('#complaint').val('');
                checkUploadLimits();
                return false;
            }

            if ((uploadedFilesCount + TotalFiles) > maxFiles) {
                $(".loader").removeClass("show");
                  $('#uploadProgress').hide();
                $('#complaintForm-error').show().html('<li>You cannot upload more than ' + maxFiles + ' files.</li>');
                $('#complaint').val('');
                checkUploadLimits();
                return false;
            }

            for (let i = 0; i < TotalFiles; i++) {
                formData.append('files' + i, files[i]);
            }
            formData.append('TotalFiles', TotalFiles);


            formData.append('_token', "{{ csrf_token() }}");
            formData.append('selected', selectedFile);

            $('#complaintForm-error').hide();
            $('#complaintForm-error').html('');

            $.ajax({
                xhr: function () {
                    let xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function (evt) {
                        if (evt.lengthComputable) {
                            let percentComplete = Math.round((evt.loaded / evt.total) * 100);
                            $("#uploadProgressBar").css("width", percentComplete + "%").text(percentComplete + "%");
                        }
                    }, false);
                    return xhr;
                },
                type:'POST',
                url: "{{ route('upload.complaint.files') }}",//$(this).attr('action'),
                data: formData,
                cache:false,
                contentType: false,
                processData: false,
                dataType: 'json',
                success:function(data)
                {
                    $(".loader").removeClass("show");
                     $('#uploadProgress').hide();

                    if(data.errors)
                    {
                        jQuery.each(data.errors, function(key, value)
                        {
                            $('#complaintForm-error').show();
                            $('#complaintForm-error').append('<li>'+value+'</li>');
                        });
                    }
                    else
                    {

                        if(data)
                        {
                            $.each(data, function(i, obj)
                            {
                                let fileSizeMB = obj.size_mb || 1; // fallback to 1MB if not returned from backend

                                $(".savedFiles").append(`
                                    <div class="document-boxes" data-id="${obj.id}" data-size="${fileSizeMB}">
                                        <div class="doc-icon"><img class="center" src="${obj.display_image_path}" ></div>
                                        <div class="action-btns">
                                            <a class="deleteButton text-decoration-none" href="#_">
                                                <i class="fa fa-trash removeComplaint" id="${obj.id}" data-tempName="${obj.temp_name}"></i>
                                            </a>
                                        </div>
                                    </div>
                                `);

                                uploadedFilesCount++;
                                uploadedFilesSize += parseFloat(fileSizeMB);
                            });
                            checkUploadLimits();
                        }
                    }
                },
                error: function(xhr){
                    $(".loader").removeClass("show");
                    $('#uploadProgress').hide();
                    $('#complaintForm-error').show().html('');

                    if (xhr.status === 422) {
                        // Laravel validation error
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, value) {
                            $('#complaintForm-error').append('<li>' + value[0] + '</li>');
                        });
                    } else {
                        // Fallback message for other errors (500, etc.)
                        $('#complaintForm-error').html('<li>Unable to process request. Please refresh the page and try again.</li>');
                    }
                }
            });
            $('#complaint').val('');
        }
        else
        {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                });

                //Complaint Form Submit via ajax
                $(".loader").addClass("show");
                toastr.options =
                {
                    "closeButton": true,
                    "timeOut": "3000",
                    "extendedTimeOut": "1000",
                    "progressBar": true,
                    "positionClass": "toast-top-right",
                    "showEasing": "swing",
                    "hideEasing": "linear",
                    "showMethod": "fadeIn",
                    "hideMethod": "fadeOut"
                };
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                type:'POST',
                url: "{{ $storeUrl }}",//$(this).attr('action'),
                data: formData,
                cache:false,
                contentType: false,
                processData: false,
                dataType: 'json',
                success:function(response)
                {
                    $(".loader").removeClass("show");
                    //Complainant Info Errors
                    $('#EmailErrorMsg').html('');
                    $('#MobileNumberErrorMsg').html('');
                    $('#DepartmentErrorMsg').html('');
                    $('#JobTitleErrorMsg').html('');
                    $('#DateOfJoiningErrorMsg').html('');

                    //Complaint General Errors
                    $('#CategoryErrorMsg').html('');
                    $('#TitleErrorMsg').html('');
                    $('#DescriptionErrorMsg').html('');

                    //Grievance Complaint Errors
                    $('#DateOfGrievanceErrorMsg').html('');
                    $('#GrievanceDescriptionErrorMsg').html('');
                    $('#IncidentLocationErrorMsg').html('');
                    $('#IncidentDescriptionErrorMsg').html('');
                    $('#WitnessNameErrorMsg').html('');
                    $('#WitnessPhoneErrorMsg').html('');
                    $('#WitnessStatementErrorMsg').html('');
                    $('#GrievanceActionErrorMsg').html('');
                    $('#DesiredResolutionErrorMsg').html('');
                    $('#UrgencyLevelErrorMsg').html('');
                

                    if(response.errors)
                    {
                        if(response.errors.email)
                        {
                            $('#EmailErrorMsg').show();
                            $('#EmailErrorMsg').append(response.errors.email);
                        }

                        if(response.errors.mobile_number)
                        {
                            $('#MobileNumberErrorMsg').show();
                            $('#MobileNumberErrorMsg').append(response.errors.mobile_number);
                        }

                        if(response.errors.department)
                        {
                            $('#DepartmentErrorMsg').show();
                            $('#DepartmentErrorMsg').append(response.errors.department);
                        }

                        if(response.errors.job_title)
                        {
                            $('#JobTitleErrorMsg').show();
                            $('#JobTitleErrorMsg').append(response.errors.job_title);
                        }

                        if(response.errors.date_of_joining)
                        {
                            $('#DateOfJoiningErrorMsg').show();
                            $('#DateOfJoiningErrorMsg').append(response.errors.date_of_joining);
                        }

                        //General Complaint
                        //category
                        if(response.errors.category_id)
                        {
                            $('#CategoryErrorMsg').show();
                            $('#CategoryErrorMsg').append(response.errors.category_id);
                        }

                        //title
                        if(response.errors.title)
                        {
                            $('#TitleErrorMsg').show();
                            $('#TitleErrorMsg').append(response.errors.title);
                        }

                        //description
                        if(response.errors.description)
                        {
                            $('#DescriptionErrorMsg').show();
                            $('#DescriptionErrorMsg').append(response.errors.description);
                        }

                        //GrievanceComplaintForm
                        if(response.errors.grievance_date)
                        {
                            $('#DateOfGrievanceErrorMsg').show();
                            $('#DateOfGrievanceErrorMsg').append(response.errors.grievance_date);
                        }

                        if(response.errors.grievance_description)
                        {
                            $('#GrievanceDescriptionErrorMsg').show();
                            $('#GrievanceDescriptionErrorMsg').append(response.errors.grievance_description);
                        }

                        if(response.errors.incident_location)
                        {
                            $('#IncidentLocationErrorMsg').show();
                            $('#IncidentLocationErrorMsg').append(response.errors.incident_location);
                        }

                        if(response.errors.incident_description)
                        {
                            $('#IncidentDescriptionErrorMsg').show();
                            $('#IncidentDescriptionErrorMsg').append(response.errors.incident_description);
                        }

                        if(response.errors.witness_name)
                        {
                            $('#WitnessNameErrorMsg').show();
                            $('#WitnessNameErrorMsg').append(response.errors.witness_name);
                        }

                        if(response.errors.witness_phone)
                        {
                            $('#WitnessPhoneErrorMsg').show();
                            $('#WitnessPhoneErrorMsg').append(response.errors.witness_phone);
                        }

                        if(response.errors.witness_statement)
                        {
                            $('#WitnessStatementErrorMsg').show();
                            $('#WitnessStatementErrorMsg').append(response.errors.witness_statement);
                        }

                        if(response.errors.grievance_action)
                        {
                            $('#GrievanceActionErrorMsg').show();
                            $('#GrievanceActionErrorMsg').append(response.errors.grievance_action);
                        }

                        if(response.errors.desired_resolution)
                        {
                            $('#DesiredResolutionErrorMsg').show();
                            $('#DesiredResolutionErrorMsg').append(response.errors.desired_resolution);
                        }
                    
                        if(response.errors.urgency_level)
                        {
                            $('#UrgencyLevelErrorMsg').show();
                            $('#UrgencyLevelErrorMsg').append(response.errors.urgency_level);
                        }

                        $(".loader").removeClass("show");
                    }
                    else if(response.status)
                    {
                        window.location.href = "{{ $redirectUrl }}";
                    }
                    else{
                        toastr.error(response.message);
                        $(".loader").removeClass("show");
                    }
                },
                error: function(response){
                    toastr.error(response.message);
                    $(".loader").removeClass("show");
                    $('#uploadProgress').hide();
                }
            });
        }
    }));

    //remove file
    $(document).on('click', '.removeComplaint', function (e) {
        //get  file unique name or id
        var dataId  = $(this).attr('id');
        //data-tempName
        var tempName  = $(this).attr('data-tempName');
        if(dataId)
        {
            //remove Div via data-id attribute
            var divToRemove = $('div[data-id="' + dataId + '"]');
            let removedSize = parseFloat(divToRemove.data('size') || 1); // fallback 1MB
            uploadedFilesCount--;
            uploadedFilesSize -= removedSize;
            checkUploadLimits();
            divToRemove.remove();
            var url = '{{ route('remove.complaint.files', ':tempName') }}';
            url = url.replace(':tempName', tempName);

            //ajax request for removing file.
            $.ajax({
                type:'DELETE',
                url: url,
                cache:false,
                contentType: false,
                processData: false,
                dataType: 'json',
                success:function(data)
                {
                    $(".loader").removeClass("show");
                },
                error: function(data){
                    $(".loader").removeClass("show");
                    $('#complaintForm-error').show();
                    $('#complaintForm-error').html('Unable to process request. Please refresh the page and try again!!');
                }
            });
        }
    });
});

//for grievances form fields
function toggleGrievanceFields(select) 
{
    var selectedText        = select.options[select.selectedIndex].text.trim();
    var grievanceFields     = document.querySelector('.grievance_fields');

    if (selectedText === "Grievances / Complaints") {
        grievanceFields.style.display = "block";
    } else {
        grievanceFields.style.display = "none";
    }
    
}

</script>
@extends('frontend.layouts.app-master')
@section('title', 'Speak Up')
@section('content')
<!--Summer note -->
<link href="{!! url('assets/css/summernote/summernote-bs4.min.css') !!}" rel="stylesheet">
<script src="{!! url('assets/js/summernote/summernote-bs4.min.js') !!}"></script>
<script src="{!! url('assets/js/summernote/summernote-ext-rtl.js') !!}"></script>
<!--Summer note -->
<div
    class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">Add a Suggestion</h3>
    </div>

</div>
<div class="page-content bg-white p-lg-5 px-2">
    <div class="alert alert-danger" id="error" style="display:none"></div>
    <div class="alert alert-success" id="success" style="display:none"></div>
    <form class="form-horizontal p-4" autocomplete="off" id="suggestionForm">
        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
        <input type="hidden" id="selected" name="selected" value="suggestion" />
        <div class="row">
            <div class="col-lg-12">
                <div class="form-section mb-3">
                    <div class="form-section-fields mb-3 form-section-title m-xl-0 mx-2 my-3">
                        <h4 class="fw-bold mt-0">Suggestions<span style="color: red"> * </span></h4>
                    </div>
                    <div class="form-section-fields ms-4">
                        <div class="row mb-3 flex-column">
                            <div class="col-sm-12 text-left">
                                <textarea class="summernote" name="suggestion" id="suggestion" onchange="checkFieldValidation(this);"></textarea>
                                <div id="SuggestionErrorMsg" class="text-danger validation-message"
                                    style="display:none"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3 border-top py-4">
            <div class="form-btn text-end">
                <button type="submit" id="submitComplaint"
                    class="btn bg-theme-green text-white d-inline-flex align-items-center gap-3" value="Submit">
                    <i class="fa fa-save"></i> Submit</button>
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
$('#suggestionForm').on('submit',(function(e) {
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
        url: "{{ route('complainant.suggestion.perform') }}",
        data: formData,
        cache:false,
        contentType: false,
        processData: false,
        dataType: 'json',
        success:function(response)
        {
            $(".loader").show();
            $('#SuggestionErrorMsg').html('');
            if(response.errors)
            {
                //suggestion
                if(response.errors.suggestion)
                {
                    $('#SuggestionErrorMsg').show();
                    $('#SuggestionErrorMsg').append(response.errors.suggestion);
                }

                $(".loader").removeClass("show");
            }
            else if (response.status) {
                setTimeout(function() {
                    window.location.reload();
                }, 1000); // delay in milliseconds (1000ms = 1 second)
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
}));
</script>
@endsection
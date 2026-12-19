@extends('backend.layouts.app-master')
@section('content')
<div
    class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">My Profile</h3>
    </div>

</div>
<div class="page-content bg-white p-lg-5 px-2">

    <div class="alert alert-danger" id="error" style="display:none"></div>
    <div class="alert alert-success" id="success" style="display:none"></div>

    <form method="POST" action="{{route('profile.update')}}" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-lg-12">

                <div class="form-section mb-5">
                    <div class="form-section mb-5 form-section-title m-xl-0 mx-2 my-3">
                        <h4 class="fw-bold mt-0">Update Your Information.</h4>
                    </div>
                </div>


                <div class="container mt-4">

                    <div class="mb-3 position-relative d-inline-block">
                        <div class="avatar-wrapper">
                            @if(!empty(Auth::guard('web')->user()->profile_image))
                                <img src="{{asset(config('constants.files.profile'))}}/{{Auth::guard('web')->user()->profile_image}}"
                                    class="profile-pic">
                            @else
                                <img src="" class="profile-pic">
                            @endif
                            <div class="upload-button">
                                <i class="fa fa-arrow-up" aria-hidden="true"></i>
                            </div>
                            <input class="file-upload" type="file" accept="image/*" id="profile_image" name="profile_image" />
                        </div>
                        @if(!empty(Auth::guard('web')->user()->profile_image))
                           <div class="remove-button position-absolute">
                               <i class="fa fa-user-slash" aria-hidden="true"></i>
                           </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input value="{{$userData['name'] ? $userData['name'] : ''}}" type="text" class="form-control" name="name"
                            placeholder="Full Name">

                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">User Name</label>
                        <input value="{{$userData['username'] ? $userData['username'] : ''}}" type="text" class="form-control" name="username"
                            placeholder="User Name">

                    </div>


                    <input value="{{$userData['id']}}" type="text" class="form-control" name="user_id" hidden>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input value="{{$userData['email'] ? $userData['email'] : ''}}" type="email" class="form-control" name="email"
                            placeholder="Email address">

                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Mobile Number</label>
                        <input value="{{$userData['mobile_number'] ? $userData['mobile_number'] : ''}}" type="text" class="form-control"
                            name="mobile_number" placeholder="Mobile Number" maxlength="11" minlength="11"
                            onkeydown="return isNumberKey(event);">

                    </div>

                    <div>&nbsp;</div>
                    @if(Auth::user()->can('profile.update'))
                        <div class="mb-3">
                            <button type="submit"
                                class="btn bg-theme-green text-white d-inline-flex align-items-center gap-3">Save</button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
<script>
var readURL = function(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            $('.profile-pic').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }
}

$(".file-upload").on('change', function() {
    readURL(this);
});

$(".upload-button").on('click', function() {
    $(".file-upload").click();
});


//// remove profile image
$("body").on('click', '.remove-button', function() {
    var userselection = confirm("Do you wish to remove your Profile image permanently?");
    
    if (userselection == true){
        var url = "{{ route('profile.remove.image') }}";
        removeImage(url);
    }else{
        return false;
    }

});  



//Remove Image
function removeImage(url)
{
    $(".loader").addClass("show");
    $.ajax({
        type:'POST',
        url: url,
        cache:false,
        contentType: false,
        processData: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success:function(data){
            $(".loader").removeClass("show");
            if(data.errors){
                $('#img-error').show();
                $('#img-error').html(data.errors);
                setTimeout(() => {
                    $('#img-error').hide(); 
                }, 4000);
            }else{
                location.reload();
            }
            
        },
        error: function(data){
                $('#img-error').show();
                $('#img-error').html('Unable to process request. Please refresh the page and try again!!');
                
        }
    });
}
</script>
@endsection
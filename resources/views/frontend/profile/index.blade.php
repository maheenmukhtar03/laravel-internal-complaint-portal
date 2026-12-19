@extends('frontend.layouts.app-master')
@section('content')
<div
    class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">My Profile</h3>
    </div>

</div>
<div class="page-content bg-white p-lg-5 px-2">
    <form method="POST" action="{{route('complainant.profile.update')}}" enctype="multipart/form-data">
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
                            @if(!empty(Auth::guard('complainant')->user()->avatar))
                                <img src="{{asset(config('constants.files.avatar'))}}/{{Auth::guard('complainant')->user()->avatar}}"
                                    class="profile-pic">
                            @else
                                <img src="" class="profile-pic">
                            @endif
                            <div class="upload-button">
                                <i class="fa fa-arrow-up" aria-hidden="true"></i>
                            </div>
                            <input class="file-upload" type="file" accept="image/*" id="avatar" name="avatar" />
                           
                        </div>
                        @if ($errors->has('avatar'))
                            <span class="text-danger text-left">{{ $errors->first('avatar') }}</span>
                        @endif
                        @if(!empty(Auth::guard('complainant')->user()->avatar))
                           <div class="remove-button position-absolute">
                               <i class="fa fa-user-slash" aria-hidden="true"></i>
                           </div>
                        @endif
                    </div>

                    <input value="{{$userData['id']}}" type="text" class="form-control" name="user_id" hidden>

                    <div class="mb-3">
                        <label for="full_name" class="form-label">AX ID</label>
                        <p class="form-control" style="border:1px solid #ced4da; background-color : #e9ecef">{{Arr::get($userData,'employee_id')}}</p>
                    </div>

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Name</label>
                        <p class="form-control" style="border:1px solid #ced4da; background-color : #e9ecef">{{Arr::get($userData,'full_name')}}</p>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <div  class="field-wrapper" data-field="email">
                            <input value="{{$userData['email'] ? $userData['email'] : ''}}" type="email" class="form-control" name="email"
                                placeholder="Email address">
                        </div>
                        @if($errors->has('email'))
                            <div class="text-danger">{{ $errors->first('email') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="job_title" class="form-label">Job Title</label>
                        <div  class="field-wrapper" data-field="job_title">
                            <input value="{{$userData['job_title'] ? $userData['job_title'] : ''}}"
                                type="job_title" 
                                class="form-control" 
                                name="job_title" 
                                placeholder="Job Title" >
                                @if($errors->has('job_title'))
                                    <div class="text-danger">{{ $errors->first('job_title') }}</div>
                                @endif
                        </div>
                        
                    </div>

                    <div class="mb-3">
                        <label for="department" class="form-label">Department</label>
                        <div  class="field-wrapper" data-field="department">
                            <input value="{{$userData['department'] ? $userData['department'] : ''}}" type="text" class="form-control" name="department"
                                placeholder="Department">
                        </div>
                        @if($errors->has('department'))
                            <div class="text-danger">{{ $errors->first('department') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Mobile Number</label>
                        <div  class="field-wrapper" data-field="mobile_number">
                            <input value="{{$userData['mobile_number'] ? $userData['mobile_number'] : ''}}" type="text" class="form-control"
                                name="mobile_number" placeholder="Mobile Number" maxlength="11" minlength="11"
                                onkeydown="return isNumberKey(event);">
                        </div>
                        @if($errors->has('username'))
                            <div class="text-danger">{{ $errors->first('username') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="office_location" class="form-label">Office Location</label>
                        <div  class="field-wrapper" data-field="office_location">
                            <input value="{{$userData['office_location'] ? $userData['office_location'] : ''}}" type="text" class="form-control" name="office_location"
                                placeholder="Office Location">
                        </div>
                        @if($errors->has('office_location'))
                            <div class="text-danger">{{ $errors->first('office_location') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="date_of_joining" class="form-label">Date of Joining</label>
                        <div  class="field-wrapper" data-field="date_of_joining">
                            <input 
                                value="@if(old('date_of_joining')){{ old('date_of_joining') }}@elseif(isset($userData['date_of_joining'])){{ \Carbon\Carbon::parse($userData['date_of_joining'])->format('Y-m-d') }}@endif"
                                type="date" 
                                class="form-control" 
                                name="date_of_joining" 
                                placeholder="Date of Joining">
                                @if($errors->has('date_of_joining'))
                                    <div class="text-danger">{{ $errors->first('date_of_joining') }}</div>
                                @endif
                        </div>
                        
                    </div>

                    <div>&nbsp;</div>
                    <div class="mb-3">
                        <button type="submit"
                            class="btn bg-theme-green text-white d-inline-flex align-items-center gap-3">Save</button>
                    </div>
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
        var url = "{{ route('complainant.profile.remove.image') }}";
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
    

document.addEventListener("DOMContentLoaded", function () {
    var fields = ['email', 'job_title', 'department', 'mobile_number', 'office_location', 'date_of_joining'];

    fields.forEach(function (field) {
        var wrapper = document.querySelector(`.field-wrapper[data-field="${field}"]`);
        if (!wrapper) return;

        var input = wrapper.querySelector('input');
        if (input && input.value.trim() !== '') {
            var value = input.value;

            // Format the date from Y-m-d to d-m-Y for display
            if (field === 'date_of_joining') {
                const dateParts = value.split('-'); // [Y, m, d]
                if (dateParts.length === 3) {
                    value = `${dateParts[2]}-${dateParts[1]}-${dateParts[0]}`; // d-m-Y
                }
            }

            var p = document.createElement('p');
            p.className = 'form-control';
            p.style.backgroundColor = '#e9ecef';
            p.style.border = '1px solid #ced4da';
            p.innerText = value;

            wrapper.innerHTML = '';
            wrapper.appendChild(p);
        }
    });
});
</script>
@endsection
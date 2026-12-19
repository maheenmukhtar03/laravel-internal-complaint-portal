@extends('backend.layouts.app-master')
@section('content')

<div class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">Update Employee</h3>
    </div>
</div>
<div class="page-content bg-white p-lg-5 px-2">
    <div class="form-section-title m-xl-0 mx-2 my-3">
        <h4 class="fw-bold mt-0">Edit Employee</h4>
    </div>
    <div class="container mt-4">
        <form method="post" action="{{ route('complainants.update', $complainant->id) }}" autocomplete="off">
            @method('patch')
            @csrf
            <input type="hidden" name="complainant_id" id="complainant_id" value="{{ Arr::get($complainant, 'id') }}" />
            
            <div class="mb-3">
                <label for="full_name" class="form-label">AX ID</label>
                <p class="form-control" style="border:1px solid #ced4da; background-color : #e9ecef">{{Arr::get($complainant,'employee_id')}}</p>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Employee Status</label>
                <select class="form-control form-control-sm" id="status" name="status">
                    <option value="">Select Status</option>
                    @if(!empty($complainant_status))
                        @foreach(config('constants.complainant_status') as $name => $id)
                            <option value="{{ $id }}"
                                {{ (old('status') !== null && old('status') == $id) || (!old('_token') && isset($complainant['status']) && $complainant['status'] == $id) ? 'selected' : '' }}>
                                {{ ucfirst($name) }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="mb-3">
                <label for="full_name" class="form-label">Name</label>
                <input value="@if(old('full_name')){{old('full_name')}}@elseif(empty(old('full_name')) && old('_token')) {{''}}@else{{Arr::get($complainant,'full_name')}}@endif" 
                    type="text" class="form-control" name="full_name" placeholder="Name" >
                    @if($errors->has('full_name'))
                        <div class="text-danger">{{ $errors->first('full_name') }}</div>
                    @endif
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input value="@if(old('email')){{old('email')}}@elseif(empty(old('email')) && old('_token')) {{''}}@else{{Arr::get($complainant,'email')}}@endif"
                    type="email" 
                    class="form-control" 
                    name="email" 
                    placeholder="Email address" >
                    @if($errors->has('email'))
                        <div class="text-danger">{{ $errors->first('email') }}</div>
                    @endif
                
            </div>

            <div class="mb-3">
                <label for="job_title" class="form-label">Job Title</label>
                <input value="@if(old('job_title')){{old('job_title')}}@elseif(empty(old('job_title')) && old('_token')) {{''}}@else{{Arr::get($complainant,'job_title')}}@endif"
                    type="job_title" 
                    class="form-control" 
                    name="job_title" 
                    placeholder="Job Title" >
                    @if($errors->has('job_title'))
                        <div class="text-danger">{{ $errors->first('job_title') }}</div>
                    @endif
                
            </div>

            <div class="mb-3">
                <label for="department" class="form-label">Department</label>
                <input value="@if(old('department')){{old('department')}}@elseif(empty(old('department')) && old('_token')) {{''}}@else{{Arr::get($complainant,'department')}}@endif"
                    type="department" 
                    class="form-control" 
                    name="department" 
                    placeholder="Department" >
                    @if($errors->has('department'))
                        <div class="text-danger">{{ $errors->first('department') }}</div>
                    @endif
            </div>

            <div class="mb-3">
                <label for="mobile_number" class="form-label">Mobile Number</label>
                <input value="@if(old('mobile_number')){{old('mobile_number')}}@elseif(empty(old('mobile_number')) && old('_token')) {{''}}@else{{Arr::get($complainant,'mobile_number')}}@endif" 
                    type="text" class="form-control" name="mobile_number" placeholder="Mobile Number" maxlength="11" minlength="11" onkeydown="return isNumberKey(event);">
                    @if($errors->has('mobile_number'))
                        <div class="text-danger">{{ $errors->first('mobile_number') }}</div>
                    @endif
            </div>

            <div class="mb-3">
                <label for="office_location" class="form-label">Office Location</label>
                <input value="@if(old('office_location')){{old('office_location')}}@elseif(empty(old('office_location')) && old('_token')) {{''}}@else{{Arr::get($complainant,'office_location')}}@endif"
                    type="office_location" 
                    class="form-control" 
                    name="office_location" 
                    placeholder="Office Location" >
                    @if($errors->has('office_location'))
                        <div class="text-danger">{{ $errors->first('office_location') }}</div>
                    @endif
                
            </div>

            <div class="mb-3">
                <label for="date_of_joining" class="form-label">Date of Joining</label>
                <input 
                    value="@if(old('date_of_joining')){{ old('date_of_joining') }}@elseif(isset($complainant['date_of_joining'])){{ \Carbon\Carbon::parse($complainant['date_of_joining'])->format('Y-m-d') }}@endif"
                    type="date" 
                    class="form-control" 
                    name="date_of_joining" >
                    @if($errors->has('date_of_joining'))
                        <div class="text-danger">{{ $errors->first('date_of_joining') }}</div>
                    @endif
                
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Change Password</label>
                <input type="password" autocomplete="off" class="form-control" name="password" placeholder="Password" >
                @if($errors->has('password'))
                    <div class="text-danger">{{ $errors->first('password') }}</div>
                @endif
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input type="password" autocomplete="off" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password">
                @if($errors->has('confirm_password'))
                    <div class="text-danger">{{ $errors->first('confirm_password') }}</div>
                @endif
            </div>

            <button type="submit" class="btn bg-theme-green text-white d-inline-flex align-items-center gap-3">Update Employee</button>
            <a href="{{ route('complainants.index') }}" class="btn bg-theme-dark text-white">Cancel</a>
        </form>
    </div>
</div>
@endsection

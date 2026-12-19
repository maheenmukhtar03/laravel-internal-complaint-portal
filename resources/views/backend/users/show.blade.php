@extends('backend.layouts.app-master')
@section('content')

<div class="page-title-section border-bottom mb-0.5 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">Show User</h3>
        <small class="text-white">Manage your User here.</small>
    </div>
</div>
<div class="page-content bg-white p-lg-5 px-2">
    <div class="form-section-fields mb-5 form-section-title m-xl-0 mx-2 my-3">
        <h4 class="fw-bold mt-0">User Information:</h4>
    </div>
    <div class="mb-4 border-0">
        <div class="card-body">
            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Name:</b></p>
                </div>
                <div class="inner-value">
                    <p class="text-muted mb-0"> {{ $user->name }}</p>
                </div>
            </div>
            
            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Email:</b></p>
                </div>
                <div class="inner-value">
                        <p class="text-muted mb-0"> {{ $user->email }} </p>
                </div>
            </div>

            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Username:</b></p>
                </div>
                <div class="inner-value">
                    <p class="text-muted mb-0">{{ $user->roles->first()->name }}</p>
                </div>
            </div>

            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Role:</b></p>
                </div>
                <div class="inner-value">
                    <p class="text-muted mb-0">{{$user->roles->first()->name}}</p>
                </div>
            </div>
        </div>
    </div>
    <div>&nbsp;</div>
    <div class="mb-3">
        <a href="{{ route('users.edit', $user->id) }}" class="btn bg-theme-green text-white d-inline-flex align-items-center gap-3">Edit</a>
        <a href="{{ route('users.index') }}" class="btn btn-default">Back</a>
    </div>
</div>
@endsection

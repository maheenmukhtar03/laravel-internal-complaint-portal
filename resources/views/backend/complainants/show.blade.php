@extends('backend.layouts.app-master')
@section('content')
<div class="page-title-section border-bottom mb-0.5 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">Show Employee</h3>
        <small class="text-white">Manage your Employee here.</small>
    </div>
</div>
<div class="page-content bg-white p-lg-5 px-2">
    <div class="form-section-fields mb-5 form-section-title m-xl-0 mx-2 my-3">
        <h4 class="fw-bold mt-0">Employee Information:</h4>
    </div>
    <div class="mb-4 border-0">
        <div class="card-body">

            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>AX ID:</b></p>
                </div>
                <div class="inner-value">
                    <p class="text-muted mb-0"> {{ $complainant->employee_id }}</p>
                </div>
            </div>

            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Status:</b></p>
                </div>
                <div class="inner-value">
                    <p class="text-muted mb-0">{{ ucfirst(array_search($complainant->status, config('constants.complainant_status')) ?? 'NO STATUS FOUND') }}</p>
                </div>
            </div>

            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Name:</b></p>
                </div>
                <div class="inner-value">
                    <p class="text-muted mb-0"> {{ $complainant->full_name }}</p>
                </div>
            </div>
            
            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Email:</b></p>
                </div>
                <div class="inner-value">
                        <p class="text-muted mb-0"> {{ $complainant->email }} </p>
                </div>
            </div>

            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Job Title:</b></p>
                </div>
                <div class="inner-value">
                        <p class="text-muted mb-0"> {{ $complainant->job_title }} </p>
                </div>
            </div>

            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Department:</b></p>
                </div>
                <div class="inner-value">
                        <p class="text-muted mb-0"> {{ $complainant->department }} </p>
                </div>
            </div>

            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Mobile Number:</b></p>
                </div>
                <div class="inner-value">
                    @if(!empty($complainant->mobile_number))
                        <a class="d-flex align-items-center text-decoration-none"
                            href="tel:{{ $complainant->mobile_number }}"><i
                                class="fa fa-phone me-2"></i>
                            <span>{{ $complainant->mobile_number }}</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Office Location:</b></p>
                </div>
                <div class="inner-value">
                        <p class="text-muted mb-0"> {{ $complainant->office_location }} </p>
                </div>
            </div>

            <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                <div class="inner-label">
                    <p class="mb-0"><b>Date of Joining:</b></p>
                </div>
                <div class="inner-value">
                        <p class="text-muted mb-0"> @if(!empty(Arr::get($complainant, 'date_of_joining'))){{ date(config('constants.date_format'), strtotime(Arr::get($complainant, 'date_of_joining'))) }} @endif </p>
                </div>
            </div>

        </div>
    </div>
    <div>&nbsp;</div>
    <div class="mb-3">
        <a href="{{ route('complainants.edit', $complainant->id) }}" class="btn bg-theme-green text-white d-inline-flex align-items-center gap-3">Edit</a>
        <a href="{{ route('complainants.index') }}" class="btn btn-default">Back</a>
    </div>
</div>
@endsection

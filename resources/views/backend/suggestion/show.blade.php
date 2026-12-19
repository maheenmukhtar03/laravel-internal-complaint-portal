@extends('backend.layouts.app-master')
@section('content')
<style>
    :root {
        --primary-color: #57a79e;
        --hover-color: rgb(100 197 186);
        --bg-light: #f8f9fa;
    }
    .row {
        margin-right: 30px !important;
        margin-left: 0px !important;
    }

    body {
        font-family: Arial;
    }

    /* Style the tab */
    .tab {
        overflow: hidden;
        border: 1px solid #ccc;
        background-color: #f1f1f1;
    }

    /* Style the buttons inside the tab */
    .tab button {
        background-color: inherit;
        float: left;
        border: none;
        outline: none;
        cursor: pointer;
        padding: 14px 16px;
        transition: 0.3s;
        font-size: 17px;
    }

    /* Change background color of buttons on hover */
    .tab button:hover {
        background-color: #ddd;
    }

    /* Create an active/current tablink class */
    .tab button.active {
        background-color: #ccc;
    }

    /* Style the tab content */
    .tabcontent {
        display: none;
        padding: 6px 12px;
        border: 1px solid #ccc;
        border-top: none;
    }
    .row h6 {
        color: #2c3e50;
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 0.5rem;
        display: inline-block;
        
    }
    .col-sm-2 {
        margin-top: 7px !important;
    }
</style>

<div class="page-title-section border-bottom mb-0.5 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">Suggestion Details</h3>
    </div>
    <div class="text-lg-end text-center">
        <div class="btn-group chart-filter-btns mt-lg-0 mt-4" role="group">
            <a class="btn btn-sm rounded bg-theme-green-light ms-xl-0 me-xl-2 me-lg-2 me-md-2 me-sm-2 mx-1 filters border-0 text-theme-green fw-bold"
                href="{{ route('suggestion.index') }}">Back</a>
        </div>
    </div>
</div>

<div class="page-content bg-white p-lg-5 px-2">
    <div class="row g-4">
        <!-- Suggestion Card -->
        <div class="col-12">
            <div class="card shadow-sm rounded-4 border-0" style="background: linear-gradient(135deg, #ffffff, #f8f9fa);">
                <div class="card-header bg-light fw-semibold text-dark d-flex align-items-center">
                    <i class="fa-solid fa fa-quote-left text-success me-2 text-theme-green"></i>
                    Suggestion
                </div>
                <div class="card-body px-4 py-4">
                    <p class="fs-5 text-body">
                        {!! Arr::get($suggestionData, 'suggestion') !!}
                    </p>
                </div>
                <!-- Meta Info as Card Footer -->
                <div class="card-footer d-flex flex-wrap justify-content-between align-items-center text-muted small bg-white pt-3 px-4 border-0">
                    <div class="d-flex align-items-center mb-2 mb-sm-0 fw-semibold">
                        <i class="fa-solid fa fa-calendar-days me-2 text-theme-green"></i>
                        <span>
                            @if(!empty(Arr::get($suggestionData,'created_at')))
                                {{ date(config('constants.date_time_format'), strtotime(Arr::get($suggestionData, 'created_at'))) }}
                            @else
                                N/A
                            @endif
                        </span>
                    </div>
                    <div class="d-flex align-items-center fw-semibold">
                        <i class="fa-solid fa fa-user me-2 text-theme-green"></i>
                        <span>
                            {{ Arr::get($suggestionData->employee,'full_name') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>












@endsection

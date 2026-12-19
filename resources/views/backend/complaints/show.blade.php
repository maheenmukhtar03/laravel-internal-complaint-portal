@extends('backend.layouts.app-master')
@section('content')
    <style>
        :root {
            --primary-color: #57a79e;
            --hover-color: rgb(100 197 186);
            --bg-light: #f8f9fa;
        }
        .row {
            margin-right: 0px !important;
            margin-left: 0px !important;
        }
        h6.card-header.p-2 {
            font-size: 16px;
            margin-bottom: 0;
        }

        .col-md-12,.col-md-6 {
            padding: 0;
            position: relative;
        }

        .card.mb-3 {
            margin-bottom: 10px !important;
            min-height: 90%;
        }

        .card .card-header {
            margin-bottom: 0;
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

    <div
        class="page-title-section border-bottom mb-0.5 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
        <div class="p-title">
            <h3 class="fw-bold text-white m-0">Ticket Details</h3>
            <h5 class="text-white mb-0"><b>Ticket #</b>{{ Arr::get($complaintData, 'complaint_num') }}</h5>
        </div>
        <div class="text-lg-end text-center">
            <div class="btn-group chart-filter-btns mt-lg-0 mt-4" role="group">
                <a class="btn btn-sm rounded bg-theme-green-light ms-xl-0 me-xl-2 me-lg-2 me-md-2 me-sm-2 mx-1 filters border-0 text-theme-green fw-bold"
                    href="{{ route('complaints.index') }}">Back</a>
                @if (Auth::user()->can('complaints.follow.up'))
                    <a class="btn btn-sm rounded bg-theme-green-light me-2 filters border-0 text-theme-green fw-bold"
                        href="{{ route('complaints.follow.up', $complaintData->id) }}">Follow
                        Up</a>
                @endif
            </div>
        </div>
    </div>
    <div class="page-content bg-white p-lg-5 px-2">
        <div class="mb-4 border-0">
            <div class="card-body">

                <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block justify-content-between">
                    <div class="inner-row-item d-flex gap-4">
                        <div class="inner-label">
                            <p class="mb-0"><b>Subject:</b></p>
                        </div>
                        <div class="inner-value">
                            @if (!empty(Arr::get($complaintData, 'title')))
                                <p class="text-muted mb-0">{{ Arr::get($complaintData, 'title') }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="inner-row-item d-flex gap-2">
                        <div class="inner-label">
                            <p class="mb-0"><b>Date:</b></p>
                        </div>
                        <div class="inner-value">
                            <p class=" mb-0">
                                <strong>
                                    @if(!empty(Arr::get($complaintData,'created_at')))
                                        {{ date(config('constants.date_time_format'), strtotime(Arr::get($complaintData, 'created_at'))) }}
                                    @endif
                                </strong>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                    <div class="inner-label">
                        <p class="mb-0"><b>Status:</b></p>
                    </div>
                    <div class="inner-value">
                        <p class="text-muted mb-0"> {{ Arr::get($complaintData->complaintStatus, 'name') }}</p>
                    </div>
                </div>
                
                <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                    <div class="inner-label">
                        <p class="mb-0"><b>Complainant:</b></p>
                    </div>
                    <div class="inner-value">
                        @if (!empty(Arr::get($complaintData->complainant, 'full_name')))
                            <p class="text-muted mb-0"> {{ Arr::get($complaintData->complainant, 'full_name') }} 
                                @if (!empty(Arr::get($complaintData->complainant, 'email')))
                                    ({{ Arr::get($complaintData->complainant, 'email') }})
                                @endif
                            </p>
                        @endif
                    </div>
                </div>

                <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                    <div class="inner-label">
                        <p class="mb-0"><b>Complainant Mobile Number:</b></p>
                    </div>
                    <div class="inner-value">
                        @if (!empty(Arr::get($complaintData->complainant, 'mobile_number')))
                            <p class="text-muted mb-0">
                            </p>
                            <a class="d-flex align-items-center text-decoration-none"
                                href="tel:{{ Arr::get($complaintData->complainant, 'mobile_number') }}"><i
                                    class="fa fa-phone me-2"></i>
                                <span>{{ Arr::get($complaintData->complainant, 'mobile_number') }}</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                    <div class="inner-label">
                        <p class="mb-0"><b>Ticket Category:</b></p>
                    </div>
                    <div class="inner-value">
                        <p class="text-muted mb-0">{{ Arr::get($complaintData->category, 'name') }}</p>
                    </div>
                </div>

            @if (!empty($complaintGrievanceData))
                <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                    <div class="inner-label">
                        <p class="mb-0"><b>Date Of Grievance:</b></p>
                    </div>
                    <div class="inner-value">
                        <p class="text-muted mb-0">{{ date(config('constants.date_time_format'), strtotime(Arr::get($complaintGrievanceData, 'grievance_date'))) }}</p>
                    </div>
                </div>

                <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                    <div class="inner-label">
                        <p class="mb-0"><b>Location Of Incident:</b></p>
                    </div>
                    <div class="inner-value">
                        <p class="text-muted mb-0">{{ Arr::get($complaintGrievanceData, 'incident_location') }}</p>
                    </div>
                </div>
                
                @if(!empty(Arr::get($complaintGrievanceData, 'witness_name')))
                    <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                        <div class="inner-label">
                            <p class="mb-0"><b>Witness Name @if(!empty(Arr::get($complaintGrievanceData, 'witness_phone'))) | Witness Phone @endif</b></p>
                        </div>
                        <div class="inner-value">
                            <p class="text-muted mb-0">{{ Arr::get($complaintGrievanceData, 'witness_name') }} @if(!empty(Arr::get($complaintGrievanceData, 'witness_phone'))) | {{ Arr::get($complaintGrievanceData, 'witness_phone') }} @endif</p>
                        </div>
                    </div>
                @elseif(!empty(Arr::get($complaintGrievanceData, 'witness_phone')))
                    <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                        <div class="inner-label">
                            <p class="mb-0"><b>Witness Phone</b></p>
                        </div>
                        <div class="inner-value">
                            <p class="text-muted mb-0">{{ Arr::get($complaintGrievanceData, 'witness_phone') }}</p>
                        </div>
                    </div>
                @endif
                <div class="row">
                    <div class="col-md-6">
                        <!--card 0-->
                        <div class="card mb-3">
                            <h6 class="card-header p-2">Description of Grievance</h6>
                            <div class="card-body">
                                <div class="row">
                                    {!! Arr::get($complaintGrievanceData, 'grievance_description') !!}
                                </div>
                            </div>
                        </div>
                        <!--//card 0-->
                    </div>
                    <div class="col-md-6">
                        <!--card 0-->
                        <div class="card mb-3">
                            <h6 class="card-header p-2">Description Of Incident</h6>
                            <div class="card-body">
                                <div class="row">
                                    {!! Arr::get($complaintGrievanceData, 'incident_description') !!}
                                </div>
                            </div>
                        </div>
                        <!--//card 0-->
                    </div>
                </div>
                

                @if(!empty(Arr::get($complaintGrievanceData, 'witness_statement')))
                    <div class="row">
                        <div class="col-md-12">
                            <!--card 0-->
                            <div class="card mb-3">
                                <h6 class="card-header p-2">Witness Statement</h6>
                                <div class="card-body">
                                    <div class="row">
                                        {!! Arr::get($complaintGrievanceData, 'witness_statement') !!}
                                    </div>
                                </div>
                            </div>
                            <!--//card 0-->
                        </div>
                    </div>
                @endif

                <div class="row">
                @if(!empty(Arr::get($complaintGrievanceData, 'grievance_action')))
                    <div class="@if(!empty(Arr::get($complaintGrievanceData, 'desired_resolution'))) col-md-6 @else col-md-12 @endif">
                        <!--card 0-->
                        <div class="card mb-3">
                            <h6 class="card-header p-2">Actions Taken So Far (if any)</h6>
                            <div class="card-body">
                                <div class="row">
                                    {!! Arr::get($complaintGrievanceData, 'grievance_action') !!}
                                </div>
                            </div>
                        </div>
                        <!--//card 0-->
                    </div>
                @endif
                @if(!empty(Arr::get($complaintGrievanceData, 'desired_resolution')))
                    <div class=" @if(!empty(Arr::get($complaintGrievanceData, 'grievance_action'))) col-md-6 @else col-md-12 @endif">
                        <!--card 0-->
                        <div class="card mb-3">
                            <h6 class="card-header p-2">Desired Resolution or Outcome</h6>
                            <div class="card-body">
                                <div class="row">
                                    {!! Arr::get($complaintGrievanceData, 'desired_resolution') !!}
                                </div>
                            </div>
                        </div>
                        <!--//card 0-->
                    </div>
                @endif
                </div>
            @endif
            
            <!--Row 2-->
            <div class="row">
                <div class="col-md-12">
                    <!--card 1-->
                    <div class="card mb-3">
                        <h6 class="card-header">Description</h6>
                        <div class="card-body">
                            <div class="row">
                                {!! Arr::get($complaintData, 'description') !!}
                            </div>
                        </div>
                    </div>
                    <!--//card 1-->
                </div>
            </div>
            <!--Row 2-->

            @if ($complaintDocument->isNotEmpty())
            <!--Row 4-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-3 p-0">
                        <h6 class="card-header">Ticket Documents</h6>
                        <div class="card-body">
                            <div class="row">
                                <div class="container">
                                    <div class="row flex-wrap">
                                            @foreach ($complaintDocument as $row)
                                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12">
                                                    <div class="py-2 px-2" style="box-shadow: 0 0 10px 0 #ddd;">
                                                        <div class="d-flex align-items-center gap-2">
                                                            @if (Helper::isFileExtensionForIcon(Arr::get($row, 'file')))
                                                                <img class="center"
                                                                    src="{{ asset(config('constants.files.filetypes')) }}/{{ Helper::isFileExtensionForIcon(Arr::get($row, 'file')) }}">
                                                            @else
                                                                <img class="center"
                                                                    src="{{ asset(config('constants.files.filetypes')) }}//file.png">
                                                            @endif
                                                            <a class="viewFile"
                                                                data-filepath="{{ asset(config('constants.files.complaint_documents')) }}/{{ Arr::get($row, 'file') }}"
                                                                download>View</a>
                                                            <a class="downloadFile"
                                                                data-filepath="{{ asset(config('constants.files.complaint_documents')) }}/{{ Arr::get($row, 'file') }}"
                                                                download>Download</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>


    <script>
        $(document).on('click', '.downloadFile', function(e) {
            e.preventDefault(); //stop the browser from following

            var filepath = $(this).attr('data-filepath');
            var link = document.createElement('a');
            link.href = filepath;
            link.download = filepath.split('/').pop(); // Extract the file name from the path
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });

        $(document).on('click', '.viewFile', function(e) {
            e.preventDefault(); //stop the browser from following

            var filepath = $(this).attr('data-filepath');
            window.open(filepath, '_blank');
        });
    </script>


@endsection

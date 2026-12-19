@extends('frontend.layouts.app-master')
@section('content')
    <style>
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
                    href="{{ route('complaints') }}">Back</a>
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
                            <p class="text-muted mb-0">{{ Arr::get($complaintData, 'title') }}</p>
                        </div>
                    </div>

                    <div class="inner-row-item d-flex gap-2">
                        <div class="inner-label">
                            <p class="mb-0"><b>Date:</b></p>
                        </div>
                        <div class="inner-value">
                            <p class=" mb-0">
                                <strong>@if(!empty(Arr::get($complaintData,'created_at')))
                                    {{ date(config('constants.date_time_format'), strtotime(Arr::get($complaintData, 'created_at'))) }}
                                    @endif</strong>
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
                        <p class="text-muted mb-0"> {{ Arr::get($complaintData->complainant, 'full_name') }}
                            ({{ Arr::get($complaintData->complainant, 'email') }})</p>
                    </div>
                </div>

                <div class="inner-row d-xl-flex d-lg-flex d-md-flex d-sm-block d-block gap-4 my-1">
                    <div class="inner-label">
                        <p class="mb-0"><b>Complainant Mobile Number:</b></p>
                    </div>
                    <div class="inner-value">
                        <p class="text-muted mb-0">

                        </p>
                        <a class="d-flex align-items-center text-decoration-none"
                            href="tel:{{ Arr::get($complaintData->complainant, 'mobile_number') }}"><i
                                class="fa fa-phone me-2"></i>
                            <span>{{ Arr::get($complaintData->complainant, 'mobile_number') }}</span></a>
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

            <!--Row 1-->
            <div class="row">
                <div class="col-md-12">
                    <!--card 0-->
                    <div class="card mb-3">
                        <h6 class="card-header">Subject</h6>
                        <div class="card-body">
                            <div class="row">
                                {{ Arr::get($complaintData, 'title') }}
                            </div>
                        </div>
                    </div>
                    <!--//card 0-->
                </div>
            </div>
            <!--Row 1-->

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

            <!--Row 4-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-3 p-0">
                        <h6 class="card-header">Ticket Documents</h6>
                        <div class="card-body">
                            <div class="row">
                                <div class="container">
                                    <div class="row flex-wrap">
                                        @if (!empty($complaintDocument))
                                            @foreach ($complaintDocument as $row)
                                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                                                    <div class="py-2 px-2" style="box-shadow: 0 0 10px 0 #ddd;">
                                                        <div class="d-flex align-items-center gap-2">
                                                            @if (Helper::isFileExtensionForIcon(Arr::get($row, 'file')))
                                                                <img class="center"
                                                                    src="{{ asset(config('constants.files.filetypes')) }}/{{ Helper::isFileExtensionForIcon(Arr::get($row, 'file')) }}">
                                                            @else
                                                                <img class="center"
                                                                    src="{{ asset(config('constants.files.complaint_documents')) }}/{{ Arr::get($row, 'file') }}">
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
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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

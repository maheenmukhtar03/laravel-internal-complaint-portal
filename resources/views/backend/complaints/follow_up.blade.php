@extends('backend.layouts.app-master')

@section('content')

<!--Summer note -->
<link href="{!! url('assets/css/summernote/summernote-bs4.min.css') !!}" rel="stylesheet">
<script src="{!! url('assets/js/summernote/summernote-bs4.min.js') !!}"></script>
<script src="{!! url('assets/js/summernote/summernote-ext-rtl.js') !!}"></script>
<!--Summer note -->
<style>
    .card .card-header h4{
        display: inline;
    }
</style>
<div
        class="page-title-section border-bottom mb-0.5 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
        <div class="p-title">
            <h3 class="fw-bold text-white m-0">Follow up #{{ Arr::get($complaint,'complaint_num') }}</h3>
        </div>
        <span class="float-right text-white"><strong>{{ Arr::get($complaint->complaintStatus,'name') }}</strong></span>
    </div>
    <div class="page-content bg-white p-lg-5 px-2">

                @if(!empty($complaint))


                <!--Row 1-->
                <div class="row">
                    <div class="col-md-12">
                        <!--card 0-->
                        <div class="card mb-3">
                            <h6 class="card-header">
                                {{ Arr::get($complaint,'title') }}
                            </h6>
                            <div class="card-body">
                                <div class="row">
                                    {!! Arr::get($complaint,'description') !!}
                                </div>
                            </div>

                            <div class="card-footer text-muted">
                                <strong>{{ ucwords(Arr::get($complaint->complainant,'full_name'))}}</strong> <span
                                    class="float-right"><small>@if(!empty(Arr::get($complaint,
                                        'created_at'))){{ date("M d, Y", strtotime(Arr::get($complaint, 'created_at'))) }}@endif
                                    </small></span>
                            </div>
                        </div>
                        <!--//card 0-->
                    </div>
                </div>
                <!--Row 1-->

                @endif

                @if(Auth::user()->can('complaints.follow.up.saved'))
                
                <div class="row">
                    <div class="col-md-12">                
                        <div class="card mb-3">
                            <h6 class="card-header">
                                <label for="job_status_id" class="form-label">Status </label>
                            </h6>    
                            <form class="py-2 px-4" action="{{ route('complaints.follow.up.saved', $complaint->id) }}"
                            method="POST" autocomplete="off">
                                @csrf
                                <input type="hidden" name="complaint_id" value="{{ Arr::get($complaint,'id')}}">

                                <select class="form-control form-control-sm" id="complaint_status_id" name="complaint_status_id">
                                    <option value=''>Select Status</option>
                                    @if(!empty($complaintStatuses) )
                                    @foreach($complaintStatuses as $complaintStatus)
                                    @if(old('complaint_status_id') == Arr::get($complaintStatus, 'id'))
                                    <option value="{{ trim(Arr::get($complaintStatus, 'id')) }}" selected>
                                        {{trim(Arr::get($complaintStatus, 'name'))}}</option>
                                    @elseif(old('_token') == null && !empty(Arr::get($complaint, 'complaint_status_id')) &&
                                    (Arr::get($complaint, 'complaint_status_id')== Arr::get($complaintStatus, 'id')) )
                                    <option value="{{ trim(Arr::get($complaintStatus, 'id')) }}" selected>
                                        {{trim(Arr::get($complaintStatus, 'name'))}}</option>
                                    @else
                                    <option value="{{trim(Arr::get($complaintStatus, 'id'))}}">
                                        {{trim(Arr::get($complaintStatus, 'name'))}}</option>
                                    @endif
                                    @endforeach
                                    @endif
                                </select>

                                <div class="form-group row mt-4">
                                    <label for="job_status_id" class="form-label">Description</label>
                                    <textarea class="form-control summernote" name="description" rows="3"
                                        cols="50">@if(old('description')){{old('description')}}@elseif(empty(old('description')) && old('_token')) {{''}} @endif</textarea>
                                </div>
                                
                                <div class="mt-3 text-end">
                                    <button class="btn btn-sm py-2 px-3 btn-info">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @endif

    </div>
<!--//card-->
<br>
@if(isset($complaintFollowUps) && count($complaintFollowUps) > 0)
    <div class="card">
        <div class="card-header">
            <span><strong>Comments</strong></span>
        </div>
        <div class="card-body">
            @foreach($complaintFollowUps as $complaintFollowUp)
            <div class="row">
                <div class="col-md-12">
                    <!--card 0-->
                    <div class="card mb-3">
                        <h6 class="card-header"></h6>
                        <div class="card-body">
                            <div class="row">
                                {!! Arr::get($complaintFollowUp,'description') !!}
                            </div>
                        </div>
                        <div class="card-footer text-muted">
                            <strong>{{ ucwords(Arr::get($complaintFollowUp->user,'name'))}}
                                <span class="float-right">
                                    <small>
                                        @if(!empty(Arr::get($complaintFollowUp,'created_at')))
                                            {{ date("M d, Y", strtotime(Arr::get($complaintFollowUp, 'created_at'))) }}
                                        @endif
                                        | {{ Arr::get($complaintFollowUp->complaintStatus,'name') }} 
                                    </small>
                                </span>
                            </strong>
                        </div>
                    </div>
                    <!--//card 0-->
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endif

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
</script>
@endsection
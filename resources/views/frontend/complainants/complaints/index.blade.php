@extends('frontend.layouts.app-master')
@section('title', 'Speak Up')
@section('content')

<style>
    tr[data-url] {
      cursor: pointer;
      transition: background-color 0.3s;
    }
    
    tr[data-url]:hover {
      background-color: #f0f0f0;
    }
</style>

<div
    class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">My Complaint</h3>
        <small class="text-white">Manage your Complaint here.</small>
    </div>
    <div class="text-xl-start text-md-center text-center mt-xl-0 mt-3">
        <div class="btn-group" role="group">
            <a href="{{ route('complaints.create') }}" class="text-decoration-none">
                <small type="button"
                    class="btn btn-sm rounded bg-theme-green-light me-2 border-0 text-theme-green fw-bold d-flex align-items-center p-2 gap-2">
                    <i class="fa fa-solid fa-file-circle-plus"></i>
                    <span>New Complaint</span>
                </small>
            </a>
        </div>
    </div>

</div>


<div class="page-content bg-white p-lg-5 px-2">
    <div class="bg-light p-4 rounded">
    <div class="table-section">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Complaint #</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($complaints))
                @foreach($complaints as $complaint)
                <tr>
                    <td>{{Arr::get($complaint,'complaint_num')}}</td>
                    <td>Submitted</td>

                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <div class="d-flex">
        {!! $complaints->appends(Request::except('page'))->render() !!}
    </div>
    </div>
</div>

<script>
    $("#showFilterBox").click(function() {
        $("#filterBox").toggle();
    });    

</script>
    
@endsection
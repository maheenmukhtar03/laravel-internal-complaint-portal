@extends('backend.layouts.app-master')

@section('content')
<div class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">Logs</h3>
         <small class="text-white">Manage your Logs here.</small>
    </div>
    <div class="text-xl-start text-md-center text-center mt-xl-0 mt-3">
        <div class="btn-group" role="group">
            <small id="showFilterBox" type="button"
                class="btn btn-sm rounded bg-theme-green-light me-2 border-0 text-theme-green fw-bold d-flex align-items-center p-2 gap-2"><i
                    class="fa fa-solid fa-filter"></i> <span>Filter</span>
            </small>
        </div>
    </div>
</div>
<div class="page-content bg-white p-lg-5 px-2">
    <div class="bg-light p-4 rounded">
        <div class="" id="filterBox" style="display:none;">
            <form class="form-inline" method="GET" action="{{ route('logs.index') }}">
                <div class="row mb-3">
                    <div class="col-xxl-3 col-xl-3 col-lg-12 col-md-12 mb-xxl-3 mb-xl-3 mb-lg-3 mb-3">
                        <label>User Name</label>
                        <input type="text" name="user_name" class="form-control" value="{{ request('user_name') }}">
                    </div>
                    <div class="col-xxl-3 col-xl-3 col-lg-12 col-md-12 mb-xxl-3 mb-xl-3 mb-lg-3 mb-3">
                        <label>URL</label>
                        <input type="text" name="url" class="form-control" value="{{ request('url') }}">
                    </div>
                    <div class="col-xxl-3 col-xl-3 col-lg-12 col-md-12 mb-xxl-3 mb-xl-3 mb-lg-3 mb-3">
                        <label>IP</label>
                        <input type="text" name="ip" class="form-control" value="{{ request('ip') }}">
                    </div>
                    <div class="col-xxl-3 col-xl-3 col-lg-12 col-md-12 mb-xxl-0 mb-xl-0 mb-lg-0 mb-3">
                        <small>From:</small>
                        <input type="hidden" value="{{date('Y-m-d h:i:s A')}}" name="val" />
                        <input type="date" class="form-control p-2" name="created_at_from"
                            value="{{ substr($filterData['created_at_from'],0,10) ?? '' }}">
                    </div>
                    <div class="col-xxl-3 col-xl-3 col-lg-12 col-md-12 mb-xxl-0 mb-xl-0 mb-lg-0 mb-3">
                        <small>To:</small>
                        <input type="date" class="form-control p-2" name="created_at_to"
                            value="{{ substr($filterData['created_at_to'],0,10) ?? '' }}">
                    </div>
                    
                    <div class="form-group  mb-3 col-md-12 mt-2 gap-2 d-inline-flex justify-content-end">
                        <button type="submit"
                            class="btn bg-theme-green text-white p-2 d-inline-flex align-items-center gap-1"
                            id="consult">
                            <span>Search</span>
                            <i alt="Search" class="fa fa-search"></i>
                        </button>
                        <a href="{{ route('logs.index') }}"
                            class="btn bg-theme-dark text-white p-2 d-inline-flex align-items-center gap-1 text-decoration-none">
                            <span>Clear</span>
                            <i class="fa fa-solid fa-arrows-rotate"></i></a>
                    </div>
                </div>
            </form>
        </div>
        <div
            class="d-xxl-flex d-xl-flex d-lg-flex  d-block my-2 align-items-center justify-content-between text-center text-xxl-start text-xl-start text-lg-start">
            @if ($logs->total() > 0)
                <div class="showing-result-section">
                    Showing results {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }}
                </div>
            @else
                <div class="showing-result-section">
                    No results found.
                </div>
            @endif

            <div class="d-flex justify-content-end">
                {!! $logs->appends(Request::except('page'))->onEachSide(0)->links() !!}
            </div>

        </div>
        <div class="table-scroll-hr">
            <table class="table table-bordered table-striped table-compact">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>User Name</th>
                        <th>URL</th>
                        <th>IP</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $index => $log)
                        <tr>
                            <td>
                                {{ $logs->firstItem() + $index }}
                            </td>
                            <td>
                                {{ $log->user_name ?? 'N/A' }}
                            </td>
                            <td>{{env('APP_URL')}}/{{ $log->url }}</td>
                            <td>{{ $log->ip }}</td>
                            <td>{{ $log->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No logs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>


$("#showFilterBox").click(function() {
    $("#filterBox").toggle();
});


</script>

@endsection

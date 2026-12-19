@extends('backend.layouts.app-master')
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
        <h3 class="fw-bold text-white m-0">Suggestions</h3>
        <small class="text-white">Manage Suggestions here.</small>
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
            <form class="form-inline" method="GET" action="{{ route('suggestion.index') }}">
                <div class="row mb-3">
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
                        <a href="{{ route('suggestion.index') }}"
                            class="btn bg-theme-dark text-white p-2 d-inline-flex align-items-center gap-1 text-decoration-none">
                            <span>Clear</span>
                            <i class="fa fa-solid fa-arrows-rotate"></i></a>
                    </div>
                </div>
            </form>
        </div>
        <div
            class="d-xxl-flex d-xl-flex d-lg-flex  d-block my-2 align-items-center justify-content-between text-center text-xxl-start text-xl-start text-lg-start">
            @if ($suggestions->total() > 0)
                <div class="showing-result-section">
                    Showing results {{ $suggestions->firstItem() }} to {{ $suggestions->lastItem() }} of {{ $suggestions->total() }}
                </div>
            @else
                <div class="showing-result-section">
                    No results found.
                </div>
            @endif

            <div class="d-flex justify-content-end">
                {!! $suggestions->appends(Request::except('page'))->onEachSide(0)->links() !!}
            </div>

        </div>



        <div class="table-scroll-hr">
            <table class="table table-bordered table-striped table-compact table-sm" onclick="return clickableTable(event);">
                <thead>
                    <tr>
                        <th>Suggestion</th>
                        <th>Suggested By</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @if(!empty($suggestions))
                    @foreach($suggestions as $suggestion)
                    <tr data-url="{{ route('suggestion.show', $suggestion->id) }}">
                        <td>{!! \Illuminate\Support\Str::limit(Arr::get($suggestion, 'suggestion'), 20, '...') !!}</td>
                        <td>{{Arr::get($suggestion->employee,'full_name')}}</td>
                        <td>@if(!empty(Arr::get($suggestion,'created_at')))
                            {{ date(config('constants.date_time_format'), strtotime(Arr::get($suggestion, 'created_at'))) }}
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            {!! $suggestions->appends(Request::except('page'))->render() !!}
        </div>
    </div>
</div>

<script>
    $("#showFilterBox").click(function() {
        $("#filterBox").toggle();
    });    

</script>

@endsection
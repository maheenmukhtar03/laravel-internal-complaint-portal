@extends('backend.layouts.app-master')

@section('content')
<div
    class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">Employees</h3>
        <small class="text-white"> Manage your Employee here.</small>
    </div>
    <div class="text-xl-start text-md-center text-center mt-xl-0 mt-3">
        <div class="btn-group" role="group">
            <small id="showFilterBox" type="button"
                class="btn btn-sm rounded bg-theme-green-light me-2 border-0 text-theme-green fw-bold d-flex align-items-center p-2 gap-2"><i
                    class="fa fa-solid fa-filter"></i> <span>Filter</span></small>

        </div>
        @if(Auth::user()->can('complainants.export'))
            <div class="btn-group" role="group">
                <a href="{{ route('complainants.export') }}" class="btn btn-sm rounded bg-theme-green-light me-2 border-0 text-theme-green fw-bold d-flex align-items-center p-2 gap-2">
                    <i class="fa fa-file-excel-o"></i> Export
                </a>
            </div>
        @endif

    </div>

</div>
<div class="page-content bg-white p-lg-5 px-2">
    <div class="bg-light p-4 rounded">
        <div class="" id="filterBox" @if (request()->has('employee_id') || request()->has('name')) 
                        style="display:block;" 
                @else 
                        style="display:none;" 
                @endif>
            <form class="form-inline" method="GET" action="{{ route('complainants.index') }}">
                <div class="row mb-3">

                    <div class="col-md-3 mb-3">
                        <input type="text" class="form-control" autocomplete="off" name="employee_id"
                            value="{{ Arr::get($filterData, 'employee_id') ?? '' }}" placeholder="Ax ID">
                    </div>

                    <div class="col-md-3 mb-3">
                        <input type="text" class="form-control" autocomplete="off" name="name"
                            value="{{ Arr::get($filterData, 'name') ?? '' }}" placeholder="Name">
                    </div>

                    <div class="col-md-3 mb-3">
                        <input type="text" class="form-control" autocomplete="off" name="department"
                            value="{{ Arr::get($filterData, 'department') ?? '' }}" placeholder="Department">
                    </div>

                    <div class="col-md-3 mb-3">
                        <select id="complainant_status" class="form-control" name="complainant_status">
                            <option value=''>Status</option>
                            @if(!empty(config('constants.complainant_status')) )
                                @foreach(config('constants.complainant_status') as $value =>$key)
                                    @if(Arr::get($filterData, 'complainant_status')!=null && Arr::get($filterData, 'complainant_status')== $key)
                                        <option value="{{ trim($key) }}" selected>{{ ucfirst(trim($value)) }}</option>
                                    @else
                                        <option value="{{ trim($key) }}">{{ ucfirst(trim($value)) }}</option>
                                    @endif
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <select id="is_change_password" class="form-control" name="is_change_password">
                            <option value=''>Password Changed</option>
                            @if(!empty(config('constants.must_change_password_options')) )
                                @foreach(config('constants.must_change_password_options') as $key =>$value)
                                    @if(Arr::get($filterData, 'is_change_password')!=null && Arr::get($filterData, 'is_change_password')== $key)
                                        <option value="{{ trim($key) }}" selected>{{trim($value)}}</option>
                                    @else
                                        <option value="{{trim($key)}}">{{trim($value)}}</option>
                                    @endif
                                @endforeach
                            @endif
                        </select>
                    </div>


                </div>
                <div class="row mb-3">
                    <div class="col-sm-12  text-end">
                        <button type="submit"
                            class="btn bg-theme-green text-white p-2 d-inline-flex align-items-center gap-1">Search</button>
                        <a href="{{ route('complainants.index') }}"
                            class="btn bg-theme-dark text-white p-2 d-inline-flex align-items-center gap-1 text-decoration-none">Reset</a>
                    </div>

                </div>
            </form>
        </div>
        <div class="d-xxl-flex d-xl-flex d-lg-flex  d-block my-2 align-items-center justify-content-between text-center text-xxl-start text-xl-start text-lg-start">
            <div class="showing-result-section">
                Showing results {{ ($complainants->currentPage() - 1) * config('constants.per_page') + 1 }} to
                {{ min($complainants->currentPage() * config('constants.per_page'), $complainants->total()) }} of
                {{ $complainants->total() }}
            </div>
            <div class="d-flex justify-content-end">
                {!! $complainants->appends(Request::except('page'))->render() !!}
            </div>
        </div>
        <div class="table-scroll-hr">
            <table class="table table-striped border">
                <tr>
                    <th scope="col" width="1%">AX ID</th>
                    <th scope="col" width="15%">Status</th>
                    <th scope="col" width="15%">Name</th>
                    <th scope="col" width="15%">Department</th>
                    <th scope="col" width="15%">Password Changed</th>
                    <th scope="col" width="1%">Complaints</th>
                    <th scope="col" width="1%" colspan="3">Action</th>
                </tr>
                @foreach ($complainants as $key => $complainant)
                    <tr>
                        <td>{{Arr::get($complainant,'employee_id')}}</td>
                        <td>{{ ucfirst(array_search(Arr::get($complainant,'status'), config('constants.complainant_status')) ?? '') }}</td>
                        <td>{{Arr::get($complainant,'full_name')}}</td>
                        <td>{{Arr::get($complainant,'department')}}</td>
                        <td>@if(!empty(Arr::get($complainant,'must_change_password'))) {{config('constants.must_change_password_options.1');}} @else {{config('constants.must_change_password_options.0');}} @endif</td>
                        <td class="text-center">{{ $complainant->complaints_count }}</td>
                        <td>
                            @if(Auth::user()->can('complainants.show'))    
                                <a href="{{ route('complainants.show', $complainant->id) }}"
                                class="btn btn-warning btn-sm">Show</a>
                            @endif     
                        </td>
                        <td>
                            @if(Auth::user()->can('complainants.edit'))
                                <a href="{{ route('complainants.edit', $complainant->id) }}"
                                class="btn btn-info btn-sm">Edit</a>
                            @endif   
                        </td>
                        <td>
                            @if(Auth::user()->can('complainants.destroy'))
                                {!! Form::open(['method' => 'DELETE','route' => ['complainants.destroy',
                                $complainant->id],'style'=>'display:inline','onsubmit' => 'return ConfirmDelete()' ]) !!}
                                {!! Form::submit('Delete', ['class' => 'btn btn-danger btn-sm']) !!}
                                {!! Form::close() !!}
                             @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
        <div class="d-flex justify-content-end">
            {!! $complainants->appends(Request::except('page'))->render() !!}
        </div>
    </div>
</div>


<script>

    //Filter Box Toggle
    $("#showFilterBox").click(function() {
        $("#filterBox").toggle();
    }); 

</script>
@endsection

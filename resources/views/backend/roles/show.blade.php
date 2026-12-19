@extends('backend.layouts.app-master')

@section('content')
<div class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">{{ ucfirst($role->name) }} Role</h3>
            <small class="text-white">Manage your Role here.</small>
    </div>
</div>
<div class="page-content bg-white p-lg-5 px-2">
    <div class="row">
        <div class="col-lg-12">
            <div class="form-section mb-5">
                <div class="form-section mb-5 form-section-title m-xl-0 mx-2 my-3">
                    <h4 class="fw-bold mt-0">Assigned Permissions</h4>
                </div>
            </div>
            <div class="container mt-4">
                <div class="table-scroll-hr">
                    <table class="table table-bordered table-striped table-compact">
                        <thead>
                            <th scope="col" width="40%">Description</th>
                            <th scope="col" width="20%">Name</th>
                            <th scope="col" width="1%">Guard</th> 
                        </thead>
                        @foreach($rolePermissions as $permission)
                                @if(in_array($permission->name,config('constants.admin_user_default_action')))
                                    @php continue; @endphp
                                @endif
                                
                                @php
                                    $routeDescription = config('constants.admin_action_with_description');
                                    $description = $permission->name;
                                @endphp
                                
                                @if(!empty($routeDescription[$permission->name]))
                                    @php $description = $routeDescription[$permission->name]; @endphp
                                @endif
                        
                            <tr>
                                <td>{{ $description }}</td>
                                <td>{{ $permission->name }}</td>
                                <td>{{ $permission->guard_name }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
            <div>&nbsp;</div>
            <div class="mb-3">
                <a href="{{ route('roles.edit', $role->id) }}" class="btn bg-theme-green text-white d-inline-flex align-items-center gap-3">Edit</a>
                <a href="{{ route('roles.index') }}" class="btn btn-default">Back</a>
            </div>
        </div>
    </div>
</div>
@endsection

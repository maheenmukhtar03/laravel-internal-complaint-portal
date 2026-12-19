@extends('backend.layouts.app-master')

@section('content')
    <div
        class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
        <div class="p-title">
            <h3 class="fw-bold text-white m-0">Users</h3>
            <small class="text-white">Manage your users here.</small>
        </div>
        <div class="text-xl-start text-md-center text-center mt-xl-0 mt-3">
            <div class="btn-group" role="group">
                <a href="{{ route('users.create') }}" class="text-decoration-none">
                    <small id="" type="button"
                        class="btn btn-sm rounded bg-theme-green-light me-2 border-0 text-theme-green fw-bold d-flex align-items-center p-2 gap-2"><i
                            class="fa fa-solid fa-user-plus"></i><span>New User</span></small>
                </a>
                <small id="showFilterBox" type="button"
                    class="btn btn-sm rounded bg-theme-green-light me-2 border-0 text-theme-green fw-bold d-flex align-items-center p-2 gap-2"><i
                        class="fa fa-solid fa-filter"></i> <span>Filter</span>
                </small>

            </div>
        </div>

    </div>
    <div class="page-content bg-white p-lg-5 px-2">
        <div class="bg-light p-4 rounded">


            {{-- <form class="form-inline" method="GET">
            <input type="hidden" id="dashboardFilter" placeholder="dashboardFilter" name="dashboard_filter"
                maxlength="50" value="{{ $dashboardFilter}}">
        </form> --}}
            <!--Assign To Modal -->
            <div id="modalDiv"></div>

            <div class="" id="filterBox" style="display:none;">
                <form class="form-inline" method="GET" action="{{ route('users.index') }}">
                    <div class="row mb-3">
                        <!-- <div class="col-lg-8 d-flex flex-wrap"> -->

                            <div class="col-md-4 mb-2">
                                <input type="text" class="form-control p-2" autocomplete="off" name="full_name"
                                    value="{{ $filterData['full_name'] ?? '' }}" placeholder="Full Name">
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class="form-control p-2" autocomplete="off" name="user_email"
                                    value="{{ $filterData['user_email'] ?? '' }}" placeholder="Email">
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class="form-control p-2" autocomplete="off" name="user_name"
                                    value="{{ $filterData['user_name'] ?? '' }}" placeholder="Username">
                            </div>
                        <!-- </div> -->

                        <div class="form-group  mb-3 col-md-12 mt-2 gap-2 d-inline-flex justify-content-end">
                            <button type="submit"
                                class="btn bg-theme-green text-white p-2 d-inline-flex align-items-center gap-1"
                                id="consult">
                                <span>Search</span>
                                <i alt="Search" class="fa fa-search"></i>
                            </button>
                            <a href="{{ route('users.index') }}"
                                class="btn bg-theme-dark text-white p-2 d-inline-flex align-items-center gap-1 text-decoration-none">
                                <span>Clear</span>
                                <i class="fa fa-solid fa-arrows-rotate"></i></a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="d-xxl-flex d-xl-flex d-lg-flex  d-block my-2 align-items-center justify-content-between text-center text-xxl-start text-xl-start text-lg-start">
                <div class="showing-result-section">
                    Showing results {{ ($users->currentPage() - 1) * config('constants.per_page') + 1 }} to
                        {{ min($users->currentPage() * config('constants.per_page'), $users->total()) }} of {{ $users->total() }}
                </div>  
                <div class="d-flex justify-content-center">
                    {!! $users->links() !!}
                </div>

            </div>

            <div class="table-scroll-hr">
                <table class="table table-bordered table-striped table-compact">
                    <thead>
                        <tr>
                            <th scope="col" width="1%">#</th>
                            <th scope="col" width="15%">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col" width="10%">Username</th>
                            <th scope="col" width="10%">Roles</th>
                            <th scope="col" width="10%">Last Login</th>
                            <th scope="col" width="1%" colspan="3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            @if ($user->email == 'admin@example.com')
                                @php continue; @endphp
                            @endif

                            <tr>
                                <th scope="row">{{ $user->id }}</th>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->username }}</td>
                                <td>
                                    @foreach ($user->roles as $role)
                                        <span class="badge bg-primary">{{ $role->name }}</span>
                                    @endforeach
                                </td>
                                <td>{{ $user->last_login }}</td>
                                <td><a href="{{ route('users.show', $user->id) }}" class="btn btn-warning btn-sm">Show</a>
                                </td>
                                <td><a href="{{ route('users.edit', $user->id) }}" class="btn btn-info btn-sm">Edit</a>
                                </td>
                                <td>
                                    {!! Form::open([
                                        'method' => 'DELETE',
                                        'route' => ['users.destroy', $user->id],
                                        'style' => 'display:inline',
                                        'onsubmit' => 'return ConfirmDelete()',
                                    ]) !!}
                                    {!! Form::submit('Delete', ['class' => 'btn btn-danger btn-sm']) !!}
                                    {!! Form::close() !!}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between">
                {!! $users->links() !!}
            </div>

        </div>
    </div>
    <!--Assign To Modal -->
    <div id="modalDiv"></div>
    <script type="text/javascript">
        function ConfirmDelete() {
            var x = confirm("Are you sure you want to delete?");
            if (x) {
                return true;
            } else {

                event.preventDefault();
                return false;
            }
        }

        $("#showFilterBox").click(function() {
            $("#filterBox").toggle();
        });

    </script>


@endsection

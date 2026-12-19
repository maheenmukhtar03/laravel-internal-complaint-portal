<div class="sidebar-close-btn text-end">
    <i class="fa fa-close fa-2x text-white"></i>
</div>
<div class="sidebar-logo-section px-4 pt-3 pb-1">
    <div class="sidebar-logo">
        <a href="{{ route('complaints') }}" class="text-decoration-none">
            <img class="img-fluid " src="{{asset('assets/website/images/logo-two-white.png')}}" />
        </a>
    </div>
</div>
<div class="admin-side-menu-section ">
    <ul class="list-group list-group-flush mt-4 list-unstyled ">
        <li class="list-item px-2 @if(Request::segment(1) =='complaints') active @endif py-3">
            <div class="d-flex align-items-center justify-content-between gap-2  cursor-pointer "
                data-bs-toggle="collapse" data-bs-target="#complaints">
                <span class="d-flex align-items-center gap-3 text-white"><i
                        class="fa fa-person-chalkboard text-theme-green fa-2x"></i>

                        Complaints </span>
                <i class="fa fa-solid fa-angle-down text-theme-green"></i>
            </div>
            <div class="collapse mt-3 ms-5 show" id="complaints" style="">
                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                    <li class="py-2"><a href="{{route('complaints')}}"
                            class="text-start text-decoration-none d-flex gap-3 align-items-center text-white">
                            <i class="fa fa-solid fa-list-check text-theme-green"></i> My
                            Complaints</a>
                    </li>
                    <li class="py-2"><a href="{{route('complaints.create')}}"
                            class="text-start text-decoration-none d-flex gap-3 align-items-center text-white">
                            <i class="fa fa-solid fa-upload text-theme-green"></i>
                            Add New </a></li>
                </ul>
            </div>


        </li>
        <!--<li class="list-item px-2 @if(Request::segment(1) =='suggestion') active @endif py-3">
            <div class="d-flex align-items-center justify-content-between gap-2  cursor-pointer "
                data-bs-toggle="collapse" data-bs-target="#suggestion">
                <span class="d-flex align-items-center gap-3 text-white"><i
                        class="fa fa-chalkboard-teacher text-theme-green fa-2x"></i>

                        Suggestions </span>
                <i class="fa fa-solid fa-angle-down text-theme-green"></i>
            </div>
            <div class="collapse mt-3 ms-5 show" id="suggestion" style="">
                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                    <li class="py-2"><a href="{{-- {{ route('complainant.suggestion.form') }} --}}" 
                            class="text-start text-decoration-none d-flex gap-3 align-items-center text-white">
                            <i class="fa fa-solid fa-comments-o text-theme-green"></i> Add New</a>
                    </li>
                </ul>
            </div>


        </li>-->
    </ul>
</div>


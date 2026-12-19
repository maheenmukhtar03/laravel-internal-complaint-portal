@if(Session::get('success', false))
    <div class="alert alert-success" role="alert">
        <i class="fa fa-check fa-2x"></i>
        {{ Session::get('success') }}
    </div>
@endif

@error('error')
    <div class="alert alert-danger">{{$message}}</div>  
@enderror
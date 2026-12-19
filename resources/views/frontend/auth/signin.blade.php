@extends('frontend.layouts.auth-master')
@section('title', 'Login')
@section('content')

<style>
    .btn-azure {
        background-color: #0078D4;
        color: white;
        transition: background-color 0.3s ease;
    }

    .btn-azure:hover {
        background-color: #000000;
        color: white;
    }

    @media (max-width: 576px) {
        .btn-azure span {
            font-size: 0.9rem;
        }
    }
</style>
<div class="login-section bg-dark h-100">
    <div class="container-fluid h-100">
        <div class="row h-100">
            <div class="col-lg-3 p-0 login-inner-section-col flex-grow-1 position-relative">

                <div class="login-inner-section">
                    <div class="logo-section my-5 p-4">
                        <a class="text-decoration-none" href="/"><img
                                src="{{asset('assets/website/images/logo-two-white.png')}}" class="w-50" alt="logo"
                                srcset=""></a>
                    </div>
                    <div class="login-form-heading">
                        <h5>Welcome,</h5>
                        <h6>Please Login to your Speak Up Web Portal.</h6>
                    </div>
                    <div class="back-to-home">
                        <!--<a href="/home"
                            class="text-end text-white d-flex justify-content-center text-white text-decoration-none gap-2 p-3">
                            <i class="fa fa-solid fa-arrow-left-long"></i> <small> Back to Home</small>
                        </a>-->
                    </div>
                    <div class="login-form-section p-4 bg-theme-dark my-5 ">
                        <div class="login-form">
                            @include('frontend.includes.partials.messages')
                           
                            <form method="post" action="{{ route('signin.perform') }}" class="login-form">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                <div class="form-group mt-4">
                                    <input type="text" autocomplete="off" class="form-control border-0 p-3" id="employee_id"
                                        name="employee_id" maxlength="50" value="{{old('employee_id')}}"
                                        placeholder="Enter your Employee Id">
                                    @if($errors->has('employee_id'))
                                    <div class="text-danger text-left">{{ $errors->first('employee_id') }}</div>
                                    @endif
                                </div>
                                <div class="form-group mt-4 d-flex">
                                    <input type="password" autocomplete="off" class="form-control border-0 p-3"
                                        name="password" placeholder="Enter your Password">
                                    @if($errors->has('password'))
                                    <div class="text-danger">{{ $errors->first('password') }}</div>
                                    @endif
                                </div>
                                <div class="form-group my-2">
                                    <div class="col-sm-12">
                                        <span class="recaptcha-wrapper">{!! Captcha::display() !!}</span>
                                        @if($errors->has('g-recaptcha-response'))
                                        <div class="text-danger">{{ $errors->first('g-recaptcha-response') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="form-group mt-2">
                                    <div class="row align-items-center">
                                        <div class="col-lg-6">
                                            <button type="submit"
                                                class="form-control btn text-white bg-theme-green rounded submit p-2">Login</button>
                                        </div>
                                        <div class="col-lg-6  text-end">
                                            <div class="form-check">
                                                <label
                                                    class="form-check-label d-flex align-items-baseline justify-content-end gap-2"
                                                    for="flexCheckChecked">
                                                    <input class="form-check-input" type="checkbox" name="remember"
                                                        value="1" checked id="flexCheckChecked">
                                                    <small>
                                                        Remember Me
                                                    </small>
                                                </label>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                     
                        <div class="social-btns-section p-4 text-center d-none">
                            <div class="d-lg-flex text-center align-items-center justify-content-center gap-4 ">

                                <div class="social-btns d-flex justify-content-center gap-2 my-3">
                                    <i
                                        class="fa fa-brands fa-facebook-f rounded-circle p-2 border-light text-white bg-theme-green"></i>

                                    <i
                                        class="fa fa-brands fa-twitter rounded-circle p-2 border-light text-white bg-theme-green"></i>

                                    <i
                                        class="fa fa-solid fa-globe rounded-circle p-2 border-light text-white bg-theme-green"></i>

                                    <i
                                        class="fa fa-brands fa-youtube rounded-circle p-2 border-light text-white bg-theme-green"></i>

                                    <i
                                        class="fa fa-brands fa-instagram rounded-circle p-2 border-light text-white bg-theme-green"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    @include('backend.layouts.includes.auth-footer')
                </div>
            </div>
            <div class="col-lg-8 p-0 flex-grow-1 d-lg-block d-none auth-img-container-bg">

                <div class="bg-image-gradient">
                    <!-- <img src="{{asset('assets/images/acme-store-wide-view.jpg')}}" class="img-responsive" alt=""> -->
                </div>
            </div>

        </div>
    </div>
</div>




@endsection

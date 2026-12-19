@extends('frontend.layouts.app-master')
@section('title', 'Change Password')
@section('content')

<div
    class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">Change Password</h3>
        @if(!empty(Auth::guard('complainant')->user()->must_change_password))
        <small class="text-white">Please change your password before submitting a ticket.</small>
        @endif
    </div>

</div>
<div class="page-content bg-white p-lg-5 px-2">

    <div class="alert alert-danger" id="error" style="display:none"></div>
    <div class="alert alert-success" id="success" style="display:none"></div>

    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
    <input type="hidden" id="selected" name="selected" value="complaint" />
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12">
            <div class="form-section mb-3">
                <div class="form-section-fields ms-4">
                    <div class="row mb-3 flex-column">
                        <label class="col-form-label col-form-label-sm fw-bold" for="current_password">Current Password<span style="color: red"> * </span></label>
                        <div class="">
                            <input type="password" autocomplete="off" class="form-control form-control-sm" id="current_password" name="current_password" maxlength="50" value="{{old('current_password')}}">
                            <div id="currentPasswordDiv" class="text-danger" style="display:none"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-section mb-3">
                <div class="form-section-fields ms-4">
                    <div class="row mb-3 flex-column">
                        <label for="new_password" class="col-form-label col-form-label-sm fw-bold">New Password<span style="color: red"> * </span></label>
                        <div class="">
                            <input type="password" autocomplete="off" class="form-control form-control-sm" id="new_password" name="new_password" maxlength="50" value="{{old('new_password')}}">
                            <div id="newPasswordDiv" class="text-danger" style="display:none"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section mb-3">
                <div class="form-section-fields ms-4">
                    <div class="row mb-3 flex-column">
                        <label for="new_confirm_password" class="col-form-label col-form-label-sm fw-bold">Confirm Password<span style="color: red"> * </span></label>
                        <div class="">
                            <input type="password" autocomplete="off" class="form-control form-control-sm" id="new_confirm_password" name="new_confirm_password" maxlength="50" value="{{old('new_confirm_password')}}">
                            <div id="newConfirmPasswordDiv" class="text-danger" style="display:none"></div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row mb-5">
                <div class="form-btn text-end">
                    <button type="submit" id="ajaxSubmit"
                        class="btn bg-theme-green text-white d-inline-flex align-items-center gap-3" value="Submit">
                        <i class="fa fa-key"></i> Change Password</button>
                </div>
            </div>


        </div>
    </div>
</div>




        <script>
            jQuery(document).ready(function() {
                jQuery('#ajaxSubmit').click(function(e) {
                    e.preventDefault();
                    $.ajaxSetup({
                        headers: {
                            //'X-CSRF-TOKEN': $("#_token").val()
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    jQuery.ajax({
                        url: "{{ route('change.password.perform') }}",
                        method: 'post',
                        data: {
                            current_password: jQuery('#current_password').val(),
                            new_password: jQuery('#new_password').val(),
                            new_confirm_password: jQuery('#new_confirm_password').val()
                        },
                        success: function(result) {

                            $("#success").hide();
                            $('#error').hide();
                            $("#success").html('');
                            $('#error').html('');

                            $('#currentPasswordDiv').html('');
                            $('#newPasswordDiv').html('');
                            $('#newConfirmPasswordDiv').html('');

                            if (result.errors) {
                                var sessionErrorMessage = false;
                                //current_password
                                if (result.errors.current_password) {
                                    sessionErrorMessage = true;
                                    $('#currentPasswordDiv').show();
                                    $('#currentPasswordDiv').append(result.errors.current_password);
                                }

                                //new_password
                                if (result.errors.new_password) {
                                    sessionErrorMessage = true;
                                    $('#newPasswordDiv').show();
                                    $('#newPasswordDiv').append(result.errors.new_password);
                                }

                                //new_confirm_password
                                if (result.errors.new_confirm_password) {
                                    sessionErrorMessage = true;
                                    $('#newConfirmPasswordDiv').show();
                                    $('#newConfirmPasswordDiv').append(result.errors.new_confirm_password);
                                }

                                //sesion error message
                                if (!sessionErrorMessage) {
                                    $('#error').show();
                                    $("#error").html(result.errors);
                                }

                            } else if (result.message) {
                                $('#error').show();
                                $("#error").html(result.message);
                            } else {
                                $('#success').show();
                                $("#success").html(result.success);
                                resetFields();
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1000);
                            }
                        },
                        error: function(data, textStatus, errorThrown) {
                            $('#error').show();
                            $('#error').html('Unable to process request. Please refresh the page and try again!!');
                        }

                    });
                });
            });


            function resetFields() {
                $('#current_password').val('');
                $('#new_password').val('');
                $('#new_confirm_password').val('');
            }
        </script>

        @endsection
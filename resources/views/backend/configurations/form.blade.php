@extends('backend.layouts.app-master')

@section('content')

<div class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
        <div class="p-title">
            <h3 class="fw-bold text-white m-0">Configurations</h3>
            <small class="text-white">Manage your Configurations here.</small>

        </div>
</div>


<div class="page-content bg-white p-lg-5 px-2">

    <div class="alert alert-danger" id="error" style="display:none"></div>
    <div class="alert alert-success" id="success" style="display:none"></div>
    <div class="container mt-4">
        <form method="POST" action="{{ route('configurations.save') }}">
            @csrf
            <div class="row">
                <div class="col-lg-12">

                    <div class="container mt-4">

                        <div class="mb-3">
                            <label for="inputName">Tickets Unresolved Remind Cron Enable:</label>
                            <select id="tickets_unresolved_remind_cron_enable" class="form-control" name="tickets_unresolved_remind_cron_enable">
                                @if(!empty($booleanOptions) )
                                @foreach($booleanOptions as $key =>$value)
                                @if(old('_token') && old('tickets_unresolved_remind_cron_enable') === $key)
                                <option value="{{ trim($key) }}" selected>{{trim($value)}}</option>
                                @elseif( old('_token') === null && Arr::get($configurations,
                                'tickets_unresolved_remind_cron_enable')==$key && array_key_exists(Arr::get($configurations,
                                'tickets_unresolved_remind_cron_enable'), $booleanOptions) )
                                <option value="{{ trim($key) }}" selected>{{trim($value)}}</option>
                                @else
                                <option value="{{trim($key)}}">{{trim($value)}}</option>
                                @endif
                                @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="tickets_unresolved_remind_days_from_now" class="form-label">Tickets Unresolved Days:</label>
                            <input type='text' class="form-control" id="tickets_unresolved_remind_days_from_now"
                                name="tickets_unresolved_remind_days_from_now"
                                value="{{Arr::get($configurations, 'tickets_unresolved_remind_days_from_now')}}">
                        </div>

                        <div class="mb-3">
                            <label for="supervisors" class="form-label">Supervisors:</label>
                            <input type='text' class="form-control" id="supervisors"
                                name="supervisors"
                                value="{{Arr::get($configurations, 'supervisors')}}">
                        </div>

                        <div class="mb-3">
                            <label for="committee_members" class="form-label">Committee Members:</label>
                            <input type='text' class="form-control" id="committee_members"
                                name="committee_members"
                                value="{{Arr::get($configurations, 'committee_members')}}">
                        </div>

                        <div class="mb-3">
                            <label for="speak_up_master" class="form-label">Speak Up Master:</label>
                            <input type='text' class="form-control" id="speak_up_master"
                                name="speak_up_master"
                                value="{{Arr::get($configurations, 'speak_up_master')}}">
                        </div>

                        <div class="mb-3">
                            <label for="inputName">Enable Users No Password Change 48hrs Cron:</label>
                            <select id="disable_users_no_password_change_48hrs_cron" class="form-control" name="disable_users_no_password_change_48hrs_cron">
                                @if(!empty($booleanOptions) )
                                @foreach($booleanOptions as $key =>$value)
                                @if(old('_token') && old('disable_users_no_password_change_48hrs_cron') === $key)
                                <option value="{{ trim($key) }}" selected>{{trim($value)}}</option>
                                @elseif( old('_token') === null && Arr::get($configurations,
                                'disable_users_no_password_change_48hrs_cron')==$key && array_key_exists(Arr::get($configurations,
                                'disable_users_no_password_change_48hrs_cron'), $booleanOptions) )
                                <option value="{{ trim($key) }}" selected>{{trim($value)}}</option>
                                @else
                                <option value="{{trim($key)}}">{{trim($value)}}</option>
                                @endif
                                @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="password_change_time_limit_hours" class="form-label">Password Change Time Limit (Hours):</label>
                            <input type='text' class="form-control" id="password_change_time_limit_hours"
                                name="password_change_time_limit_hours"
                                value="{{Arr::get($configurations, 'password_change_time_limit_hours')}}">
                        </div>

                        <div class="mb-3">
                            <label for="inputName">Delete Logs Cron Enable:</label>
                            <select id="delete_logs_cron_enable" class="form-control" name="delete_logs_cron_enable">
                                @if(!empty($booleanOptions) )
                                @foreach($booleanOptions as $key =>$value)
                                @if(old('_token') && old('delete_logs_cron_enable') === $key)
                                <option value="{{ trim($key) }}" selected>{{trim($value)}}</option>
                                @elseif( old('_token') === null && Arr::get($configurations,
                                'delete_logs_cron_enable')==$key && array_key_exists(Arr::get($configurations,
                                'delete_logs_cron_enable'), $booleanOptions) )
                                <option value="{{ trim($key) }}" selected>{{trim($value)}}</option>
                                @else
                                <option value="{{trim($key)}}">{{trim($value)}}</option>
                                @endif
                                @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="delete_log_days" class="form-label">Delete Logs Cron Days:</label>
                            <input type='text' class="form-control" id="delete_log_days"
                                name="delete_log_days"
                                value="{{Arr::get($configurations, 'delete_log_days')}}">
                        </div>

                        <div class="form-group">
                            <label for="inputName">Delete Logs Cron Interval:</label>
                            <input type='text' class="form-control" id="delete_logs_cron_interval" name="delete_logs_cron_interval" value="{{Arr::get($configurations, 'delete_logs_cron_interval')}}">
                            <small>Please enter values like * * * * * </small>
                            <pre>
                                * * * * *
                                | | | | |
                                | | | | +---- Day of the Week   (range: 1-7, 1 standing for Monday)
                                | | | +------ Month of the Year (range: 1-12)
                                | | +-------- Day of the Month  (range: 1-31)
                                | +---------- Hour              (range: 0-23)
                                +------------ Minute            (range: 0-59)
                                Example: 0 0 * * * Daily at midnight
                            </pre>
                        </div>

                        <div class="form-group">
                            <label for="inputName">Unresolved Tickets Cron Interval:</label>
                            <input type='text' class="form-control" id="unresolved_tickets_cron_interval" name="unresolved_tickets_cron_interval" value="{{Arr::get($configurations, 'unresolved_tickets_cron_interval')}}">
                            <small>Please enter values like * * * * * </small>
                        </div>

                        <div class="form-group">
                            <label for="inputName">No Password Change Cron Interval:</label>
                            <input type='text' class="form-control" id="password_change_cron_interval" name="password_change_cron_interval" value="{{Arr::get($configurations, 'password_change_cron_interval')}}">
                            <small>Please enter values like * * * * * </small>
                        </div>

                        <button type="submit"
                            class="btn bg-theme-green text-white d-inline-flex align-items-center gap-3">Save
                            Changes</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

</div>


<script>
$(document).ready(function() {
    $('.mySelect').select2({
        placeholder: "--Select--", // Placeholder Text
        allowClear: true // Optional Clear Button
    });
});
</script>

<!--Select 2 -->
<link href="{!! url('assets/css/select2.min.css') !!}" rel="stylesheet">
<script src="{!! url('assets/js/select2.min.js') !!}"></script>


@endsection
<div class="d-flex flex-wrap col-xxl-12 col-xl-12 col-lg-12 col-md-12">
    <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12">
        <div class="form-section mb-5">
            <div class="form-section-fields mb-5 form-section-title m-xl-0 mx-2 my-3">
                <h4 class="fw-bold mt-0">Nature of Grievance:<span style="color: red"> * </span></h4>
            </div>
            <div class="form-section-fields ms-4">
                <div class="row mb-3 flex-column">
                    <label for="grievance_date" class="col-form-label col-form-label-sm fw-bold">Date of Grievance:</label>
                    <div class="">
                        <input type="date" class="form-control form-control-sm" maxlength="100"
                            id="grievance_date" name="grievance_date" onchange="checkFieldValidation(this);">
                        <div id="DateOfGrievanceErrorMsg" class="text-danger validation-message" style="display:none"></div>
                    </div>
                </div>
            </div>
            <div class="form-section-fields ms-4">
                <div class="row mb-3 flex-column">
                    <label for="grievance_description" class="col-form-label col-form-label-sm fw-bold mb-3">Description of Grievance:</label>
                    <div class="col-sm-12 text-left">
                        <textarea class="summer-note-text" name="grievance_description" id="grievance_description" onchange="checkFieldValidation(this);"></textarea>
                        <div id="GrievanceDescriptionErrorMsg" class="text-danger validation-message" style="display:none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12">
        <div class="form-section mb-5">
            <div class="form-section-fields mb-5 form-section-title m-xl-0 mx-2 my-3">
                <h4 class="fw-bold mt-0">Details of the Incident or Concern:<span style="color: red"> * </span></h4>
            </div>
            <div class="form-section-fields ms-4">
                <div class="row mb-3 flex-column">
                    <label for="incident_location" class="col-form-label col-form-label-sm fw-bold">Location of Incident:</label>
                    <div class="">
                        <input type="text" class="form-control form-control-sm" maxlength="100"
                            id="incident_location" name="incident_location" placeholder="Location of Incident" onchange="checkFieldValidation(this);">
                        <div id="IncidentLocationErrorMsg" class="text-danger validation-message" style="display:none"></div>
                    </div>
                </div>
            </div>
            <div class="form-section-fields ms-4">
                <div class="row mb-3 flex-column">
                    <label for="incident_description" class="col-form-label col-form-label-sm fw-bold mb-3">Description of the incident or concern in detail:</label>
                    <div class="col-sm-12 text-left">
                        <textarea class="summer-note-text" name="incident_description" id="incident_description" onchange="checkFieldValidation(this);"></textarea>
                        <div id="IncidentDescriptionErrorMsg" class="text-danger validation-message" style="display:none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="form-section mb-5">
            <div class="form-section-fields mb-5 form-section-title m-xl-0 mx-2 my-3">
                <h4 class="fw-bold mt-0">Witnesses (if any):</h4>
            </div>
            <div class="form-section-fields d-flex flex-wrap">
                <div class="ms-4 col-xxl-4 col-xl-11 col-lg-11 col-md-11">
                    <div class="row mb-3 flex-column">
                        <label for="witness_name" class="col-form-label col-form-label-sm fw-bold">Name:</label>
                        <div class="">
                            <input type="text" class="form-control form-control-sm" maxlength="100"
                                id="witness_name" name="witness_name" placeholder="Name" onchange="checkFieldValidation(this);">
                            <div id="WitnessNameErrorMsg" class="text-danger validation-message" style="display:none"></div>
                        </div>
                    </div>
                </div>
                <div class="ms-4 col-xxl-7 col-xl-11 col-lg-11 col-md-11">
                    <div class="row mb-3 flex-column">
                        <label for="witness_phone" class="col-form-label col-form-label-sm fw-bold">Contact information:</label>
                        <div class="">
                            <input type="text" class="form-control form-control-sm" maxlength="100"
                                id="witness_phone" name="witness_phone" placeholder="Contact information" onchange="checkFieldValidation(this);">
                            <div id="WitnessPhoneErrorMsg" class="text-danger validation-message" style="display:none"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-section-fields ms-4">
                <div class="row mb-3 flex-column">
                    <label for="witness_statement" class="col-form-label col-form-label-sm fw-bold">Statement:</label>
                    <div class="col-sm-12 text-left">
                        <textarea class="summer-note-text" name="witness_statement" id="witness_statement" onchange="checkFieldValidation(this);"></textarea>
                        <div id="WitnessStatementErrorMsg" class="text-danger validation-message" style="display:none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12">
        <div class="form-section mb-5">
            <div class="form-section-fields mb-5 form-section-title m-xl-0 mx-2 my-3">
                <h4 class="fw-bold mt-0">Actions Taken So Far (if any):</h4>
            </div>
            <div class="form-section-fields ms-4">
                <div class="row mb-3 flex-column">
                    <label for="grievance_action" class="col-form-label col-form-label-sm fw-bold mb-3">
                        <small>Describe any actions you have taken to address this concern before submitting this grievance:</small>
                    </label>
                    <div class="col-sm-12 text-left">
                        <textarea class="summer-note-text" name="grievance_action" id="grievance_action" onchange="checkFieldValidation(this);"></textarea>
                        <div id="GrievanceActionErrorMsg" class="text-danger validation-message" style="display:none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12">
        <div class="form-section mb-5">
            <div class="form-section-fields mb-5 form-section-title m-xl-0 mx-2 my-3">
                <h4 class="fw-bold mt-0">Desired Resolution or Outcome:</h4>
            </div>
            <div class="form-section-fields ms-4">
                <div class="row mb-3 flex-column">
                    <label for="desired_resolution" class="col-form-label col-form-label-sm fw-bold mb-3"><small>What resolution or outcome are you seeking by submitting this grievance?</small></label>
                    <br/>
                    <div class="col-sm-12 text-left">
                        <textarea class="summer-note-text" name="desired_resolution" id="desired_resolution" onchange="checkFieldValidation(this);"></textarea>
                        <div id="DesiredResolutionErrorMsg" class="text-danger validation-message" style="display:none"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="form-section mb-5">
            <div class="form-section-fields mb-5 form-section-title m-xl-0 mx-2 my-3">
                <h4 class="fw-bold mt-0">Urgency Level:<span style="color: red"> * </span></h4>
            </div>
            <div class="form-section-fields ms-4">
                <div class="row mb-3">
                    @php
                        $urgencyLevel = config('constants.urgency_level');
                    @endphp

                    <div class="d-flex flex-wrap gap-3 mt-2">
                        @foreach($urgencyLevel as $label => $value)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input bg-theme-green" type="radio" name="urgency_level"
                                    id="urgency_{{ $label }}" value="{{ $value }}"
                                    @if(old('urgency_level') == $value) checked @endif>
                                <label class="form-check-label text-capitalize" for="urgency_{{ $value }}">
                                    {{ $label }}
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <div id="UrgencyLevelErrorMsg" class="text-danger validation-message" style="display:none"></div>
                </div>
            </div>
        </div>
    </div>
</div>
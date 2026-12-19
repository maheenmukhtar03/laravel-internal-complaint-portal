<div class="col-lg-12">
    <div class="form-section mb-5">
        <div class="form-section-fields mb-5 form-section-title m-xl-0 mx-2 my-3">
            <h4 class="fw-bold mt-0">Employee Information:</h4>
        </div>
        <div class="form-section-fields ms-4">
            <div class="row">
                <div class="col-lg-4">
                    <div class="row mb-3 flex-column">
                        <label for="full_name" class="col-form-label col-form-label-sm fw-bold">
                            Name:
                        </label>
                        <div class="">
                            <p>
                                {{ $user->full_name }}
                            </p>
                        </div>
                    </div>                                
                </div>

                <div class="col-lg-4">
                    <div class="row mb-3 flex-column">
                        <label for="employee_id" class="col-form-label col-form-label-sm fw-bold">
                            Employee Code:
                        </label>
                        <div class="">
                            <p>
                                {{ $user->employee_id }}
                            </p>
                        </div>
                    </div>                                
                </div>

                <div class="col-lg-4">
                    <div class="row mb-3 flex-column">
                        <label for="email" class="col-form-label col-form-label-sm fw-bold">
                            Email:
                        </label>
                        <div class="field-wrapper" data-field="email">
                            <input type="text" autocomplete="off" class="form-control form-control-sm"
                                id="email" name="email" maxlength="50" value="{{ !empty($user->email) ? $user->email : '' }}" placeholder="Email">
                            <div id="EmailErrorMsg" class="text-danger validation-message" style="display:none"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="row mb-3 flex-column">
                        <label for="title" class="col-form-label col-form-label-sm fw-bold">
                            Mobile Number:
                        </label>
                        <div class="field-wrapper" data-field="mobile_number">
                            <input value="{{ !empty($user->mobile_number) ? $user->mobile_number : '' }}" type="text" class="form-control form-control-sm"
                                name="mobile_number" placeholder="Mobile Number" maxlength="11"
                                minlength="11" onkeydown="return isNumberKey(event);">
                            <div id="MobileNumberErrorMsg" class="text-danger validation-message" style="display:none"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="row mb-3 flex-column">
                        <label for="department" class="col-form-label col-form-label-sm fw-bold">
                            Department:
                        </label>
                        <div class="field-wrapper" data-field="department">
                            <input type="text" autocomplete="off" class="form-control form-control-sm" 
                                value="{{ !empty($user->department) ? $user->department : '' }}"
                                id="department" name="department" maxlength="50" placeholder="Department">
                            <div id="DepartmentErrorMsg" class="text-danger validation-message" style="display:none"></div>
                        </div>
                    </div>                                
                </div>

                <div class="col-lg-4">
                    <div class="row mb-3 flex-column">
                        <label for="job_title" class="col-form-label col-form-label-sm fw-bold">
                            Job Title:
                        </label>
                        <div class="field-wrapper" data-field="job_title">
                            <input type="text" autocomplete="off" class="form-control form-control-sm"
                                value="{{ !empty($user->job_title) ? $user->job_title : '' }}"
                                id="job_title" name="job_title" maxlength="50" placeholder="Job Title">
                            <div id="JobTitleErrorMsg" class="text-danger validation-message" style="display:none"></div>
                        </div>
                    </div>                                
                </div>

                <div class="col-lg-4">
                    <div class="row mb-3 flex-column">
                        <label for="date_of_joining" class="col-form-label col-form-label-sm fw-bold">
                            Date of Joining:
                        </label>
                        <div class="field-wrapper" data-field="date_of_joining">
                            <input type="date" autocomplete="off" class="form-control form-control-sm"
                                value="{{ !empty($user->date_of_joining) ? \Carbon\Carbon::parse($user->date_of_joining)->format('Y-m-d') : '' }}"
                                id="date_of_joining" name="date_of_joining" maxlength="50">
                            <div id="DateOfJoiningErrorMsg" class="text-danger validation-message" style="display:none"></div>
                        </div>
                    </div>                                
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var fields = ['email', 'mobile_number', 'department', 'job_title', 'date_of_joining'];

    fields.forEach(function (field) {
        var wrapper = document.querySelector(`.field-wrapper[data-field="${field}"]`);
        if (!wrapper) return;

        var input = wrapper.querySelector('input');
        if (input && input.value.trim() !== '') {
            var value = input.value;

            // Format the date from Y-m-d to d-m-Y for display
            if (field === 'date_of_joining') {
                const dateParts = value.split('-'); // [Y, m, d]
                if (dateParts.length === 3) {
                    value = `${dateParts[2]}-${dateParts[1]}-${dateParts[0]}`; // d-m-Y
                }
            }

            var p = document.createElement('p');
            
            p.innerText = value;
            wrapper.innerHTML = '';
            wrapper.appendChild(p);
        }
    });
});

</script>
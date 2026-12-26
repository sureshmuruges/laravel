@extends('addresses.layout')

@section('content')
    <div class="px-3 py-3">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-bottom-0 py-3">
                <h2 class="h4 font-weight-bold text-dark mb-0">Create New Address</h2>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('addresses.store') }}" method="POST">
                    @csrf

                    {{-- Row 1: Type | Company Code --}}
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="Type" class="form-label fw-bold">User Type</label>
                            <select class="form-select form-control" id="Type" name="Type">
                                <option value="client" {{ old('Type', 'client') == 'client' ? 'selected' : '' }}>Client</option>
                                <option value="vendor" {{ old('Type') == 'vendor' ? 'selected' : '' }}>Vendor</option>
                                <option value="both" {{ old('Type') == 'both' ? 'selected' : '' }}>Both</option>
                                <option value="shipper" {{ old('Type') == 'shipper' ? 'selected' : '' }}>Shipper</option>
                                <option value="consignee" {{ old('Type') == 'consignee' ? 'selected' : '' }}>Consignee</option>
                            </select>
                            <small class="text-muted">Default: Client</small>
                        </div>
                        <div class="col-md-6">
                            <label for="AccountCode" class="form-label fw-bold">
                                Company Code <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('AccountCode') is-invalid @enderror" id="AccountCode" name="AccountCode"
                                value="{{ old('AccountCode', $nextAccountCode) }}" placeholder="{{ $nextAccountCode }}"
                                maxlength="10" required>
                            @error('AccountCode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Auto-generated: {{ $nextAccountCode }}</small>
                        </div>
                    </div>

                    {{-- Row 2: Company Name --}}
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="CompanyName" class="form-label fw-bold">
                                Company Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('CompanyName') is-invalid @enderror" id="CompanyName" name="CompanyName"
                                value="{{ old('CompanyName') }}" maxlength="100" required>
                            @error('CompanyName')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="Country" class="form-label fw-bold">
                                Country <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-control @error('Country') is-invalid @enderror" id="Country" name="Country" required>
                                <option value="">Select Country</option>
                                <option value="India" {{ old('Country') == 'India' ? 'selected' : '' }}>India</option>
                                <option value="Other Than India" {{ old('Country') == 'Other Than India' ? 'selected' : '' }}>
                                    Other Than India</option>
                            </select>
                            @error('Country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 3: Address Line 1 | Address Line 2 --}}
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label id="ALine1Label" for="ALine1" class="form-label fw-bold">
                                Address Line 1 <span id="ALine1Star" class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('ALine1') is-invalid @enderror" id="ALine1" name="ALine1" value="{{ old('ALine1') }}"
                                maxlength="100">
                            @error('ALine1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small id="ALine1Help" class="text-muted"></small>
                        </div>
                        <div class="col-md-6">
                            <label id="ALine2Label" for="ALine2" class="form-label fw-bold">
                                Address Line 2 <span id="ALine2Star" class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('ALine2') is-invalid @enderror" id="ALine2" name="ALine2" value="{{ old('ALine2') }}"
                                maxlength="100">
                            @error('ALine2')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small id="ALine2Help" class="text-muted"></small>
                        </div>
                    </div>

                    {{-- Row 4: Location | Pincode --}}
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label id="LocationLabel" for="Location" class="form-label fw-bold">
                                Location <span id="LocationStar" class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('Location') is-invalid @enderror" id="Location" name="Location"
                                value="{{ old('Location') }}" maxlength="100">
                            @error('Location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label id="PincodeLabel" for="Pincode" class="form-label fw-bold">
                                Pincode <span id="PincodeStar" class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('Pincode') is-invalid @enderror" id="Pincode" name="Pincode" inputmode="numeric"
                                value="{{ old('Pincode') }}" maxlength="6">
                            @error('Pincode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small id="PincodeHelp" class="text-muted"></small>
                        </div>
                    </div>

                    {{-- State row --}}
                    <div class="row mb-3" id="stateRow">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="ddl_StateName" class="form-label fw-bold">
                                State <span id="StateStar" class="text-danger">*</span>
                            </label>
                            <select name="ddl_StateName" id="ddl_StateName" class="form-select form-control @error('State') is-invalid @enderror">
                                <option value="">---Select State---</option>
                                <option value="96">OTHER THAN INDIA</option>
                                <option value="99">CENTRE JURISDICTION</option>
                                <option value="97">OTHER TERRITORY</option>
                                <option value="35">ANDAMAN AND NICOBAR ISLANDS</option>
                                <option value="37">ANDHRA PRADESH</option>
                                <option value="28">ANDHRA PRADESH(BEFORE DIVISION)</option>
                                <option value="12">ARUNACHAL PRADESH</option>
                                <option value="18">ASSAM</option>
                                <option value="10">BIHAR</option>
                                <option value="04">CHANDIGARH</option>
                                <option value="22">CHATTISGARH</option>
                                <option value="26">DADRA AND NAGAR HAVELI</option>
                                <option value="25">DAMAN AND DIU</option>
                                <option value="07">DELHI</option>
                                <option value="30">GOA</option>
                                <option value="24">GUJARAT</option>
                                <option value="06">HARYANA</option>
                                <option value="02">HIMACHAL PRADESH</option>
                                <option value="01">JAMMU AND KASHMIR</option>
                                <option value="20">JHARKHAND</option>
                                <option value="29">KARNATAKA</option>
                                <option value="32">KERALA</option>
                                <option value="38">LADAKH</option>
                                <option value="31">LAKSHADWEEP ISLANDS</option>
                                <option value="23">MADHYA PRADESH</option>
                                <option value="27">MAHARASHTRA</option>
                                <option value="14">MANIPUR</option>
                                <option value="17">MEGHALAYA</option>
                                <option value="15">MIZORAM</option>
                                <option value="13">NAGALAND</option>
                                <option value="21">ODISHA</option>
                                <option value="34">PUDUCHERRY</option>
                                <option value="03">PUNJAB</option>
                                <option value="08">RAJASTHAN</option>
                                <option value="11">SIKKIM</option>
                                <option value="33">TAMIL NADU</option>
                                <option value="36">TELANGANA</option>
                                <option value="16">TRIPURA</option>
                                <option value="09">UTTAR PRADESH</option>
                                <option value="05">UTTARAKHAND</option>
                                <option value="19">WEST BENGAL</option>
                            </select>
                            <input type="hidden" id="State" name="State" value="{{ old('State') }}">
                            @error('State')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="StateCode" class="form-label fw-bold">State Code</label>
                            <input type="text" class="form-control @error('StateCode') is-invalid @enderror" id="StateCode" name="StateCode"
                                value="{{ old('StateCode') }}" readonly>
                            @error('StateCode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 5: GST No | Credit Days --}}
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label id="GSTNoLabel" for="GSTNo" class="form-label fw-bold">GST No</label>
                            <input type="text" class="form-control @error('GSTNo') is-invalid @enderror" id="GSTNo" name="GSTNo" value="{{ old('GSTNo') }}" maxlength="16">
                            @error('GSTNo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small id="GSTNoHelp" class="text-muted"></small>
                        </div>
                        <div class="col-md-6">
                            <label for="CreditDays" class="form-label fw-bold">Credit Days</label>
                            <input type="number" class="form-control @error('CreditDays') is-invalid @enderror" id="CreditDays" name="CreditDays"
                                value="{{ old('CreditDays', 30) }}" min="0">
                            @error('CreditDays')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Default is 30 days</small>
                        </div>
                    </div>

                    {{-- Row 6: PAN | Email --}}
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="PAN" class="form-label fw-bold">PAN</label>
                            <input type="text" class="form-control @error('PAN') is-invalid @enderror" id="PAN" name="PAN" value="{{ old('PAN') }}" maxlength="15">
                            @error('PAN')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="Email" class="form-label fw-bold">Email - ID</label>
                            <input type="email" class="form-control @error('Email') is-invalid @enderror" id="Email" name="Email" value="{{ old('Email') }}" maxlength="100">
                            @error('Email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 7: Contact Name | Phone --}}
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="ContactName" class="form-label fw-bold">Contact Name</label>
                            <input type="text" class="form-control @error('ContactName') is-invalid @enderror" id="ContactName" name="ContactName"
                                value="{{ old('ContactName') }}" maxlength="100">
                            @error('ContactName')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="Phone" class="form-label fw-bold">Phone</label>
                            <input type="text" class="form-control @error('Phone') is-invalid @enderror" id="Phone" name="Phone" value="{{ old('Phone') }}" maxlength="50">
                            @error('Phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 8: Create By --}}
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="CreateBy" class="form-label fw-bold">Create By</label>
                            <input type="text" class="form-control @error('CreateBy') is-invalid @enderror" id="CreateBy" name="CreateBy"
                                value="{{ old('CreateBy') }}" maxlength="50">
                            @error('CreateBy')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary px-4">Save Address</button>
                        <a href="{{ route('addresses.index') }}" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var stateSelect = document.getElementById('ddl_StateName');
            var stateHidden = document.getElementById('State');
            var stateCodeInput = document.getElementById('StateCode');
            var countrySelect = document.getElementById('Country');
            var pincodeInput = document.getElementById('Pincode');
            var gstInput = document.getElementById('GSTNo');
            var otherIndiaOpt = stateSelect.querySelector('option[value="96"]');

            function updateState() {
                var opt = stateSelect.options[stateSelect.selectedIndex];
                if (stateSelect.value && opt) {
                    stateCodeInput.value = stateSelect.value;
                    stateHidden.value = opt.text;
                } else {
                    stateCodeInput.value = '';
                    stateHidden.value = '';
                }
            }

            function selectStateFromValues() {
                var code = (stateCodeInput.value || '').trim();
                var name = (stateHidden.value || '').trim().toUpperCase();

                if (code && /^\d$/.test(code)) {
                    code = '0' + code;
                }

                if (code) {
                    for (var i = 0; i < stateSelect.options.length; i++) {
                        if (stateSelect.options[i].value === code) {
                            stateSelect.selectedIndex = i;
                            stateCodeInput.value = code;
                            stateHidden.value = stateSelect.options[i].text;
                            return;
                        }
                    }
                }

                if (name) {
                    for (var j = 0; j < stateSelect.options.length; j++) {
                        if (stateSelect.options[j].text.trim().toUpperCase() === name) {
                            stateSelect.selectedIndex = j;
                            stateCodeInput.value = stateSelect.options[j].value;
                            stateHidden.value = stateSelect.options[j].text;
                            return;
                        }
                    }
                }
            }

            function handleCountryChange() {
                var country = countrySelect.value;
                var aline1 = document.getElementById('ALine1');
                var aline2 = document.getElementById('ALine2');
                var location = document.getElementById('Location');

                if (country === 'India') {
                    if (otherIndiaOpt) {
                        otherIndiaOpt.disabled = true;
                        otherIndiaOpt.hidden = true;
                    }
                    stateSelect.disabled = false;
                    stateSelect.required = true;
                    if (stateSelect.value === '96') {
                        stateSelect.value = '';
                    }
                    document.getElementById('StateStar').style.display = '';
                    stateCodeInput.readOnly = true;

                    aline1.required = true;
                    aline1.maxLength = 100;
                    document.getElementById('ALine1Star').style.display = '';
                    document.getElementById('ALine1Help').textContent = 'Required (max 100 characters)';

                    aline2.required = true;
                    aline2.maxLength = 100;
                    document.getElementById('ALine2Star').style.display = '';
                    document.getElementById('ALine2Help').textContent = 'Required (max 100 characters)';

                    location.required = true;
                    document.getElementById('LocationStar').style.display = '';

                    if (pincodeInput.value === '999999') pincodeInput.value = '';
                    pincodeInput.required = true;
                    pincodeInput.readOnly = false;
                    pincodeInput.maxLength = 6;
                    pincodeInput.minLength = 6;
                    pincodeInput.setAttribute('pattern', '\\d{6}');
                    document.getElementById('PincodeStar').style.display = '';
                    document.getElementById('PincodeHelp').textContent = '6 digits required';

                    document.getElementById('GSTNoLabel').innerHTML = 'GST No <span class="text-danger">*</span>';
                    if (gstInput.value === 'URP' || gstInput.value === 'URD') gstInput.value = '';
                    gstInput.readOnly = false;
                    gstInput.required = true;
                    gstInput.maxLength = 16;
                    document.getElementById('GSTNoHelp').textContent = 'Required (15-character GSTIN, max 16 characters)';

                    updateState();
                } else if (country !== '') {
                    // ----- OTHER THAN INDIA -----
                    if (otherIndiaOpt) {
                        otherIndiaOpt.disabled = false;
                        otherIndiaOpt.hidden = false;
                    }
                    stateSelect.disabled = true;
                    stateSelect.required = false;
                    stateSelect.value = '96';
                    document.getElementById('StateStar').style.display = 'none';
                    stateHidden.value = 'OTHER THAN INDIA';
                    stateCodeInput.value = '96';
                    stateCodeInput.readOnly = true;

                    aline1.required = false;
                    aline1.maxLength = 60;
                    document.getElementById('ALine1Star').style.display = 'none';
                    document.getElementById('ALine1Help').textContent = 'Optional (max 60 characters)';

                    aline2.required = false;
                    aline2.maxLength = 60;
                    document.getElementById('ALine2Star').style.display = 'none';
                    document.getElementById('ALine2Help').textContent = 'Optional (max 60 characters)';

                    location.required = false;
                    document.getElementById('LocationStar').style.display = 'none';

                    pincodeInput.value = '999999';
                    pincodeInput.readOnly = true;
                    pincodeInput.required = false;
                    pincodeInput.removeAttribute('minlength');
                    pincodeInput.removeAttribute('pattern');
                    document.getElementById('PincodeStar').style.display = 'none';
                    document.getElementById('PincodeHelp').textContent = 'Default 999999 (read-only for non-India)';

                    document.getElementById('GSTNoLabel').textContent = 'GST No';
                    gstInput.value = 'URP';
                    gstInput.readOnly = true;
                    gstInput.required = false;
                    document.getElementById('GSTNoHelp').textContent = 'Default URP (read-only for non-India)';
                } else {
                    // No country selected yet
                    if (otherIndiaOpt) {
                        otherIndiaOpt.disabled = false;
                        otherIndiaOpt.hidden = false;
                    }
                    stateSelect.disabled = false;
                    stateSelect.required = false;
                    stateCodeInput.readOnly = true;

                    aline1.required = false;
                    aline1.maxLength = 100;
                    document.getElementById('ALine1Help').textContent = '';
                    aline2.required = false;
                    aline2.maxLength = 100;
                    document.getElementById('ALine2Help').textContent = '';
                    location.required = false;

                    pincodeInput.readOnly = false;
                    pincodeInput.required = false;
                    pincodeInput.removeAttribute('minlength');
                    pincodeInput.removeAttribute('pattern');
                    document.getElementById('PincodeHelp').textContent = '';

                    gstInput.readOnly = false;
                    gstInput.required = false;
                    document.getElementById('GSTNoHelp').textContent = '';
                }
            }

            // Numeric-only Pincode input when editable
            pincodeInput.addEventListener('input', function () {
                if (!this.readOnly) {
                    this.value = this.value.replace(/\D/g, '').slice(0, 6);
                }
            });

            stateSelect.addEventListener('change', updateState);
            countrySelect.addEventListener('change', handleCountryChange);

            // Elements above this script already exist in the DOM, so initialize immediately.
            selectStateFromValues();
            handleCountryChange();
        })();
    </script>
@endsection

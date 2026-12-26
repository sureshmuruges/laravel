@extends('bookings.layout')

@section('content')
<div class="px-2">
    <div class="mb-4">
        <h2 class="h3 font-weight-bold text-dark mb-0">Edit Booking: {{ $booking->BookingNo }}</h2>
    </div>

    <form action="{{ route('bookings.update', $booking->Id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4 mb-5">
            <h5 class="text-primary border-bottom pb-2 fw-bold">Basic Information</h5>
            
            <div class="col-md-3">
                <label for="Category" class="form-label fw-semibold">Category</label>
                <select name="Category" id="Category" class="form-select shadow-sm">
                    <option value="client address" {{ $booking->Category == 'client address' ? 'selected' : '' }}>Client Address</option>
                    <option value="other" {{ $booking->Category == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="col-md-3">
                <label for="BookingNo" class="form-label fw-semibold">Booking No</label>
                <input type="text" id="BookingNo" class="form-control shadow-sm bg-light" value="{{ $booking->BookingNo }}" disabled>
            </div>

            <div class="col-md-3">
                <label for="booking_date" class="form-label fw-semibold">Booking Date <span class="text-danger">*</span></label>
                <input type="date" name="booking_date" id="booking_date" class="form-control shadow-sm" value="{{ $booking->booking_date }}" required>
            </div>

            <div class="col-md-3">
                <label for="Active" class="form-label fw-semibold">Active</label>
                <select name="Active" id="Active" class="form-select shadow-sm">
                    <option value="1" {{ $booking->Active ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ !$booking->Active ? 'selected' : '' }}>No</option>
                </select>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <h5 class="text-primary border-bottom pb-2 fw-bold">Company & Parties Details</h5>

            <div class="col-md-4">
                <label for="companyname" class="form-label">Company Name</label>
                <div class="position-relative">
                    <div class="input-group shadow-sm">
                        <input type="text" name="companyname" id="companyname" class="form-control" autocomplete="off" value="{{ old('companyname', $booking->companyname) }}" placeholder="Search Or Type...">
                        <button type="button" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" data-toggle-dropdown="companyname" aria-label="Show companies"></button>
                    </div>
                    <div class="dropdown-menu w-100 shadow-sm overflow-auto" id="companyname_dropdown" style="max-height: 240px;"></div>
                </div>
            </div>

            <div class="col-md-4">
                <label for="shipper" class="form-label">Shipper</label>
                <div class="position-relative">
                    <div class="input-group shadow-sm">
                        <input type="text" name="shipper" id="shipper" class="form-control" autocomplete="off" value="{{ old('shipper', $booking->shipper) }}" placeholder="Search Or Type...">
                        <button type="button" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" data-toggle-dropdown="shipper" aria-label="Show shippers"></button>
                    </div>
                    <div class="dropdown-menu w-100 shadow-sm overflow-auto" id="shipper_dropdown" style="max-height: 240px;"></div>
                </div>
            </div>

            <div class="col-md-4">
                <label for="Consignee" class="form-label">Consignee</label>
                <div class="position-relative">
                    <div class="input-group shadow-sm">
                        <input type="text" name="Consignee" id="Consignee" class="form-control" autocomplete="off" value="{{ old('Consignee', $booking->Consignee) }}" placeholder="Search Or Type...">
                        <button type="button" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" data-toggle-dropdown="Consignee" aria-label="Show consignees"></button>
                    </div>
                    <div class="dropdown-menu w-100 shadow-sm overflow-auto" id="Consignee_dropdown" style="max-height: 240px;"></div>
                </div>
            </div>

            {{-- Acode fields are auto-filled from the selected address above; kept out of the UI per request, still saved to DB. --}}
            <input type="hidden" name="accode_companyname" id="accode_companyname" value="{{ old('accode_companyname', $booking->accode_companyname) }}">
            <input type="hidden" name="acode_Shipper" id="acode_Shipper" value="{{ old('acode_Shipper', $booking->acode_Shipper) }}">
            <input type="hidden" name="accode_consignee" id="accode_consignee" value="{{ old('accode_consignee', $booking->accode_consignee) }}">
        </div>

        <div class="row g-4 mb-5">
            <h5 class="text-primary border-bottom pb-2 fw-bold">Transport & Logistics</h5>

            <div class="col-md-3">
                <label for="origin" class="form-label">Origin</label>
                <input type="text" name="origin" id="origin" class="form-control shadow-sm" value="{{ $booking->origin }}">
            </div>

            <div class="col-md-3">
                <label for="Destination" class="form-label">Destination</label>
                <input type="text" name="Destination" id="Destination" class="form-control shadow-sm" value="{{ $booking->Destination }}">
            </div>

            <div class="col-md-3">
                <label for="MAWB_MBL" class="form-label">MAWB / MBL</label>
                <input type="text" name="MAWB_MBL" id="MAWB_MBL" class="form-control shadow-sm" value="{{ $booking->MAWB_MBL }}">
            </div>

            <div class="col-md-3">
                <label for="HAWB_HBL" class="form-label">HAWB / HBL</label>
                <input type="text" name="HAWB_HBL" id="HAWB_HBL" class="form-control shadow-sm" value="{{ $booking->HAWB_HBL }}">
            </div>

            <div class="col-md-3">
                <label for="ETD" class="form-label">ETD</label>
                <input type="text" name="ETD" id="ETD" class="form-control shadow-sm" value="{{ $booking->ETD }}">
            </div>

            <div class="col-md-3">
                <label for="ETA" class="form-label">ETA</label>
                <input type="text" name="ETA" id="ETA" class="form-control shadow-sm" value="{{ $booking->ETA }}">
            </div>

            <div class="col-md-3">
                <label for="Vessel" class="form-label">Vessel</label>
                <input type="text" name="Vessel" id="Vessel" class="form-control shadow-sm" value="{{ $booking->Vessel }}">
            </div>

            <div class="col-md-3">
                <label for="IATA" class="form-label">IATA</label>
                <input type="text" name="IATA" id="IATA" class="form-control shadow-sm" value="{{ $booking->IATA }}">
            </div>
        </div>

        <div class="row g-4 mb-5">
            <h5 class="text-primary border-bottom pb-2 fw-bold">Shipment Metrics</h5>

            <div class="col-md-2">
                <label for="Pieces" class="form-label">Pieces</label>
                <input type="number" name="Pieces" id="Pieces" class="form-control shadow-sm" value="{{ $booking->Pieces }}">
            </div>

            <div class="col-md-2">
                <label for="CBM" class="form-label">CBM</label>
                <input type="number" step="0.001" name="CBM" id="CBM" class="form-control shadow-sm" value="{{ $booking->CBM }}">
            </div>

            <div class="col-md-2">
                <label for="GrWeight" class="form-label">Gross Weight</label>
                <input type="number" step="0.001" name="GrWeight" id="GrWeight" class="form-control shadow-sm" value="{{ $booking->GrWeight }}">
            </div>

            <div class="col-md-2">
                <label for="ChWeight" class="form-label">Charge Weight</label>
                <input type="number" step="0.001" name="ChWeight" id="ChWeight" class="form-control shadow-sm" value="{{ $booking->ChWeight }}">
            </div>

            <div class="col-md-2">
                <label for="Volume" class="form-label">Volume</label>
                <input type="text" name="Volume" id="Volume" class="form-control shadow-sm" value="{{ $booking->Volume }}">
            </div>

            <div class="col-md-2">
                <label for="FCL" class="form-label">FCL</label>
                <input type="text" name="FCL" id="FCL" class="form-control shadow-sm" value="{{ $booking->FCL }}">
            </div>
        </div>

        <div class="row g-4 mb-5">
            <h5 class="text-primary border-bottom pb-2 fw-bold">Documentation & Misc</h5>

            <div class="col-md-3">
                <label for="SBNo" class="form-label">S/B No</label>
                <input type="text" name="SBNo" id="SBNo" class="form-control shadow-sm" value="{{ $booking->SBNo }}">
            </div>

            <div class="col-md-3">
                <label for="SBDate" class="form-label">S/B Date</label>
                <input type="date" name="SBDate" id="SBDate" class="form-control shadow-sm" value="{{ $booking->SBDate }}">
            </div>

            <div class="col-md-3">
                <label for="ShipperInvoice" class="form-label">Shipper Invoice</label>
                <input type="text" name="ShipperInvoice" id="ShipperInvoice" class="form-control shadow-sm" value="{{ $booking->ShipperInvoice }}">
            </div>

            <div class="col-md-3">
                <label for="Line" class="form-label">Line</label>
                <input type="text" name="Line" id="Line" class="form-control shadow-sm" value="{{ $booking->Line }}">
            </div>

            <div class="col-md-3">
                <label for="IGM_EGM" class="form-label">IGM / EGM</label>
                <input type="text" name="IGM_EGM" id="IGM_EGM" class="form-control shadow-sm" value="{{ $booking->IGM_EGM }}">
            </div>

            <div class="col-md-3">
                <label for="TOS" class="form-label">TOS</label>
                <input type="text" name="TOS" id="TOS" class="form-control shadow-sm" value="{{ $booking->TOS }}">
            </div>

            <div class="col-md-3">
                <label for="IEC" class="form-label">IEC</label>
                <input type="text" name="IEC" id="IEC" class="form-control shadow-sm" value="{{ $booking->IEC }}">
            </div>

            <div class="col-md-3">
                <label for="OOC" class="form-label">OOC</label>
                <input type="text" name="OOC" id="OOC" class="form-control shadow-sm" value="{{ $booking->OOC }}">
            </div>

            <div class="col-md-3">
                <label for="Asses" class="form-label">Asses</label>
                <input type="text" name="Asses" id="Asses" class="form-control shadow-sm" value="{{ $booking->Asses }}">
            </div>

            <div class="col-md-3">
                <label for="LUT" class="form-label">LUT</label>
                <input type="text" name="LUT" id="LUT" class="form-control shadow-sm" value="{{ $booking->LUT }}">
            </div>

            <div class="col-md-3">
                <label for="CFS" class="form-label">CFS</label>
                <input type="text" name="CFS" id="CFS" class="form-control shadow-sm" value="{{ $booking->CFS }}">
            </div>

            <div class="col-md-3">
                <label for="SalesRep" class="form-label">Sales Rep</label>
                <input type="text" name="SalesRep" id="SalesRep" class="form-control shadow-sm" value="{{ $booking->SalesRep }}">
            </div>

            <div class="col-md-3">
                <label for="Reference" class="form-label">Reference</label>
                <input type="text" name="Reference" id="Reference" class="form-control shadow-sm" value="{{ $booking->Reference }}">
            </div>

            <div class="col-md-3">
                <label for="Month" class="form-label">Month</label>
                <input type="text" name="Month" id="Month" class="form-control shadow-sm" value="{{ $booking->Month }}">
            </div>

            <div class="col-md-3">
                <label for="Year" class="form-label">Year</label>
                <input type="text" name="Year" id="Year" class="form-control shadow-sm" value="{{ $booking->Year }}">
            </div>
        </div>

        <div class="d-flex justify-content-end gap-3 pb-5">
            <button type="submit" class="btn btn-primary px-5 shadow">Update Booking</button>
        </div>
    </form>
</div>

<script>
    (function () {
        var addresses = @json($addresses->map(fn ($addr) => [
            'name' => trim((string) $addr->CompanyName),
            'code' => trim((string) $addr->AccountCode),
        ])->values());

        var addressByName = {};
        addresses.forEach(function (addr) {
            if (addr.name) {
                addressByName[addr.name.toLowerCase()] = addr.code;
            }
        });

        function wireSearchableDropdown(textFieldId, hiddenFieldId) {
            var input = document.getElementById(textFieldId);
            var hidden = document.getElementById(hiddenFieldId);
            var menu = document.getElementById(textFieldId + '_dropdown');
            var toggleBtn = document.querySelector('[data-toggle-dropdown="' + textFieldId + '"]');
            if (!input || !hidden || !menu) return;

            var activeIndex = -1;
            var currentItems = [];

            function closeMenu() {
                menu.classList.remove('show');
                activeIndex = -1;
            }

            function renderList(filterText) {
                var q = (filterText || '').trim().toLowerCase();
                var matches = q
                    ? addresses.filter(function (a) {
                        return a.name.toLowerCase().indexOf(q) !== -1 ||
                            a.code.toLowerCase().indexOf(q) !== -1;
                    })
                    : addresses;

                var maxVisible = 50;
                currentItems = matches.slice(0, maxVisible);
                activeIndex = -1;
                menu.innerHTML = '';

                if (currentItems.length === 0) {
                    var empty = document.createElement('div');
                    empty.className = 'dropdown-item-text text-muted small py-2';
                    empty.textContent = 'No matching company found';
                    menu.appendChild(empty);
                } else {
                    currentItems.forEach(function (addr, idx) {
                        var btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'dropdown-item d-flex justify-content-between align-items-center gap-2 py-2';
                        btn.dataset.index = idx;

                        var nameSpan = document.createElement('span');
                        nameSpan.className = 'text-truncate';
                        nameSpan.textContent = addr.name;
                        btn.appendChild(nameSpan);

                        if (addr.code) {
                            var codeBadge = document.createElement('span');
                            codeBadge.className = 'badge bg-light text-dark border';
                            codeBadge.textContent = addr.code;
                            btn.appendChild(codeBadge);
                        }

                        btn.addEventListener('mousedown', function (e) {
                            e.preventDefault();
                            selectItem(addr);
                        });
                        menu.appendChild(btn);
                    });

                    if (matches.length > maxVisible) {
                        var hint = document.createElement('div');
                        hint.className = 'dropdown-item-text text-muted small border-top pt-2';
                        hint.textContent = 'Showing ' + maxVisible + ' of ' + matches.length + '. Keep typing to narrow results.';
                        menu.appendChild(hint);
                    }
                }

                menu.classList.add('show');
            }

            function selectItem(addr) {
                input.value = addr.name;
                hidden.value = addr.code || '';
                closeMenu();
            }

            function updateHighlight() {
                var buttons = menu.querySelectorAll('button.dropdown-item');
                buttons.forEach(function (btn, idx) {
                    btn.classList.toggle('active', idx === activeIndex);
                    if (idx === activeIndex) {
                        btn.scrollIntoView({ block: 'nearest' });
                    }
                });
            }

            input.addEventListener('focus', function () {
                renderList(this.value);
            });

            input.addEventListener('input', function () {
                var match = addressByName[this.value.trim().toLowerCase()];
                hidden.value = match || '';
                renderList(this.value);
            });

            input.addEventListener('keydown', function (e) {
                if (!menu.classList.contains('show')) {
                    if (e.key === 'ArrowDown') {
                        renderList(this.value);
                        e.preventDefault();
                    }
                    return;
                }

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (currentItems.length > 0) {
                        activeIndex = (activeIndex + 1) % currentItems.length;
                        updateHighlight();
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (currentItems.length > 0) {
                        activeIndex = (activeIndex - 1 + currentItems.length) % currentItems.length;
                        updateHighlight();
                    }
                } else if (e.key === 'Enter') {
                    if (activeIndex >= 0 && currentItems[activeIndex]) {
                        e.preventDefault();
                        selectItem(currentItems[activeIndex]);
                    }
                } else if (e.key === 'Escape') {
                    closeMenu();
                }
            });

            input.addEventListener('blur', function () {
                setTimeout(closeMenu, 150);
            });

            if (toggleBtn) {
                toggleBtn.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    if (menu.classList.contains('show')) {
                        closeMenu();
                    } else {
                        input.focus();
                        renderList('');
                    }
                });
            }
        }

        wireSearchableDropdown('companyname', 'accode_companyname');
        wireSearchableDropdown('shipper', 'acode_Shipper');
        wireSearchableDropdown('Consignee', 'accode_consignee');
    })();
</script>
@endsection

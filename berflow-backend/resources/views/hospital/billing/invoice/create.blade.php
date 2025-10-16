@extends('layouts.portal.master')
@section('title')
    Patient Invoice
@endsection
@section('type')
    Hospital
@endsection
@section('style')
    <style>
        .circle-singleline {
            margin: 5px;
            width: 25px;
            height: 25px;
            padding: 2px;
            border-radius: 50%;
            font-size: 15px;
            line-height: 20px;
            text-align: center;
            background: #1F36C7;
            color: #fff;
        }

        .bg-light {
            background-color: #F9F9F9 !important;
        }
    </style>
@endsection
@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 d-flex me-sm-6 me-5">
            <div><img src="{{ asset('portal/assets/img/Billing gray.png') }}" class="mx-1 " /></div>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">
                Billing
            </li>
            <li class="breadcrumb-item  text-dark   mt-1 text-sl" aria-current="page">
                Manual Claim 1500
            </li>
        </ol>
        <h6>/ Manual Claim 1500</h6>

    </nav>
@endsection
@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="card">
                    <!-- Card header -->
                    <div class="card-header pb-0">
                        <h5>Billing Invoice</h5>
                    </div>
                    <div class="card-body">
                        <form id="invoiceForm">
                            <div class="row">
                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Company
                                            Name:<span class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline w-100">
                                            <input class="form-control" type="text" name="company_name" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Invoice
                                            Number:<span class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline w-100">
                                            <input class="form-control" type="text" name="invoice_number" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Address:<span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline w-100">
                                            <input class="form-control" type="text" name="address" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Address:<span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline w-100">
                                            <input class="form-control" type="text" name="address1" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Tel:<span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline w-100">
                                            <input class="form-control" type="text" name="tel" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Date Of
                                            Issue:<span class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline w-100">
                                            <input class="form-control" type="date" name="date_of_issue" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Email:<span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline w-100">
                                            <input class="form-control" type="email" name="email" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Due Date:<span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline w-100">
                                            <input class="form-control" type="date" name="due_date" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 my-4">
                                    <hr class="horizontal dark">
                                </div>
                                <div class="col-12">
                                    <h5>Client Information</h5>
                                </div>

                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Client
                                            Name:<span class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline me-2">
                                            <select id="patientSelect" class="form-control employeesearch" name="patient_id"
                                                style="width:100%">
                                                <option value="">Select a patient</option>
                                                @foreach ($patients as $p)
                                                    <option value="{{ $p->patient?->id }}">
                                                        {{ $p->first_name . ' ' . $p->last_name ?? '' }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Tel:<span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline w-100">
                                            <input class="form-control" type="text" id="tel" name="client_tel"
                                                required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Address:<span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline w-100">
                                            <input class="form-control" type="text" id="address"
                                                name="client_address" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mt-2">
                                    <div class="d-flex">
                                        <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Email:<span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-group-outline w-100">
                                            <input class="form-control" type="text" id="email"
                                                name="client_email" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 my-4">
                                    <hr class="horizontal dark">
                                </div>
                                <div class="col-12">
                                    <div class="d-flex">
                                        <h5>Services Rendered</h5>
                                        <a class="ms-auto text-info" href="javascript:void(0);" id="addRowBtn">
                                            <i class="fa fa-plus-circle me-2"></i> Add More
                                        </a>
                                    </div>

                                    <div class="col-12">
                                        <table class="table text-center align-middle" id="servicesTable">
                                            <thead>
                                                <tr>
                                                    <th>Service Description</th>
                                                    <th>Date Of Service</th>
                                                    <th>Quantity</th>
                                                    <th>Unit Price</th>
                                                    <th>Total</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Dynamic rows go here -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="row justify-content-end mt-4">
                                    <div class="col-md-4">
                                        <h5>Summary Of Charges</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <table class="table">
                                                    <thead>
                                                        <tr class="text-center">
                                                            <th>Items</th>
                                                            <th>Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="text-center">
                                                        <tr>
                                                            <td>Subtotal</td>
                                                            <td>
                                                                <div class="input-group input-group-outline">
                                                                    <input id="subtotal" class="form-control text-center"
                                                                        type="text" readonly placeholder="$"
                                                                        value="0.00" name="subtotal" required />
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Discounts</td>
                                                            <td>
                                                                <div class="input-group input-group-outline">
                                                                    <input id="discount" class="form-control text-center"
                                                                        type="number" min="0" value="0"
                                                                        placeholder="$" name="discount" required />
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Taxes</td>
                                                            <td>
                                                                <div class="input-group input-group-outline">
                                                                    <input id="tax" class="form-control text-center"
                                                                        type="number" min="0" value="0"
                                                                        placeholder="$" name="tax" required />
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Total Due</strong></td>
                                                            <td>
                                                                <div class="input-group input-group-outline">
                                                                    <input id="total_due"
                                                                        class="form-control text-center fw-bold"
                                                                        type="text" readonly placeholder="$"
                                                                        value="0.00" name="total_due" required />
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 my-4">
                                    <hr class="horizontal dark">
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <h5>Payment Information</h5>
                                        <h6>Bank Transfer</h6>
                                    </div>

                                    <div class="col-12 col-md-6 mt-2">
                                        <div class="d-flex">
                                            <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Bank
                                                Name:<span class="text-danger">*</span></label>
                                            <div class="input-group input-group-outline w-100">
                                                <input class="form-control" type="text" name="bank_name" required />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 mt-2">
                                        <div class="d-flex">
                                            <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Account
                                                Number:<span class="text-danger">*</span></label>
                                            <div class="input-group input-group-outline w-100">
                                                <input class="form-control" type="text" name="account_number"
                                                    required />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 mt-2">
                                        <div class="d-flex">
                                            <label for="exampleFormControlInput1" class="form-label w-50 mt-2">Routing
                                                Number:<span class="text-danger">*</span></label>
                                            <div class="input-group input-group-outline w-100">
                                                <input class="form-control" type="text" name="routing_number"
                                                    required />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mt-4">
                                    <h5>Terms & Conditions</h5>
                                    <ul>
                                        <li>Payments must be received by the due date to avoid late fees.</li>
                                        <li>Late payments may incur a [percentage]% late fee after [X days] past due date.
                                        </li>
                                        <li>For questions about this invoice, please contact [Your Billing Contact Person]
                                            at
                                            [Billing Contact Phone] or [Billing Contact Email].</li>
                                    </ul>
                                </div>
                                <div class="col-12 mt-3 text-end">
                                    <button type="button" id="printInvoiceBtn" class="btn btn-info ms-2">
                                        <i class="fa fa-print me-2"></i> Print Invoice
                                    </button>

                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tableBody = document.querySelector('#servicesTable tbody');
            const addRowBtn = document.getElementById('addRowBtn');

            const subtotalInput = document.getElementById('subtotal');
            const discountInput = document.getElementById('discount');
            const taxInput = document.getElementById('tax');
            const totalDueInput = document.getElementById('total_due');

            function calculateRowTotal(row) {
                const qty = parseFloat(row.querySelector('.quantity').value) || 0;
                const price = parseFloat(row.querySelector('.unit_price').value) || 0;
                const total = qty * price;
                row.querySelector('.row_total').value = total.toFixed(2);
                calculateSubtotal();
            }

            function calculateSubtotal() {
                let subtotal = 0;
                tableBody.querySelectorAll('tr').forEach(row => {
                    const total = parseFloat(row.querySelector('.row_total').value) || 0;

                    subtotal += total;
                });
                subtotalInput.value = subtotal.toFixed(2);
                calculateTotalDue();
            }

            function calculateTotalDue() {
                const subtotal = parseFloat(subtotalInput.value) || 0;
                const discount = parseFloat(discountInput.value) || 0;
                const tax = parseFloat(taxInput.value) || 0;

                const totalDue = subtotal - discount + tax;
                totalDueInput.value = totalDue.toFixed(2);
            }

            function addRow() {
                const row = document.createElement('tr');
                row.innerHTML = `
        <td>
            <input type="text" name="service_description[]" class="form-control service_description text-center" placeholder="Description" />
        </td>
        <td>
            <input type="date" name="date_of_service[]" class="form-control date_of_service text-center" />
        </td>
        <td>
            <input type="number" name="quantity[]" class="form-control quantity text-center" min="1" value="1" />
        </td>
        <td>
<input type="number" name="unit_price[]" class="form-control unit_price unit-price text-center" />
        </td>
        <td>
<input type="text" name="total[]" class="form-control row_total total text-center" readonly />
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-trash"></i></button>
        </td>
    `;

                row.querySelector('.quantity').addEventListener('input', () => calculateRowTotal(row));
                row.querySelector('.unit_price').addEventListener('input', () => calculateRowTotal(row));
                row.querySelector('.removeRow').addEventListener('click', () => {
                    row.remove();
                    calculateSubtotal();
                });

                tableBody.appendChild(row);
                calculateRowTotal(row); // Initial total for default qty/price
            }


            // Watch for changes in discount/tax inputs
            discountInput.addEventListener('input', calculateTotalDue);
            taxInput.addEventListener('input', calculateTotalDue);

            // Initial setup
            addRow();
            addRowBtn.addEventListener('click', addRow);
        });

        $('#invoiceForm').on('submit', function(e) {
            e.preventDefault();

            // Serialize form fields
            var formData = new FormData(this);

            // Collect services data as array
            let services = [];
            $('#servicesTable tbody tr').each(function() {
                let row = $(this);
                services.push({
                    service_description: row.find('.service_description').val(),
                    date_of_service: row.find('.date_of_service').val(),
                    quantity: parseFloat(row.find('.quantity').val()) || 0,
                    unit_price: parseFloat(row.find('.unit_price').val()) || 0,
                    total: parseFloat(row.find('.row_total').val()) || 0
                });

            });

            // Convert to JSON and append as string
            formData.append('services', JSON.stringify(services));

            $.ajax({
                url: '{{ route('hospital.billing.invoice.store') }}',
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    showNotify(response.message, 'success');
                    window.location.href = '{{ route('hospital.billing.index') }}';
                },
                error: function(xhr) {
                    // toastr.error(xhr.responseJSON?.message || 'Error saving invoice');
                    showNotify(xhr.responseJSON?.message || 'Error saving invoice', 'error');
                }
            });
        });
    </script>


    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.employeesearch').select2();

            const patients = <?php echo json_encode($patients); ?>;

            // Use Select2's change event
            $('#patientSelect').on('change', function() {
                const selectedId = this.value;
                console.log('Selected ID:', selectedId); // Debugging
                const selectedPatient = patients.find(p => p.patient.id == selectedId);

                if (selectedPatient) {
                    $('#tel').val(selectedPatient.patient.contact || '');
                    $('#address').val(selectedPatient.patient.street_address || '');
                    $('#email').val(selectedPatient.email || '');
                } else {
                    $('#tel').val('');
                    $('#address').val('');
                    $('#email').val('');
                }
            });
        });
    </script>
    <script>
        $('#printInvoiceBtn').on('click', function() {
            const form = $('#invoiceForm'); // Replace with your actual form ID

            // Create a new form element dynamically
            const printForm = $('<form>', {
                action: "{{ route('hospital.billing.invoice.print') }}",
                method: 'POST',
                target: '_blank' // Opens the print page in a new tab
            });

            // Add CSRF token
            printForm.append($('<input>', {
                type: 'hidden',
                name: '_token',
                value: '{{ csrf_token() }}'
            }));

            // Copy all input fields from the original form
            form.find('input, select, textarea').each(function() {
                const input = $(this);
                const name = input.attr('name');

                if (name) {
                    if (input.attr('type') === 'checkbox' || input.attr('type') === 'radio') {
                        if (input.is(':checked')) {
                            printForm.append($('<input>', {
                                type: 'hidden',
                                name: name,
                                value: input.val()
                            }));
                        }
                    } else {
                        printForm.append($('<input>', {
                            type: 'hidden',
                            name: name,
                            value: input.val()
                        }));
                    }
                }
            });

            // Append the form to the body and submit it
            $('body').append(printForm);
            printForm.submit();
            printForm.remove();
        });
    </script>
@endsection

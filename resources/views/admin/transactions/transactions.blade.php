@php
    $id = session('id');
    $name = session('name');
    $role = session('role');
@endphp
@if ($role == 'Admin')
    @extends('layouts.adminMaster')

    @section('content')
        <div class="layout-wrapper layout-content-navbar">
            <div class="layout-container">
                @include('layouts.sideBar')

                <div class="layout-page">

                    @include('layouts.header')

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="d-flex justify-content-between  py-3 mb-4">
                            <div>
                                <h4 class="mb-sm-0 font-size-18">Transaction Management</h4>

                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a>
                                    </li>
                                    <li class="breadcrumb-item active">Transaction Management</li>
                                </ol>
                            </div>
                        </div>

                        @if (session()->has('message'))
                            <div class="col-md-4">
                                <div class="alert alert-success alert-dismissible" role="alert">
                                    <h6 class="alert-heading d-flex align-items-center mb-1">Completed:</h6>
                                    <p class="mb-0">{{ session()->get('message') }}</p>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                    </button>
                                </div>
                            </div>
                        @endif

                        @foreach ($errors->all() as $error)
                            <div class="col-md-4">
                                <div class="alert alert-danger alert-dismissible" role="alert">
                                    <h6 class="alert-heading d-flex align-items-center mb-1">Error!!</h6>
                                    <p class="mb-0">{{ $error }}</p>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                    </button>
                                </div>
                            </div>
                        @endforeach
                        <div class="card">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <table id="datatable-buttons"
                                                class="table  table-bordered table-hover dt-responsive nowrap w-100">


                                                <thead>
                                                    <tr>
                                                        <th>Invoice Number</th>
                                                        <th>Total Amount</th>
                                                        <th>Paid Amount</th>
                                                        <th>Payment Method</th>
                                                        <th>Date</th>

                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="table-border-bottom-0">
                                                    @if ($invoice->count() > 0)
                                                        @foreach ($invoice as $item)
                                                            <tr>
                                                                <td>{{ $item->invoiceId }}</td>
                                                                <td>{{ number_format($item->totalAmount, 2) }}</td>
                                                                <td>{{ number_format($item->paidAmount, 2) }}</td>
                                                                <td>{{ ucfirst($item->paymentMethod) }}</td>
                                                                <td>{{ $item->date }}</td>

                                                                <td>
                                                                    <a href="javascript:void(0)" class="viewInvoice"
                                                                        data-invoiceid="{{ $item->invoiceId }}"
                                                                        data-bs-toggle="modal" data-bs-target="#view-modal">
                                                                        <i class="bx bx-show text-dark"></i>
                                                                    </a>
                                                                    <a href="{{ url('pos/bill', $item->invoiceId) }}"
                                                                        target="_blank">
                                                                        <i class="bx bx-printer text-primary"></i>
                                                                    </a>

                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                    @endif
                                                </tbody>


                                            </table>
                                        </div>
                                    </div>
                                </div> <!-- end col -->
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{--  Create Modal  --}}
        <!-- View Invoice Modal -->
        <div class="modal fade" id="view-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content rounded-4 shadow">

                    <!-- Header -->
                    <div class="modal-header bg-light border-bottom">
                        <h5 class="modal-title fw-semibold">
                            <i class="bx bx-receipt text-dark me-1"></i> Invoice
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body">

                        <!-- Invoice Info -->
                        <div class="mb-3 small">
                            <div><strong>Invoice #:</strong> <span id="m_invoiceId"></span></div>
                            <div><strong>Date:</strong> <span id="m_date"></span></div>
                            <div><strong>Payment:</strong> <span id="m_payment"></span></div>
                        </div>

                        <hr>

                        <!-- Items Table -->
                        <div>
                            <table width="100%" style="border-collapse: collapse; font-size: 14px;">

                                <thead class="table-light">
                                    <tr>
                                        <th>Item</th>
                                        <th class="text-end">Qty</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody id="m_items"></tbody>
                            </table>
                        </div>

                        <hr>

                        <!-- Totals -->
                        <div class="text-end">
                            <div>
                                <strong>Total:</strong> Rs. <span id="m_total"></span>
                            </div>
                            <div>
                                <strong>Paid:</strong> Rs. <span id="m_paid"></span>
                            </div>
                        </div>

                    </div>

                    <!-- Footer -->
                    <div class="modal-footer d-flex justify-content-end gap-2">
                        <a id="m_print" target="_blank" class="btn btn-success btn-sm px-4">
                            <i class="bx bx-printer me-1"></i> Print
                        </a>
                        <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>

                </div>
            </div>
        </div>







        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
        <script>
            $(document).ready(function() {

                $('.viewInvoice').on('click', function() {

                    let invoiceId = $(this).data('invoiceid');

                    // Clear old data
                    $('#m_items').html('');
                    $('#m_invoiceId').text('');
                    $('#m_date').text('');
                    $('#m_payment').text('');
                    $('#m_total').text('');
                    $('#m_paid').text('');

                    $.ajax({
                        url: '/invoiceView/' + invoiceId,
                        type: 'GET',
                        success: function(res) {

                            if (!res.success) {
                                alert(res.message);
                                return;
                            }

                            // Invoice header
                            $('#m_invoiceId').text(res.invoice.invoiceId);
                            $('#m_date').text(res.invoice.date);
                            $('#m_payment').text(res.invoice.paymentMethod);
                            $('#m_total').text(res.invoice.totalAmount);
                            $('#m_paid').text(res.invoice.paidAmount);

                            // Print link
                            $('#m_print').attr('href', '/pos/bill/' + res.invoice.invoiceId);

                            // Items
                            let rows = '';
                            res.items.forEach(item => {
                                let total = item.price * item.qty;

                                rows += `
                        <tr>
                            <td>${item.productName}</td>
                            <td class="text-end">${item.qty}</td>
                            <td class="text-end">${parseFloat(item.price).toFixed(2)}</td>
                            <td class="text-end">${total.toFixed(2)}</td>
                        </tr>
                    `;
                            });

                            $('#m_items').html(rows);
                        },
                        error: function() {
                            alert('Failed to load invoice data');
                        }
                    });
                });

            });
        </script>
    @endsection
@else
    @include('access')
@endif

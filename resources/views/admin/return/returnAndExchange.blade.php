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
                                <h4 class="mb-sm-0 font-size-18">Return & Exchange Management</h4>

                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a>
                                    </li>
                                    <li class="breadcrumb-item active">Return & Exchange Management</li>
                                </ol>
                            </div>
                            <div class="page-title-right">
                                <a href="{{ url('addReturn') }}" class="btn btn-dark">
                                    <i class="bx bx-plus text-white"></i> Add Return / Exchange
                                </a>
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
                                                        <th>Return Number</th>
                                                        <th>Invoice Number</th>
                                                        <th>Type</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>

                                                <tbody class="table-border-bottom-0">
                                                    @if ($invoice->count() > 0)
                                                        @foreach ($invoice as $item)
                                                            <tr>
                                                                <td>{{ $item->returnId }}</td>
                                                                <td>{{ $item->invoiceId }}</td>
                                                                <td>{{ $item->type }}</td>

                                                                <td>
                                                                    <a href="javascript:void(0)" class="viewInvoice"
                                                                        data-invoiceid="{{ $item->invoiceId }}"
                                                                        data-bs-toggle="modal" data-bs-target="#view-modal">
                                                                        <i class="bx bx-show text-dark"></i>
                                                                    </a>
                                                                    <a href="{{ url('pos/returnBill', $item->invoiceId) }}"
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
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    @endsection
@else
    @include('access')
@endif

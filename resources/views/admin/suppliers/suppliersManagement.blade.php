@php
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

                        <div class="d-flex justify-content-between py-3 mb-4">
                            <div>
                                <h4 class="mb-sm-0 font-size-18">Supplier Management</h4>
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item">Inventory</li>
                                    <li class="breadcrumb-item active">Supplier Management</li>
                                </ol>
                            </div>
                            <div class="page-title-right">


                                @if ($role == 'Admin')
                                    <button type="button" class="btn btn-dark" data-bs-toggle="modal"
                                        data-bs-target="#create-modal">
                                        <i class="bx bx-plus"></i> Add Supplier
                                    </button>
                                @endif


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
                                                        <th>Supplier Name</th>
                                                        <th>Short Code</th>
                                                        <th>Phone</th>
                                                        <th width="120">Actions</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach ($data as $item)
                                                        <tr>
                                                            <td>{{ $item->supplierName }}</td>
                                                            <td>{{ $item->shortCode }}</td>
                                                            <td>{{ $item->phone ?? '--' }}</td>

                                                            <td>

                                                                {{-- Edit --}}
                                                                <a href="#" class="text-primary me-2"
                                                                    data-bs-toggle="modal" data-bs-target="#edit-modal"
                                                                    data-id="{{ $item->supplierId }}"
                                                                    data-name="{{ $item->supplierName }}"
                                                                    data-code="{{ $item->shortCode }}"
                                                                    data-phone="{{ $item->phone }}">
                                                                    <i class="bx bx-edit-alt fs-5"></i>
                                                                </a>

                                                                {{-- Delete --}}
                                                                <a href="#" class="text-danger" data-bs-toggle="modal"
                                                                    data-bs-target="#delete-modal"
                                                                    data-id="{{ $item->supplierId }}">
                                                                    <i class="bx bx-trash fs-5"></i>
                                                                </a>

                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="create-modal" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-md">
                            <div class="modal-content rounded-4 shadow">

                                <form action="{{ url('addSupplier') }}" method="POST">
                                    @csrf

                                    <div class="modal-header bg-light border-bottom">
                                        <h5 class="modal-title fw-semibold">
                                            <i class="bx bx-plus-circle text-dark me-1"></i> Add Supplier
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Supplier Name</label>
                                            <input type="text" name="supplierName" class="form-control"
                                                placeholder="-- Enter supplier name --" required minlength="3"
                                                maxlength="100" pattern="^[A-Za-z\s]+$"
                                                title="Supplier name should contain only letters and spaces">
                                        </div>

                                        <div class="mb-3">
                                            <label>Short Code</label>
                                            <input type="text" name="shortCode" class="form-control"
                                                placeholder="-- Enter short code --" required minlength="2" maxlength="10"
                                                pattern="^[A-Z0-9]+$"
                                                title="Short code must contain only uppercase letters and numbers">
                                        </div>

                                        <div class="mb-3">
                                            <label>Contact Number</label>
                                            <input type="tel" name="phone" class="form-control"
                                                placeholder="-- Enter the contact number --" pattern="^(07)[0-9]{8}$"
                                                maxlength="10" title="Enter a valid Sri Lankan mobile number (07XXXXXXXX)">
                                        </div>
                                        <div class="d-flex justify-content-end gap-2 pt-3">
                                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                                                Cancel
                                            </button>
                                            <button type="submit" class="btn btn-dark px-4">
                                                <i class="bx bx-save me-1"></i> Save
                                            </button>
                                        </div>

                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="edit-modal" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-md">
                            <div class="modal-content rounded-4 shadow">


                                <form action="{{ url('editSupplier') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="supplierId" id="edit_id">


                                    <div class="modal-header bg-light border-bottom">
                                        <h5 class="modal-title fw-semibold">
                                            <i class="bx bx-edit-alt text-dark me-1"></i> Edit Supplier
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label>Supplier Name</label>
                                            <input type="text" name="supplierName" id="edit_name"
                                                class="form-control" placeholder="-- Enter supplier name --" required
                                                minlength="3" maxlength="100" pattern="^[A-Za-z\s]+$"
                                                title="Supplier name should contain only letters and spaces">
                                        </div>

                                        <div class="mb-3">
                                            <label>Short Code</label>
                                            <input type="text" name="shortCode" id="edit_code" class="form-control"
                                                placeholder="-- Enter short code --" required minlength="2"
                                                maxlength="10" pattern="^[A-Z0-9]+$"
                                                title="Short code must contain only uppercase letters and numbers">

                                        </div>

                                        <div class="mb-3">
                                            <label>Contact Number</label>
                                            <input type="tel" name="phone" class="form-control"
                                                placeholder="-- Enter the contact number --" pattern="^(07)[0-9]{8}$"
                                                maxlength="10" id="edit_phone"
                                                title="Enter a valid Sri Lankan mobile number (07XXXXXXXX)">
                                        </div>
                                        <div class="d-flex justify-content-end gap-2 pt-3">
                                            <button type="button" class="btn btn-secondary px-4"
                                                data-bs-dismiss="modal">
                                                Cancel
                                            </button>
                                            <button type="submit" class="btn btn-dark">
                                                <i class="bx bx-save"></i> Update
                                            </button>
                                        </div>
                                    </div>



                                </form>
                            </div>
                        </div>
                    </div>


                    <div class="modal fade" id="delete-modal" data-bs-backdrop="static" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content rounded-4 shadow">

                                <form action="{{ url('supplierDelete') }}" method="POST">
                                    @csrf

                                    <div class="modal-header bg-light border-bottom">
                                        <h5 class="modal-title text-dark fw-semibold">
                                            <i class="bx bx-trash me-1"></i> Delete Supplier
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body text-center">
                                        <input type="hidden" name="supplierId" id="delete_id">
                                        <p class="mb-0">Are you sure you want to delete this supplier?</p>
                                    </div>

                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                                            Cancel
                                        </button>
                                        <button type="submit" class="btn btn-dark px-4">
                                            Delete
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                    <script>
                        $('#edit-modal').on('show.bs.modal', function(e) {
                            let btn = $(e.relatedTarget);
                            $('#edit_id').val(btn.data('id'));
                            $('#edit_name').val(btn.data('name'));
                            $('#edit_code').val(btn.data('code'));
                            $('#edit_phone').val(btn.data('phone'));
                        });

                        $('#delete-modal').on('show.bs.modal', function(e) {
                            $('#delete_id').val($(e.relatedTarget).data('id'));
                        });
                    </script>



                    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
                    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
                @endsection
            @else
                @include('access')
@endif

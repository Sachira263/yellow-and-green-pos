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
                                <h4 class="mb-sm-0 font-size-18">Product Management</h4>

                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a>
                                    </li>
                                    <li class="breadcrumb-item active">Product Management</li>
                                </ol>
                            </div>

                            <div class="page-title-right">


                                @if ($role == 'Admin')
                                    <button type="button" class="btn btn-dark" data-bs-toggle="modal"
                                        data-bs-target="#create-modal">
                                        <i class="bx bx-plus"></i> Add Product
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
                                                class="table table-dark table-bordered table-hover dt-responsive nowrap w-100">


                                                <thead>
                                                    <tr>
                                                        <th>Product Name</th>
                                                        <th>Barcode</th>
                                                        <th>Size</th>
                                                        
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-border-bottom-0">
                                                    @if (!empty($data))
                                                        @foreach ($data as $item)
                                                            <tr>
                                                                <td>{{ $item->productName }}</td>
                                                                <td>{{ $item->barcode }}</td>
                                                                <td>{{ $item->size }}</td>
                                                                
                                                                <td>
                                                                    <a href="javascript:void(0)" class="text-primary me-2"
                                                                        data-bs-toggle="modal" data-bs-target="#edit-modal"
                                                                        data-productid="{{ $item->productId }}"
                                                                        data-productname="{{ $item->productName }}"
                                                                        data-barcode="{{ $item->barcode }}"
                                                                        data-size="{{ $item->size }}"
                                                                        data-qty="{{ $item->qty }}">
                                                                        <i class="bx bx-edit-alt fs-5"></i>
                                                                    </a>

                                                                    <!-- Delete -->
                                                                    <a href="javascript:void(0)" class="text-danger"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#delete-modal"
                                                                        data-productid="{{ $item->productId }}">
                                                                        <i class="bx bx-trash fs-5"></i>
                                                                    </a>

                                                                    <a href="{{ url('print-barcode/' . $item->barcode) }}"
                                                                        target="_blank" class="btn btn-success btn-sm">
                                                                        Print Barcode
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
        <div class="modal fade" id="create-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content rounded-4 shadow">

                    <!-- Header -->
                    <div class="modal-header bg-light border-bottom">
                        <h5 class="modal-title fw-semibold">
                            <i class="bx bx-plus-circle text-dark me-1"></i> Add Stock
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body">
                        <form action="{{ url('addProduct') }}" method="POST">
                            @csrf

                            <!-- Product Name -->
                            <div class="mb-3">
                                <label class="form-label fw-medium">Product Name</label>
                                <input type="text" name="productName" class="form-control rounded-3"
                                    placeholder="-- Enter product name --" required pattern="^[A-Za-z0-9][A-Za-z0-9\- ]*$">
                            </div>

                            <!-- Size -->
                            <div class="mb-3">
                                <label class="form-label fw-medium">Size</label>
                                <select name="size" class="form-select rounded-3" required>
                                    <option value="" disabled selected>-- Select Size --</option>
                                    <option>XS</option>
                                    <option>S</option>
                                    <option>M</option>
                                    <option>L</option>
                                    <option>XL</option>
                                    <option>XXL</option>
                                </select>
                            </div>

                            <!-- Footer -->
                            <div class="d-flex justify-content-end gap-2 pt-3">
                                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-dark px-4">
                                    <i class="bx bx-save me-1"></i> Save
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>


        <div class="modal fade" id="edit-modal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content rounded-4 shadow">

                    <form action="{{ url('editProduct') }}" method="POST">
                        @csrf

                        <div class="modal-header bg-light border-bottom">
                            <h5 class="modal-title fw-semibold">
                                <i class="bx bx-edit-alt text-dark me-1"></i> Edit Product
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <input type="hidden" name="productId" id="edit_productId">

                            <div class="mb-3">
                                <label class="form-label fw-medium">Product Name</label>
                                <input type="text" name="productName" id="edit_productName"
                                    class="form-control rounded-3" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Size</label>
                                <select name="size" id="edit_size" class="form-select rounded-3" required>
                                    <option>XS</option>
                                    <option>S</option>
                                    <option>M</option>
                                    <option>L</option>
                                    <option>XL</option>
                                    <option>XXL</option>
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Close
                            </button>
                            <button type="submit" class="btn btn-dark">
                                <i class="bx bx-save"></i> Update
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>




        <div class="modal fade" id="delete-modal" data-bs-backdrop="static" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content rounded-4 shadow">

                    <form action="{{ url('productDelete') }}" method="POST">
                        @csrf

                        <div class="modal-header bg-light border-bottom">
                            <h5 class="modal-title text-dark fw-semibold">
                                <i class="bx bx-trash me-1"></i> Delete Product
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body text-center">
                            <input type="hidden" name="productId" id="delete_productId">
                            <p class="mb-0">Are you sure you want to delete this product?</p>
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




        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>




        <script>
            $('#edit-modal').on('show.bs.modal', function(event) {
                let button = $(event.relatedTarget);

                $('#edit_productId').val(button.data('productid'));
                $('#edit_productName').val(button.data('productname'));
                $('#edit_size').val(button.data('size'));
                $('#edit_qty').val(button.data('qty'));
            });
        </script>
        <script>
            $('#delete-modal').on('show.bs.modal', function(event) {
                let button = $(event.relatedTarget);
                $('#delete_productId').val(button.data('productid'));
            });
        </script>
    @endsection
@else
    @include('access')
@endif

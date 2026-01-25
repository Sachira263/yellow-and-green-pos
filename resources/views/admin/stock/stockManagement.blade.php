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
                                <h4 class="mb-sm-0 font-size-18">Stock Management</h4>

                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a>
                                    </li>
                                    <li class="breadcrumb-item active">Stock Management</li>
                                </ol>
                            </div>

                            <div class="page-title-right">


                                @if ($role == 'Admin')
                                    <button type="button" class="btn btn-dark" data-bs-toggle="modal"
                                        data-bs-target="#create-modal">
                                        <i class="bx bx-plus"></i> Add Stock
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
                                                        <th>Product Code</th>
                                                        <th>Category</th>
                                                        <th>Supplier</th>
                                                        <th>Barcode</th>
                                                        <th>Current Stock</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-border-bottom-0">
                                                    @if (!empty($stock))
                                                        @foreach ($stock as $item)
                                                            <tr>
                                                                <td>{{ $item->productCode }}</td>
                                                                <td>{{ $item->category }}</td>
                                                                <td>{{ $item->supplierName }}</td>
                                                                <td>{{ $item->barcode }}</td>
                                                                <td>{{ $item->qty }}</td>
                                                                <td>
                                                                    <a href="{{ url('viewStock' . $item->productId) }}">
                                                                        <i class="bx bx-show text-dark"></i>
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
                            <i class="bx bx-plus-circle text-dark me-1"></i> Add Product Stock
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <!-- Body -->
                    <div class="modal-body">
                        <form action="{{ url('addStock') }}" method="POST">
                            @csrf

                            <!-- Product -->
                            <div class="mb-3">
                                <label class="form-label">Product</label>
                                <select name="productId" class="form-control select-product" required>
                                    <option value="">-- Select Product --</option>
                                    @foreach ($product as $products)
                                        <option value="{{ $products->productId }}">
                                         {{ $products->productCode}}
                                        </option>
                                    @endforeach
                                </select>

                            </div>



                            <!-- Quantity -->
                            <div class="mb-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="qty" class="form-control" min="0" step="1"
                                    placeholder="-- Enter quantity --" required>
                            </div>

                            <!-- Buying Price -->
                            <div class="mb-3">
                                <label class="form-label">Buying Price</label>
                                <input type="number" name="buyingPrice" class="form-control" min="0" step="0.01"
                                    placeholder="-- Enter buying price --" required>
                            </div>

                            <!-- Selling Price -->
                            <div class="mb-3">
                                <label class="form-label">Selling Price</label>
                                <input type="number" name="sellingPrice" class="form-control" min="0" step="0.01"
                                    placeholder="-- Enter selling price --" required>
                            </div>

                            <!-- Discount Price -->
                            <div class="mb-3">
                                <label class="form-label">Discount Price</label>
                                <input type="number" name="discountPrice" class="form-control" min="0"
                                    step="0.01" placeholder="-- Enter discount price --">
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



        <!-- Select2 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

        <!-- Select2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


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
        <script>
            $(document).ready(function() {
                $('.select-product').select2({
                    dropdownParent: $('#create-modal'),
                    placeholder: "-- Select Product --",
                    allowClear: true,
                    width: '100%'
                });
            });
        </script>
    @endsection
@else
    @include('access')
@endif

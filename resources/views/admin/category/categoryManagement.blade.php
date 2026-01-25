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
                                <h4 class="mb-sm-0 font-size-18">Category Management</h4>
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item">Inventory</li>
                                    <li class="breadcrumb-item active">Category Management</li>
                                </ol>
                            </div>
                            <div class="page-title-right">


                                @if ($role == 'Admin')
                                    <button type="button" class="btn btn-dark" data-bs-toggle="modal"
                                        data-bs-target="#create-modal">
                                        <i class="bx bx-plus"></i> Add Category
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
                                                        <th>Category Name</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach ($data as $item)
                                                        <tr>
                                                            <td>{{ $item->category }}</td>
                                                            <td>
                                                                <a href="#" class="text-primary me-2"
                                                                    data-bs-toggle="modal" data-bs-target="#edit-modal"
                                                                    data-category="{{ $item->category }}"
                                                                    data-id="{{ $item->categoryId }}">
                                                                    <i class="bx bx-edit-alt fs-5"></i>
                                                                </a>

                                                                {{-- Delete --}}
                                                                <a href="#" class="text-danger" data-bs-toggle="modal"
                                                                    data-bs-target="#delete-modal"
                                                                    data-id="{{ $item->categoryId }}">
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

                                <form action="{{ url('addCategory') }}" method="POST">
                                    @csrf

                                    <div class="modal-header bg-light border-bottom">
                                        <h5 class="modal-title fw-semibold">
                                            <i class="bx bx-plus-circle text-dark me-1"></i> Add Category
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Category Name</label>
                                            <input type="text" name="category" class="form-control"
                                                placeholder="-- Enter Category name --" required minlength="3"
                                                maxlength="100" pattern="^[A-Za-z\s]+$"
                                                title="Category name should contain only letters and spaces">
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


                                <form action="{{ url('editCategory') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="categoryId" id="edit_id">


                                    <div class="modal-header bg-light border-bottom">
                                        <h5 class="modal-title fw-semibold">
                                            <i class="bx bx-edit-alt text-dark me-1"></i> Edit Category
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label>Category Name</label>
                                            <input type="text" name="category" id="category"
                                                class="form-control" placeholder="-- Enter Category name --" required
                                                minlength="3" maxlength="100" pattern="^[A-Za-z\s]+$"
                                                title="Category name should contain only letters and spaces">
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

                                <form action="{{ url('categoryDelete') }}" method="POST">
                                    @csrf

                                    <div class="modal-header bg-light border-bottom">
                                        <h5 class="modal-title text-dark fw-semibold">
                                            <i class="bx bx-trash me-1"></i> Delete Category
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body text-center">
                                        <input type="hidden" name="categoryId" id="delete_id">
                                        <p class="mb-0">Are you sure you want to delete this Category?</p>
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
                             $('#category').val(btn.data('category'));
                          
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

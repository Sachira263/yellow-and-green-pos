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
                                <h4 class="mb-sm-0 font-size-18">User Management</h4>

                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Administration</a>
                                    </li>
                                    <li class="breadcrumb-item active">User Management</li>
                                </ol>
                            </div>
                            <div class="page-title-right">

                                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#userAddModal">
                                    <i class="bx bx-plus text-white"></i> Add User
                                </button>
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
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Contact</th>
                                                        <th>Role</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>


                                                <tbody>
                                                    @if (!empty($data))
                                                        @foreach ($data as $item)
                                                            @if ($item->id != $id)
                                                                @if ($item->isActive == 1)
                                                                    <tr>
                                                                        <td>{{ $item->name }}</td>
                                                                        <td>{{ $item->email }}</td>
                                                                        <td>{{ $item->contact }}</td>
                                                                        <td>{{ $item->role }}</td>
                                                                        <td><a href="{{ url('disableUser') . $item->id }}"
                                                                                class="btn btn-outline-warning btn-sm waves-effect waves-light">Disable
                                                                                User</a>
                                                                            <button data-bs-toggle="modal"
                                                                                data-bs-target="#resetPassword"
                                                                                data-id="{{ $item->id }}"
                                                                                class="btn btn-outline-danger btn-sm waves-effect waves-light">Reset
                                                                                Password</button>
                                                                        </td>
                                                                    </tr>
                                                                @else
                                                                    <tr style="color: red">
                                                                        <td>{{ $item->name }}</td>
                                                                        <td>{{ $item->email }}</td>
                                                                        <td>{{ $item->contact }}</td>
                                                                        <td>{{ $item->role }}</td>
                                                                        <td class="text-danger"><a
                                                                                href="{{ url('reactiveUser') . $item->id }}"
                                                                                class="btn btn-outline-warning btn-sm waves-effect waves-light">Reactive
                                                                                User</a></td>

                                                                    </tr>
                                                                @endif
                                                            @endif
                                                        @endforeach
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
        <div class="modal fade" id="userAddModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content rounded-4 shadow">

                    <form action="{{ url('addUser') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Modal Header -->
                        <div class="modal-header bg-light border-bottom">
                            <h5 class="modal-title fw-semibold">
                                <i class="bx bx-user-plus text-dark me-1"></i> Add User
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <!-- Modal Body -->
                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label">
                                    Name <span class="red-asterisk">*</span>
                                </label>
                                <input type="text" class="form-control" name="name"
                                    placeholder="-- Enter full name --" required minlength="3" maxlength="100">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Email <span class="red-asterisk">*</span>
                                </label>
                                <input type="email" class="form-control" name="email"
                                    placeholder="-- Enter email address --" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Contact Number <span class="red-asterisk">*</span>
                                </label>
                                <input type="number" class="form-control" name="contact"
                                    placeholder="-- Enter contact number --" maxlength="10"
                                    oninput="if (this.value.length > 10) this.value = this.value.slice(0, 10);" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Password <span class="red-asterisk">*</span>
                                </label>
                                <input type="password" class="form-control" name="password"
                                    placeholder="-- Enter password --" required minlength="6">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Role <span class="red-asterisk">*</span>
                                </label>
                                <select name="role" class="form-select" required>
                                    <option value="Admin">Admin</option>
                                    {{-- <option value="Cashier">Cashier</option> --}}
                                </select>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2 pt-3">
                                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-dark">
                                    <i class="bx bx-save"></i> Save
                                </button>
                            </div>

                        </div>

                    </form>

                </div>
            </div>
        </div>

        {{--        password reset modal --}}
        <div class="modal fade" id="resetPassword" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content rounded-4 shadow">

                    <form action="{{ url('resetPassword') }}" method="POST">
                        @csrf

                        <!-- Modal Header -->
                        <div class="modal-header bg-light border-bottom">
                            <h5 class="modal-title fw-semibold">
                                <i class="bx bx-lock-reset text-dark me-1"></i> Reset Password
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <!-- Modal Body -->
                        <div class="modal-body">

                            <!-- USER ID -->
                            <input type="hidden" name="userId" id="resetUserId">

                            <div class="mb-3">
                                <label class="form-label">
                                    New Password <span class="red-asterisk">*</span>
                                </label>
                                <input type="password" class="form-control" name="pwd"
                                    placeholder="-- Enter new password --" required minlength="6">
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2 pt-3">
                                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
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
        <script>
            $('#resetPassword').on('show.bs.modal', function(event) {
                let button = $(event.relatedTarget);
                let id = button.data('id');

                $(this).find('#resetUserId').val(id);
            });
        </script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    @endsection
@else
    @include('access')
@endif

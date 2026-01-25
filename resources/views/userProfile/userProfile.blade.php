@php
    $id = session('id');
    $name = session('name');
    $role = session('role');
@endphp
@extends('layouts.adminMaster')

@section('content')
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            @include('layouts.sideBar')

            <div class="layout-page">

                @include('layouts.header')


                {{--  content  --}}

                <div class="container-xxl flex-grow-1 container-p-y">
                  <div class="d-flex justify-content-between  py-3 mb-4">
                            <div>
                                <h4 class="mb-sm-0 font-size-18">Account</h4>

                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Administration</a>
                                    </li>
                                    <li class="breadcrumb-item active">Settings</li>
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


                    <!-- Connection Cards -->
                    <div class="row">
                        <div class="col-md-12">
                            <ul class="nav nav-pills flex-column flex-md-row mb-3">
                                <li class="nav-item">
                                    <a class="nav-link active text-white bg-dark rounded" href="{{ url('/userProfile') }}">
                                        <i class="bx bx-user me-1"></i> Account
                                    </a>
                                </li>

                                <li class="nav-item"><a class="nav-link" href="{{ url('/changePasswordView') }}"><i
                                            class="bx bx-lock-alt me-1"></i> Security</a></li>

                            </ul>
                            <div class="card mb-4">
                                <h5 class="card-header">Profile Details</h5>
                                <!-- Account -->

                                <hr class="my-0">
                                <div class="card-body">
                                    <form action="{{ url('editProfile') }}" method="post" enctype="multipart/form-data">
                                        {{ csrf_field() }}
                                        <div class="row">

                                            <div class="mb-3 col-md-6">
                                                <label for="firstName" class="form-label">Name<span
                                                        class="text-danger">*</span></label>
                                                <input class="form-control" type="text" id="name"
                                                    name="name"placeholder="Name"
                                                    pattern="^[^\d\s](?:[^\d\s]+(?: [^\d\s]+)*)?$"
                                                    value="{{ $data->name }}" required />
                                            </div>

                                            <div class="mb-3 col-md-6">
                                                <label for="email" class="form-label">E-mail</label>
                                                <input class="form-control" type="text" id="email" name="email"
                                                    placeholder="john.doe@example.com" value="{{ $data->email }}"
                                                    readonly />
                                            </div>

                                            <div class="mb-3 col-md-6">
                                                <label class="form-label" for="phoneNumber">Phone Number<span
                                                        class="text-danger">*</span></label>
                                                <div class="input-group input-group-merge">
                                                    <input type="tel" class="form-control" placeholder="011*******"
                                                        pattern="[0-9]*" maxlength="10" minlength="10" min="0"
                                                        id="contact" name="contact" value="{{ $data->contact }}" required>
                                                </div>
                                            </div>
                                            <div class="mb-3 col-md-6">
                                                <label for="address" class="form-label">Role</label>
                                                <input type="text" class="form-control" id="role" name="role"
                                                    placeholder="Role" value="{{ $data->role }}" readonly />
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-dark me-2">Save changes</button>
                                        </div>
                                    </form>
                                </div>
                                <!-- /Account -->
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- @include('admin.users.patials.create-modal')
    @include('admin.users.patials.edit-modal')
    @include('admin.users.patials.password-modal') --}}

    <script>
        $('#edit-modal').on('show.bs.modal', function(event) {
            let button = $(event.relatedTarget);
            let id = button.data('id');
            let name = button.data('name');
            let email = button.data('email');
            let role = button.data('role');
            let contact = button.data('contact');
            let image = button.data('image');

            let modal = $(this);
            modal.find('.modal-body #id').val(id);
            modal.find('.modal-body #name').val(name);
            modal.find('.modal-body #email').val(email);
            modal.find('.modal-body #role').val(role);
            modal.find('.modal-body #contact').val(contact);
            modal.find('.modal-body #image').val(image);
        });
    </script>

    <script>
        $('#password-modal').on('show.bs.modal', function(event) {
            let button = $(event.relatedTarget);
            let id = button.data('id');


            let modal = $(this);
            modal.find('.modal-body #id').val(id);

        });
    </script>
@endsection

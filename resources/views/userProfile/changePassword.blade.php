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
                                <h4 class="mb-sm-0 font-size-18">Security</h4>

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
                                <li class="nav-item"><a class="nav-link " href="{{ url('/userProfile') }}"><i
                                            class="bx bx-user me-1"></i> Account</a></li>
                                <li class="nav-item"><a class="nav-link active text-white bg-dark rounded" href="{{ url('/changePasswordView') }}"><i
                                            class="bx bx-lock-alt me-1"></i> Security</a></li>

                            </ul>
                            <div class="card mb-4">
                                <h5 class="card-header">Change Password</h5>
                                <div class="card-body">
                                    <form action="{{ url('changePassword') }}" method="post" enctype="multipart/form-data">
                                        {{ csrf_field() }} <div class="row">


                                            <div class="row">
                                                <div class="mb-3 col-md-6 form-password-toggle">
                                                    <label class="form-label" for="newPassword">Current Password<span
                                                            class="text-danger">*</span></label>
                                                    <div class="input-group input-group-merge">
                                                        <input class="form-control" type="password" id="cPwd"
                                                            name="cPwd"
                                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                                            required />
                                                        <span class="input-group-text cursor-pointer"><i
                                                                class="bx bx-hide"></i></span>
                                                    </div>
                                                </div>

                                                <div class="mb-3 col-md-6 form-password-toggle">
                                                    <label class="form-label" for="confirmPassword"> New Password<span
                                                            class="text-danger">*</span></label>
                                                    <div class="input-group input-group-merge">
                                                        <input class="form-control" type="password" name="newPwd"
                                                            id="newPwd" pattern="^\S+$"
                                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                                            required />
                                                        <span class="input-group-text cursor-pointer"><i
                                                                class="bx bx-hide"></i></span>
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-4">
                                                    <p class="fw-medium mt-2">Password Requirements:</p>
                                                    <ul class="ps-3 mb-0">
                                                        <li class="mb-1">
                                                            Minimum 6 characters long - the more, the better
                                                        </li>

                                                    </ul>
                                                </div>
                                                <div class="col-12 mt-1">
                                                    <button type="submit" class="btn btn-dark me-2">Save
                                                        changes</button>
                                                </div>
                                            </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection

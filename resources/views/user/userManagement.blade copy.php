@php
    $id = session('id');
@endphp

@extends('layouts.adminMaster')

@section('content')
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            @include('layouts.sideBar')

            <div class="layout-page">
                @include('layouts.header')

                <div class="container-xxl flex-grow-1 container-p-y">

                    <div class="d-flex justify-content-between py-3 mb-1">
                        <h4 class="fw-bold">User Management</h4>
                    </div>

                    <div class="d-flex justify-content-between py-3 mb-1">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#create-modal">
                            Add Customer
                        </button>
                    </div>

                    {{-- Success Message --}}
                    @if (session('message'))
                        <div class="col-md-4">
                            <div class="alert alert-success alert-dismissible">
                                {{ session('message') }}
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    @endif

                    {{-- Errors --}}
                    @foreach ($errors->all() as $error)
                        <div class="col-md-4">
                            <div class="alert alert-danger alert-dismissible">
                                {{ $error }}
                                <button class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    @endforeach

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">

                                    <div class="scrollme">
                                        <table id="datatable-buttons" class="table table-responsive nowrap w-100">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Branch</th>
                                                    <th>Contact</th>
                                                    <th>Role</th>
                                                    <th></th>
                                                    <th></th>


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
                                                                    <td>{{ $item->branchName }}</td>
                                                                    <td>{{ $item->contact }}</td>
                                                                    <td>{{ $item->role }}</td>
                                                                    <td><a href="{{ url('disableUser') . $item->userId }}"
                                                                            class="btn btn-outline-warning btn-sm waves-effect waves-light">Disable
                                                                            User</a> </td>
                                                                    <td><button data-bs-toggle="modal"
                                                                            data-bs-target="#resetPassword"
                                                                            data-id="{{ $item->userId }}"
                                                                            class="btn btn-outline-danger btn-sm waves-effect waves-light">Reset
                                                                            Password</button> </td>
                                                                </tr>
                                                            @else
                                                                <tr style="color: red">
                                                                    <td>{{ $item->name }}</td>
                                                                    <td>{{ $item->email }}</td>
                                                                    <td>{{ $item->contact }}</td>
                                                                    <td>{{ $item->role }}</td>
                                                                    <td class="text-danger">Disabled</td>
                                                                    <td></td>
                                                                </tr>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end col -->
                    </div>


                </div>
            </div>
        </div>
    </div>


@endsection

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

                <div class="row g-4">
                    @foreach ($data as $item)
                        @if ($item->id != $id)

                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="card {{ $item->isActive ? '' : 'bg-danger bg-opacity-25' }}" style="height:500px;">
                                    <div class="card-body text-center">

                                        {{-- Dropdown --}}
                                        <div class="dropdown btn-pinned">
                                            <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <button class="dropdown-item" data-bs-toggle="modal"
                                                        data-bs-target="#password-modal"
                                                        data-id="{{ $item->id }}">
                                                        <i class="bx bxs-key me-1"></i> Reset Password
                                                    </button>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>

                                                @if ($item->isActive)
                                                    <li>
                                                        <a class="dropdown-item text-danger"
                                                           href="{{ url('disableUser/'.$item->id) }}">
                                                            Disable User
                                                        </a>
                                                    </li>
                                                @else
                                                    <li>
                                                        <a class="dropdown-item text-primary"
                                                           href="{{ url('reactiveUser/'.$item->id) }}">
                                                            Reactive User
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>

                                        {{-- Avatar --}}
                                        <img src="{{ asset('users/'.$item->image) }}"
                                             class="rounded-circle mb-3"
                                             style="width:100px;height:100px">

                                        <h5>{{ $item->name }}</h5>
                                        <span>{{ $item->role }}</span><br>
                                        <span>{{ $item->contact }}</span><br>
                                        <span>{{ $item->email }}</span>

                                        {{-- Last Login --}}
                                        <div class="my-3">
                                            <h6>Last Login</h6>
                                            <small>
                                                {{ $item->dateAndTime ?? 'No data available' }}<br>
                                                {{ $item->platForm ?? 'N/A' }} |
                                                {{ $item->browser ?? 'N/A' }}<br>
                                                IP: {{ $item->ipAddress ?? 'N/A' }}
                                            </small>
                                        </div>

                                        {{-- Actions --}}
                                        <div class="d-flex justify-content-center gap-2">
                                            <button class="btn btn-secondary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#edit-modal"
                                                data-id="{{ $item->id }}"
                                                data-name="{{ $item->name }}"
                                                data-email="{{ $item->email }}"
                                                data-role="{{ $item->role }}"
                                                data-contact="{{ $item->contact }}"
                                                data-image="{{ $item->image }}">
                                                <i class="bx bx-edit"></i> Edit
                                            </button>

                                            @if ($item->isActive)
                                                <a href="{{ url('disableUser/'.$item->id) }}" class="btn btn-warning">
                                                    Disable
                                                </a>
                                            @else
                                                <a href="{{ url('reactiveUser/'.$item->id) }}" class="btn btn-success">
                                                    Reactive
                                                </a>
                                            @endif
                                        </div>

                                    </div>
                                </div>
                            </div>

                        @endif
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</div>

@include('user.patials.create-modal')
@include('user.patials.edit-modal')
@include('user.patials.password-modal')

{{-- Edit Modal Script --}}
<script>
$('#edit-modal').on('show.bs.modal', function (event) {
    let btn = $(event.relatedTarget);
    $(this).find('#id').val(btn.data('id'));
    $(this).find('#name').val(btn.data('name'));
    $(this).find('#email').val(btn.data('email'));
    $(this).find('#role').val(btn.data('role'));
    $(this).find('#contact').val(btn.data('contact'));
});
</script>

{{-- Password Modal Script --}}
<script>
$('#password-modal').on('show.bs.modal', function (event) {
    let btn = $(event.relatedTarget);
    $(this).find('#id').val(btn.data('id'));
});
</script>
@endsection

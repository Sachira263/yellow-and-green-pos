@extends('layouts.adminMaster')

@php
    $id   = session('id');
    $name = session('name');
    $role = session('role');
@endphp

@section('content')

@if ($role !== 'Admin')
    @include('access')
    @return
@endif

<style>
    :root {
        --pos-primary: #ffb400;
        --pos-primary-hover: #e6a200;
        --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
        --shadow-md: 0 4px 16px rgba(0,0,0,0.12);
        --radius-md: 12px;
        --radius-lg: 16px;
    }

    .dashboard-header {
        margin-bottom: 2rem;
    }

    .greeting-section h4 {
        font-size: 1.75rem;
        margin-bottom: 0.25rem;
        color: #2c3e50;
    }

    .greeting-section small {
        color: #6c757d;
        font-size: 0.9rem;
    }

    /* Stat Cards */
    .stat-card {
        background: #fff;
        border: none;
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-sm);
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    .stat-card .icon-box {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .stat-card .stat-content {
        flex: 1;
    }

    .stat-card .stat-label {
        color: #6c757d;
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }

    .stat-card .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
    }

    /* Content Cards */
    .content-card {
        background: #fff;
        border: none;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .content-card .card-header {
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        padding: 1.25rem 1.5rem;
        font-weight: 600;
        color: #2c3e50;
    }

    .content-card .card-body {
        padding: 1.5rem;
    }

    /* Chart Card */
    .chart-card .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chart-card .form-select {
        border-radius: 8px;
        border-color: #dee2e6;
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
    }

    /* Table */
    .transactions-table {
        margin: 0;
    }

    .transactions-table thead th {
        background: #f8f9fa;
        color: #6c757d;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem 1.5rem;
        border: none;
    }

    .transactions-table tbody td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        color: #2c3e50;
        border-bottom: 1px solid #f1f3f5;
    }

    .transactions-table tbody tr:last-child td {
        border-bottom: none;
    }

    .transactions-table tbody tr:hover {
        background: #f8f9fa;
    }

    /* Stock Alert */
    .stock-alert-item {
        background: #fff5f5;
        border: 1px solid #fed7d7;
        border-radius: var(--radius-md);
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .stock-alert-item:last-child {
        margin-bottom: 0;
    }

    .stock-item-title {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.25rem;
    }

    .stock-item-code {
        font-size: 0.875rem;
        color: #6c757d;
    }

    .badge-low {
        background: #dc3545;
        color: #fff;
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* Buttons */
    .btn-pos {
        background: var(--pos-primary);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        padding: 0.625rem 1.5rem;
        transition: all 0.3s ease;
    }

    .btn-pos:hover {
        background: var(--pos-primary-hover);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 180, 0, 0.3);
    }

    .btn-outline-secondary {
        border-radius: 8px;
        font-weight: 500;
    }

    .btn-light {
        border-radius: 8px;
        font-weight: 500;
    }

    /* Badges */
    .badge {
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    /* Spacing */
    .g-4 {
        --bs-gutter-y: 1.5rem;
    }

    /* Alert Header */
    .alert-header {
        background: #fff5f5;
        border-bottom: 1px solid #fed7d7;
    }

    .alert-header strong {
        color: #dc3545;
    }
</style>

<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        @include('layouts.sideBar')

        <div class="layout-page">

            @include('layouts.header')

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">

                    {{-- Dashboard Header --}}
                    <div class="dashboard-header d-flex justify-content-between align-items-center">
                        <div class="greeting-section">
                            <h4 class="fw-bold mb-0">
                                <span id="greeting"></span>, {{ $name }} 👋
                            </h4>
                            <small>Here's what's happening with your store today</small>
                        </div>
                        <a href="{{ url('pos') }}" class="btn btn-pos">
                            <i class="fas fa-plus me-2"></i>New Sale
                        </a>
                    </div>

                    {{-- Statistics Cards --}}
                    <div class="row g-4 mb-4">
                        @php
                            $stats = [
                                ['Total Sales', 'LKR 14.4M', 'shopping-cart', 'primary', '#e7f5ff', '#1971c2'],
                                ['Cash In', 'LKR 3.3M', 'money-bill-wave', 'success', '#ebfbee', '#2f9e44'],
                                ['Returns', 'LKR 2.4K', 'undo', 'danger', '#fff5f5', '#dc3545'],
                                ['Net Profit', 'LKR 2.9M', 'chart-line', 'warning', '#fff9db', '#f59f00'],
                            ];
                        @endphp

                        @foreach ($stats as $s)
                        <div class="col-xl-3 col-md-6">
                            <div class="card stat-card">
                                <div class="d-flex align-items-center">
                                    <div class="icon-box me-3" style="background: {{ $s[4] }}; color: {{ $s[5] }};">
                                        <i class="fas fa-{{ $s[2] }}"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="stat-label">{{ $s[0] }}</div>
                                        <h5 class="stat-value">{{ $s[1] }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Main Content Grid --}}
                    <div class="row g-4">
                        {{-- Left Column --}}
                        <div class="col-lg-8">
                            {{-- Sales Chart --}}
                            <div class="card content-card chart-card mb-4">
                                <div class="card-header">
                                    <strong>Weekly Sales Overview</strong>
                                    <select class="form-select w-auto">
                                        <option>Last 7 Days</option>
                                        <option>Last 30 Days</option>
                                        <option>Last 3 Months</option>
                                    </select>
                                </div>
                                <div class="card-body">
                                    <canvas id="salesChart" height="100"></canvas>
                                </div>
                            </div>

                            {{-- Recent Transactions --}}
                            <div class="card content-card">
                                <div class="card-header">
                                    <strong>Recent Transactions</strong>
                                    <a href="#" class="btn btn-sm btn-light">View All</a>
                                </div>
                                <table class="table transactions-table">
                                    <thead>
                                        <tr>
                                            <th>Transaction ID</th>
                                            <th>Items</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><strong>#2009</strong></td>
                                            <td>2 items</td>
                                            <td><strong>LKR 1,200</strong></td>
                                            <td><span class="badge bg-success">Paid</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>#2008</strong></td>
                                            <td>1 item</td>
                                            <td><strong>LKR 3,200</strong></td>
                                            <td><span class="badge bg-success">Paid</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>#2007</strong></td>
                                            <td>5 items</td>
                                            <td><strong>LKR 5,850</strong></td>
                                            <td><span class="badge bg-success">Paid</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Right Column --}}
                        <div class="col-lg-4">
                            {{-- Stock Alerts --}}
                            <div class="card content-card mb-4">
                                <div class="card-header alert-header">
                                    <strong><i class="fas fa-exclamation-triangle me-2"></i>Stock Alerts</strong>
                                </div>
                                <div class="card-body">
                                    <div class="stock-alert-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <div class="stock-item-title">Blue T-Shirt</div>
                                                <div class="stock-item-code">SKU: TS-001</div>
                                            </div>
                                            <span class="badge-low">2 left</span>
                                        </div>
                                    </div>
                                    <div class="stock-alert-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <div class="stock-item-title">Red Hoodie</div>
                                                <div class="stock-item-code">SKU: HD-005</div>
                                            </div>
                                            <span class="badge-low">1 left</span>
                                        </div>
                                    </div>
                                    <a href="{{ url('stockManagement') }}" class="btn btn-outline-secondary btn-sm w-100 mt-3">
                                        <i class="fas fa-boxes me-2"></i>Manage Stock
                                    </a>
                                </div>
                            </div>

                            {{-- Quick Actions --}}
                            <div class="card content-card">
                                <div class="card-header">
                                    <strong>Quick Actions</strong>
                                </div>
                                <div class="card-body">
                                    <a href="{{ url('pos') }}" class="btn btn-pos w-100 mb-2">
                                        <i class="fas fa-cash-register me-2"></i>New Sale
                                    </a>
                                    <a href="{{ url('stockManagement') }}" class="btn btn-outline-secondary w-100">
                                        <i class="fas fa-box me-2"></i>Add Stock
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Dynamic Greeting
    const hour = new Date().getHours();
    const greetingEl = document.getElementById('greeting');
    
    if (hour < 12) {
        greetingEl.innerText = 'Good Morning';
    } else if (hour < 17) {
        greetingEl.innerText = 'Good Afternoon';
    } else {
        greetingEl.innerText = 'Good Evening';
    }

    // Sales Chart Configuration
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            datasets: [{
                label: 'Sales',
                data: [3200, 4500, 4100, 6800, 5200, 8900, 7500],
                borderColor: '#ffb400',
                backgroundColor: 'rgba(255, 180, 0, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#ffb400',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#2c3e50',
                    padding: 12,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'LKR ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f1f3f5',
                        drawBorder: false
                    },
                    ticks: {
                        callback: function(value) {
                            return 'LKR ' + (value / 1000) + 'K';
                        },
                        color: '#6c757d',
                        font: {
                            size: 12
                        }
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        color: '#6c757d',
                        font: {
                            size: 12
                        }
                    }
                }
            }
        }
    });
</script>

@endsecti
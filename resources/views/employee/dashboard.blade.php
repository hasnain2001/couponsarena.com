@extends('employee.layouts.master')

@section('title', 'Employee Dashboard')

@section('main-content')
<div class="content-wrapper">

    <!-- ============================================ -->
    <!-- WELCOME + STATS + QUICK ACTIONS               -->
    <!-- ============================================ -->
    <div class="container-fluid py-4">

        <!-- Welcome Row -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="avatar-lg bg-primary rounded-circle d-flex align-items-center justify-content-center text-white me-3" style="width:60px;height:60px;font-size:28px;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="mb-0">Welcome back, <strong>{{ Auth::user()->name }}</strong>!</h3>
                        <p class="text-muted mb-0">
                            <i class="far fa-calendar-alt me-1"></i>
                            {{ \Carbon\Carbon::now()->format('l, F j, Y') }}
                            &nbsp;|&nbsp;
                            <i class="far fa-clock me-1"></i>
                            {{ \Carbon\Carbon::now()->format('g:i A') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <span class="badge badge-lg bg-success">
                    <i class="fas fa-circle me-1"></i> Online
                </span>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-3 mb-4">

            <!-- Blogs -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted small mb-1">Blogs</p>
                                <h3 class="mb-0">{{ $blogs->count() }}</h3>
                            </div>
                            <div class="stat-icon bg-primary-soft text-primary">
                                <i class="fas fa-blog fa-2x"></i>
                            </div>
                        </div>
                        <a href="{{ route('employee.blog.index') }}" class="stretched-link text-decoration-none small">
                            View Details <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Categories -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted small mb-1">Categories</p>
                                <h3 class="mb-0">{{ $categories->count() }}</h3>
                            </div>
                            <div class="stat-icon bg-info-soft text-info">
                                <i class="fas fa-list fa-2x"></i>
                            </div>
                        </div>
                        <a href="{{ route('employee.category.index') }}" class="stretched-link text-decoration-none small">
                            View Details <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Networks -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted small mb-1">Networks</p>
                                <h3 class="mb-0">{{ $networks->count() }}</h3>
                            </div>
                            <div class="stat-icon bg-danger-soft text-danger">
                                <i class="fas fa-network-wired fa-2x"></i>
                            </div>
                        </div>
                        <a href="{{ route('employee.network.index') }}" class="stretched-link text-decoration-none small">
                            View Details <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Coupons -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted small mb-1">Coupons</p>
                                <h3 class="mb-0">{{ $coupons->count() }}</h3>
                            </div>
                            <div class="stat-icon bg-success-soft text-success">
                                <i class="fas fa-ticket-alt fa-2x"></i>
                            </div>
                        </div>
                        <a href="{{ route('employee.coupon.index') }}" class="stretched-link text-decoration-none small">
                            View Details <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stores -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card stat-card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted small mb-1">Stores</p>
                                <h3 class="mb-0">{{ $stores->count() }}</h3>
                            </div>
                            <div class="stat-icon bg-warning-soft text-warning">
                                <i class="fas fa-store fa-2x"></i>
                            </div>
                        </div>
                        <a href="{{ route('employee.store.index') }}" class="stretched-link text-decoration-none small">
                            View Details <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3"><i class="fas fa-bolt text-warning me-2"></i>Quick Actions</h5>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('employee.blog.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus-circle me-1"></i> New Blog
                            </a>
                            <a href="{{ route('employee.category.create') }}" class="btn btn-info">
                                <i class="fas fa-plus-circle me-1"></i> New Category
                            </a>
                            <a href="{{ route('employee.network.create') }}" class="btn btn-danger">
                                <i class="fas fa-plus-circle me-1"></i> New Network
                            </a>
                            <a href="{{ route('employee.coupon.create') }}" class="btn btn-success">
                                <i class="fas fa-plus-circle me-1"></i> New Coupon
                            </a>
                            <a href="{{ route('employee.store.create') }}" class="btn btn-warning">
                                <i class="fas fa-plus-circle me-1"></i> New Store
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    

        <!-- Recent Activity -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="mb-0"><i class="fas fa-history text-secondary me-2"></i>Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Title / Name</th>
                                        <th>Created By</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $recentItems = collect();

                                        $blogs->each(function($item) use (&$recentItems) {
                                            $recentItems->push([
                                                'type'  => 'Blog',
                                                'title' => $item->title ?? 'Untitled',
                                                'user'  => $item->user->name ?? 'N/A',
                                                'date'  => $item->created_at,
                                                'url'   => route('employee.blog.edit', $item->id)
                                            ]);
                                        });

                                        $categories->each(function($item) use (&$recentItems) {
                                            $recentItems->push([
                                                'type'  => 'Category',
                                                'title' => $item->title ?? 'Untitled',
                                                'user'  => $item->user->name ?? 'N/A',
                                                'date'  => $item->created_at,
                                                'url'   => route('employee.category.edit', $item->id)
                                            ]);
                                        });

                                        $networks->each(function($item) use (&$recentItems) {
                                            $recentItems->push([
                                                'type'  => 'Network',
                                                'title' => $item->title ?? 'Untitled',
                                                'user'  => $item->user->name ?? 'N/A',
                                                'date'  => $item->created_at,
                                                'url'   => route('employee.network.edit', $item->id)
                                            ]);
                                        });

                                        $coupons->each(function($item) use (&$recentItems) {
                                            $recentItems->push([
                                                'type'  => 'Coupon',
                                                'title' => $item->name ?? 'Untitled',
                                                'user'  => $item->user->name ?? 'N/A',
                                                'date'  => $item->created_at,
                                                'url'   => route('employee.coupon.edit', $item->id)
                                            ]);
                                        });

                                        $stores->each(function($item) use (&$recentItems) {
                                            $recentItems->push([
                                                'type'  => 'Store',
                                                'title' => $item->name ?? 'Untitled',
                                                'user'  => $item->user->name ?? 'N/A',
                                                'date'  => $item->created_at,
                                                'url'   => route('employee.store.edit', $item->id)
                                            ]);
                                        });

                                        // Sort by date descending and take 10
                                        $recentItems = $recentItems->sortByDesc('date')->take(10);
                                    @endphp

                                    @forelse($recentItems as $item)
                                    <tr>
                                        <td>
                                            <span class="badge bg-{{ 
                                                $item['type'] == 'Blog' ? 'primary' : 
                                                ($item['type'] == 'Category' ? 'info' : 
                                                ($item['type'] == 'Network' ? 'danger' : 
                                                ($item['type'] == 'Coupon' ? 'success' : 'warning'))) 
                                            }}">
                                                {{ $item['type'] }}
                                            </span>
                                        </td>
                                        <td>{{ $item['title'] }}</td>
                                        <td>{{ $item['user'] }}</td>
                                        <td>{{ $item['date']->setTimezone('Asia/Karachi')->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ $item['url'] }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">You haven’t created anything yet.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ============================================ -->
<!-- SCRIPTS                                     -->
<!-- ============================================ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Sales Chart (Line)
        const ctx1 = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Sales',
                    data: [1200, 1900, 3000, 5000, 2500, 4200],
                    backgroundColor: 'rgba(54, 162, 235, 0.1)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#007bff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Traffic Chart (Doughnut)
        const ctx2 = document.getElementById('trafficChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Direct', 'Referral', 'Social', 'Organic'],
                datasets: [{
                    data: [35, 25, 20, 20],
                    backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                cutout: '70%'
            }
        });
    });
</script>

<!-- ============================================ -->
<!-- CUSTOM STYLES                               -->
<!-- ============================================ -->
@push('styles')
<style>
    /* ---- General ---- */
    .content-wrapper {
        background: #f5f7fc;
    }

    /* ---- Avatar ---- */
    .avatar-lg {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(102, 126, 234, 0.4);
    }

    /* ---- Stat Cards ---- */
    .stat-card {
        transition: all 0.3s ease;
        border-radius: 16px;
        background: #fff;
    }
    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.08) !important;
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
    .bg-primary-soft { background: rgba(13, 110, 253, 0.12); }
    .bg-info-soft    { background: rgba(23, 162, 184, 0.12); }
    .bg-danger-soft  { background: rgba(220, 53, 69, 0.12); }
    .bg-success-soft { background: rgba(40, 167, 69, 0.12); }
    .bg-warning-soft { background: rgba(255, 193, 7, 0.12); }

    .stat-card .stretched-link {
        color: #6c757d;
        font-weight: 500;
    }
    .stat-card .stretched-link:hover {
        color: #0d6efd;
    }

    /* ---- Quick Actions ---- */
    .btn {
        border-radius: 50px;
        padding: 0.5rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* ---- Cards ---- */
    .card {
        border-radius: 16px;
        overflow: hidden;
    }
    .card-header {
        font-weight: 600;
    }
    .card-body {
        padding: 1.5rem;
    }

    /* ---- Table ---- */
    .table th {
        font-weight: 600;
        color: #495057;
        border-top: none;
    }
    .table td {
        vertical-align: middle;
    }
    .badge {
        font-weight: 500;
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
    }
    .badge-lg {
        font-size: 1rem;
        padding: 0.5rem 1.2rem;
    }

    /* ---- Responsive ---- */
    @media (max-width: 768px) {
        .avatar-lg {
            width: 50px;
            height: 50px;
            font-size: 20px;
        }
        .stat-card .card-body {
            padding: 1rem;
        }
        .stat-card h3 {
            font-size: 1.6rem;
        }
        .btn {
            padding: 0.4rem 1rem;
            font-size: 0.85rem;
        }
        .quick-actions .btn {
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Additional JS if needed
</script>
@endpush
@endsection
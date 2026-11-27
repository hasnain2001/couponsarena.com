@extends('employee.layouts.datatable-layout')
@section('title')
    Coupons Management
@endsection

@section('main-content')
<div class="content-wrapper">
    <!-- Page header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        <i class="fas fa-ticket-alt text-primary mr-2"></i>Coupons Management
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Coupons</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Store Filter -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card card-primary card-outline">
                        <div class="card-body py-3">
                            <form method="GET" action="{{ route('employee.coupon.index') }}" class="d-flex align-items-center flex-wrap">
                                <label class="mr-2 mb-0 font-weight-bold">
                                    <i class="fas fa-filter text-primary mr-1"></i>Filter by Store:
                                </label>
                                <select name="store_id" id="category-select" class="form-control form-control-sm mr-2" style="width: 250px;" onchange="this.form.submit()">
                                    <option value="">All Stores</option>
                                    @foreach($couponstore as $coupon)
                                        <option value="{{ $coupon->store_id }}" {{ $selectedCoupon == $coupon->store_id ? 'selected' : '' }}>
                                            {{ $coupon->stores->name ?? $coupon->store }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="badge badge-info px-3 py-2">
                                    <i class="fas fa-store mr-1"></i>
                                    {{ $coupons->count() }} Coupons
                                </span>
                                <a href="{{ route('employee.coupon.create') }}" class="btn btn-primary btn-sm ml-auto">
                                    <i class="fas fa-plus-circle mr-1"></i>Add New Coupon
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-check-circle"></i> Success!</h5>
                {{ session('success') }}
            </div>
            @endif

            <!-- Coupons Table -->
            <form id="bulk-delete-form" action="{{ route('employee.coupon.deleteSelected') }}" method="POST">
                @csrf
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">
                                <i class="fas fa-list mr-2"></i>Coupon List
                            </h3>
                            <div class="d-flex align-items-center">
                                <span class="text-muted small mr-3">
                                    <i class="fas fa-arrows-alt-v mr-1"></i>Drag to reorder
                                </span>
                                <button type="submit" id="bulk-delete-btn" class="btn btn-danger btn-sm" disabled>
                                    <i class="fas fa-trash-alt mr-1"></i>Delete Selected
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th width="40" class="text-center">
                                            <input type="checkbox" id="select-all" class="form-check-input">
                                        </th>
                                        <th width="50">#</th>
                                        <th width="40" class="text-center">
                                            <i class="fas fa-grip-vertical text-muted"></i>
                                        </th>
                                        <th>Coupon Name</th>
                                        <th>Store</th>
                                        <th width="100" class="text-center">Type</th>
                                        <th width="100" class="text-center">Status</th>
                                        <th width="150">Created</th>
                                        <th width="150">Updated</th>
                                        <th width="120" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="tablecontents">
                                    @foreach ($coupons as $coupon)
                                    <tr class="row1" data-id="{{ $coupon->id }}">
                                        <td class="text-center align-middle">
                                            <input type="checkbox" name="selected_coupons[]" value="{{ $coupon->id }}"
                                                class="form-check-input row-checkbox">
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge badge-secondary">#{{ $loop->iteration }}</span>
                                        </td>
                                        <td class="text-center align-middle text-muted">
                                            <i class="fas fa-grip-vertical drag-handle cursor-move"></i>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-2 text-primary">
                                                    <i class="fas fa-ticket-alt"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $coupon->name }}</strong>
                                                    @if($coupon->code)
                                                    <div class="text-muted small">Code: {{ $coupon->code }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span class="badge badge-info">
                                                <i class="fas fa-store mr-1"></i>{{ $coupon->stores->name ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="text-center align-middle">
                                            @if ($coupon->code)
                                                <span class="badge badge-primary">
                                                    <i class="fas fa-code mr-1"></i>Code
                                                </span>
                                            @else
                                                <span class="badge badge-success">
                                                    <i class="fas fa-percent mr-1"></i>Deal
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            @if ($coupon->status == "disable")
                                                <span class="badge badge-secondary">
                                                    <i class="fas fa-times-circle mr-1"></i>Disabled
                                                </span>
                                            @else
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check-circle mr-1"></i>Active
                                                </span>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <small class="text-muted d-block">{{ $coupon->created_at->format('M d, Y') }}</small>
                                            <small class="text-muted">{{ $coupon->created_at->format('h:i A') }}</small>
                                        </td>
                                        <td class="align-middle">
                                            <small class="text-muted d-block">{{ $coupon->updated_at->format('M d, Y') }}</small>
                                            <small class="text-muted">{{ $coupon->updated_at->format('h:i A') }}</small>
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('employee.coupon.edit', $coupon->id) }}"
                                                   class="btn btn-outline-primary"
                                                   data-toggle="tooltip"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('employee.coupon.delete', $coupon->id) }}"
                                                   onclick="return confirm('Are you sure you want to delete this coupon?')"
                                                   class="btn btn-outline-danger"
                                                   data-toggle="tooltip"
                                                   title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer clearfix">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted small">
                                    Showing <strong>{{ $coupons->count() }}</strong> entries
                                </span>
                            </div>
                            <div>
                                <button type="submit" id="bulk-delete-btn-bottom" class="btn btn-danger btn-sm" disabled>
                                    <i class="fas fa-trash-alt mr-1"></i>Delete Selected
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    /* Drag and Drop Styles */
    .drag-handle {
        cursor: move;
        color: #adb5bd;
        transition: all 0.2s ease;
        padding: 5px;
        border-radius: 4px;
    }

    .drag-handle:hover {
        color: #4361ee;
        background-color: rgba(67, 97, 238, 0.1);
    }

    .cursor-move {
        cursor: move;
    }

    .row1 {
        transition: all 0.2s ease;
        border-left: 3px solid transparent;
    }

    .row1:hover {
        background-color: rgba(67, 97, 238, 0.03);
        border-left-color: #4361ee;
    }

    .row1.ui-sortable-helper {
        background-color: #ffffff;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        border-radius: 4px;
        border-left: 3px solid #4361ee;
    }

    .ui-sortable-placeholder {
        visibility: visible !important;
        background: rgba(67, 97, 238, 0.05);
        border: 2px dashed #4361ee !important;
        border-radius: 4px;
        height: 60px !important;
        margin: 2px 0;
    }

    /* Toast notification */
    .sort-toast {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        border-radius: 8px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    /* Table enhancements */
    .table th {
        border-top: none;
        background-color: #f8f9fa;
        font-weight: 600;
        color: #495057;
    }

    .table td {
        vertical-align: middle;
    }

    .badge {
        font-size: 0.85em;
        padding: 0.4em 0.7em;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .table-responsive {
            overflow-x: auto;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    (function($) {
        $(document).ready(function() {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Ensure jQuery UI sortable is available
            if ($.fn.sortable) {
                // Wait a tiny bit for other plugins to settle
                setTimeout(function() {
                    initSortable();
                }, 200);
            } else {
                console.warn('jQuery UI sortable is not loaded.');
            }

            function initSortable() {
                $("#tablecontents").sortable({
                    items: "tr.row1",
                    handle: ".drag-handle",
                    placeholder: "ui-sortable-placeholder",
                    axis: "y",
                    cursor: "move",
                    opacity: 0.8,
                    helper: function(e, tr) {
                        var $originals = tr.children();
                        var $helper = tr.clone();
                        $helper.children().each(function(index) {
                            $(this).width($originals.eq(index).width());
                        });
                        $helper.addClass('ui-sortable-helper');
                        return $helper;
                    },
                    start: function(e, ui) {
                        ui.placeholder.height(ui.item.height());
                        ui.placeholder.css('visibility', 'visible');
                    },
                    update: function(event, ui) {
                        saveNewOrder();
                    }
                }).disableSelection();
            }

            function saveNewOrder() {
                var order = [];
                var token = '{{ csrf_token() }}';

                $('#tablecontents tr.row1').each(function(index, element) {
                    order.push({
                        id: $(this).data("id"),
                        position: index + 1
                    });
                });

                showToast('info', 'Saving new order...', true);

                $.ajax({
                    url: "{{ route('employee.coupon.custom-sortable') }}",
                    method: "POST",
                    dataType: 'json',
                    data: {
                        order: order,
                        _token: token
                    },
                    success: function(response) {
                        if (response.status === "success") {
                            showToast('success', response.message || 'Order updated successfully!');
                            updateRowNumbers();
                        } else {
                            showToast('error', response.message || 'Failed to update order.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error updating order:", error);
                        showToast('error', 'Error updating order. Refreshing...');
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    }
                });
            }

            function updateRowNumbers() {
                $('#tablecontents tr.row1').each(function(index) {
                    $(this).find('td:nth-child(2) .badge').text('#' + (index + 1));
                });
            }

            function showToast(type, message, keepVisible) {
                // Use global toast function from main layout if available
                if (typeof window.showToast === 'function') {
                    window.showToast(type, message, keepVisible);
                    return;
                }
                // Fallback – your existing toast code here
                $('.sort-toast').remove();
                var iconMap = {
                    'success': 'fa-check-circle',
                    'error': 'fa-exclamation-circle',
                    'warning': 'fa-exclamation-triangle',
                    'info': 'fa-info-circle'
                };
                var colorMap = {
                    'success': 'bg-success',
                    'error': 'bg-danger',
                    'warning': 'bg-warning',
                    'info': 'bg-info'
                };
                var toast = $(`
                    <div class="sort-toast">
                        <div class="toast align-items-center text-white ${colorMap[type]} border-0 show" role="alert">
                            <div class="d-flex">
                                <div class="toast-body">
                                    <i class="fas ${iconMap[type]} mr-2"></i>${message}
                                </div>
                                <button type="button" class="btn-close btn-close-white mr-2 m-auto" data-bs-dismiss="toast"></button>
                            </div>
                        </div>
                    </div>
                `).appendTo('body');
                if (!keepVisible) {
                    setTimeout(function() {
                        toast.fadeOut(300, function() { $(this).remove(); });
                    }, 3000);
                }
            }

            // Bulk actions remain unchanged...
            // (your existing bulk select/delete code)
            function updateBulkButtons() {
                var checkedCount = $('.row-checkbox:checked').length;
                var anyChecked = checkedCount > 0;
                $('#bulk-delete-btn, #bulk-delete-btn-bottom')
                    .prop('disabled', !anyChecked)
                    .html(anyChecked ?
                        `<i class="fas fa-trash-alt mr-1"></i>Delete (${checkedCount})` :
                        `<i class="fas fa-trash-alt mr-1"></i>Delete Selected`
                    );
            }

            $('#select-all').on('change', function() {
                var isChecked = $(this).prop('checked');
                $('.row-checkbox').prop('checked', isChecked);
                updateBulkButtons();
            });

            $(document).on('change', '.row-checkbox', function() {
                var total = $('.row-checkbox').length;
                var checked = $('.row-checkbox:checked').length;
                $('#select-all').prop('checked', checked === total);
                updateBulkButtons();
            });

            $('#tablecontents').on('click', 'tr.row1', function(e) {
                if (!$(e.target).closest('.drag-handle, .btn-group, a, button, input').length) {
                    var checkbox = $(this).find('.row-checkbox');
                    checkbox.prop('checked', !checkbox.prop('checked'));
                    checkbox.trigger('change');
                }
            });

            $('#bulk-delete-form').on('submit', function(e) {
                var selectedCount = $('.row-checkbox:checked').length;
                if (selectedCount === 0) {
                    e.preventDefault();
                    showToast('warning', 'Please select at least one coupon to delete.');
                    return false;
                }
                if (!confirm(`Are you sure you want to delete ${selectedCount} selected coupon(s)?`)) {
                    e.preventDefault();
                    return false;
                }
            });

            // Show hint for drag & drop
            if ($('#tablecontents tr.row1').length > 1) {
                setTimeout(function() {
                    showToast('info', 'Drag the <i class="fas fa-grip-vertical"></i> icon to reorder coupons');
                }, 1000);
            }
        });
    })(jQuery);
</script>
@endpush
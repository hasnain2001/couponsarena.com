<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from adminlte.io/themes/v3/ by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 01 Feb 2024 08:07:49 GMT -->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Couponsarena</title>
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&amp;display=fallback">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/fontawesome-free/css/all.min.css') }}">
    
    <!-- IonIcons -->
    <link rel="stylesheet" href="../../../code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    
    <!-- jQVMap -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/jqvmap/jqvmap.min.css') }}">
    
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('admin/dist/css/adminlte.min2167.css?v=3.2.0') }}">
    
    <!-- OverlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/daterangepicker/daterangepicker.css') }}">

    <style>
        .sidebar-dark-primary {
            background-color: #000000;
        }

        .navbar-username {
            font-size: 2.40rem;
        }

        /* Global Toast Notification Styles */
        .custom-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .custom-toast .toast {
            border-radius: 8px;
        }

        .custom-toast .toast-body {
            padding: 1rem;
        }

        /* Global Table Styles */
        .table th {
            border-top: none;
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }

        .table td {
            vertical-align: middle;
        }

        /* Global Badge Styles */
        .badge {
            font-size: 0.85em;
            padding: 0.4em 0.7em;
        }

        /* Global Card Styles */
        .card {
            border-radius: 8px;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid rgba(0,0,0,0.08);
        }

        .card-header .card-title {
            font-weight: 600;
            color: #2d3748;
        }

        /* Global Form Styles */
        .form-control:focus, 
        .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
            border-color: #86b7fe;
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
            min-width: 40px;
            justify-content: center;
        }

        .input-group .form-control {
            border-left: none;
        }

        .input-group .form-control:focus {
            border-color: #80bdff;
            box-shadow: none;
        }

        /* Global Alert Styles */
        .alert {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .alert .close {
            color: inherit;
            opacity: 0.7;
        }

        .alert .close:hover {
            opacity: 1;
        }

        /* Global Breadcrumb Styles */
        .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin-bottom: 0;
        }

        .breadcrumb-item a {
            color: #6c757d;
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            color: #0d6efd;
        }

        /* Global Button Styles */
        .btn-block {
            border-radius: 6px;
            font-weight: 500;
            padding: 0.6rem 1rem;
        }

        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-weight: 600;
        }

        /* Global Hover Effects */
        .card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        /* Responsive Table */
        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c7cd;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a8aeb4;
        }
    </style>
    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

@include('employee.layouts.components.navigation')
@include('employee.layouts.components.sidebar')
        {{-- Main Content Here --}}
            @yield('main-content')
        {{-- Main Content Here --}}

@include('employee.layouts.components.footer')



        <aside class="control-sidebar control-sidebar-dark">

        </aside>

    </div>
    <!-- ============================================ -->
    <!-- SCRIPTS - Loaded ONCE in correct order      -->
    <!-- ============================================ -->
    
    <!-- jQuery -->
    <script src="{{ asset('admin/plugins/jquery/jquery.min.js') }}"></script>
    
    <!-- jQuery UI (for drag and drop) -->
    <script src="{{ asset('admin/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
    
    <!-- Bootstrap 4 -->
    <script src="{{ asset('admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    
    <!-- ChartJS -->
    <script src="{{ asset('admin/plugins/chart.js/Chart.min.js') }}"></script>
    
    <!-- Sparkline -->
    <script src="{{ asset('admin/plugins/sparklines/sparkline.js') }}"></script>
    
    <!-- JQVMap -->
    <script src="{{ asset('admin/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset('admin/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
    
    <!-- jQuery Knob -->
    <script src="{{ asset('admin/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
    
    <!-- Moment.js -->
    <script src="{{ asset('admin/plugins/moment/moment.min.js') }}"></script>
    
    <!-- Daterangepicker -->
    <script src="{{ asset('admin/plugins/daterangepicker/daterangepicker.js') }}"></script>
    
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ asset('admin/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    
    <!-- Summernote -->
    <script src="{{ asset('admin/plugins/summernote/summernote-bs4.min.js') }}"></script>
    
    <!-- OverlayScrollbars -->
    <script src="{{ asset('admin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
    
    <!-- AdminLTE App -->
    <script src="{{ asset('admin/dist/js/adminlte2167.js?v=3.2.0') }}"></script>
    
    <!-- AdminLTE for demo purposes -->
    <script src="{{ asset('admin/dist/js/demo.js') }}"></script>
    
    <!-- AdminLTE dashboard demo -->
    <script src="{{ asset('admin/dist/js/pages/dashboard.js') }}"></script>

    <!-- ============================================ -->
    <!-- GLOBAL SCRIPTS                              -->
    <!-- ============================================ -->
    <script>
        $(document).ready(function() {
            // Initialize all tooltips globally
            $('[data-toggle="tooltip"]').tooltip();

            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);

            // Global function to show toast notifications
            window.showToast = function(type, message, keepVisible = false) {
                // Remove existing toasts
                $('.custom-toast').remove();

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
                    <div class="custom-toast">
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
                        toast.fadeOut(300, function() {
                            $(this).remove();
                        });
                    }, 3000);
                }

                return toast;
            };

            // Global function to show confirmation dialog
            window.confirmAction = function(message, callback) {
                if (confirm(message)) {
                    if (typeof callback === 'function') {
                        callback();
                    }
                    return true;
                }
                return false;
            };
        });
    </script>

    @stack('scripts')
</body>

</html>
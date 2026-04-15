<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { background-color: #f8f9fa; }
            
            /* Sidebar Styles */
            .sidebar {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                position: fixed;
                top: 0;
                left: 0;
                width: 270px;
                z-index: 1000;
                padding-top: 20px;
                box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
                overflow-y: auto;
            }

            .sidebar-header {
                color: white;
                text-align: center;
                padding: 20px 15px;
                border-bottom: 2px solid rgba(255, 255, 255, 0.2);
                margin-bottom: 30px;
            }

            .sidebar-header h4 {
                margin: 0;
                font-weight: 700;
                font-size: 1.5rem;
            }

            .sidebar-menu {
                list-style: none;
                padding: 0;
                margin: 0;
            }

            .sidebar-menu li {
                margin-bottom: 5px;
            }

            .sidebar-menu a {
                display: block;
                padding: 12px 20px;
                color: rgba(255, 255, 255, 0.8);
                text-decoration: none;
                border-left: 4px solid transparent;
                transition: all 0.3s ease;
                font-weight: 500;
            }

            .sidebar-menu a:hover,
            .sidebar-menu a.active {
                background-color: rgba(255, 255, 255, 0.1);
                color: white;
                border-left-color: white;
            }

            .sidebar-menu i {
                margin-right: 12px;
                width: 20px;
                text-align: center;
            }

            /* Main Content with Sidebar */
            .main-content {
                margin-left: 270px;
                transition: margin-left 0.3s ease;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .sidebar {
                    width: 0;
                    visibility: hidden;
                    transition: all 0.3s ease;
                }

                .sidebar.show {
                    width: 270px;
                    visibility: visible;
                }

                .main-content {
                    margin-left: 0;
                }

                .sidebar-toggle {
                    display: inline-block;
                }
            }

            @media (min-width: 769px) {
                .sidebar-toggle {
                    display: none;
                }
            }

            /* Card Styles */
            .card { border: none; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); margin-bottom: 30px; }
            .card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; border-radius: 10px 10px 0 0; }
            .btn-primary { background-color: #667eea; border-color: #667eea; }
            .btn-primary:hover { background-color: #764ba2; border-color: #764ba2; }
            .table thead th { background-color: #667eea; color: white; font-weight: 600; border: none; padding: 15px; }
            .table tbody tr:hover { background-color: #f0f4ff; }
            .form-control, .form-select { border-radius: 8px; border-color: #ddd; padding: 10px 15px; }
            .form-control:focus, .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
            .badge-success { background-color: #10b981; }
            .badge-warning { background-color: #f59e0b; }
            .badge-danger { background-color: #ef4444; }
            
            /* Top Navigation Bar */
            .navbar {
                margin-left: 270px;
                transition: margin-left 0.3s ease;
            }

            @media (max-width: 768px) {
                .navbar {
                    margin-left: 0;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-light">
            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <h4>🍚 RiceManagement</h4>
                </div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('dashboard') }}" class="@if(Route::currentRouteName() == 'dashboard') active @endif">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('rices.index') }}" class="@if(Route::currentRouteName() == 'rices.index' || Route::currentRouteName() == 'rices.create' || Route::currentRouteName() == 'rices.edit') active @endif">
                            <i class="fas fa-seedling"></i> Rice Products
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('orders.index') }}" class="@if(Route::currentRouteName() == 'orders.index' || Route::currentRouteName() == 'orders.create' || Route::currentRouteName() == 'orders.show') active @endif">
                            <i class="fas fa-shopping-cart"></i> Orders
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('payments.index') }}" class="@if(Route::currentRouteName() == 'payments.index' || Route::currentRouteName() == 'payments.create') active @endif">
                            <i class="fas fa-credit-card"></i> Payments
                        </a>
                    </li>
                    <hr style="border-color: rgba(255, 255, 255, 0.2); margin: 20px 0;">
                    <li>
                        <a href="{{ route('profile.edit') }}" class="@if(Route::currentRouteName() == 'profile.edit') active @endif">
                            <i class="fas fa-user-circle"></i> Profile
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="padding: 0;">
                            @csrf
                            <button type="submit" style="width: 100%; text-align: left; padding: 12px 20px; background: none; border: none; color: rgba(255, 255, 255, 0.8); border-left: 4px solid transparent; cursor: pointer; font-weight: 500;" onmouseover="this.style.backgroundColor='rgba(255, 255, 255, 0.1)'; this.style.color='white';" onmouseout="this.style.backgroundColor='transparent'; this.style.color='rgba(255, 255, 255, 0.8)';">
                                <i class="fas fa-sign-out-alt" style="margin-right: 12px; width: 20px; text-align: center;"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                @include('layouts.navigation')

                <div class="container-fluid py-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Errors:</strong>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <main>
                        @isset($slot)
                            {{ $slot }}
                        @endisset

                        @yield('content')
                    </main>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // Toggle sidebar on mobile
            document.addEventListener('DOMContentLoaded', function() {
                const sidebar = document.getElementById('sidebar');
                const sidebarToggle = document.querySelector('[data-bs-toggle="sidebar"]');
                
                if (sidebarToggle) {
                    sidebarToggle.addEventListener('click', function() {
                        sidebar.classList.toggle('show');
                    });
                }

                // Close sidebar when clicking outside
                document.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768) {
                        if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                            sidebar.classList.remove('show');
                        }
                    }
                });
            });
        </script>
    </body>
</html>

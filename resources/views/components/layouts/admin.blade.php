<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Luxe Motors') }} - Admin</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
        
        <!-- Additional styles for admin -->
        <style>
            .admin-sidebar {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            <!-- Toast Container for notifications -->
            <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @livewireScripts
        
        <!-- Additional scripts for admin functionality -->
        <script>
            // Global admin utilities
            window.AdminUtils = {
                confirmDelete: function(message = 'Are you sure you want to delete this item?') {
                    return confirm(message);
                },
                
                showSuccess: function(message) {
                    window.LuxeMotors?.showToast(message, 'success');
                },
                
                showError: function(message) {
                    window.LuxeMotors?.showToast(message, 'danger');
                },
                
                showInfo: function(message) {
                    window.LuxeMotors?.showToast(message, 'info');
                }
            };

            // Auto-dismiss alerts after 5 seconds
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
                    alerts.forEach(function(alert) {
                        alert.classList.add('fade');
                        setTimeout(() => alert.remove(), 150);
                    });
                }, 5000);
            });
        </script>
    </body>
</html>
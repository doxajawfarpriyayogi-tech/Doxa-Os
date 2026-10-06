<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.partials.head')
</head>
<body>
    <div class="app-container">
        <!-- Sidebar Navigation Partial -->
        @include('admin.partials.sidebar')

        <!-- Mobile Drawer Backdrop Overlay -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- Main Workspace Wrapper -->
        <div class="main-wrapper">
            <!-- Header / Topbar Partial -->
            @include('admin.partials.header')

            <!-- Main Page Content Body -->
            <main class="content-body">
                <!-- Toast Notifications Partial (Auto-hides in 3s) -->
                @include('admin.partials.toast-container')

                <!-- Page Content Section -->
                @yield('content')
            </main>

            <!-- Footer Partial -->
            @include('admin.partials.footer')
        </div>
    </div>

    <!-- Mobile Bottom Navigation Bar (Dock) -->
    @include('admin.partials.mobile-bottom-nav')

    <!-- Global Modals Partial -->
    @include('admin.partials.dialer-modal')
    @include('admin.partials.modal-confirm')

    <!-- Master Scripts Partial -->
    @include('admin.partials.scripts')
</body>
</html>

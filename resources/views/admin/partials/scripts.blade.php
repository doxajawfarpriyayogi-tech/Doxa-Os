<!-- Global JavaScript Assets & Helpers -->
<script src="{{ asset('assets/js/app.js') }}?v={{ time() }}"></script>
<script src="{{ asset('assets/js/modal.js') }}"></script>
<script src="{{ asset('assets/js/dialer.js') }}"></script>
<script src="{{ asset('assets/js/heartbeat.js') }}"></script>
<script src="{{ asset('assets/js/table-columns.js') }}?v={{ time() }}"></script>
<script src="{{ asset('assets/js/pwa-installer.js') }}?v={{ time() }}"></script>
<script src="{{ asset('assets/js/form-validator.js') }}?v={{ time() }}"></script>

@stack('scripts')
@yield('scripts')

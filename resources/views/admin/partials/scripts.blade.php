<!-- Global JavaScript Assets & Helpers -->
<script src="{{ asset('assets/js/app.js') }}?v={{ @filemtime(public_path('assets/js/app.js')) ?? '2.3.0' }}"></script>
<script src="{{ asset('assets/js/modal.js') }}"></script>
<script src="{{ asset('assets/js/dialer.js') }}"></script>
<script src="{{ asset('assets/js/heartbeat.js') }}"></script>
<script src="{{ asset('assets/js/table-columns.js') }}?v=2.2.0"></script>
<script src="{{ asset('assets/js/pwa-installer.js') }}?v=2.2.0"></script>
<script src="{{ asset('assets/js/form-validator.js') }}?v={{ @filemtime(public_path('assets/js/form-validator.js')) ?? '2.3.0' }}"></script>
<script src="{{ asset('assets/js/deadline-alarm.js') }}?v=2.2.0"></script>

@stack('scripts')
@yield('scripts')

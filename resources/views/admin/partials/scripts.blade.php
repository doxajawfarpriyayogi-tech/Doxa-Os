<!-- Global JavaScript Assets & Helpers -->
<script src="{{ asset('assets/js/app.js') }}?v=2.2.0"></script>
<script src="{{ asset('assets/js/modal.js') }}"></script>
<script src="{{ asset('assets/js/dialer.js') }}"></script>
<script src="{{ asset('assets/js/heartbeat.js') }}"></script>
<script src="{{ asset('assets/js/table-columns.js') }}?v=2.2.0"></script>
<script src="{{ asset('assets/js/pwa-installer.js') }}?v=2.2.0"></script>
<script src="{{ asset('assets/js/form-validator.js') }}?v=2.2.0"></script>
<script src="{{ asset('assets/js/deadline-alarm.js') }}?v=2.2.0"></script>

@stack('scripts')
@yield('scripts')

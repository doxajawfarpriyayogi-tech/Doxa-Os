<footer class="app-footer">
    <div style="display: flex; align-items: center; gap: 8px;">
        <span>&copy; {{ date('Y') }} <strong>DOXA OS</strong> &bull; The Unique Creators.</span>
        <span class="footer-dot" style="display: inline-block; width: 4px; height: 4px; border-radius: 50%; background: #CBD5E1;"></span>
        <span style="font-family: var(--font-mono, monospace); color: #2563EB; font-weight: 700;">v2.0 LTS</span>
    </div>
    
    <div style="display: flex; align-items: center; gap: 16px;">
        <span style="display: inline-flex; align-items: center; gap: 6px; color: #10B981; font-weight: 600;">
            <span style="width: 8px; height: 8px; border-radius: 50%; background: #10B981; box-shadow: 0 0 8px #10B981;"></span>
            All Systems Operational
        </span>
        <span class="footer-time" style="color: var(--text-faint, #94A3B8);">
            <i class="fa-regular fa-clock"></i> {{ now()->format('d M Y, h:i A') }}
        </span>
    </div>
</footer>

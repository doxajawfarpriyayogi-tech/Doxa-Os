<footer class="app-footer" style="padding: 16px 28px; border-top: 1px solid var(--glass-border); background: rgba(255, 255, 255, 0.65); backdrop-filter: var(--glass-blur); -webkit-backdrop-filter: var(--glass-blur); display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--text-muted, #64748B); margin-top: auto; flex-shrink: 0; box-sizing: border-box; width: 100%; position: relative; z-index: 10;">
    <div style="display: flex; align-items: center; gap: 8px;">
        <span>&copy; {{ date('Y') }} <strong>DOXA OS</strong> &bull; The Unique Creators.</span>
        <span style="display: inline-block; width: 4px; height: 4px; border-radius: 50%; background: #CBD5E1;"></span>
        <span style="font-family: var(--font-mono, monospace); color: #2563EB; font-weight: 700;">v2.0 LTS</span>
    </div>
    
    <div style="display: flex; align-items: center; gap: 16px;">
        <span style="display: inline-flex; align-items: center; gap: 6px; color: #10B981; font-weight: 600;">
            <span style="width: 8px; height: 8px; border-radius: 50%; background: #10B981; box-shadow: 0 0 8px #10B981;"></span>
            All Systems Operational
        </span>
        <span style="color: var(--text-faint, #94A3B8);">
            <i class="fa-regular fa-clock"></i> {{ now()->format('d M Y, h:i A') }}
        </span>
    </div>
</footer>

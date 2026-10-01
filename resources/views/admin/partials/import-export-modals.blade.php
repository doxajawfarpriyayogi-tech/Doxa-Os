<!-- Export & Import Global Modal Dialogs -->
<div id="import-modal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.75); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(6px);">
    <div style="background: var(--surface, #FFFFFF); border: 1px solid var(--border, #E8EEF5); border-radius: 14px; width: 100%; max-width: 520px; padding: 24px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2); position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid var(--border, #E8EEF5); padding-bottom: 12px;">
            <h4 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-primary, #0F172A); display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-file-import" style="color: #2563EB;"></i> Import Data
            </h4>
            <button type="button" onclick="closeModal('import-modal')" style="background: transparent; border: none; font-size: 20px; color: var(--text-muted, #64748B); cursor: pointer;">&times;</button>
        </div>

        <form method="POST" action="{{ $module['import_action'] ?? '#' }}" enctype="multipart/form-data">
            @csrf
            <p style="font-size: 13px; color: var(--text-muted, #64748B); margin-bottom: 16px;">
                Upload a CSV or Excel (.xlsx) file to import records into the system.
            </p>

            <div style="border: 2px dashed var(--border, #E8EEF5); border-radius: 10px; padding: 24px; text-align: center; background: var(--surface-highlight, #F8FAFC); margin-bottom: 18px;">
                <i class="fa-solid fa-cloud-arrow-up" style="font-size: 28px; color: #2563EB; margin-bottom: 10px;"></i>
                <input type="file" name="import_file" accept=".csv, .xlsx, .xls" class="form-control" style="margin: 0 auto; max-width: 320px;" required>
                <small style="display: block; color: var(--text-faint, #94A3B8); margin-top: 6px; font-size: 11.5px;">Supported formats: .CSV, .XLSX (Max: 10MB)</small>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn btn-outline-white btn-sm" onclick="closeModal('import-modal')">Cancel</button>
                <button type="submit" class="btn btn-primary-gradient btn-sm">
                    <i class="fa-solid fa-upload"></i> Upload &amp; Import
                </button>
            </div>
        </form>
    </div>
</div>

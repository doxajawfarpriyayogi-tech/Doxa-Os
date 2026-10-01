<!-- Global Flash Alert Messages & Form Error Feedback -->
@if(session('success'))
    <div class="alert alert-success" style="background: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 6px rgba(21, 128, 61, 0.08);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" style="background: transparent; border: none; color: #15803D; cursor: pointer; font-size: 16px; line-height: 1;">&times;</button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning" style="background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 6px rgba(180, 83, 9, 0.08);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px;"></i>
            <span>{{ session('warning') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" style="background: transparent; border: none; color: #B45309; cursor: pointer; font-size: 16px; line-height: 1;">&times;</button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger" style="background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 6px rgba(220, 38, 38, 0.08);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-xmark" style="font-size: 16px;"></i>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" style="background: transparent; border: none; color: #DC2626; cursor: pointer; font-size: 16px; line-height: 1;">&times;</button>
    </div>
@endif

@if(session('info'))
    <div class="alert alert-info" style="background: #E0F2FE; color: #0369A1; border: 1px solid #BAE6FD; padding: 12px 18px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 6px rgba(3, 105, 161, 0.08);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-info" style="font-size: 16px;"></i>
            <span>{{ session('info') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" style="background: transparent; border: none; color: #0369A1; cursor: pointer; font-size: 16px; line-height: 1;">&times;</button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger" style="background: #FEE2E2; color: #DC2626; border: 1px solid #FECACA; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 6px rgba(220, 38, 38, 0.08);">
        <div style="display: flex; align-items: center; gap: 8px; font-weight: 600; margin-bottom: 6px;">
            <i class="fa-solid fa-triangle-exclamation"></i> Please correct the following errors:
        </div>
        <ul style="margin: 0; padding-left: 24px; font-size: 13px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

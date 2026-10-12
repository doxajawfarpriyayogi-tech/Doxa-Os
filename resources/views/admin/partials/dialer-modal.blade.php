<!-- Web Dialer Global Telephony Modal Container -->
<div id="dialer-modal" onclick="if(event.target === this) closeModal('dialer-modal')" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(5px); padding: 20px;">
    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; width: 100%; max-width: 480px; box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.2), 0 10px 10px -5px rgba(15, 23, 42, 0.05); overflow: hidden; animation: dialerModalIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);">
        
        <!-- Modal Header -->
        <div style="padding: 16px 20px; border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; background: #F8FAFC;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(0, 129, 251, 0.1); color: #0081FB; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-headset"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0;">
                        Web Telephony &amp; Call Logger
                    </h3>
                    <span style="font-size: 11.5px; color: #64748B;">Live Prospect Call Session &amp; CRM Logger</span>
                </div>
            </div>
            <button type="button" onclick="closeModal('dialer-modal')" style="background: none; border: none; font-size: 22px; color: #94A3B8; cursor: pointer; line-height: 1; padding: 2px 6px; border-radius: 6px; transition: all 0.15s;" onmouseover="this.style.color='#0F172A'; this.style.background='#E2E8F0';" onmouseout="this.style.color='#94A3B8'; this.style.background='none';">&times;</button>
        </div>

        <div style="padding: 20px;">
            <!-- Calling Screen Box -->
            <div style="background: linear-gradient(135deg, #0F172A, #1E293B); border-radius: 12px; padding: 16px 18px; color: #FFFFFF; display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.15);">
                <div>
                    <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                        <span style="width: 7px; height: 7px; border-radius: 50%; background: #10B981; display: inline-block; box-shadow: 0 0 6px #10B981;"></span>
                        <span style="font-size: 10.5px; font-weight: 700; color: #34D399; text-transform: uppercase; letter-spacing: 0.05em;">Connected Call Session</span>
                    </div>
                    <div id="dialer-target-name" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 17px; font-weight: 800; color: #FFFFFF; line-height: 1.2;">
                        Calling Lead...
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
                        <span id="dialer-target-phone" style="font-family: 'JetBrains Mono', monospace; font-size: 13.5px; color: #38BDF8; font-weight: 700;">+91 98765 43210</span>
                        <a id="dialer-native-link" href="tel:" style="color: #94A3B8; font-size: 11px; text-decoration: underline;" title="Launch native device dialer">Dialer App <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9px;"></i></a>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
                    <div style="width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg, #10B981, #059669); color: #FFFFFF; display: flex; align-items: center; justify-content: center; font-size: 18px; box-shadow: 0 0 16px rgba(16, 185, 129, 0.4);">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <span id="dialer-timer" style="font-family: 'JetBrains Mono', monospace; font-size: 11px; color: #CBD5E1; font-weight: 600;">00:00</span>
                </div>
            </div>

            <!-- Call Log Form -->
            <form method="POST" action="{{ route('admin.telecalling.storeCall') }}" enctype="multipart/form-data" style="text-align: left;">
                @csrf
                <input type="hidden" name="lead_id" id="dialer-lead-id" value="">
                <input type="hidden" name="duration_seconds" id="dialer-duration" value="60">

                <div style="margin-bottom: 14px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                        Call Outcome <span style="color: #EF4444;">*</span>
                    </label>
                    <select name="outcome" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 10px 12px; font-size: 13px; font-weight: 600; color: #0F172A; background: #FFFFFF; box-sizing: border-box; display: block; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#0081FB'" onblur="this.style.borderColor='#CBD5E1'">
                        <option value="INTERESTED">🔥 Interested &amp; Active</option>
                        <option value="QUOTATION_REQUESTED">📄 Requested Quotation</option>
                        <option value="FOLLOW_UP_SCHEDULED">⏰ Follow-up Scheduled</option>
                        <option value="BUSY_CALL_LATER">📞 Busy / Call Later</option>
                        <option value="NOT_REACHABLE">📵 Not Reachable</option>
                        <option value="CONVERTED">🏆 Converted into Client</option>
                        <option value="NOT_INTERESTED">❌ Not Interested</option>
                    </select>
                </div>

                <div style="margin-bottom: 14px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                        Call Discussion Summary
                    </label>
                    <textarea name="call_notes" rows="2" placeholder="Key requirements discussed, customer pain points, services needed, budget..." style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 9px 12px; font-size: 12.5px; color: #0F172A; background: #FFFFFF; box-sizing: border-box; display: block; outline: none; resize: vertical; line-height: 1.45; transition: border-color 0.2s;" onfocus="this.style.borderColor='#0081FB'" onblur="this.style.borderColor='#CBD5E1'"></textarea>
                </div>

                <!-- Call Recording & Telecaller Attribution Box -->
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 11px 13px; margin-bottom: 14px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <div style="display: flex; align-items: center; gap: 7px;">
                            <i class="fa-solid fa-microphone-lines" style="color: #6366F1; font-size: 13px;"></i>
                            <span style="font-size: 11.5px; font-weight: 700; color: #1E293B; text-transform: uppercase;">Call Recording &amp; Attribution</span>
                        </div>
                        <span id="dialer-rec-badge" style="display: inline-flex; align-items: center; gap: 5px; background: rgba(239, 68, 68, 0.1); color: #EF4444; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 999px;">
                            <span style="width: 6px; height: 6px; border-radius: 50%; background: #EF4444;"></span>
                            <span id="dialer-rec-status-text">Audio Sync Active</span>
                        </span>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 11.5px; margin-bottom: 8px;">
                        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 7px; padding: 6px 9px;">
                            <span style="color: #64748B; font-size: 10.5px; display: block;">Recorder (Staff):</span>
                            <strong style="color: #0F172A; font-size: 12px;">{{ Auth::user()->name ?? 'Telecaller' }}</strong>
                        </div>
                        <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 7px; padding: 6px 9px;">
                            <span style="color: #64748B; font-size: 10.5px; display: block;">Recorded Time:</span>
                            <strong id="dialer-rec-time" style="color: #2563EB; font-family: 'JetBrains Mono', monospace; font-size: 11px;">{{ date('d M, h:i A') }}</strong>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 6px; border-top: 1px dashed #E2E8F0;">
                        <label for="dialer-file-input" style="font-size: 11px; color: #4F46E5; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                            <i class="fa-solid fa-paperclip"></i> Upload Audio (.mp3/.wav)
                        </label>
                        <input type="file" name="recording_file" id="dialer-file-input" accept="audio/*" style="display: none;" onchange="document.getElementById('dialer-file-label').innerText = this.files[0] ? this.files[0].name : '';">
                        <span id="dialer-file-label" style="font-size: 10.5px; color: #059669; font-weight: 600; max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"></span>
                    </div>

                    <input type="hidden" name="recording_blob_data" id="dialer-recording-blob" value="">
                    <input type="hidden" name="recording_file_path" id="dialer-recording-path" value="call_recordings/call_rec_demo.wav">
                </div>

                <div style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                        Schedule Next Follow-up (Optional)
                    </label>
                    <input type="datetime-local" name="next_follow_up" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8.5px 12px; font-size: 12px; color: #0F172A; background: #FFFFFF; box-sizing: border-box; display: block; font-family: inherit; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#0081FB'" onblur="this.style.borderColor='#CBD5E1'">
                </div>

                <div style="display: flex; gap: 10px; align-items: center; justify-content: flex-end; border-top: 1px solid #F1F5F9; padding-top: 14px;">
                    <button type="button" onclick="closeModal('dialer-modal')" style="background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; border-radius: 8px; padding: 8px 16px; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.2s;">
                        Cancel
                    </button>
                    <button type="submit" style="background: linear-gradient(135deg, #10B981, #059669); color: #FFFFFF; border: none; border-radius: 8px; padding: 9px 20px; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12.5px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35); transition: transform 0.15s ease;">
                        <i class="fa-solid fa-phone-slash"></i> Log &amp; Save Call
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


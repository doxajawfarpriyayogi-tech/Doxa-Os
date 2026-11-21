@extends('layouts.admin')

@section('title', 'Team Chat & Direct Messenger')

@section('content')
<div class="chat-app-wrapper" style="display: flex; height: calc(100vh - 120px); min-height: 600px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.06);">

    <!-- LEFT SIDEBAR: CONTACTS LIST -->
    <div class="chat-contacts-sidebar" style="width: 340px; min-width: 300px; border-right: 1px solid #E2E8F0; display: flex; flex-direction: column; background: #F8FAFC;">
        
        <!-- Sidebar Header -->
        <div style="padding: 18px 20px 14px 20px; border-bottom: 1px solid #E2E8F0; background: #FFFFFF;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); color: #4F46E5; display: flex; align-items: center; justify-content: center; font-size: 16px; box-shadow: 0 2px 6px rgba(79, 70, 229, 0.15);">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <div>
                        <h2 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Team Chat</h2>
                        <span style="font-size: 11px; color: #64748B;">Internal Messenger</span>
                    </div>
                </div>
                <span style="font-size: 11px; font-weight: 700; color: #059669; background: #ECFDF5; border: 1px solid #A7F3D0; padding: 3px 8px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 5px;">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #10B981; animation: pulse 2s infinite;"></span>
                    Online
                </span>
            </div>

            <!-- Search Contacts Input -->
            <div style="position: relative;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 12px; color: #94A3B8;"></i>
                <input type="text" id="contactSearchInput" placeholder="Search colleague or role..." style="width: 100%; padding: 8px 12px 8px 34px; background: #F1F5F9; border: 1px solid #E2E8F0; border-radius: 9px; font-size: 12.5px; color: #1E293B; outline: none; font-family: 'Plus Jakarta Sans', sans-serif; transition: all 0.2s;" oninput="filterContactsList(this.value)">
            </div>
        </div>

        <!-- Contacts Scroll Area -->
        <div id="contactsListContainer" style="flex: 1; overflow-y: auto; padding: 10px 8px;">
            <!-- Contacts populated via JS / Blade -->
            <div id="contactsGroupedList">
                @php
                    $groupedContacts = $contacts->groupBy('group');
                @endphp

                @forelse($groupedContacts as $groupName => $groupUsers)
                    <div class="chat-group-section" style="margin-bottom: 12px;">
                        <div style="padding: 6px 12px; font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748B;">
                            {{ $groupName }} ({{ count($groupUsers) }})
                        </div>
                        @foreach($groupUsers as $c)
                            <div class="chat-contact-item {{ (isset($targetUser) && $targetUser->id == $c['id']) ? 'active' : '' }}" 
                                 data-user-id="{{ $c['id'] }}" 
                                 data-name="{{ strtolower($c['name']) }}" 
                                 data-name-full="{{ $c['name'] }}"
                                 data-role="{{ strtolower($c['role_title']) }}" 
                                 data-role-title="{{ $c['role_title'] }}"
                                 data-is-online="{{ $c['is_online'] ? '1' : '0' }}"
                                 onclick="selectChatContact({{ $c['id'] }})"
                                 style="display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 10px; cursor: pointer; transition: all 0.15s ease; position: relative; margin-bottom: 2px;">
                                
                                <!-- User Avatar with Online Dot -->
                                <div style="position: relative; flex-shrink: 0;">
                                    <div style="width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800; color: #FFFFFF;
                                        @if(str_contains($c['role'], 'head')) background: linear-gradient(135deg, #4F46E5, #7C3AED);
                                        @elseif(str_contains($c['role'], 'admin')) background: linear-gradient(135deg, #D97706, #F59E0B);
                                        @elseif($c['role'] === 'intern') background: linear-gradient(135deg, #059669, #10B981);
                                        @else background: linear-gradient(135deg, #0284C7, #38BDF8);
                                        @endif">
                                        {{ strtoupper(substr($c['name'], 0, 2)) }}
                                    </div>
                                    <span style="position: absolute; bottom: -2px; right: -2px; width: 11px; height: 11px; border-radius: 50%; border: 2px solid #FFFFFF; background: {{ $c['is_online'] ? '#10B981' : '#94A3B8' }};"></span>
                                </div>

                                <!-- Meta & Last Message -->
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2px;">
                                        <div style="font-size: 13px; font-weight: 700; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $c['name'] }}
                                        </div>
                                        <span class="contact-last-time" style="font-size: 10.5px; color: #94A3B8; font-weight: 500;">
                                            {{ $c['last_message']['created_at'] ?? '' }}
                                        </span>
                                    </div>
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <div class="contact-last-preview" style="font-size: 11.5px; color: {{ $c['unread_count'] > 0 ? '#0F172A' : '#64748B' }}; font-weight: {{ $c['unread_count'] > 0 ? '700' : '400' }}; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 175px;">
                                            {{ $c['last_message']['text'] ?? $c['role_title'] }}
                                        </div>
                                        <span class="contact-unread-pill" style="{{ $c['unread_count'] > 0 ? '' : 'display: none;' }} background: #EF4444; color: #FFFFFF; font-size: 10px; font-weight: 800; border-radius: 9999px; padding: 1px 6px;">
                                            {{ $c['unread_count'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div style="text-align: center; padding: 40px 15px; color: #94A3B8; font-size: 12.5px;">
                        <i class="fa-regular fa-comment-dots" style="font-size: 28px; margin-bottom: 8px; display: block;"></i>
                        No colleagues found available for chat.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- RIGHT MAIN PANEL: ACTIVE CONVERSATION -->
    <div class="chat-main-panel" style="flex: 1; display: flex; flex-direction: column; background: #FFFFFF; position: relative;">

        <!-- Active Chat Header -->
        <div id="activeChatHeader" style="display: none; padding: 14px 22px; border-bottom: 1px solid #E2E8F0; align-items: center; justify-content: space-between; background: #FFFFFF;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="position: relative;">
                    <div id="activeContactAvatar" style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #4F46E5, #6366F1); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 800;">
                        --
                    </div>
                    <span id="activeContactOnlineOrb" style="position: absolute; bottom: -2px; right: -2px; width: 11px; height: 11px; border-radius: 50%; border: 2px solid #FFFFFF; background: #94A3B8;"></span>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h3 id="activeContactName" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0;">
                            Select Colleague
                        </h3>
                        <span id="activeContactRole" style="font-size: 10px; font-weight: 700; background: #EEF2FF; color: #4F46E5; padding: 2px 7px; border-radius: 9999px; border: 1px solid #C7D2FE;">
                            Role
                        </span>
                    </div>
                    <div id="activeContactStatusText" style="font-size: 11.5px; color: #64748B; margin-top: 2px;">
                        Offline
                    </div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 10px;">
                <button type="button" onclick="refreshActiveConversation()" title="Refresh messages" style="background: #F1F5F9; border: 1px solid #CBD5E1; border-radius: 8px; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; color: #475569; cursor: pointer; transition: all 0.15s;">
                    <i class="fa-solid fa-arrows-rotate"></i>
                </button>
            </div>
        </div>

        <!-- Messages Scroll Container -->
        <div id="chatMessagesContainer" style="flex: 1; overflow-y: auto; padding: 20px 24px; background: #FAFAFB; display: flex; flex-direction: column; gap: 14px;">
            <!-- Empty Placeholder (When No User is Selected) -->
            <div id="chatEmptyStatePlaceholder" style="margin: auto; text-align: center; max-width: 380px; padding: 40px 20px;">
                <div style="width: 64px; height: 64px; border-radius: 18px; background: linear-gradient(135deg, #EEF2FF, #E0E7FF); color: #4F46E5; display: inline-flex; align-items: center; justify-content: center; font-size: 26px; margin-bottom: 16px; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.2);">
                    <i class="fa-solid fa-comments"></i>
                </div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 17px; font-weight: 800; color: #0F172A; margin: 0 0 6px 0;">
                    Doxa Team Messenger
                </h3>
                <p style="font-size: 13px; color: #64748B; line-height: 1.5; margin: 0 0 18px 0;">
                    Select a colleague from the left directory to start a direct, secure conversation.
                </p>
                <div style="font-size: 11.5px; color: #4F46E5; background: #EEF2FF; border: 1px solid #C7D2FE; border-radius: 8px; padding: 8px 14px; font-weight: 600;">
                    <i class="fa-solid fa-shield-halved"></i> Role-Based Communication Active
                </div>
            </div>

            <!-- Messages list dynamically populated -->
            <div id="chatMessagesList" style="display: none; flex-direction: column; gap: 12px; width: 100%;"></div>
        </div>

        <!-- Attachment Preview Bar -->
        <div id="chatAttachmentPreviewBar" style="display: none; padding: 8px 20px; background: #F1F5F9; border-top: 1px solid #E2E8F0; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: #334155;">
                <i class="fa-solid fa-paperclip" style="color: #4F46E5;"></i>
                <span id="chatAttachmentFileName" style="font-weight: 600;">document.pdf</span>
                <span id="chatAttachmentFileSize" style="color: #64748B;">(1.2 MB)</span>
            </div>
            <button type="button" onclick="cancelChatAttachment()" style="background: none; border: none; color: #EF4444; font-size: 14px; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Message Composer Form -->
        <div id="chatInputArea" style="display: none; padding: 14px 20px; border-top: 1px solid #E2E8F0; background: #FFFFFF;">
            <form id="chatMessageForm" onsubmit="handleSendChatMessage(event)" style="display: flex; align-items: center; gap: 10px; width: 100%;">
                <input type="file" id="chatAttachmentFileInput" style="display: none;" onchange="handleChatFileSelect(this)">
                
                <button type="button" onclick="document.getElementById('chatAttachmentFileInput').click()" title="Attach image or file" style="background: #F1F5F9; border: 1px solid #CBD5E1; border-radius: 10px; width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; color: #64748B; font-size: 15px; cursor: pointer; flex-shrink: 0; transition: all 0.15s;">
                    <i class="fa-solid fa-paperclip"></i>
                </button>

                <div style="flex: 1; position: relative;">
                    <input type="text" id="chatMessageInput" placeholder="Type a message... (Press Enter to send)" autocomplete="off" style="width: 100%; height: 42px; padding: 8px 16px; background: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13.5px; color: #0F172A; outline: none; font-family: 'Plus Jakarta Sans', sans-serif; transition: all 0.2s;">
                </div>

                <button type="submit" id="chatSendButton" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; border: none; border-radius: 10px; height: 42px; padding: 0 20px; font-size: 13px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25); flex-shrink: 0; transition: all 0.15s;">
                    <span>Send</span>
                    <i class="fa-solid fa-paper-plane" style="font-size: 11px;"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<style>
/* Chat Item Hover & Active states */
.chat-contact-item:hover {
    background: #EDF2F7;
}
.chat-contact-item.active {
    background: #EEF2FF !important;
    border-left: 3px solid #4F46E5;
}
.chat-contact-item.active .contact-last-preview {
    color: #4F46E5 !important;
}

/* Chat Bubbles */
.chat-msg-row {
    display: flex;
    width: 100%;
}
.chat-msg-row.mine {
    justify-content: flex-end;
}
.chat-msg-row.theirs {
    justify-content: flex-start;
}

.chat-bubble {
    max-width: 65%;
    min-width: 90px;
    padding: 10px 14px;
    border-radius: 14px;
    font-size: 13px;
    line-height: 1.5;
    position: relative;
    word-break: break-word;
}
.chat-bubble.mine {
    background: linear-gradient(135deg, #4F46E5 0%, #6366F1 100%);
    color: #FFFFFF;
    border-bottom-right-radius: 3px;
    box-shadow: 0 3px 10px rgba(79, 70, 229, 0.2);
}
.chat-bubble.theirs {
    background: #FFFFFF;
    color: #1E293B;
    border: 1px solid #E2E8F0;
    border-bottom-left-radius: 3px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}

.chat-bubble-meta {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 4px;
    font-size: 10px;
    margin-top: 4px;
    opacity: 0.8;
}
.chat-bubble.mine .chat-bubble-meta {
    color: #E0E7FF;
}
.chat-bubble.theirs .chat-bubble-meta {
    color: #94A3B8;
}

/* Dark Theme Engine for Chat */
html[data-theme="dark"] .chat-app-wrapper {
    background: rgba(18, 22, 31, 0.98) !important;
    border-color: #232938 !important;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5) !important;
}
html[data-theme="dark"] .chat-contacts-sidebar {
    background: rgba(24, 29, 41, 0.98) !important;
    border-color: #232938 !important;
}
html[data-theme="dark"] .chat-contacts-sidebar > div:first-child {
    background: #141923 !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] .chat-contacts-sidebar h2 {
    color: #F8FAFC !important;
}
html[data-theme="dark"] #contactSearchInput {
    background: #181D29 !important;
    border-color: #2D3448 !important;
    color: #F1F5F9 !important;
}
html[data-theme="dark"] .chat-group-section > div:first-child {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .chat-contact-item {
    color: #CBD5E1 !important;
}
html[data-theme="dark"] .chat-contact-item:hover {
    background: rgba(99, 102, 241, 0.1) !important;
}
html[data-theme="dark"] .chat-contact-item.active {
    background: rgba(99, 102, 241, 0.22) !important;
    border-left: 3px solid #6366F1 !important;
}
html[data-theme="dark"] .chat-contact-item [style*="color: #0F172A"],
html[data-theme="dark"] .chat-contact-item [style*="color:#0F172A"] {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .chat-main-panel {
    background: rgba(18, 22, 31, 0.98) !important;
}
html[data-theme="dark"] #activeChatHeader {
    background: rgba(24, 29, 41, 0.98) !important;
    border-bottom: 1px solid #232938 !important;
}
html[data-theme="dark"] #activeContactName {
    color: #F8FAFC !important;
}
html[data-theme="dark"] #chatMessagesContainer {
    background: #0B0E14 !important;
}
html[data-theme="dark"] #chatEmptyStatePlaceholder h3 {
    color: #F8FAFC !important;
}
html[data-theme="dark"] #chatEmptyStatePlaceholder p {
    color: #94A3B8 !important;
}
html[data-theme="dark"] #chatEmptyStatePlaceholder div:last-child {
    background: rgba(99, 102, 241, 0.15) !important;
    border-color: rgba(99, 102, 241, 0.3) !important;
    color: #A5B4FC !important;
}
html[data-theme="dark"] .chat-bubble.theirs {
    background: #181D29 !important;
    border: 1px solid #2D3448 !important;
    color: #F1F5F9 !important;
}
html[data-theme="dark"] #chatAttachmentPreviewBar {
    background: #141923 !important;
    border-color: #232938 !important;
    color: #CBD5E1 !important;
}
html[data-theme="dark"] #chatInputArea {
    background: rgba(24, 29, 41, 0.98) !important;
    border-top: 1px solid #232938 !important;
}
html[data-theme="dark"] #chatMessageInput {
    background: #181D29 !important;
    border-color: #2D3448 !important;
    color: #F1F5F9 !important;
}
html[data-theme="dark"] #chatInputArea button:first-child,
html[data-theme="dark"] button[onclick="refreshActiveConversation()"] {
    background: #181D29 !important;
    border-color: #2D3448 !important;
    color: #94A3B8 !important;
}

@keyframes pulse {
    0% { transform: scale(0.95); opacity: 0.8; }
    50% { transform: scale(1.2); opacity: 1; }
    100% { transform: scale(0.95); opacity: 0.8; }
}
</style>

<script>
(function() {
    let activeContactId = {{ isset($targetUser) ? $targetUser->id : 'null' }};
    let pollingInterval = null;
    let isSending = false;

    // Filter contacts in sidebar
    window.filterContactsList = function(term) {
        const query = term.toLowerCase().trim();
        const items = document.querySelectorAll('.chat-contact-item');
        const groups = document.querySelectorAll('.chat-group-section');

        items.forEach(item => {
            const name = item.getAttribute('data-name') || '';
            const role = item.getAttribute('data-role') || '';
            if (name.includes(query) || role.includes(query)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });

        groups.forEach(g => {
            const visibleChildren = g.querySelectorAll('.chat-contact-item[style*="display: flex"]');
            g.style.display = (visibleChildren.length > 0 || query === '') ? 'block' : 'none';
        });
    };

    // Select Contact
    window.selectChatContact = function(contactId) {
        activeContactId = contactId;

        // Highlight active contact in sidebar
        let selectedItem = null;
        document.querySelectorAll('.chat-contact-item').forEach(el => {
            const isMatch = parseInt(el.getAttribute('data-user-id'), 10) === contactId;
            el.classList.toggle('active', isMatch);
            if (isMatch) selectedItem = el;
        });

        // Hide empty placeholder, show header & input
        document.getElementById('chatEmptyStatePlaceholder').style.display = 'none';
        document.getElementById('activeChatHeader').style.display = 'flex';
        document.getElementById('chatMessagesList').style.display = 'flex';
        document.getElementById('chatInputArea').style.display = 'block';

        // Pre-fill header immediately from item dataset before AJAX completes
        if (selectedItem) {
            const name = selectedItem.getAttribute('data-name-full') || selectedItem.getAttribute('data-name') || '';
            const role = selectedItem.getAttribute('data-role-title') || '';
            const isOnline = selectedItem.getAttribute('data-is-online') === '1';

            document.getElementById('activeContactName').innerText = name;
            document.getElementById('activeContactRole').innerText = role;
            document.getElementById('activeContactAvatar').innerText = name.substr(0, 2).toUpperCase();

            const orb = document.getElementById('activeContactOnlineOrb');
            const statusText = document.getElementById('activeContactStatusText');
            if (isOnline) {
                orb.style.background = '#10B981';
                statusText.innerHTML = '<span style="color: #10B981; font-weight: 600;">Active Now</span>';
            } else {
                orb.style.background = '#94A3B8';
                statusText.innerText = 'Offline';
            }

            const input = document.getElementById('chatMessageInput');
            if (input) {
                input.placeholder = `Type a message to ${name}... (Press Enter to send)`;
                input.focus();
            }
        }

        loadMessages(contactId, true);

        // Clear existing interval & poll every 3.5s
        if (pollingInterval) clearInterval(pollingInterval);
        pollingInterval = setInterval(() => {
            if (activeContactId) {
                loadMessages(activeContactId, false);
            }
        }, 3500);
    };

    // Load Messages for Active Contact
    function loadMessages(contactId, shouldScrollToBottom) {
        const url = `{{ url('admin/chat/messages') }}/${contactId}`;
        fetch(url, {
            headers: { 
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            return res.json();
        })
        .then(data => {
            if (data.status === 'success') {
                updateHeaderInfo(data.contact);
                renderMessagesList(data.messages, shouldScrollToBottom);
                // Clear unread badge in sidebar for this contact
                const contactItem = document.querySelector(`.chat-contact-item[data-user-id="${contactId}"]`);
                if (contactItem) {
                    const badge = contactItem.querySelector('.contact-unread-pill');
                    if (badge) badge.style.display = 'none';
                }
            }
        })
        .catch(err => {
            console.error('Error loading chat messages:', err);
        });
    }

    function updateHeaderInfo(contact) {
        document.getElementById('activeContactName').innerText = contact.name;
        document.getElementById('activeContactRole').innerText = contact.role_title;
        document.getElementById('activeContactAvatar').innerText = contact.name.substr(0, 2).toUpperCase();
        
        const orb = document.getElementById('activeContactOnlineOrb');
        const statusText = document.getElementById('activeContactStatusText');
        if (contact.is_online) {
            orb.style.background = '#10B981';
            statusText.innerHTML = '<span style="color: #10B981; font-weight: 600;">Active Now</span>';
        } else {
            orb.style.background = '#94A3B8';
            statusText.innerText = 'Offline';
        }
    }

    function renderMessagesList(messages, shouldScroll) {
        const listContainer = document.getElementById('chatMessagesList');
        const scrollContainer = document.getElementById('chatMessagesContainer');
        
        if (!messages || messages.length === 0) {
            listContainer.innerHTML = `
                <div style="margin: auto; text-align: center; padding: 40px 10px; color: #94A3B8; font-size: 13px;">
                    <i class="fa-regular fa-comment-dots" style="font-size: 26px; margin-bottom: 8px; display: block;"></i>
                    No messages yet. Say hello to start the conversation!
                </div>
            `;
            return;
        }

        let html = '';
        let lastDate = '';

        messages.forEach(m => {
            if (m.date_formatted !== lastDate) {
                lastDate = m.date_formatted;
                html += `
                    <div style="text-align: center; margin: 10px 0;">
                        <span style="font-size: 11px; font-weight: 700; color: #64748B; background: #E2E8F0; padding: 2px 10px; border-radius: 9999px;">
                            ${m.date_formatted}
                        </span>
                    </div>
                `;
            }

            const isMine = m.is_mine;
            const checkmarks = isMine ? (m.is_read ? '<i class="fa-solid fa-check-double" style="color: #67E8F9; font-size: 10px;"></i>' : '<i class="fa-solid fa-check" style="font-size: 10px;"></i>') : '';

            let attachmentHtml = '';
            if (m.attachment_url) {
                if (m.attachment_type === 'image') {
                    attachmentHtml = `
                        <div style="margin-bottom: 6px;">
                            <a href="${m.attachment_url}" target="_blank">
                                <img src="${m.attachment_url}" style="max-width: 240px; max-height: 200px; border-radius: 8px; border: 1px solid rgba(0,0,0,0.1); display: block;">
                            </a>
                        </div>
                    `;
                } else {
                    attachmentHtml = `
                        <div style="margin-bottom: 6px;">
                            <a href="${m.attachment_url}" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; background: rgba(0,0,0,0.06); border-radius: 6px; text-decoration: none; color: inherit; font-size: 12px; font-weight: 600;">
                                <i class="fa-solid fa-file-arrow-down"></i>
                                <span>${m.attachment_name || 'Download File'}</span>
                            </a>
                        </div>
                    `;
                }
            }

            html += `
                <div class="chat-msg-row ${isMine ? 'mine' : 'theirs'}">
                    <div class="chat-bubble ${isMine ? 'mine' : 'theirs'}">
                        ${attachmentHtml}
                        ${m.message ? `<div style="white-space: pre-wrap;">${escapeHtml(m.message)}</div>` : ''}
                        <div class="chat-bubble-meta">
                            <span>${m.time_formatted}</span>
                            ${checkmarks}
                        </div>
                    </div>
                </div>
            `;
        });

        listContainer.innerHTML = html;

        if (shouldScroll) {
            scrollContainer.scrollTop = scrollContainer.scrollHeight;
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.innerText = text;
        return div.innerHTML;
    }

    // Handle File Attachment Select
    window.handleChatFileSelect = function(input) {
        if (!input.files || input.files.length === 0) return;
        const file = input.files[0];
        document.getElementById('chatAttachmentFileName').innerText = file.name;
        document.getElementById('chatAttachmentFileSize').innerText = `(${(file.size / 1024 / 1024).toFixed(1)} MB)`;
        document.getElementById('chatAttachmentPreviewBar').style.display = 'flex';
    };

    window.cancelChatAttachment = function() {
        const input = document.getElementById('chatAttachmentFileInput');
        input.value = '';
        document.getElementById('chatAttachmentPreviewBar').style.display = 'none';
    };

    // Send Message
    window.handleSendChatMessage = function(e) {
        e.preventDefault();
        if (!activeContactId || isSending) return;

        const messageInput = document.getElementById('chatMessageInput');
        const fileInput = document.getElementById('chatAttachmentFileInput');
        const messageText = messageInput.value.trim();
        const hasFile = fileInput.files && fileInput.files.length > 0;

        if (!messageText && !hasFile) return;

        isSending = true;
        const sendBtn = document.getElementById('chatSendButton');
        sendBtn.disabled = true;
        sendBtn.style.opacity = '0.7';

        const formData = new FormData();
        formData.append('message', messageText);
        if (hasFile) {
            formData.append('attachment', fileInput.files[0]);
        }

        const sendUrl = `{{ url('admin/chat/messages') }}/${activeContactId}`;
        fetch(sendUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            return res.json();
        })
        .then(data => {
            isSending = false;
            sendBtn.disabled = false;
            sendBtn.style.opacity = '1';

            if (data.status === 'success') {
                messageInput.value = '';
                cancelChatAttachment();
                loadMessages(activeContactId, true);
                
                // Update last preview in sidebar
                const contactItem = document.querySelector(`.chat-contact-item[data-user-id="${activeContactId}"]`);
                if (contactItem) {
                    const preview = contactItem.querySelector('.contact-last-preview');
                    if (preview) preview.innerText = data.message.message || 'Attachment sent';
                    const time = contactItem.querySelector('.contact-last-time');
                    if (time) time.innerText = 'Just now';
                }
            } else {
                alert(data.message || 'Failed to send message.');
            }
        })
        .catch(err => {
            isSending = false;
            sendBtn.disabled = false;
            sendBtn.style.opacity = '1';
            console.error('handleSendChatMessage error:', err);
            alert('Error sending message. Please try again.');
        });
    };

    window.refreshActiveConversation = function() {
        if (activeContactId) {
            loadMessages(activeContactId, true);
        }
    };

    // Auto-select target user on page load if provided
    document.addEventListener('DOMContentLoaded', function() {
        if (activeContactId) {
            selectChatContact(activeContactId);
        }
    });
})();
</script>
@endsection

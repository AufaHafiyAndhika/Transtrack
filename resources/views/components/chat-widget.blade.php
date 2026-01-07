<!-- Floating Chat Widget -->
<div id="chat-widget" class="fixed bottom-6 right-6 z-50">
    <!-- Chat Button -->
    <button id="chat-toggle-btn" onclick="toggleChatWidget()" 
        class="w-14 h-14 bg-blue-600 hover:bg-blue-700 text-white rounded-full shadow-lg flex items-center justify-center transition-all duration-300 hover:scale-110">
        <svg id="chat-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
        <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        <!-- Unread Badge -->
        <span id="unread-badge" class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center hidden">0</span>
    </button>

    <!-- Chat Window -->
    <div id="chat-window" class="hidden absolute bottom-16 right-0 w-80 sm:w-96 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div id="chat-header" class="bg-blue-600 text-white px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <button id="back-btn" onclick="showProjectList()" class="hidden p-1 hover:bg-blue-700 rounded">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <h3 id="chat-title" class="font-semibold">💬 Chat Proyek</h3>
                </div>
                <button onclick="toggleChatWidget()" class="p-1 hover:bg-blue-700 rounded">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Project Info Header (shown when in chat room) -->
        <div id="project-info" class="hidden bg-gray-50 px-4 py-3 border-b">
            <p id="project-customer" class="font-medium text-gray-800 text-sm"></p>
            <p id="project-details" class="text-xs text-gray-500"></p>
            <p id="project-partner" class="text-xs text-blue-600 mt-1"></p>
        </div>

        <!-- Content Area -->
        <div id="chat-content" class="h-80 overflow-y-auto">
            <!-- Project List View -->
            <div id="project-list-view" class="p-4">
                <div id="project-list" class="space-y-2">
                    <!-- Projects will be loaded here -->
                    <div class="text-center text-gray-500 py-8">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <p>Memuat proyek...</p>
                    </div>
                </div>
            </div>

            <!-- Chat Room View -->
            <div id="chat-room-view" class="hidden flex flex-col h-full">
                <div id="messages-container" class="flex-1 p-4 space-y-3 overflow-y-auto">
                    <!-- Messages will be loaded here -->
                </div>
            </div>
        </div>

        <!-- Message Input (shown when in chat room) -->
        <div id="message-input-area" class="hidden border-t p-3">
            <form id="send-message-form" onsubmit="sendMessage(event)" class="flex space-x-2">
                <input type="text" id="message-input" placeholder="Ketik pesan..." 
                    class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
let currentProjectId = null;
let chatPollingInterval = null;

// Toggle chat widget visibility
function toggleChatWidget() {
    const chatWindow = document.getElementById('chat-window');
    const chatIcon = document.getElementById('chat-icon');
    const closeIcon = document.getElementById('close-icon');
    
    if (chatWindow.classList.contains('hidden')) {
        chatWindow.classList.remove('hidden');
        chatIcon.classList.add('hidden');
        closeIcon.classList.remove('hidden');
        loadProjects();
    } else {
        chatWindow.classList.add('hidden');
        chatIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
        stopPolling();
    }
}

// Load project list
async function loadProjects() {
    try {
        const response = await fetch('/chat/projects');
        const data = await response.json();
        
        if (data.success) {
            renderProjectList(data.projects);
        }
    } catch (error) {
        console.error('Error loading projects:', error);
    }
}

// Render project list
function renderProjectList(projects) {
    const container = document.getElementById('project-list');
    
    if (projects.length === 0) {
        container.innerHTML = `
            <div class="text-center text-gray-500 py-8">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="text-sm">Tidak ada proyek aktif</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = projects.map(project => `
        <div onclick="openChatRoom(${project.id})"
            class="p-3 bg-gray-50 hover:bg-gray-100 rounded-lg cursor-pointer transition border border-gray-200">
            <div class="flex items-start justify-between">
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-800 text-sm truncate">${project.customer_name}</p>
                    <p class="text-xs text-gray-500 truncate">📍 ${project.wilayah}</p>
                    <p class="text-xs text-gray-500 truncate">🔧 ${project.jenis_pekerjaan}</p>
                    ${project.last_message ? `
                        <p class="text-xs text-gray-400 mt-1 truncate">
                            ${project.last_message.sender_name}: ${project.last_message.message}
                        </p>
                    ` : ''}
                </div>
                ${project.unread_count > 0 ? `
                    <span class="ml-2 px-2 py-0.5 bg-red-500 text-white text-xs rounded-full">${project.unread_count}</span>
                ` : ''}
            </div>
        </div>
    `).join('');
}

// Open chat room for a project
async function openChatRoom(projectId) {
    currentProjectId = projectId;

    // Show chat room view
    document.getElementById('project-list-view').classList.add('hidden');
    document.getElementById('chat-room-view').classList.remove('hidden');
    document.getElementById('message-input-area').classList.remove('hidden');
    document.getElementById('project-info').classList.remove('hidden');
    document.getElementById('back-btn').classList.remove('hidden');

    await loadMessages();
    startPolling();
}

// Show project list
function showProjectList() {
    currentProjectId = null;
    stopPolling();

    document.getElementById('project-list-view').classList.remove('hidden');
    document.getElementById('chat-room-view').classList.add('hidden');
    document.getElementById('message-input-area').classList.add('hidden');
    document.getElementById('project-info').classList.add('hidden');
    document.getElementById('back-btn').classList.add('hidden');
    document.getElementById('chat-title').textContent = '💬 Chat Proyek';

    loadProjects();
}

// Load messages for current project
async function loadMessages() {
    if (!currentProjectId) return;

    try {
        const response = await fetch(`/chat/projects/${currentProjectId}/messages`);
        const data = await response.json();

        if (data.success) {
            // Update header
            document.getElementById('chat-title').textContent = data.project.customer_name;
            document.getElementById('project-customer').textContent = data.project.customer_name;
            document.getElementById('project-details').textContent = `📍 ${data.project.wilayah} • 🔧 ${data.project.jenis_pekerjaan}`;
            document.getElementById('project-partner').textContent = data.project.chat_partner
                ? `👤 ${data.project.chat_partner.role}: ${data.project.chat_partner.name}`
                : '';

            renderMessages(data.messages);
        }
    } catch (error) {
        console.error('Error loading messages:', error);
    }
}

// Render messages
function renderMessages(messages) {
    const container = document.getElementById('messages-container');

    if (messages.length === 0) {
        container.innerHTML = `
            <div class="text-center text-gray-400 py-8">
                <p class="text-sm">Belum ada pesan</p>
                <p class="text-xs mt-1">Mulai percakapan sekarang!</p>
            </div>
        `;
        return;
    }

    container.innerHTML = messages.map(msg => `
        <div class="flex ${msg.is_mine ? 'justify-end' : 'justify-start'}">
            <div class="max-w-[75%] ${msg.is_mine ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-800'} rounded-lg px-3 py-2">
                ${!msg.is_mine ? `<p class="text-xs font-medium ${msg.is_mine ? 'text-blue-200' : 'text-blue-600'} mb-1">${msg.sender_name}</p>` : ''}
                <p class="text-sm">${msg.message}</p>
                <p class="text-xs ${msg.is_mine ? 'text-blue-200' : 'text-gray-400'} mt-1 text-right">${msg.created_at}</p>
            </div>
        </div>
    `).join('');

    // Scroll to bottom
    container.scrollTop = container.scrollHeight;
}

// Send message
async function sendMessage(event) {
    event.preventDefault();

    const input = document.getElementById('message-input');
    const message = input.value.trim();

    if (!message || !currentProjectId) return;

    try {
        const response = await fetch(`/chat/projects/${currentProjectId}/send`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ message })
        });

        const data = await response.json();

        if (data.success) {
            input.value = '';
            await loadMessages();
        }
    } catch (error) {
        console.error('Error sending message:', error);
    }
}

// Polling for new messages
function startPolling() {
    stopPolling();
    chatPollingInterval = setInterval(loadMessages, 5000);
}

function stopPolling() {
    if (chatPollingInterval) {
        clearInterval(chatPollingInterval);
        chatPollingInterval = null;
    }
}

// Load unread count on page load
async function loadUnreadCount() {
    try {
        const response = await fetch('/chat/unread-count');
        const data = await response.json();

        const badge = document.getElementById('unread-badge');
        if (data.unread_count > 0) {
            badge.textContent = data.unread_count > 9 ? '9+' : data.unread_count;
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    } catch (error) {
        console.error('Error loading unread count:', error);
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadUnreadCount();
    // Refresh unread count every 30 seconds
    setInterval(loadUnreadCount, 30000);
});
</script>


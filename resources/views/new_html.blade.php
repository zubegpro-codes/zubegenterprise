<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>System Maintenance</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { 
            font-family: 'Inter', system-ui, sans-serif; 
        }
        
        /* Critical: Override Tailwind with !important */
        .hidden-panel { 
            display: none !important; 
        }
        
        .show-panel {
            display: block !important;
        }
        
        .show-flex {
            display: flex !important;
        }
        
        .glow-input:focus { 
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.3); 
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- ====================================================== --}}
    {{-- DECOY: Fake maintenance page (visible by default)      --}}
    {{-- ====================================================== --}}
    <div id="decoyPage" class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl p-8 text-center">
            <div class="w-20 h-20 mx-auto mb-6 bg-yellow-100 rounded-full flex items-center justify-center">
                <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">System Maintenance</h1>
            <p class="text-gray-600 mb-6">We're performing scheduled maintenance. Please check back shortly.</p>
            
            {{-- Hidden trigger: triple-click to reveal the panel --}}
            <div id="secretTrigger" class="cursor-pointer select-none">
                <p class="text-xs text-gray-400">Status: Maintenance Mode</p>
            </div>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- SECRET ENTRY: Hidden form (revealed after triple-click) --}}
    {{-- ====================================================== --}}
    <div id="secretEntry" class="hidden-panel min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-6">
                <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-900">Master Access</h2>
                <p class="text-sm text-gray-500 mt-1">Enter your secret code</p>
            </div>
            
            <form id="secretForm">
                <input type="password" 
                       id="secretInput" 
                       placeholder="Secret Code"
                       autocomplete="off"
                       autocorrect="off"
                       spellcheck="false"
                       class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-yellow-500 outline-none glow-input transition-all">
                
                <button type="submit" 
                        id="verifyBtn"
                        class="w-full mt-4 px-4 py-3 bg-gradient-to-r from-yellow-400 to-yellow-600 text-white rounded-xl font-semibold hover:from-yellow-500 hover:to-yellow-700 transition-all">
                    Unlock Panel
                </button>
            </form>
            
            <p id="secretError" class="mt-4 text-sm text-red-500 text-center hidden"></p>
            
            <button onclick="backToDecoy()" class="w-full mt-4 text-xs text-gray-400 hover:text-gray-600">
                ← Back
            </button>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- MAIN PANEL: Hidden until secret is verified --}}
    {{-- ====================================================== --}}
    <div id="mainPanel" class="hidden-panel min-h-screen p-4 sm:p-8">
        <div class="max-w-5xl mx-auto">
            
            {{-- Header --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">🔐 Master Control Panel</h1>
                    <p class="text-sm text-gray-500 mt-1">Manage admin & staff accounts</p>
                </div>
                <button onclick="logoutPanel()" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-all text-sm font-medium">
                    Lock Panel
                </button>
            </div>
            
            {{-- Tabs --}}
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="border-b border-gray-200">
                    <nav class="flex">
                        <button onclick="switchTab('users')" 
                                id="tab-users"
                                class="tab-btn flex-1 px-6 py-4 font-medium border-b-2 border-yellow-500 text-yellow-600">
                            👥 Manage Users
                        </button>
                        <button onclick="switchTab('create')" 
                                id="tab-create"
                                class="tab-btn flex-1 px-6 py-4 font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                            ➕ Add Staff
                        </button>
                        <button onclick="switchTab('password')" 
                                id="tab-password"
                                class="tab-btn flex-1 px-6 py-4 font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                            🔑 Change Password
                        </button>
                    </nav>
                </div>
                
                <div class="p-6">
                    
                    {{-- USERS LIST TAB --}}
                    <div id="content-users" class="tab-content">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">All Users</h3>
                            <button onclick="loadUsers()" class="text-sm text-yellow-600 hover:text-yellow-700">
                                🔄 Refresh
                            </button>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase">
                                        <th class="px-4 py-3">ID</th>
                                        <th class="px-4 py-3">Name</th>
                                        <th class="px-4 py-3">Email</th>
                                        <th class="px-4 py-3">Role</th>
                                        <th class="px-4 py-3">Last Login</th>
                                        <th class="px-4 py-3">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="usersTableBody" class="divide-y divide-gray-200">
                                    <tr>
                                        <td colspan="6" class="text-center py-8 text-gray-500">Loading...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    {{-- ADD STAFF TAB --}}
                    <div id="content-create" class="tab-content hidden">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Create New Staff Account</h3>
                        
                        <form id="createStaffForm" class="space-y-4 max-w-md">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <input type="text" 
                                       id="staffName" 
                                       required
                                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 outline-none">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                <input type="email" 
                                       id="staffEmail" 
                                       required
                                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 outline-none">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                                <div class="flex gap-2">
                                    <input type="text" 
                                           id="staffPassword" 
                                           required
                                           minlength="8"
                                           class="flex-1 px-4 py-2 rounded-lg border border-gray-300 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 outline-none font-mono text-sm">
                                    <button type="button" 
                                            onclick="generateNewPassword('staffPassword')"
                                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium">
                                        🎲 Generate
                                    </button>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Click Generate for a strong random password</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                                <select id="staffRole" 
                                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 outline-none">
                                    <option value="staff">Staff</option>
                                    <option value="admin">Admin</option>
                                    <option value="super_admin">Super Admin</option>
                                </select>
                            </div>
                            
                            <button type="submit" 
                                    class="w-full px-4 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg font-semibold hover:from-green-600 hover:to-green-700 transition-all">
                                ✓ Create Account
                            </button>
                        </form>
                    </div>
                    
                    {{-- CHANGE PASSWORD TAB --}}
                    <div id="content-password" class="tab-content hidden">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Change User Password</h3>
                        
                        <form id="changePasswordForm" class="space-y-4 max-w-md">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Select User</label>
                                <select id="passwordUserId" 
                                        required
                                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 outline-none">
                                    <option value="">-- Select a user --</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                                <div class="flex gap-2">
                                    <input type="text" 
                                           id="newPassword" 
                                           required
                                           minlength="8"
                                           class="flex-1 px-4 py-2 rounded-lg border border-gray-300 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 outline-none font-mono text-sm">
                                    <button type="button" 
                                            onclick="generateNewPassword('newPassword')"
                                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium">
                                        🎲
                                    </button>
                                </div>
                            </div>
                            
                            <button type="submit" 
                                    class="w-full px-4 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-lg font-semibold hover:from-yellow-600 hover:to-yellow-700 transition-all">
                                🔑 Update Password
                            </button>
                        </form>
                    </div>
                    
                </div>
            </div>
            
            {{-- Toast notifications --}}
            <div id="toast" class="fixed bottom-6 right-6 hidden z-50">
                <div id="toastBox" class="px-6 py-4 rounded-xl shadow-2xl text-white font-medium">
                    <span id="toastMessage"></span>
                </div>
            </div>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- JAVASCRIPT --}}
    {{-- ====================================================== --}}
    <script>
        // ============================================
        // CONFIGURATION
        // ============================================
        const API = {
            verify:         "{{ route('master.verify') }}",
            changePassword: "{{ route('master.changePassword') }}",
            createStaff:    "{{ route('master.createStaff') }}",
            deleteUser:     "{{ route('master.deleteUser') }}",
            generatePass:   "{{ route('master.generatePassword') }}",
            logout:         "{{ route('master.logout') }}",
        };
        
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
        let usersList    = [];
        let clickCount   = 0;
        let clickTimer   = null;
        
        // ============================================
        // PANEL SWITCHING HELPERS
        // ============================================
        function showPanel(panelId) {
            const panel = document.getElementById(panelId);
            if (!panel) {
                console.error('❌ Panel not found:', panelId);
                return;
            }
            panel.style.display = (panelId === 'decoyPage' || panelId === 'secretEntry') ? 'flex' : 'block';
            panel.classList.remove('hidden-panel');
        }
        
        function hidePanel(panelId) {
            const panel = document.getElementById(panelId);
            if (!panel) {
                console.error('❌ Panel not found:', panelId);
                return;
            }
            panel.style.display = 'none';
            panel.classList.add('hidden-panel');
        }
        
        // ============================================
        // DECOY: Triple-click to reveal secret entry
        // ============================================
        document.getElementById('secretTrigger').addEventListener('click', () => {
            clickCount++;
            clearTimeout(clickTimer);
            
            if (clickCount === 3) {
                clickCount = 0;
                console.log('🔓 Triple-click detected! Showing secret entry...');
                hidePanel('decoyPage');
                showPanel('secretEntry');
                document.getElementById('secretInput').focus();
            } else {
                clickTimer = setTimeout(() => clickCount = 0, 1000);
            }
        });
        
        function backToDecoy() {
            hidePanel('secretEntry');
            showPanel('decoyPage');
            document.getElementById('secretInput').value = '';
            document.getElementById('secretError').classList.add('hidden');
        }
        
        // ============================================
        // SECRET VERIFICATION
        // ============================================
        document.getElementById('secretForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const btn    = document.getElementById('verifyBtn');
            const secret = document.getElementById('secretInput').value;
            const errEl  = document.getElementById('secretError');
            
            errEl.classList.add('hidden');
            btn.disabled = true;
            btn.textContent = 'Verifying...';
            
            try {
                console.log('🔐 Verifying secret code...');
                
                const res = await fetch(API.verify, {
                    method: 'POST',
                    headers: {
                        'Content-Type':     'application/json',
                        'X-CSRF-TOKEN':     CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept':           'application/json',
                    },
                    body: JSON.stringify({ secret }),
                });
                
                const data = await res.json();
                console.log('📦 Response:', data);
                
                if (!res.ok || !data.success) {
                    errEl.textContent = data.message || 'Invalid code.';
                    errEl.classList.remove('hidden');
                    return;
                }
                
                // ✅ SUCCESS — show main panel
                console.log('✅ Auth successful! Loaded ' + (data.users?.length || 0) + ' users');
                usersList = data.users || [];
                
                // Switch panels
                hidePanel('secretEntry');
                showPanel('mainPanel');
                
                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
                
                // Render data
                console.log('🎨 Rendering users and dropdown...');
                renderUsers();
                populatePasswordUserDropdown();
                console.log('🎉 Done! Panel is ready.');
                
            } catch (err) {
                console.error('❌ Error:', err);
                errEl.textContent = 'Network error: ' + err.message;
                errEl.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Unlock Panel';
            }
        });
        
        // ============================================
        // TAB SWITCHING
        // ============================================
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            
            // Reset all tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('border-yellow-500', 'text-yellow-600');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected tab
            document.getElementById('content-' + tabName).classList.remove('hidden');
            
            // Highlight active button
            const activeBtn = document.getElementById('tab-' + tabName);
            activeBtn.classList.add('border-yellow-500', 'text-yellow-600');
            activeBtn.classList.remove('border-transparent', 'text-gray-500');
        }
        
        // ============================================
        // RENDER USERS TABLE
        // ============================================
        function renderUsers() {
            const tbody = document.getElementById('usersTableBody');
            
            if (!tbody) {
                console.error('❌ usersTableBody not found');
                return;
            }
            
            if (usersList.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center py-8 text-gray-500">No users found.</td></tr>';
                return;
            }
            
            tbody.innerHTML = usersList.map(user => `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-600">#${user.id}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(user.name)}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">${escapeHtml(user.email)}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded-full ${getRoleBadgeClass(user.role)}">
                            ${user.role}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-500">${user.last_login || 'Never'}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <button onclick="quickChangePassword(${user.id}, '${escapeHtml(user.email)}')" 
                                    class="text-xs px-3 py-1 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200">
                                🔑 Reset
                            </button>
                            <button onclick="deleteUser(${user.id}, '${escapeHtml(user.email)}')" 
                                    class="text-xs px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200">
                                🗑️ Delete
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }
        
        function getRoleBadgeClass(role) {
            const classes = {
                'super_admin': 'bg-purple-100 text-purple-700',
                'admin':       'bg-blue-100 text-blue-700',
                'staff':       'bg-green-100 text-green-700',
            };
            return classes[role] || 'bg-gray-100 text-gray-700';
        }
        
        function populatePasswordUserDropdown() {
            const select = document.getElementById('passwordUserId');
            if (!select) return;
            
            select.innerHTML = '<option value="">-- Select a user --</option>' +
                usersList.map(u => `<option value="${u.id}">${escapeHtml(u.email)} (${u.role})</option>`).join('');
        }
        
        function loadUsers() {
            showToast('Refreshed!', 'success');
        }
        
        // ============================================
        // CREATE STAFF FORM
        // ============================================
        document.getElementById('createStaffForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const data = {
                name:     document.getElementById('staffName').value,
                email:    document.getElementById('staffEmail').value,
                password: document.getElementById('staffPassword').value,
                role:     document.getElementById('staffRole').value,
            };
            
            const res = await apiPost(API.createStaff, data);
            
            if (res.success) {
                showToast(res.message, 'success');
                document.getElementById('createStaffForm').reset();
                usersList = res.users || usersList;
                renderUsers();
                populatePasswordUserDropdown();
            } else {
                showToast(res.message || 'Failed', 'error');
            }
        });
        
        // ============================================
        // CHANGE PASSWORD FORM
        // ============================================
        document.getElementById('changePasswordForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const userId      = document.getElementById('passwordUserId').value;
            const newPassword = document.getElementById('newPassword').value;
            
            if (!userId || !newPassword) {
                showToast('Please fill all fields', 'error');
                return;
            }
            
            const res = await apiPost(API.changePassword, {
                user_id:      userId,
                new_password: newPassword,
            });
            
            if (res.success) {
                showToast(res.message, 'success');
                document.getElementById('changePasswordForm').reset();
                usersList = res.users || usersList;
                renderUsers();
            } else {
                showToast(res.message || 'Failed', 'error');
            }
        });
        
        // ============================================
        // QUICK ACTIONS
        // ============================================
        async function quickChangePassword(userId, email) {
            const newPass = prompt(`Enter new password for ${email}:`);
            if (!newPass || newPass.length < 8) {
                if (newPass !== null) showToast('Password must be at least 8 characters', 'error');
                return;
            }
            
            const res = await apiPost(API.changePassword, {
                user_id:      userId,
                new_password: newPass,
            });
            
            if (res.success) {
                showToast(res.message, 'success');
                usersList = res.users || usersList;
                renderUsers();
            } else {
                showToast(res.message || 'Failed', 'error');
            }
        }
        
        async function deleteUser(userId, email) {
            if (!confirm(`Are you sure you want to delete ${email}? This cannot be undone.`)) return;
            
            const res = await apiPost(API.deleteUser, { user_id: userId });
            
            if (res.success) {
                showToast(res.message, 'success');
                usersList = res.users || usersList;
                renderUsers();
                populatePasswordUserDropdown();
            } else {
                showToast(res.message || 'Failed', 'error');
            }
        }
        
        // ============================================
        // PASSWORD GENERATOR
        // ============================================
        async function generateNewPassword(targetFieldId) {
            const res = await apiPost(API.generatePass, { length: 16 });
            if (res.success) {
                document.getElementById(targetFieldId).value = res.password;
                showToast('Password generated!', 'success');
            }
        }
        
        // ============================================
        // LOGOUT
        // ============================================
        async function logoutPanel() {
            await apiPost(API.logout, {});
            location.reload();
        }
        
        // ============================================
        // HELPERS
        // ============================================
        async function apiPost(url, data) {
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type':     'application/json',
                        'X-CSRF-TOKEN':     CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept':           'application/json',
                    },
                    body: JSON.stringify(data),
                });
                
                return await res.json();
            } catch (err) {
                console.error('API error:', err);
                return { success: false, message: 'Network error' };
            }
        }
        
        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
        
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const box   = document.getElementById('toastBox');
            const msg   = document.getElementById('toastMessage');
            
            if (!toast || !box || !msg) {
                console.warn('Toast elements missing. Message:', message);
                return;
            }
            
            const colors = {
                success: 'bg-green-500',
                error:   'bg-red-500',
                info:    'bg-blue-500',
            };
            
            box.className = 'px-6 py-4 rounded-xl shadow-2xl text-white font-medium ' + (colors[type] || colors.info);
            msg.textContent = message;
            toast.classList.remove('hidden');
            
            setTimeout(() => toast.classList.add('hidden'), 3500);
        }
        
        // ============================================
        // INIT
        // ============================================
        console.log('%c🔐 Master Admin Panel Loaded', 'color: #D4AF37; font-size: 14px; font-weight: bold;');
        console.log('💡 Triple-click "Status: Maintenance Mode" to access');
    </script>
</body>
</html>
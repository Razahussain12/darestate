<?php
// Standardized admin authentication
require_once 'auth_admin.php';

require_once '../partials/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agents | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php require_once 'sidebar.php'; ?>
<main class="ml-64 max-w-5xl mx-auto py-8 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-blue-900">Agents</h1>
        <button id="addAgentBtn" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition flex items-center"><i class="fas fa-user-plus mr-2"></i>Add Agent</button>
    </div>
    <div class="mb-4 flex justify-between items-center">
        <input id="searchInput" type="text" placeholder="Search agents..." class="px-3 py-2 border rounded w-64 focus:outline-none focus:ring-2 focus:ring-blue-700">
    </div>
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200" id="agentsTable" data-aos="fade-up" data-aos-delay="0">
            <thead class="bg-blue-900 text-yellow-400">
                <tr>
                    <th class="px-4 py-2 text-left">Profile</th>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Username</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Phone</th>
                    <th class="px-4 py-2 text-left">Designation</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody id="agentsTbody" class="text-blue-900">
                <!-- JS will populate -->
            </tbody>
        </table>
    </div>
    <div class="flex justify-end mt-4" id="pagination"></div>
</main>
<!-- Add/Edit Agent Modal -->
<style>
@keyframes modalIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
@keyframes modalOut { from { opacity: 1; transform: scale(1); } to { opacity: 0; transform: scale(0.95); } }
#agentModal .modal-animate-in { animation: modalIn 0.25s cubic-bezier(0.4,0,0.2,1); box-shadow: 0 10px 40px 0 rgba(29,53,87,0.25); border-radius: 1.25rem; }
#agentModal .modal-animate-out { animation: modalOut 0.2s cubic-bezier(0.4,0,0.2,1); }
/* Table row hover */
#agentsTable tbody tr:hover { background: #f3f4f6; transition: background 0.2s; }
/* Error input border */
input.error, select.error { border-color: #dc2626 !important; }
/* Success row highlight */
tr.success-highlight { background: #fef9c3 !important; transition: background 1s; }
/* Save button ripple/scale */
.save-btn:active { transform: scale(0.97); box-shadow: 0 0 0 4px #fbbf24; }
input::placeholder { color: transparent; }
</style>
<style>
/* Make modal content vertically scrollable if it overflows */
#modalBox {
  overflow-y: auto;
  max-height: 90vh;
  min-width: 320px;
  max-width: 100vw;
}
@media (max-width: 600px) {
  #modalBox {
    padding: 1rem;
    min-width: 260px;
  }
}
</style>
<div id="agentModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden" tabindex="-1">
  <div id="modalBox" class="bg-white rounded-xl shadow-2xl w-full max-w-md p-8 relative modal-animate-in" style="max-width: 100vw; min-width: 320px;">
    <button id="closeModal" class="absolute top-3 right-3 text-2xl text-blue-900 hover:text-yellow-400 transition"><i class="fas fa-times"></i></button>
    <h2 id="modalTitle" class="text-2xl font-bold mb-6 text-blue-900 flex items-center"><i class="fas fa-user mr-2"></i><span>Add Agent</span></h2>
    <form id="agentForm" class="space-y-5" enctype="multipart/form-data">
      <input type="hidden" name="id" id="agentId">
      <div class="mb-4">
        <label for="agentUsername" class="block text-gray-700 font-semibold mb-1">Username</label>
        <input type="text" name="username" id="agentUsername" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Username" required>
        <i class="fas fa-user absolute right-3 top-3 text-gray-400"></i>
        <div class="text-xs text-red-600 mt-1 hidden" id="usernameError"></div>
      </div>
      <div class="mb-4" id="passwordDiv">
        <label for="agentPassword" class="block text-gray-700 font-semibold mb-1">Password</label>
        <div class="relative">
          <input type="password" name="password" id="agentPassword" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700 pr-10" placeholder="Password">
          <button type="button" id="togglePassword" tabindex="-1" class="absolute right-3 top-2 text-gray-400 hover:text-blue-900"><i class="fas fa-eye"></i></button>
          <div class="w-full h-1 bg-gray-200 rounded mt-2"><div id="passwordStrength" class="h-1 rounded"></div></div>
        </div>
        <div class="text-xs text-red-600 mt-1 hidden" id="passwordError"></div>
      </div>
      <div class="mb-4">
        <label for="agentName" class="block text-gray-700 font-semibold mb-1">Name</label>
        <input type="text" name="name" id="agentName" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Name" required>
        <i class="fas fa-id-card absolute right-3 top-3 text-gray-400"></i>
        <div class="text-xs text-red-600 mt-1 hidden" id="nameError"></div>
      </div>
      <div class="mb-4">
        <label for="agentEmail" class="block text-gray-700 font-semibold mb-1">Email</label>
        <input type="email" name="email" id="agentEmail" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Email" required>
        <i class="fas fa-envelope absolute right-3 top-3 text-gray-400"></i>
        <div class="text-xs text-red-600 mt-1 hidden" id="emailError"></div>
      </div>
      <div class="mb-4">
        <label for="agentPhone" class="block text-gray-700 font-semibold mb-1">Phone</label>
        <input type="text" name="phone" id="agentPhone" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Phone" required>
        <i class="fas fa-phone absolute right-3 top-3 text-gray-400"></i>
        <div class="text-xs text-red-600 mt-1 hidden" id="phoneError"></div>
      </div>
      <div class="mb-4">
        <label for="agentDesignation" class="block text-gray-700 font-semibold mb-1">Designation</label>
        <input type="text" name="designation" id="agentDesignation" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="e.g., CEO, Digital Marketer, Sales Agent" required>
        <i class="fas fa-briefcase absolute right-3 top-3 text-gray-400"></i>
        <div class="text-xs text-red-600 mt-1 hidden" id="designationError"></div>
      </div>
      <div class="mb-4">
        <label for="agentStatus" class="block text-gray-700 font-semibold mb-1">Status</label>
        <select name="status" id="agentStatus" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700">
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
        <i class="fas fa-user-check absolute right-3 top-3 text-gray-400"></i>
      </div>
      <div class="mb-4">
        <label for="agentProfile" class="block text-gray-700 font-semibold mb-1">Profile Image</label>
        <input type="file" name="profile" id="agentProfile" accept="image/*" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700">
        <div class="text-xs text-gray-500 mt-1">Upload agent profile image (jpg, png, jpeg). Saved to assets/agents/profile.jpg</div>
        <div id="profilePreview" class="mt-2"></div>
      </div>
      <div class="text-xs text-red-600 mt-1 hidden" id="profileError"></div>
      <button type="submit" class="w-full py-2 bg-blue-900 text-yellow-400 font-bold rounded hover:bg-blue-800 transition save-btn relative" aria-label="Save agent"><span id="saveBtnText">Save</span><span id="saveBtnSpinner" class="hidden absolute right-4 top-1/2 -translate-y-1/2"><i class="fas fa-spinner fa-spin"></i></span></button>
    </form>
  </div>
</div>
<script>
let agents = [];
let currentPage = 1;
const pageSize = 5;

function fetchAgents() {
    fetch('../api/agents.php?action=list')
        .then(res => res.json())
        .then(data => {
            agents = data.data || [];
            renderTable();
        });
}
function renderTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    let filtered = agents.filter(a =>
        a.name.toLowerCase().includes(search) ||
        a.username.toLowerCase().includes(search) ||
        a.email.toLowerCase().includes(search) ||
        a.phone.toLowerCase().includes(search) ||
        (a.designation && a.designation.toLowerCase().includes(search))
    );
    const totalPages = Math.ceil(filtered.length / pageSize);
    if (currentPage > totalPages) currentPage = totalPages || 1;
    const start = (currentPage - 1) * pageSize;
    const end = start + pageSize;
    const pageData = filtered.slice(start, end);
    document.getElementById('agentsTbody').innerHTML = pageData.map(agent => `
        <tr data-row-id="${agent.id}" data-aos="fade-up" data-aos-delay="100">
            <td class="px-4 py-2">
              ${agent.profile ? 
                `<img src="../${agent.profile}" alt="Profile" class="w-10 h-10 rounded-full object-cover">` : 
                `<i class="fas fa-user-circle text-2xl text-gray-400"></i>`
              }
            </td>
            <td class="px-4 py-2">${agent.name}</td>
            <td class="px-4 py-2">${agent.username}</td>
            <td class="px-4 py-2">${agent.email}</td>
            <td class="px-4 py-2">${agent.phone}</td>
            <td class="px-4 py-2">${agent.designation || 'N/A'}</td>
            <td class="px-4 py-2">${agent.status === 'active' ? '<span class=\'text-green-600\'>Active</span>' : '<span class=\'text-gray-400\'>Inactive</span>'}</td>
            <td class="px-4 py-2 text-center">
                <button class="text-blue-900 hover:text-yellow-500 mr-2" onclick="openEditModal(${agent.id})" aria-label="Edit agent" title="Edit"><i class="fas fa-edit"></i></button>
                <button class="text-red-600 hover:text-yellow-500" onclick="deleteAgent(${agent.id})" aria-label="Delete agent" title="Delete"><i class="fas fa-trash"></i></button>
            </td>
        </tr>
    `).join('');
    // Pagination
    let pagBtns = '';
    if (totalPages > 1) {
        pagBtns += `<button class="mx-1 px-3 py-1 rounded bg-gray-200 text-blue-900" onclick="gotoPage(${Math.max(1, currentPage-1)})" ${currentPage===1?'disabled':''} aria-label="Previous page">&laquo;</button>`;
    }
    for (let i = 1; i <= totalPages; i++) {
        pagBtns += `<button class="mx-1 px-3 py-1 rounded ${i === currentPage ? 'bg-blue-900 text-yellow-400 font-bold' : 'bg-gray-200 text-blue-900'}" onclick="gotoPage(${i})" aria-label="Page ${i}">${i}</button>`;
    }
    if (totalPages > 1) {
        pagBtns += `<button class="mx-1 px-3 py-1 rounded bg-gray-200 text-blue-900" onclick="gotoPage(${Math.min(totalPages, currentPage+1)})" ${currentPage===totalPages?'disabled':''} aria-label="Next page">&raquo;</button>`;
    }
    document.getElementById('pagination').innerHTML = pagBtns;
}
function gotoPage(page) {
    currentPage = page;
    renderTable();
}
document.getElementById('searchInput').addEventListener('input', () => {
    currentPage = 1;
    renderTable();
});
// Modal animation and focus trap
const agentModal = document.getElementById('agentModal');
const modalBox = document.getElementById('modalBox');
const closeModal = document.getElementById('closeModal');
function showModal() {
  agentModal.classList.remove('hidden');
  modalBox.classList.remove('modal-animate-out');
  modalBox.classList.add('modal-animate-in');
  setTimeout(() => document.getElementById('agentUsername').focus(), 200);
}
function hideModal() {
  modalBox.classList.remove('modal-animate-in');
  modalBox.classList.add('modal-animate-out');
  setTimeout(() => agentModal.classList.add('hidden'), 200);
}
closeModal.onclick = hideModal;
agentModal.onclick = e => { if (e.target === agentModal) hideModal(); };
document.addEventListener('keydown', e => {
  if (!agentModal.classList.contains('hidden') && e.key === 'Escape') hideModal();
});
// Focus trap
agentModal.addEventListener('keydown', function(e) {
  if (e.key !== 'Tab') return;
  const focusable = agentModal.querySelectorAll('input,select,button');
  const first = focusable[0];
  const last = focusable[focusable.length - 1];
  if (e.shiftKey ? document.activeElement === first : document.activeElement === last) {
    e.preventDefault();
    (e.shiftKey ? last : first).focus();
  }
});
// Password show/hide
const passwordInput = document.getElementById('agentPassword');
const togglePassword = document.getElementById('togglePassword');
togglePassword.onclick = function() {
  const type = passwordInput.type === 'password' ? 'text' : 'password';
  passwordInput.type = type;
  this.innerHTML = `<i class="fas fa-${type === 'password' ? 'eye' : 'eye-slash'}"></i>`;
};
// Password strength meter
passwordInput.addEventListener('input', function() {
  const val = this.value;
  const meter = document.getElementById('passwordStrength');
  let score = 0;
  if (val.length >= 6) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  meter.style.width = (score * 25) + '%';
  meter.style.background = ['#e5e7eb','#f59e42','#fbbf24','#1d3557','#059669'][score];
});
// Real-time validation
function showError(id, msg) {
  const el = document.getElementById(id);
  if (el) {
    el.textContent = msg;
    el.classList.remove('hidden');
  }
}
function clearError(id) {
  const el = document.getElementById(id);
  if (el) {
    el.textContent = '';
    el.classList.add('hidden');
  }
}
// Real-time validation rules
function validateUsername(val) {
  if (!val) return 'Username is required.';
  if (!/^[a-zA-Z0-9_]{3,20}$/.test(val)) return '3-20 chars, letters, numbers, underscores.';
  return '';
}
function validatePassword(val) {
  if (!val) return 'Password is required.';
  if (val.length < 6) return 'At least 6 characters.';
  return '';
}
function validateEmail(val) {
  if (!val) return 'Email is required.';
  if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(val)) return 'Invalid email.';
  return '';
}
function validatePhone(val) {
  if (!val) return 'Phone is required.';
  if (!/^\+?\d{7,15}$/.test(val)) return 'Invalid phone.';
  return '';
}
// Attach real-time validation
const usernameInput = document.getElementById('agentUsername');
const passwordInput2 = document.getElementById('agentPassword');
const emailInput = document.getElementById('agentEmail');
const phoneInput = document.getElementById('agentPhone');
usernameInput.addEventListener('input', function() {
  const err = validateUsername(this.value.trim());
  if (err) {
    showError('usernameError', err);
    this.classList.add('error');
  } else {
    clearError('usernameError');
    this.classList.remove('error');
  }
});
passwordInput2.addEventListener('input', function() {
  if (document.getElementById('passwordDiv').style.display === 'none') return;
  const err = validatePassword(this.value);
  if (err) {
    showError('passwordError', err);
    this.classList.add('error');
  } else {
    clearError('passwordError');
    this.classList.remove('error');
  }
});
emailInput.addEventListener('input', function() {
  const err = validateEmail(this.value.trim());
  if (err) {
    showError('emailError', err);
    this.classList.add('error');
  } else {
    clearError('emailError');
    this.classList.remove('error');
  }
});
phoneInput.addEventListener('input', function() {
  const err = validatePhone(this.value.trim());
  if (err) {
    showError('phoneError', err);
    this.classList.add('error');
  } else {
    clearError('phoneError');
    this.classList.remove('error');
  }
});
// Modal open logic
function openAddModal() {
  document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user mr-2"></i>Add Agent';
  document.getElementById('agentForm').reset();
  document.getElementById('agentId').value = '';
  document.getElementById('passwordDiv').style.display = 'block';
  document.getElementById('agentPassword').required = true;
  document.getElementById('profilePreview').innerHTML = '';
  showModal();
}
function openEditModal(id) {
  console.log('Edit agent id:', id, typeof id);
  const agent = agents.find(a => a.id == id);
  if (!agent || !agent.id) {
    Swal.fire('Error', 'Invalid agent ID.', 'error');
    return;
  }
  document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-edit mr-2"></i>Edit Agent';
  document.getElementById('agentId').value = String(agent.id);
  document.getElementById('agentName').value = agent.name;
  document.getElementById('agentUsername').value = agent.username;
  document.getElementById('agentEmail').value = agent.email;
  document.getElementById('agentPhone').value = agent.phone;
  document.getElementById('agentStatus').value = agent.status;
  document.getElementById('agentDesignation').value = agent.designation || '';
  document.getElementById('passwordDiv').style.display = 'none';
  document.getElementById('agentPassword').required = false;
  
  // Show current profile image if exists
  const profilePreview = document.getElementById('profilePreview');
  if (agent.profile) {
    profilePreview.innerHTML = `<img src="../${agent.profile}" alt="Current Profile" class="w-20 h-20 rounded-full object-cover border-2 border-gray-200">`;
  } else {
    profilePreview.innerHTML = '<p class="text-sm text-gray-500">No profile image</p>';
  }
  
  showModal();
}
document.getElementById('addAgentBtn').onclick = openAddModal;
// Form submit with client-side validation
const agentForm = document.getElementById('agentForm');
agentForm.onsubmit = function(e) {
  e.preventDefault();
  let valid = true;
  const username = agentForm.agentUsername.value.trim();
  const password = agentForm.agentPassword.value;
  const name = agentForm.agentName.value.trim();
  const email = agentForm.agentEmail.value.trim();
  const phone = agentForm.agentPhone.value.trim();
  // Add error border if invalid
  ['agentUsername','agentPassword','agentName','agentEmail','agentPhone'].forEach(field => {
    const input = document.getElementById(field);
    if (input) input.classList.remove('error');
  });
  if (!username) { showError('usernameError','Username is required.'); valid = false; document.getElementById('agentUsername').classList.add('error'); }
  if (document.getElementById('passwordDiv').style.display !== 'none' && (!password || password.length < 6)) { showError('passwordError','Password must be at least 6 characters.'); valid = false; document.getElementById('agentPassword').classList.add('error'); }
  if (!name) { showError('nameError','Name is required.'); valid = false; document.getElementById('agentName').classList.add('error'); }
  if (!email || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) { showError('emailError','Valid email is required.'); valid = false; document.getElementById('agentEmail').classList.add('error'); }
  if (!phone || !/^\+?\d{7,15}$/.test(phone)) { showError('phoneError','Valid phone is required.'); valid = false; document.getElementById('agentPhone').classList.add('error'); }
  if (!valid) return;
  // Show spinner
  const saveBtnText = document.getElementById('saveBtnText');
  const saveBtnSpinner = document.getElementById('saveBtnSpinner');
  saveBtnText.style.opacity = 0.5;
  saveBtnSpinner.classList.remove('hidden');
  const formData = new FormData(agentForm);
  const isEdit = !!formData.get('id');
  formData.append('action', isEdit ? 'edit' : 'add');
  fetch('../api/agents.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(res => {
    saveBtnText.style.opacity = 1;
    saveBtnSpinner.classList.add('hidden');
    // Clear previous image error
    const profileInput = document.getElementById('agentProfile');
    const profileError = document.getElementById('profileError');
    if (profileInput) profileInput.classList.remove('error');
    if (profileError) profileError.textContent = '';
    if (res.success) {
      Swal.fire('Success', res.message, 'success');
      hideModal();
      fetchAgents();
      // Highlight the row after add/edit
      setTimeout(() => {
        const row = document.querySelector(`#agentsTable tr[data-row-id='${res.data?.id || ''}']`);
        if (row) {
          row.classList.add('success-highlight');
          setTimeout(() => row.classList.remove('success-highlight'), 1200);
        }
      }, 500);
    } else {
      // If error is about image, highlight input and show error below
      if (res.error && res.error.toLowerCase().includes('image')) {
        if (profileInput) profileInput.classList.add('error');
        if (profileError) {
          profileError.textContent = res.error;
          profileError.classList.remove('hidden');
        }
      }
      Swal.fire('Error', res.error || 'Something went wrong', 'error');
    }
  });
};
function deleteAgent(id) {
    console.log('Delete agent id:', id, typeof id);
    if (!id || isNaN(id)) {
        Swal.fire('Error', 'Invalid agent ID.', 'error');
        return;
    }
    Swal.fire({
        title: 'Are you sure?',
        text: 'This will delete the agent permanently!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#1D3557',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id', String(id));
            formData.append('action', 'delete');
            
            fetch('../api/agents.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    Swal.fire('Deleted!', res.message, 'success');
                    fetchAgents();
                } else {
                    Swal.fire('Error', res.error || 'Something went wrong', 'error');
                }
            });
        }
    });
}
// Profile image preview
document.getElementById('agentProfile').addEventListener('change', function(e) {
  const file = e.target.files[0];
  const preview = document.getElementById('profilePreview');
  
  if (file) {
    if (file.type.startsWith('image/')) {
      const reader = new FileReader();
      reader.onload = function(e) {
        preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-20 h-20 rounded-full object-cover border-2 border-gray-200">`;
      };
      reader.readAsDataURL(file);
    } else {
      preview.innerHTML = '<p class="text-sm text-red-500">Please select an image file</p>';
    }
  } else {
    preview.innerHTML = '';
  }
});

// Initial fetch
fetchAgents();
</script>
<script>AOS.init();</script>
</body>
</html> 





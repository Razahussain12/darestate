<?php
require_once 'auth_admin.php';
require_once '../partials/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Properties | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen transition-colors">
<?php require_once '../partials/header.php'; ?>
<main class="max-w-5xl mx-auto py-8 px-4 dark:bg-gray-900 dark:text-gray-100">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-blue-900 dark:text-yellow-300">Properties</h1>
        <button id="addPropertyBtn" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition flex items-center"><i class="fas fa-plus mr-2"></i>Add Property</button>
    </div>
    <div class="mb-4 flex justify-between items-center">
        <input id="searchInput" type="text" placeholder="Search properties..." class="px-3 py-2 border rounded w-64 focus:outline-none focus:ring-2 focus:ring-blue-700">
    </div>
    <div class="bg-white dark:bg-gray-800 rounded shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" id="propertiesTable" data-aos="fade-up" data-aos-delay="0">
            <thead class="bg-blue-900 text-yellow-400 dark:bg-gray-800 dark:text-yellow-300">
                <tr>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2 text-left">Address</th>
                    <th class="px-4 py-2 text-left">Price</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody id="propertiesTbody" class="text-blue-900 dark:text-gray-100">
                <!-- JS will populate -->
            </tbody>
        </table>
    </div>
    <div class="flex justify-end mt-4" id="pagination"></div>
</main>
<?php require_once '../partials/footer.php'; ?>
<!-- Add/Edit Property Modal -->
<style>
@keyframes modalIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
@keyframes modalOut { from { opacity: 1; transform: scale(1); } to { opacity: 0; transform: scale(0.95); } }
#propertyModal .modal-animate-in { animation: modalIn 0.25s cubic-bezier(0.4,0,0.2,1); box-shadow: 0 10px 40px 0 rgba(29,53,87,0.25); border-radius: 1.25rem; }
#propertyModal .modal-animate-out { animation: modalOut 0.2s cubic-bezier(0.4,0,0.2,1); }
input.error, select.error { border-color: #dc2626 !important; }
tr.success-highlight { background: #fef9c3 !important; transition: background 1s; }
.save-btn:active { transform: scale(0.97); box-shadow: 0 0 0 4px #fbbf24; }
#modalBox { max-height: 90vh; overflow-y: auto; min-width: 320px; max-width: 100vw; }
@media (max-width: 600px) {
  #modalBox { padding: 1rem; min-width: 260px; }
}
</style>
<div id="propertyModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden" tabindex="-1">
  <div id="modalBox" class="bg-white rounded-xl shadow-2xl w-full max-w-md p-8 relative modal-animate-in">
    <button id="closeModal" class="absolute top-3 right-3 text-2xl text-blue-900 hover:text-yellow-400 transition"><i class="fas fa-times"></i></button>
    <h2 id="modalTitle" class="text-2xl font-bold mb-6 text-blue-900 flex items-center"><i class="fas fa-home mr-2"></i><span>Add Property</span></h2>
    <form id="propertyForm" class="space-y-5">
      <input type="hidden" name="id" id="propertyId">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="mb-4">
          <label for="propertyTitle" class="block text-gray-700 font-semibold mb-1">Title</label>
          <input type="text" name="title" id="propertyTitle" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Title" required>
          <div class="text-xs text-red-600 mt-1 hidden" id="titleError"></div>
        </div>
        <div class="mb-4">
          <label for="propertyDescription" class="block text-gray-700 font-semibold mb-1">Description</label>
          <textarea name="description" id="propertyDescription" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Description"></textarea>
          <div class="text-xs text-red-600 mt-1 hidden" id="descriptionError"></div>
        </div>
        <div class="mb-4">
          <label for="propertyPrice" class="block text-gray-700 font-semibold mb-1">Price (AED)</label>
          <input type="number" name="price" id="propertyPrice" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Price (AED)" required min="0">
          <div class="text-xs text-red-600 mt-1 hidden" id="priceError"></div>
        </div>
        <div class="mb-4">
          <label for="propertySize" class="block text-gray-700 font-semibold mb-1">Size (sqft)</label>
          <input type="number" name="size" id="propertySize" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Size" required min="0">
          <div class="text-xs text-red-600 mt-1 hidden" id="sizeError"></div>
        </div>
        <div class="mb-4">
          <label for="propertyState" class="block text-gray-700 font-semibold mb-1">State</label>
          <select name="state_id" id="propertyState" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required></select>
          <div class="text-xs text-red-600 mt-1 hidden" id="stateError"></div>
        </div>
        <div class="mb-4">
          <label for="propertyCity" class="block text-gray-700 font-semibold mb-1">City</label>
          <select name="city_id" id="propertyCity" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required></select>
          <div class="text-xs text-red-600 mt-1 hidden" id="cityError"></div>
        </div>
        <div class="mb-4">
          <label for="propertyAddress" class="block text-gray-700 font-semibold mb-1">Address</label>
          <input type="text" name="address" id="propertyAddress" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Address" required>
          <div class="text-xs text-red-600 mt-1 hidden" id="addressError"></div>
        </div>
        <div class="mb-4">
          <label for="propertyType" class="block text-gray-700 font-semibold mb-1">Type</label>
          <select name="type" id="propertyType" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required></select>
          <div class="text-xs text-red-600 mt-1 hidden" id="typeError"></div>
        </div>
        <div class="mb-4">
          <label for="propertyStatus" class="block text-gray-700 font-semibold mb-1">Status</label>
          <select name="status" id="propertyStatus" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="sold">Sold</option>
            <option value="rented">Rented</option>
          </select>
        </div>
      </div>
      <div class="mb-4 col-span-3">
        <label for="propertyVideo" class="block text-gray-700 font-semibold mb-1">Video (Optional)</label>
        <input type="file" name="video" id="propertyVideo" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" accept="video/*">
        <small class="text-gray-500">Supported formats: MP4, AVI, MOV, WMV, FLV, WEBM</small>
        <div class="text-xs text-red-600 mt-1 hidden" id="videoError"></div>
      </div>
      <div class="mb-4 col-span-3">
        <label for="propertyImages" class="block text-gray-700 font-semibold mb-1">Images</label>
        <input type="file" name="images[]" id="propertyImages" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" accept="image/png, image/jpeg, image/jpg" multiple>
        <small class="text-gray-500">You can select multiple images</small>
        <div class="text-xs text-red-600 mt-1 hidden" id="imagesError"></div>
        <div id="imagePreview" class="flex flex-wrap gap-2 mt-2"></div>
      </div>
      <div class="mb-4 col-span-3">
        <label class="block text-gray-700 font-semibold mb-1">Features</label>
        <div id="featuresList" class="space-y-2"></div>
        <button type="button" id="addFeatureBtn" class="mt-2 px-3 py-1 bg-blue-100 text-blue-900 rounded hover:bg-blue-200 transition text-sm"><i class="fas fa-plus mr-1"></i>Add Feature</button>
      </div>
      <button type="submit" class="w-full py-2 bg-blue-900 text-yellow-400 font-bold rounded hover:bg-blue-800 transition save-btn relative" aria-label="Save property"><span id="saveBtnText">Save</span><span id="saveBtnSpinner" class="hidden absolute right-4 top-1/2 -translate-y-1/2"><i class="fas fa-spinner fa-spin"></i></span></button>
    </form>
  </div>
</div>
<script>AOS.init();</script>
<script>
let properties = [];
let currentPage = 1;
const pageSize = 5;
function fetchProperties() {
    fetch('../api/properties.php?action=list')
        .then(res => res.json())
        .then(data => {
            properties = data.data || [];
            renderTable();
        });
}
function renderTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    let filtered = properties.filter(p =>
        p.title.toLowerCase().includes(search) ||
        p.address.toLowerCase().includes(search) ||
        String(p.price).includes(search) ||
        p.status.toLowerCase().includes(search)
    );
    const totalPages = Math.ceil(filtered.length / pageSize);
    if (currentPage > totalPages) currentPage = totalPages || 1;
    const start = (currentPage - 1) * pageSize;
    const end = start + pageSize;
    const pageData = filtered.slice(start, end);
    document.getElementById('propertiesTbody').innerHTML = pageData.map(property => {
        console.log(property); // Debug log
        return `
        <tr data-row-id="${property.id}" data-aos="fade-up" data-aos-delay="100">
            <td class="px-4 py-2">${property.title}</td>
            <td class="px-4 py-2">${property.address}</td>
            <td class="px-4 py-2">AED ${parseFloat(property.price).toLocaleString()}</td>
            <td class="px-4 py-2">${property.status ? (property.status.charAt(0).toUpperCase() + property.status.slice(1)) : '<span class="text-gray-400 italic">No status</span>'}</td>
            <td class="px-4 py-2 text-center">
                <button class="text-blue-900 hover:text-yellow-500 mr-2" onclick="openEditModal(${property.id})" aria-label="Edit property" title="Edit"><i class="fas fa-edit"></i></button>
                <button class="text-red-600 hover:text-yellow-500" onclick="deleteProperty(${property.id})" aria-label="Delete property" title="Delete"><i class="fas fa-trash"></i></button>
            </td>
        </tr>
    `;
}).join('');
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
const propertyModal = document.getElementById('propertyModal');
const modalBox = document.getElementById('modalBox');
const closeModal = document.getElementById('closeModal');
function showModal() {
  propertyModal.classList.remove('hidden');
  modalBox.classList.remove('modal-animate-out');
  modalBox.classList.add('modal-animate-in');
  setTimeout(() => document.getElementById('propertyTitle').focus(), 200);
}
function hideModal() {
  modalBox.classList.remove('modal-animate-in');
  modalBox.classList.add('modal-animate-out');
  setTimeout(() => propertyModal.classList.add('hidden'), 200);
}
closeModal.onclick = hideModal;
propertyModal.onclick = e => { if (e.target === propertyModal) hideModal(); };
document.addEventListener('keydown', e => {
  if (!propertyModal.classList.contains('hidden') && e.key === 'Escape') hideModal();
});
// Focus trap
propertyModal.addEventListener('keydown', function(e) {
  if (e.key !== 'Tab') return;
  const focusable = propertyModal.querySelectorAll('input,select,button');
  const first = focusable[0];
  const last = focusable[focusable.length - 1];
  if (e.shiftKey ? document.activeElement === first : document.activeElement === last) {
    e.preventDefault();
    (e.shiftKey ? last : first).focus();
  }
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
function validateTitle(val) {
  if (!val) return 'Title is required.';
  if (val.length < 3) return 'At least 3 characters.';
  return '';
}
function validateAddress(val) {
  if (!val) return 'Address is required.';
  if (val.length < 5) return 'At least 5 characters.';
  return '';
}
function validatePrice(val) {
  if (!val) return 'Price is required.';
  if (isNaN(val) || Number(val) < 0) return 'Must be a positive number.';
  return '';
}
const titleInput = document.getElementById('propertyTitle');
const addressInput = document.getElementById('propertyAddress');
const priceInput = document.getElementById('propertyPrice');
titleInput.addEventListener('input', function() {
  const err = validateTitle(this.value.trim());
  if (err) {
    showError('titleError', err);
    this.classList.add('error');
  } else {
    clearError('titleError');
    this.classList.remove('error');
  }
});
addressInput.addEventListener('input', function() {
  const err = validateAddress(this.value.trim());
  if (err) {
    showError('addressError', err);
    this.classList.add('error');
  } else {
    clearError('addressError');
    this.classList.remove('error');
  }
});
priceInput.addEventListener('input', function() {
  const err = validatePrice(this.value);
  if (err) {
    showError('priceError', err);
    this.classList.add('error');
  } else {
    clearError('priceError');
    this.classList.remove('error');
  }
});
function openAddModal() {
  document.getElementById('modalTitle').innerHTML = '<i class="fas fa-home mr-2"></i>Add Property';
  document.getElementById('propertyForm').reset();
  document.getElementById('propertyId').value = '';
  fetchStatesCitiesTypes();
  setFeatures([]);
  showModal();
}
function openEditModal(id) {
  const property = properties.find(p => p.id == id);
  document.getElementById('modalTitle').innerHTML = '<i class="fas fa-home mr-2"></i>Edit Property';
  document.getElementById('propertyId').value = property.id;
  document.getElementById('propertyTitle').value = property.title;
  document.getElementById('propertyDescription').value = property.description;
  document.getElementById('propertyPrice').value = property.price;
  document.getElementById('propertySize').value = property.size;
  document.getElementById('propertyState').value = property.state_id;
  fetchStatesCitiesTypes();
  setTimeout(()=>{
    document.getElementById('propertyState').value = property.state_id;
    updateCityDropdown();
    document.getElementById('propertyCity').value = property.city_id;
    document.getElementById('propertyType').value = property.type;
    document.getElementById('propertyAddress').value = property.address;
    document.getElementById('propertyStatus').value = property.status;
  }, 200);
  // Fetch and show existing images
  fetch('../api/properties.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'get_images', property_id: id })
  })
  .then(res => res.json())
  .then(res => {
    const imagePreview = document.getElementById('imagePreview');
    imagePreview.innerHTML = '';
    if (res.success && res.data.length) {
      res.data.forEach(img => {
        const div = document.createElement('div');
        div.className = 'relative group';
        div.innerHTML = `<img src="../${img.image_path}" class="w-20 h-20 object-cover rounded border"><button class="absolute top-0 right-0 bg-red-600 text-white rounded-full p-1 text-xs opacity-80 hover:opacity-100 transition delete-img-btn" data-img-id="${img.id}" title="Delete"><i class="fas fa-times"></i></button>`;
        imagePreview.appendChild(div);
      });
      // Add delete handler
      imagePreview.querySelectorAll('.delete-img-btn').forEach(btn => {
        btn.onclick = function(e) {
          e.preventDefault();
          const imgId = this.getAttribute('data-img-id');
          Swal.fire({
            title: 'Delete image?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1D3557',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
          }).then((result) => {
            if (result.isConfirmed) {
              fetch('../api/properties.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'delete_image', id: imgId })
              })
              .then(r=>r.json())
              .then(r => {
                if (r.success) {
                  btn.parentElement.remove();
                  Swal.fire('Deleted!', r.message, 'success');
                } else {
                  Swal.fire('Error', r.error || 'Could not delete image', 'error');
                }
              });
            }
          });
        };
      });
    }
    // Features
    if (res.success && res.features) {
      setFeatures(res.features);
    } else {
      setFeatures([]);
    }
  });
  showModal();
}
document.getElementById('addPropertyBtn').onclick = openAddModal;
const propertyForm = document.getElementById('propertyForm');
propertyForm.onsubmit = function(e) {
  e.preventDefault();
  let valid = true;
  const title = propertyForm.propertyTitle.value.trim();
  const address = propertyForm.propertyAddress.value.trim();
  const price = propertyForm.propertyPrice.value;
  // Remove previous errors
  ['propertyTitle','propertyAddress','propertyPrice'].forEach(field => {
    const input = document.getElementById(field);
    if (input) input.classList.remove('error');
  });
  if (validateTitle(title)) { showError('titleError', validateTitle(title)); valid = false; document.getElementById('propertyTitle').classList.add('error'); }
  if (validateAddress(address)) { showError('addressError', validateAddress(address)); valid = false; document.getElementById('propertyAddress').classList.add('error'); }
  if (validatePrice(price)) { showError('priceError', validatePrice(price)); valid = false; document.getElementById('propertyPrice').classList.add('error'); }
  if (!valid) return;
  // Show spinner
  const saveBtnText = document.getElementById('saveBtnText');
  const saveBtnSpinner = document.getElementById('saveBtnSpinner');
  saveBtnText.style.opacity = 0.5;
  saveBtnSpinner.classList.remove('hidden');
  const isEdit = !!propertyForm.propertyId.value;
  const formData = new FormData(propertyForm);
  formData.append('action', isEdit ? 'edit' : 'add');
  const featuresList = document.getElementById('featuresList');
  const featureKeys = Array.from(featuresList.querySelectorAll('input[name="feature_key[]"]')).map(i=>i.value.trim());
  const featureVals = Array.from(featuresList.querySelectorAll('input[name="feature_value[]"]')).map(i=>i.value.trim());
  featureKeys.forEach((k, idx) => {
    if (k && featureVals[idx]) {
      formData.append('features['+idx+'][key]', k);
      formData.append('features['+idx+'][value]', featureVals[idx]);
    }
  });
  fetch('../api/properties.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(res => {
    saveBtnText.style.opacity = 1;
    saveBtnSpinner.classList.add('hidden');
    if (res.success) {
      Swal.fire('Success', res.message, 'success');
      hideModal();
      fetchProperties();
      setTimeout(() => {
        const row = document.querySelector(`#propertiesTable tr[data-row-id='${res.data?.id || ''}']`);
        if (row) {
          row.classList.add('success-highlight');
          setTimeout(() => row.classList.remove('success-highlight'), 1200);
        }
      }, 500);
    } else {
      Swal.fire('Error', res.error || 'Something went wrong', 'error');
    }
  });
};
function deleteProperty(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'This will delete the property permanently!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#1D3557',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('../api/properties.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, action: 'delete' })
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    Swal.fire('Deleted!', res.message, 'success');
                    fetchProperties();
                } else {
                    Swal.fire('Error', res.error || 'Something went wrong', 'error');
                }
            });
        }
    });
}
// Fetch states, cities, types and populate dropdowns
let allCities = [];
function fetchStatesCitiesTypes() {
  fetch('../api/states.php').then(r=>r.json()).then(res => {
    const stateSel = document.getElementById('propertyState');
    stateSel.innerHTML = '<option value="">Select State</option>' + res.data.map(s=>`<option value="${s.id}">${s.name}</option>`).join('');
  });
  fetch('../api/cities.php').then(r=>r.json()).then(res => {
    allCities = Array.isArray(res.data) ? res.data : [];
    updateCityDropdown();
  });
  fetch('../api/property_types.php').then(r=>r.json()).then(res => {
    const typeSel = document.getElementById('propertyType');
    typeSel.innerHTML = '<option value="">Select Type</option>' + res.data.map(t=>`<option value="${t.id}">${t.name}</option>`).join('');
  });
}
function updateCityDropdown() {
  if (!Array.isArray(allCities)) allCities = [];
  const stateId = document.getElementById('propertyState').value;
  const citySel = document.getElementById('propertyCity');
  const filtered = allCities.filter(c=>String(c.state_id)===String(stateId));
  citySel.innerHTML = '<option value="">Select City</option>' + filtered.map(c=>`<option value="${c.id}">${c.name}</option>`).join('');
}
document.getElementById('propertyState').addEventListener('change', updateCityDropdown);
// Real-time validation for new fields
function validateDescription(val) { return ''; }
function validateSize(val) { if (!val || isNaN(val) || Number(val) < 0) return 'Size required.'; return ''; }
function validateState(val) { if (!val) return 'State required.'; return ''; }
function validateCity(val) { if (!val) return 'City required.'; return ''; }
function validateType(val) { if (!val) return 'Type required.'; return ''; }
const descriptionInput = document.getElementById('propertyDescription');
const sizeInput = document.getElementById('propertySize');
const stateInput = document.getElementById('propertyState');
const cityInput = document.getElementById('propertyCity');
const typeInput = document.getElementById('propertyType');
descriptionInput.addEventListener('input', function() {
  const err = validateDescription(this.value.trim());
  if (err) { showError('descriptionError', err); this.classList.add('error'); } else { clearError('descriptionError'); this.classList.remove('error'); }
});
sizeInput.addEventListener('input', function() {
  const err = validateSize(this.value);
  if (err) { showError('sizeError', err); this.classList.add('error'); } else { clearError('sizeError'); this.classList.remove('error'); }
});
stateInput.addEventListener('change', function() {
  const err = validateState(this.value);
  if (err) { showError('stateError', err); this.classList.add('error'); } else { clearError('stateError'); this.classList.remove('error'); }
});
cityInput.addEventListener('change', function() {
  const err = validateCity(this.value);
  if (err) { showError('cityError', err); this.classList.add('error'); } else { clearError('cityError'); this.classList.remove('error'); }
});
typeInput.addEventListener('change', function() {
  const err = validateType(this.value);
  if (err) { showError('typeError', err); this.classList.add('error'); } else { clearError('typeError'); this.classList.remove('error'); }
});
// Image preview logic
const propertyImagesInput = document.getElementById('propertyImages');
const imagePreview = document.getElementById('imagePreview');
propertyImagesInput.addEventListener('change', function() {
  imagePreview.innerHTML = '';
  const files = Array.from(this.files);
  files.forEach(file => {
    if (!file.type.match(/^image\/(jpeg|png|jpg)$/)) return;
    const reader = new FileReader();
    reader.onload = function(e) {
      const img = document.createElement('img');
      img.src = e.target.result;
      img.className = 'w-20 h-20 object-cover rounded border';
      imagePreview.appendChild(img);
    };
    reader.readAsDataURL(file);
  });
});
// Features logic
function createFeatureRow(key = '', value = '') {
  const div = document.createElement('div');
  div.className = 'flex gap-2 items-center';
  div.innerHTML = `<input type="text" name="feature_key[]" placeholder="Key (e.g. Bedrooms)" class="px-2 py-1 border rounded w-1/2 focus:outline-none focus:ring-2 focus:ring-blue-700" value="${key}">
    <input type="text" name="feature_value[]" placeholder="Value (e.g. 3)" class="px-2 py-1 border rounded w-1/2 focus:outline-none focus:ring-2 focus:ring-blue-700" value="${value}">
    <button type="button" class="text-red-600 hover:text-yellow-500 remove-feature-btn" title="Remove"><i class="fas fa-times"></i></button>`;
  div.querySelector('.remove-feature-btn').onclick = function() { div.remove(); };
  return div;
}
document.getElementById('addFeatureBtn').onclick = function() {
  document.getElementById('featuresList').appendChild(createFeatureRow());
};
function setFeatures(features) {
  const featuresList = document.getElementById('featuresList');
  featuresList.innerHTML = '';
  (features || []).forEach(f => {
    featuresList.appendChild(createFeatureRow(f.feature_key, f.feature_value));
  });
}
fetchProperties();
</script>
</body>
</html> 





<?php
require_once 'auth_admin.php';
require_once '../partials/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen transition-colors">
<?php require_once 'sidebar.php'; ?>
<main class="ml-64 max-w-3xl mx-auto py-8 px-4 dark:bg-gray-900 dark:text-gray-100">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-blue-900 dark:text-yellow-300">Site Settings</h1>
        <button id="addSettingBtn" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition flex items-center"><i class="fas fa-plus mr-2"></i>Add Setting</button>
    </div>
    <div class="mb-4 flex justify-between items-center">
        <input id="searchInput" type="text" placeholder="Search settings..." class="px-3 py-2 border rounded w-64 focus:outline-none focus:ring-2 focus:ring-blue-700">
    </div>
    <!-- Footer/Contact Section -->
    <div class="bg-white dark:bg-gray-800 rounded shadow p-4 mb-6">
      <h2 class="text-lg font-bold text-blue-900 dark:text-yellow-300 mb-4 flex items-center"><i class="fas fa-cog mr-2"></i>Footer & Contact Info</h2>
      <form id="footerForm" class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
        <div>
          <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">Footer Email</label>
          <input type="email" id="footerEmail" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Email">
        </div>
        <div>
          <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">Footer Phone</label>
          <input type="text" id="footerPhone" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Phone">
        </div>
        <div class="md:col-span-2">
          <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">Footer Address</label>
          <input type="text" id="footerAddress" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Address">
        </div>
        <div class="md:col-span-2">
          <label class="block text-gray-700 dark:text-gray-200 font-semibold mb-1">Social Icons</label>
          <div id="footerSocialList" class="space-y-2"></div>
          <button type="button" id="addSocialBtn" class="mt-2 px-3 py-1 bg-blue-100 dark:bg-gray-700 text-blue-900 dark:text-yellow-300 rounded hover:bg-blue-200 dark:hover:bg-gray-800 transition text-sm"><i class="fas fa-plus mr-1"></i>Add Social Icon</button>
        </div>
        <div class="md:col-span-2 flex justify-end">
          <button type="submit" class="bg-blue-900 dark:bg-gray-700 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 dark:hover:bg-gray-800 transition flex items-center"><i class="fas fa-save mr-2"></i>Save Footer Settings</button>
        </div>
      </form>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" id="settingsTable">
            <thead class="bg-blue-900 text-yellow-400 dark:bg-gray-800 dark:text-yellow-300">
                <tr>
                    <th class="px-4 py-2 text-left">Key</th>
                    <th class="px-4 py-2 text-left">Value</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody id="settingsTbody" class="text-blue-900 dark:text-gray-100">
                <!-- JS will populate -->
            </tbody>
        </table>
    </div>
    <!-- Audit log placeholder -->
    <div id="auditLog" class="mt-8 hidden">
      <h2 class="text-lg font-bold mb-2 text-blue-900">Audit Log</h2>
      <div class="bg-gray-50 border rounded p-4 text-sm text-gray-700">Audit log feature coming soon.</div>
    </div>
</main>
<script>
function validateSetting(key, value, input) {
    if (!value) {
        input.classList.add('error');
        input.focus();
        Swal.fire('Validation Error', 'Value cannot be empty.', 'warning');
        return false;
    }
    input.classList.remove('error');
    return true;
}
let settings = [];
let searchTerm = '';
function fetchSettings() {
    fetch('../api/settings.php')
        .then(res => res.json())
        .then(data => {
            settings = data.data || [];
            renderTable();
        });
}
function groupSettings(settings) {
  // Group by prefix before first _
  const groups = {};
  settings.forEach(s => {
    const prefix = s.setting_key.includes('_') ? s.setting_key.split('_')[0] : 'Other';
    if (!groups[prefix]) groups[prefix] = [];
    groups[prefix].push(s);
  });
  return groups;
}
function renderTable() {
    const filtered = settings.filter(s => s.setting_key.toLowerCase().includes(searchTerm.toLowerCase()));
    if (filtered.length === 0) {
      document.getElementById('settingsTbody').innerHTML = '<tr><td colspan="3" class="text-center text-gray-400 py-6">No settings found.</td></tr>';
      return;
    }
    const groups = groupSettings(filtered);
    let html = '';
    Object.keys(groups).sort().forEach(prefix => {
      html += `<tr><td colspan="3" class="bg-gray-100 text-blue-900 font-bold px-4 py-2">${prefix.charAt(0).toUpperCase() + prefix.slice(1)} Settings</td></tr>`;
      groups[prefix].forEach(setting => {
        if (setting.setting_key === 'site_logo') {
          html += `
          <tr data-row-id="${setting.id}">
            <td class="px-4 py-2 font-mono">${setting.setting_key}</td>
            <td class="px-4 py-2">
              <div class="flex flex-col gap-2">
                <img id="logoPreview" src="../${setting.setting_value ?? ''}" alt="Logo Preview" class="h-12 max-w-xs border rounded bg-white" style="display:${setting.setting_value ? 'block':'none'}">
                <input type="file" id="logoFileInput" accept="image/*" class="block w-full text-sm text-gray-700 border border-gray-300 rounded cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-700">
              </div>
            </td>
            <td class="px-4 py-2 text-center flex gap-2 justify-center">
              <button class="text-blue-900 hover:text-yellow-500 save-logo-btn" data-id="${setting.id}" aria-label="Upload Logo" title="Upload"><i class="fas fa-upload"></i></button>
              <button class="text-red-600 hover:text-yellow-500 delete-setting-btn" data-id="${setting.id}" aria-label="Delete" title="Delete"><i class="fas fa-trash"></i></button>
              <button class="text-gray-500 hover:text-yellow-500 reset-setting-btn" data-id="${setting.id}" aria-label="Reset to default" title="Reset to default"><i class="fas fa-undo"></i></button>
            </td>
          </tr>
          `;
        } else {
          html += `
          <tr data-row-id="${setting.id}">
            <td class="px-4 py-2 font-mono">${setting.setting_key}</td>
            <td class="px-4 py-2">
              <input type="text" value="${setting.setting_value ?? ''}" class="w-full px-2 py-1 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700 setting-value-input" data-id="${setting.id}" data-key="${setting.setting_key}">
            </td>
            <td class="px-4 py-2 text-center flex gap-2 justify-center">
              <button class="text-blue-900 hover:text-yellow-500 save-setting-btn" data-id="${setting.id}" data-key="${setting.setting_key}" aria-label="Save" title="Save"><i class="fas fa-save"></i></button>
              <button class="text-red-600 hover:text-yellow-500 delete-setting-btn" data-id="${setting.id}" aria-label="Delete" title="Delete"><i class="fas fa-trash"></i></button>
              <button class="text-gray-500 hover:text-yellow-500 reset-setting-btn" data-id="${setting.id}" aria-label="Reset to default" title="Reset to default"><i class="fas fa-undo"></i></button>
            </td>
          </tr>
          `;
        }
      });
    });
    document.getElementById('settingsTbody').innerHTML = html;
    // Save
    document.querySelectorAll('.save-setting-btn').forEach(btn => {
        btn.onclick = function() {
            const id = this.getAttribute('data-id');
            const key = this.getAttribute('data-key');
            const input = document.querySelector(`input.setting-value-input[data-id="${id}"]`);
            const value = input.value.trim();
            if (!validateSetting(key, value, input)) return;
            console.log('Saving setting:', { id, setting_key: key, setting_value: value });
            fetch('../api/settings.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'update', id, setting_key: key, setting_value: value })
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    Swal.fire('Saved!', 'Setting updated.', 'success');
                    fetchSettings();
                } else {
                    Swal.fire('Error', res.error || 'Could not update setting.', 'error');
                }
            });
        };
    });
    // Delete
    document.querySelectorAll('.delete-setting-btn').forEach(btn => {
      btn.onclick = function() {
        const id = this.getAttribute('data-id');
        Swal.fire({
          title: 'Delete setting?',
          text: 'This cannot be undone!',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#1D3557',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            fetch('../api/settings.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ action: 'delete', id })
            })
            .then(res => res.json())
            .then(res => {
              if (res.success) {
                Swal.fire('Deleted!', 'Setting deleted.', 'success');
                fetchSettings();
              } else {
                Swal.fire('Error', res.error || 'Could not delete setting.', 'error');
              }
            });
          }
        });
      };
    });
    // Reset to default
    document.querySelectorAll('.reset-setting-btn').forEach(btn => {
      btn.onclick = function() {
        const id = this.getAttribute('data-id');
        Swal.fire({
          title: 'Reset to default?',
          text: 'This will restore the default value for this setting.',
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#1D3557',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, reset it!'
        }).then((result) => {
          if (result.isConfirmed) {
            fetch('../api/settings.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ action: 'reset', id })
            })
            .then(res => res.json())
            .then(res => {
              if (res.success) {
                Swal.fire('Reset!', 'Setting reset to default.', 'success');
                // Update the input value in the UI
                const input = document.querySelector(`input.setting-value-input[data-id="${id}"]`);
                input.value = res.data.setting_value;
              } else {
                Swal.fire('Error', res.error || 'Could not reset setting.', 'error');
              }
            });
          }
        });
      };
    });
}

document.addEventListener('DOMContentLoaded', function() {
  fetchSettings();
  fetchFooterSettings();
  document.getElementById('footerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    saveFooterSettings();
  });
  document.getElementById('addSocialBtn').addEventListener('click', function(e) {
    addSocialIconRow();
  });
  document.getElementById('addSettingBtn').onclick = function() {
    Swal.fire({
      title: 'Add New Setting',
      html: `<input id="swal-setting-key" class="swal2-input" placeholder="Setting Key">
             <input id="swal-setting-value" class="swal2-input" placeholder="Setting Value">`,
      focusConfirm: false,
      showCancelButton: true,
      confirmButtonText: 'Add',
      preConfirm: () => {
        const key = document.getElementById('swal-setting-key').value.trim();
        const value = document.getElementById('swal-setting-value').value.trim();
        if (!key) {
          Swal.showValidationMessage('Setting key is required');
          return false;
        }
        return { key, value };
      }
    }).then((result) => {
      if (result.isConfirmed && result.value) {
        fetch('../api/settings.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'add', setting_key: result.value.key, setting_value: result.value.value })
        })
        .then(res => res.json())
        .then(res => {
          if (res.success) {
            Swal.fire('Added!', 'Setting added.', 'success');
            fetchSettings();
          } else {
            Swal.fire('Error', res.error || 'Could not add setting.', 'error');
          }
        });
      }
    });
  };
});

function fetchFooterSettings() {
  fetch('../api/settings.php')
    .then(res => res.json())
    .then(data => {
      const settings = data.data || [];
      document.getElementById('footerEmail').value = getSettingValue(settings, 'footer_email');
      document.getElementById('footerPhone').value = getSettingValue(settings, 'footer_phone');
      document.getElementById('footerAddress').value = getSettingValue(settings, 'footer_address');
      // Social icons
      const socialList = document.getElementById('footerSocialList');
      socialList.innerHTML = '';
      for (let i = 0; i < 10; i++) {
        const icon = getSettingValue(settings, `footer_social_${i}_icon`);
        const url = getSettingValue(settings, `footer_social_${i}_url`);
        if (icon || url) {
          addSocialIconRow(icon, url);
        }
      }
    });
}

function getSettingValue(settings, key) {
  const found = settings.find(s => s.setting_key === key);
  return found ? found.setting_value : '';
}

function saveFooterSettings() {
  const email = document.getElementById('footerEmail').value.trim();
  const phone = document.getElementById('footerPhone').value.trim();
  const address = document.getElementById('footerAddress').value.trim();
  const socials = Array.from(document.querySelectorAll('.footer-social-row')).map(row => ({
    icon: row.querySelector('.footer-social-icon').value.trim(),
    url: row.querySelector('.footer-social-url').value.trim()
  }));
  const updates = [
    { key: 'footer_email', value: email },
    { key: 'footer_phone', value: phone },
    { key: 'footer_address', value: address }
  ];
  socials.forEach((s, i) => {
    updates.push({ key: `footer_social_${i}_icon`, value: s.icon });
    updates.push({ key: `footer_social_${i}_url`, value: s.url });
  });
  // Clear unused social slots
  for (let i = socials.length; i < 10; i++) {
    updates.push({ key: `footer_social_${i}_icon`, value: '' });
    updates.push({ key: `footer_social_${i}_url`, value: '' });
  }
  Promise.all(updates.map(u =>
    fetch('../api/settings.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'update', setting_key: u.key, setting_value: u.value })
    }).then(res => res.json())
  )).then(results => {
    if (results.every(r => r.success)) {
      Swal.fire('Saved!', 'Footer settings updated.', 'success');
      fetchFooterSettings();
    } else {
      Swal.fire('Error', 'Some settings could not be saved.', 'error');
    }
  });
}

function addSocialIconRow(icon = '', url = '') {
  const socialList = document.getElementById('footerSocialList');
  const row = document.createElement('div');
  row.className = 'flex gap-2 footer-social-row';
  row.innerHTML = `
    <input type="text" class="footer-social-icon px-2 py-1 border rounded w-1/3" placeholder="Icon (fa fa-*)" value="${icon}">
    <input type="text" class="footer-social-url px-2 py-1 border rounded w-2/3" placeholder="URL" value="${url}">
    <button type="button" class="remove-social-btn text-red-500"><i class="fas fa-trash"></i></button>
  `;
  row.querySelector('.remove-social-btn').onclick = function() {
    row.remove();
  };
  socialList.appendChild(row);
}
</script>
</body>
</html>





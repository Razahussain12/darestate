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
    <title>Developers | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen transition-colors">
<?php require_once 'sidebar.php'; ?>
<main class="ml-64 max-w-5xl mx-auto py-8 px-4 dark:bg-gray-900 dark:text-gray-100">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-blue-900 dark:text-yellow-300">Developers</h1>
        <button id="addDeveloperBtn" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition flex items-center"><i class="fas fa-plus mr-2"></i>Add Developer</button>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" id="developersTable">
            <thead class="bg-blue-900 text-yellow-400 dark:bg-gray-800 dark:text-yellow-300">
                <tr>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Phone</th>
                    <th class="px-4 py-2 text-left">Projects</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody id="developersTableBody" class="text-blue-900 dark:text-gray-100">
                <!-- JS will populate -->
            </tbody>
        </table>
    </div>
</main>
<!-- Add/Edit Developer Modal -->
<div id="developerModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="mt-3">
            <h3 id="modalTitle" class="text-lg font-medium text-gray-900 dark:text-yellow-300 mb-4">Add Developer</h3>
            <form id="developerForm" class="space-y-4">
                <input type="hidden" id="developerId" name="id">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                    <input type="text" id="name" name="name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-900 dark:text-gray-100">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Email</label>
                    <input type="email" id="email" name="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-900 dark:text-gray-100">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Phone</label>
                    <input type="tel" id="phone" name="phone" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-900 dark:text-gray-100">
                </div>
                <div>
                    <label for="projects" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Projects</label>
                    <select id="projects" name="projects_id[]" multiple class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-900 dark:text-gray-100">
                        <!-- Projects will be loaded here -->
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Hold Ctrl (or Cmd on Mac) to select multiple projects</p>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md">
                        Cancel
                    </button>
                    <button type="submit" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
        let developers = [];
        let projects = [];

        function loadAllData() {
            Promise.all([
                fetch('../api/developers.php').then(res => res.json()),
                fetch('../api/projects.php').then(res => res.json())
            ]).then(([devData, projData]) => {
                console.log('Developers API response:', devData); // Debug log
                developers = Array.isArray(devData.developers) ? devData.developers : [];
                projects = Array.isArray(projData.data) ? projData.data : [];
                console.log('Projects API response:', projects); // Debug log
                populateProjectsDropdown();
                displayDevelopers();
            }).catch(error => {
                showAlert('Error loading data', 'error');
                console.error(error);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadAllData();
            document.getElementById('addDeveloperBtn').addEventListener('click', openAddModal);
        });

        // Populate projects dropdown
        function populateProjectsDropdown() {
            const select = document.getElementById('projects');
            select.innerHTML = '';
            
            projects.forEach(project => {
                const option = document.createElement('option');
                option.value = project.id;
                option.textContent = project.title;
                select.appendChild(option);
            });
        }

        // Display developers in table
        function displayDevelopers() {
            const tbody = document.getElementById('developersTableBody');
            tbody.innerHTML = '';
            
            developers.forEach(developer => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';
                
                // Get project names
                const projectNames = developer.projects_id ? 
                    developer.projects_id.split(',').map(id => {
                        // Debug log for type comparison
                        const project = projects.find(p => String(p.id) === String(id));
                        if (!project) {
                            console.log('No match for project id:', id, 'in', projects.map(p=>p.id));
                        }
                        return project ? project.title : 'Unknown';
                    }).join(', ') : 'None';
                
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${developer.name}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${developer.email}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${developer.phone}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${projectNames}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <button onclick="editDeveloper(${developer.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteDeveloper(${developer.id})" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Open add modal
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add Developer';
            document.getElementById('developerForm').reset();
            document.getElementById('developerId').value = '';
            document.getElementById('developerModal').classList.remove('hidden');
        }

        // Open edit modal
        function editDeveloper(id) {
            const developer = developers.find(d => d.id == id);
            if (!developer) return;
            
            document.getElementById('modalTitle').textContent = 'Edit Developer';
            document.getElementById('developerId').value = developer.id;
            document.getElementById('name').value = developer.name;
            document.getElementById('email').value = developer.email;
            document.getElementById('phone').value = developer.phone;
            
            // Set selected projects
            const projectsSelect = document.getElementById('projects');
            const selectedProjects = developer.projects_id ? developer.projects_id.split(',') : [];
            
            Array.from(projectsSelect.options).forEach(option => {
                option.selected = selectedProjects.includes(option.value);
            });
            
            document.getElementById('developerModal').classList.remove('hidden');
        }

        // Close modal
        function closeModal() {
            document.getElementById('developerModal').classList.add('hidden');
        }

        // Handle form submission
        document.getElementById('developerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const id = formData.get('id');
            const action = id ? 'update' : 'add';
            
            try {
                const response = await fetch('../api/developers.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showAlert(`Developer ${action === 'add' ? 'added' : 'updated'} successfully`, 'success');
                    closeModal();
                    loadAllData(); // Reload all data after save
                } else {
                    showAlert(data.message || 'Error occurred', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Error occurred', 'error');
            }
        });

        // Delete developer
        async function deleteDeveloper(id) {
            if (!confirm('Are you sure you want to delete this developer?')) return;
            
            try {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id', id);
                
                const response = await fetch('../api/developers.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showAlert('Developer deleted successfully', 'success');
                    loadAllData(); // Reload all data after delete
                } else {
                    showAlert(data.message || 'Error occurred', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Error occurred', 'error');
            }
        }

        // Show alert
        function showAlert(message, type) {
            Swal.fire({
                title: type === 'success' ? 'Success!' : 'Error!',
                text: message,
                icon: type,
                confirmButtonColor: type === 'success' ? '#3085d6' : '#d33'
            });
        }

        // Logout
        function logout() {
            document.cookie = 'dar_jwt=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
            window.location.href = 'login.php';
        }
    </script>
</body>
</html> 





<?php
// Standardized admin authentication
require_once 'auth_admin.php';

require_once '../partials/db.php';
require_once '../partials/upload_helper.php';

$admin_id = $_SESSION['admin_user']['id'];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_project':
                $title = $_POST['title'];
                $description = $_POST['description'];
                $price = $_POST['price'];
                $status = $_POST['status'];
                $error_message = '';
                // Insert project
                $stmt = $pdo->prepare("INSERT INTO projects (title, description, price, status, added_by, added_role) VALUES (?, ?, ?, ?, ?, 'admin')");
                $stmt->execute([$title, $description, $price, $status, $admin_id]);
                if ($stmt->rowCount() > 0) {
                    $project_id = $pdo->lastInsertId();
                    // Handle video upload
                    if (isset($_FILES['video']) && $_FILES['video']['error'] !== UPLOAD_ERR_NO_FILE) {
                        if ($_FILES['video']['error'] === UPLOAD_ERR_OK) {
                            $videoPath = UploadHelper::uploadVideo($_FILES['video']);
                            if (is_array($videoPath) && $videoPath[0] === false) {
                                $error_message .= 'Video upload failed: ' . $videoPath[1] . ' ';
                            } elseif ($videoPath) {
                                $stmt = $pdo->prepare("UPDATE projects SET video = ? WHERE id = ?");
                                $stmt->execute([$videoPath, $project_id]);
                            }
                        } else {
                            $error_message .= 'Video upload error: ' . $_FILES['video']['error'] . '. ';
                        }
                    }
                    // Handle multiple image uploads
                    if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                        $uploadedImages = UploadHelper::uploadMultipleImages($_FILES['images'], 'projects');
                        foreach ($uploadedImages as $imagePath) {
                            if (is_array($imagePath) && $imagePath[0] === false) {
                                $error_message .= 'Image upload failed: ' . $imagePath[1] . ' ';
                                continue;
                            }
                            $stmt = $pdo->prepare("INSERT INTO project_images (project_id, image_path) VALUES (?, ?)");
                            $stmt->execute([$project_id, $imagePath]);
                        }
                    }
                    $success_message = "Project added successfully!";
                } else {
                    $error_message .= "Error adding project.";
                }
                break;
            case 'update_project':
                $project_id = $_POST['project_id'];
                $title = $_POST['title'];
                $description = $_POST['description'];
                $price = $_POST['price'];
                $status = $_POST['status'];
                $error_message = '';
                // Update project
                $stmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, price = ?, status = ? WHERE id = ?");
                $stmt->execute([$title, $description, $price, $status, $project_id]);
                if ($stmt->rowCount() > 0) {
                    // Handle video upload
                    if (isset($_FILES['video']) && $_FILES['video']['error'] !== UPLOAD_ERR_NO_FILE) {
                        if ($_FILES['video']['error'] === UPLOAD_ERR_OK) {
                            $videoPath = UploadHelper::uploadVideo($_FILES['video']);
                            if (is_array($videoPath) && $videoPath[0] === false) {
                                $error_message .= 'Video upload failed: ' . $videoPath[1] . ' ';
                            } elseif ($videoPath) {
                                $stmt = $pdo->prepare("UPDATE projects SET video = ? WHERE id = ?");
                                $stmt->execute([$videoPath, $project_id]);
                            }
                        } else {
                            $error_message .= 'Video upload error: ' . $_FILES['video']['error'] . '. ';
                        }
                    }
                    // Handle additional image uploads
                    if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                        $uploadedImages = UploadHelper::uploadMultipleImages($_FILES['images'], 'projects');
                        foreach ($uploadedImages as $imagePath) {
                            if (is_array($imagePath) && $imagePath[0] === false) {
                                $error_message .= 'Image upload failed: ' . $imagePath[1] . ' ';
                                continue;
                            }
                            $stmt = $pdo->prepare("INSERT INTO project_images (project_id, image_path) VALUES (?, ?)");
                            $stmt->execute([$project_id, $imagePath]);
                        }
                    }
                    $success_message = "Project updated successfully!";
                } else {
                    $success_message = "Project updated successfully!";
                }
                break;
                
            case 'delete_project':
                $project_id = $_POST['project_id'];
                
                // Delete project images from server
                $stmt = $pdo->prepare("SELECT image_path FROM project_images WHERE project_id = ?");
                $stmt->execute([$project_id]);
                $images = $stmt->fetchAll();
                
                foreach ($images as $image) {
                    UploadHelper::deleteFile($image['image_path']);
                }
                
                // Delete project (cascade will handle project_images)
                $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
                $stmt->execute([$project_id]);
                
                if ($stmt->rowCount() > 0) {
                    $success_message = "Project deleted successfully!";
                } else {
                    $error_message = "Error deleting project.";
                }
                break;
                
            case 'delete_image':
                $image_id = $_POST['image_id'];
                $image_path = $_POST['image_path'];
                
                $stmt = $pdo->prepare("DELETE FROM project_images WHERE id = ?");
                $stmt->execute([$image_id]);
                
                if ($stmt->rowCount() > 0) {
                    UploadHelper::deleteFile($image_path);
                    $success_message = "Image deleted successfully!";
                } else {
                    $error_message = "Error deleting image.";
                }
                break;
        }
    }
}

// Get projects list
$projects_query = "
    SELECT p.*, 
           COUNT(pi.id) as image_count
    FROM projects p 
    LEFT JOIN project_images pi ON p.id = pi.project_id 
    GROUP BY p.id 
    ORDER BY p.created_at DESC
";
$projects_result = $pdo->query($projects_query);

// Get single project for editing
$edit_project = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $project_id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    $edit_project = $stmt->fetch();
    
    if ($edit_project) {
        // Get project images
        $stmt = $pdo->prepare("SELECT * FROM project_images WHERE project_id = ? ORDER BY id");
        $stmt->execute([$project_id]);
        $edit_project['images'] = $stmt->fetchAll();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <style>
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-on_project {
            background: #d4edda;
            color: #155724;
        }
        .status-off_project {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen transition-colors">
<?php require_once 'sidebar.php'; ?>
<main class="ml-64 max-w-5xl mx-auto py-8 px-4 dark:bg-gray-900 dark:text-gray-100">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-blue-900 dark:text-yellow-300">Projects</h1>
        <button id="addProjectBtn" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition flex items-center"><i class="fas fa-plus mr-2"></i>Add Project</button>
    </div>
    <div class="mb-4 flex justify-between items-center">
        <input id="searchInput" type="text" placeholder="Search projects..." class="px-3 py-2 border rounded w-64 focus:outline-none focus:ring-2 focus:ring-blue-700">
    </div>
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200" id="projectsTable" data-aos="fade-up" data-aos-delay="0">
            <thead class="bg-blue-900 text-yellow-400">
                <tr>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2 text-left">Price</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Images</th>
                    <th class="px-4 py-2 text-left">Video</th>
                    <th class="px-4 py-2 text-left">Created</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody id="projectsTbody" class="text-blue-900">
                <!-- JS will populate -->
            </tbody>
        </table>
    </div>
    <div class="flex justify-end mt-4" id="pagination"></div>
</main>
<!-- Add/Edit Project Modal -->
<style>
@keyframes modalIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
@keyframes modalOut { from { opacity: 1; transform: scale(1); } to { opacity: 0; transform: scale(0.95); } }
#projectModal .modal-animate-in { animation: modalIn 0.25s cubic-bezier(0.4,0,0.2,1); box-shadow: 0 10px 40px 0 rgba(29,53,87,0.25); border-radius: 1.25rem; }
#projectModal .modal-animate-out { animation: modalOut 0.2s cubic-bezier(0.4,0,0.2,1); }
input.error, select.error { border-color: #dc2626 !important; }
tr.success-highlight { background: #fef9c3 !important; transition: background 1s; }
.save-btn:active { transform: scale(0.97); box-shadow: 0 0 0 4px #fbbf24; }
</style>
<div id="projectModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden" tabindex="-1">
  <div id="modalBox" class="bg-white rounded-xl shadow-2xl w-full max-w-2xl p-8 relative modal-animate-in">
    <button id="closeModal" class="absolute top-3 right-3 text-2xl text-blue-900 hover:text-yellow-400 transition"><i class="fas fa-times"></i></button>
    <h2 id="modalTitle" class="text-2xl font-bold mb-6 text-blue-900 flex items-center"><i class="fas fa-project-diagram mr-2"></i><span>Add Project</span></h2>
    <form id="projectForm" class="space-y-5" enctype="multipart/form-data">
      <input type="hidden" name="id" id="projectId">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="mb-4">
          <label for="projectTitle" class="block text-gray-700 font-semibold mb-1">Title</label>
          <input type="text" name="title" id="projectTitle" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Project Title" required>
          <div class="text-xs text-red-600 mt-1 hidden" id="titleError"></div>
        </div>
        <div class="mb-4">
          <label for="projectPrice" class="block text-gray-700 font-semibold mb-1">Price (AED)</label>
          <input type="number" name="price" id="projectPrice" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Price (AED)" required min="0" step="0.01">
          <div class="text-xs text-red-600 mt-1 hidden" id="priceError"></div>
        </div>
      </div>
      <div class="mb-4">
        <label for="projectDescription" class="block text-gray-700 font-semibold mb-1">Description</label>
        <textarea name="description" id="projectDescription" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Project Description" rows="4" required></textarea>
        <div class="text-xs text-red-600 mt-1 hidden" id="descriptionError"></div>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="mb-4">
          <label for="projectStatus" class="block text-gray-700 font-semibold mb-1">Status</label>
          <select name="status" id="projectStatus" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required>
            <option value="on_project">On Project</option>
            <option value="off_project">Off Project</option>
          </select>
        </div>
        <div class="mb-4">
          <label for="projectVideo" class="block text-gray-700 font-semibold mb-1">Video (Optional)</label>
          <input type="file" name="video" id="projectVideo" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" accept="video/*">
          <small class="text-gray-500">Supported formats: MP4, AVI, MOV, WMV, FLV, WEBM</small>
        </div>
      </div>
      <div class="mb-4">
        <label for="projectImages" class="block text-gray-700 font-semibold mb-1">Project Images</label>
        <input type="file" name="images[]" id="projectImages" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" accept="image/*" multiple>
        <small class="text-gray-500">You can select multiple images. Supported formats: JPG, PNG, GIF, WEBP</small>
        <div class="text-xs text-red-600 mt-1 hidden" id="imagesError"></div>
        <div id="imagePreview" class="flex flex-wrap gap-2 mt-2"></div>
      </div>
      <button type="submit" class="w-full py-2 bg-blue-900 text-yellow-400 font-bold rounded hover:bg-blue-800 transition save-btn relative" aria-label="Save project"><span id="saveBtnText">Save</span><span id="saveBtnSpinner" class="hidden absolute right-4 top-1/2 -translate-y-1/2"><i class="fas fa-spinner fa-spin"></i></span></button>
    </form>
  </div>
</div>
<?php if (!empty($error_message)): ?>
    <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4"><?php echo htmlspecialchars($error_message); ?></div>
<?php endif; ?>
<script>AOS.init();</script>
<script>
let projects = [];
let currentPage = 1;
const pageSize = 5;

function fetchProjects() {
    fetch('../api/projects.php?action=list')
        .then(res => res.json())
        .then(data => {
            projects = data.data || [];
            renderTable();
        });
}

function renderTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    let filtered = projects.filter(p =>
        p.title.toLowerCase().includes(search) ||
        p.description.toLowerCase().includes(search) ||
        String(p.price).includes(search) ||
        p.status.toLowerCase().includes(search)
    );
    const totalPages = Math.ceil(filtered.length / pageSize);
    if (currentPage > totalPages) currentPage = totalPages || 1;
    const start = (currentPage - 1) * pageSize;
    const end = start + pageSize;
    const pageData = filtered.slice(start, end);
    
    document.getElementById('projectsTbody').innerHTML = pageData.map(project => `
        <tr data-row-id="${project.id}" data-aos="fade-up" data-aos-delay="100">
            <td class="px-4 py-2">
                <strong>${project.title}</strong>
                <br><small class="text-gray-500">${project.description.substring(0, 50)}...</small>
            </td>
            <td class="px-4 py-2">AED ${parseFloat(project.price).toLocaleString()}</td>
            <td class="px-4 py-2">
                <span class="status-badge status-${project.status}">
                    ${project.status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}
                </span>
            </td>
            <td class="px-4 py-2">
                <span class="badge bg-blue-500 text-white px-2 py-1 rounded">${project.image_count || 0} images</span>
            </td>
            <td class="px-4 py-2">
                ${project.video ? '<i class="fas fa-video text-green-600"></i>' : '<i class="fas fa-video text-gray-400"></i>'}
            </td>
            <td class="px-4 py-2">${new Date(project.created_at).toLocaleDateString()}</td>
            <td class="px-4 py-2 text-center">
                <button class="text-blue-900 hover:text-yellow-500 mr-2" onclick="openEditModal(${project.id})" aria-label="Edit project" title="Edit"><i class="fas fa-edit"></i></button>
                <button class="text-red-600 hover:text-yellow-500" onclick="deleteProject(${project.id})" aria-label="Delete project" title="Delete"><i class="fas fa-trash"></i></button>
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

// Modal functionality
const projectModal = document.getElementById('projectModal');
const modalBox = document.getElementById('modalBox');
const closeModal = document.getElementById('closeModal');

function showModal() {
    projectModal.classList.remove('hidden');
    modalBox.classList.remove('modal-animate-out');
    modalBox.classList.add('modal-animate-in');
    setTimeout(() => document.getElementById('projectTitle').focus(), 200);
}

function hideModal() {
    modalBox.classList.remove('modal-animate-in');
    modalBox.classList.add('modal-animate-out');
    setTimeout(() => projectModal.classList.add('hidden'), 200);
}

closeModal.onclick = hideModal;
projectModal.onclick = e => { if (e.target === projectModal) hideModal(); };

// Form handling
document.getElementById('addProjectBtn').onclick = () => {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-project-diagram mr-2"></i><span>Add Project</span>';
    document.getElementById('projectForm').reset();
    document.getElementById('projectId').value = '';
    // Set required fields for add mode
    document.getElementById('projectImages').required = true;
    showModal();
};

document.getElementById('projectForm').onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const projectId = document.getElementById('projectId').value;
    
    formData.append('action', projectId ? 'edit' : 'add');
    if (projectId) formData.append('id', projectId);
    
    fetch('../api/projects.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });
            hideModal();
            fetchProjects();
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.error
            });
        }
    });
};

function openEditModal(projectId) {
    fetch(`../api/projects.php?action=get&id=${projectId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const project = Array.isArray(data.data) ? data.data[0] : data.data;
                console.log('Edit Project Data:', project); // Debug log
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-project-diagram mr-2"></i><span>Edit Project</span>';
                document.getElementById('projectId').value = project.id;
                document.getElementById('projectTitle').value = project.title;
                document.getElementById('projectDescription').value = project.description;
                document.getElementById('projectPrice').value = project.price;
                document.getElementById('projectStatus').value = project.status;
                // Set required fields for edit mode (images optional when editing)
                document.getElementById('projectImages').required = false;
                showModal();
            }
        });
}

function deleteProject(projectId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('../api/projects.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'delete',
                    id: projectId
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire(
                        'Deleted!',
                        data.message,
                        'success'
                    );
                    fetchProjects();
                } else {
                    Swal.fire(
                        'Error!',
                        data.error,
                        'error'
                    );
                }
            });
        }
    });
}

// Image preview
document.getElementById('projectImages').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    
    for (let file of this.files) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML += `<img src="${e.target.result}" class="w-20 h-20 object-cover rounded">`;
        };
        reader.readAsDataURL(file);
    }
});

// Initialize
fetchProjects();
</script>
</body>
</html> 





<?php
// Standardized admin authentication
require_once 'auth_admin.php';

require_once '../partials/db.php';
// Fetch dynamic counts
$totalProperties = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$forSale = $pdo->query("SELECT COUNT(*) FROM properties WHERE type='sell'")->fetchColumn();
$forRent = $pdo->query("SELECT COUNT(*) FROM properties WHERE type='rent'")->fetchColumn();
$activeAgents = $pdo->query("SELECT COUNT(*) FROM agents WHERE status='active'")->fetchColumn();
$totalProjects = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$totalDevelopers = $pdo->query("SELECT COUNT(*) FROM developers")->fetchColumn();

// Fetch properties added per month for the current year (all, sell, rent)
$year = date('Y');
$monthlyCounts = array_fill(1, 12, 0);
$monthlySell = array_fill(1, 12, 0);
$monthlyRent = array_fill(1, 12, 0);
$stmt = $pdo->prepare("SELECT MONTH(created_at) as month, COUNT(*) as count FROM properties WHERE YEAR(created_at) = ? GROUP BY MONTH(created_at)");
$stmt->execute([$year]);
while ($row = $stmt->fetch()) {
    $monthlyCounts[(int)$row['month']] = (int)$row['count'];
}
$stmt = $pdo->prepare("SELECT MONTH(created_at) as month, COUNT(*) as count FROM properties WHERE YEAR(created_at) = ? AND type='sell' GROUP BY MONTH(created_at)");
$stmt->execute([$year]);
while ($row = $stmt->fetch()) {
    $monthlySell[(int)$row['month']] = (int)$row['count'];
}
$stmt = $pdo->prepare("SELECT MONTH(created_at) as month, COUNT(*) as count FROM properties WHERE YEAR(created_at) = ? AND type='rent' GROUP BY MONTH(created_at)");
$stmt->execute([$year]);
while ($row = $stmt->fetch()) {
    $monthlyRent[(int)$row['month']] = (int)$row['count'];
}
$monthLabels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

// Top 5 agents by property count
$topAgents = [];
$stmt = $pdo->query("SELECT a.name, COUNT(p.id) as count FROM agents a LEFT JOIN properties p ON p.added_by = a.id AND p.added_role = 'agent' GROUP BY a.id, a.name ORDER BY count DESC LIMIT 5");
while ($row = $stmt->fetch()) {
    $topAgents[] = $row;
}

// Top 5 cities by property count
$topCities = [];
$stmt = $pdo->query("SELECT c.name, COUNT(p.id) as count FROM city c LEFT JOIN properties p ON p.city_id = c.id GROUP BY c.id, c.name ORDER BY count DESC LIMIT 5");
while ($row = $stmt->fetch()) {
    $topCities[] = $row;
}

// Top 5 states by property count
$topStates = [];
$stmt = $pdo->query("SELECT s.name, COUNT(p.id) as count FROM state s LEFT JOIN properties p ON p.state_id = s.id GROUP BY s.id, s.name ORDER BY count DESC LIMIT 5");
while ($row = $stmt->fetch()) {
    $topStates[] = $row;
}

// Properties by status
$statusCounts = [];
$statuses = ['approved', 'pending', 'sold', 'rented'];
foreach ($statuses as $status) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE status = ?");
    $stmt->execute([$status]);
    $statusCounts[$status] = (int)$stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen transition-colors">
    <?php require_once 'sidebar.php'; ?>
    <main class="ml-64 max-w-7xl mx-auto py-8 px-4 dark:bg-gray-900 dark:text-gray-100">
        <h1 class="text-3xl font-bold mb-8 text-blue-900 dark:text-yellow-300 flex items-center">Admin Dashboard
            <span class="ml-4 relative group">
                <i class="fas fa-info-circle text-blue-500 dark:text-yellow-300 cursor-pointer" title="You can download each analytics card/chart as PDF using the button on each card."></i>
                <span class="absolute left-8 top-1/2 -translate-y-1/2 bg-gray-800 text-white text-xs rounded px-2 py-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap z-10">
                    You can download each analytics card/chart as PDF using the button on each card.
                </span>
            </span>
        </h1>
        <div class="grid grid-cols-1 md:grid-cols-6 gap-6 mb-8">
            <div id="total-properties-card" class="bg-white dark:bg-gray-800 rounded shadow p-6 flex flex-col items-center relative" data-aos="fade-up" data-aos-delay="0">
                <span class="text-2xl font-bold text-blue-900 dark:text-yellow-300"><?php echo $totalProperties; ?></span>
                <span class="text-gray-600 dark:text-gray-200">Total Properties</span>
            </div>
            <div id="for-sale-card" class="bg-white dark:bg-gray-800 rounded shadow p-6 flex flex-col items-center relative" data-aos="fade-up" data-aos-delay="100">
                <span class="text-2xl font-bold text-blue-900 dark:text-yellow-300"><?php echo $forSale; ?></span>
                <span class="text-gray-600 dark:text-gray-200">For Sale</span>
            </div>
            <div id="for-rent-card" class="bg-white dark:bg-gray-800 rounded shadow p-6 flex flex-col items-center relative" data-aos="fade-up" data-aos-delay="200">
                <span class="text-2xl font-bold text-blue-900 dark:text-yellow-300"><?php echo $forRent; ?></span>
                <span class="text-gray-600 dark:text-gray-200">For Rent</span>
            </div>
            <div id="total-projects-card" class="bg-white dark:bg-gray-800 rounded shadow p-6 flex flex-col items-center relative" data-aos="fade-up" data-aos-delay="250">
                <span class="text-2xl font-bold text-green-600 dark:text-green-400"><?php echo $totalProjects; ?></span>
                <span class="text-gray-600 dark:text-gray-200">Total Projects</span>
            </div>
            <div id="total-developers-card" class="bg-white dark:bg-gray-800 rounded shadow p-6 flex flex-col items-center relative" data-aos="fade-up" data-aos-delay="275">
                <span class="text-2xl font-bold text-purple-600 dark:text-purple-400"><?php echo $totalDevelopers; ?></span>
                <span class="text-gray-600 dark:text-gray-200">Developers</span>
            </div>
            <div id="active-agents-card" class="bg-white dark:bg-gray-800 rounded shadow p-6 flex flex-col items-center relative" data-aos="fade-up" data-aos-delay="300">
                <span class="text-2xl font-bold text-yellow-500 dark:text-yellow-300"><?php echo $activeAgents; ?></span>
                <span class="text-gray-600 dark:text-gray-200">Active Agents</span>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div id="dashboard-chart-card" class="bg-white dark:bg-gray-800 rounded shadow p-6 relative" data-aos="fade-up" data-aos-delay="0">
                <button onclick="downloadCardPDF('dashboard-chart-card', 'Properties Added Per Month')" class="absolute top-2 right-2 bg-transparent hover:bg-blue-100 dark:hover:bg-gray-700 rounded-full p-2 text-blue-900 dark:text-yellow-300" title="Download PDF"><i class="fas fa-download"></i></button>
                <h2 class="text-xl font-bold mb-4 text-blue-900 dark:text-yellow-300">Properties Added Per Month (<?php echo $year; ?>)</h2>
                <canvas id="dashboardChart" height="100"></canvas>
            </div>
            <div id="agent-pie-card" class="bg-white dark:bg-gray-800 rounded shadow p-6 relative" data-aos="fade-up" data-aos-delay="100">
                <button onclick="downloadCardPDF('agent-pie-card', 'Top 5 Agents by Properties')" class="absolute top-2 right-2 bg-transparent hover:bg-blue-100 dark:hover:bg-gray-700 rounded-full p-2 text-blue-900 dark:text-yellow-300" title="Download PDF"><i class="fas fa-download"></i></button>
                <h2 class="text-xl font-bold mb-4 text-blue-900 dark:text-yellow-300">Top 5 Agents by Properties</h2>
                <canvas id="agentPieChart" height="100"></canvas>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div id="city-pie-card" class="bg-white dark:bg-gray-800 rounded shadow p-6 relative" data-aos="fade-up" data-aos-delay="0">
                <button onclick="downloadCardPDF('city-pie-card', 'Top 5 Cities by Properties')" class="absolute top-2 right-2 bg-transparent hover:bg-blue-100 dark:hover:bg-gray-700 rounded-full p-2 text-blue-900 dark:text-yellow-300" title="Download PDF"><i class="fas fa-download"></i></button>
                <h2 class="text-xl font-bold mb-4 text-blue-900 dark:text-yellow-300">Top 5 Cities by Properties</h2>
                <canvas id="cityPieChart" height="100"></canvas>
            </div>
            <div id="state-pie-card" class="bg-white dark:bg-gray-800 rounded shadow p-6 relative" data-aos="fade-up" data-aos-delay="100">
                <button onclick="downloadCardPDF('state-pie-card', 'Top 5 States by Properties')" class="absolute top-2 right-2 bg-transparent hover:bg-blue-100 dark:hover:bg-gray-700 rounded-full p-2 text-blue-900 dark:text-yellow-300" title="Download PDF"><i class="fas fa-download"></i></button>
                <h2 class="text-xl font-bold mb-4 text-blue-900 dark:text-yellow-300">Top 5 States by Properties</h2>
                <canvas id="statePieChart" height="100"></canvas>
            </div>
            <div id="status-doughnut-card" class="bg-white dark:bg-gray-800 rounded shadow p-6 relative" data-aos="fade-up" data-aos-delay="200">
                <button onclick="downloadCardPDF('status-doughnut-card', 'Properties by Status')" class="absolute top-2 right-2 bg-transparent hover:bg-blue-100 dark:hover:bg-gray-700 rounded-full p-2 text-blue-900 dark:text-yellow-300" title="Download PDF"><i class="fas fa-download"></i></button>
                <h2 class="text-xl font-bold mb-4 text-blue-900 dark:text-yellow-300">Properties by Status</h2>
                <canvas id="statusDoughnutChart" height="100"></canvas>
            </div>
        </div>
    </main>
    <script>
    // Chart.js dynamic data
    const monthLabels = <?php echo json_encode($monthLabels); ?>;
    const monthlyCounts = <?php echo json_encode(array_values($monthlyCounts)); ?>;
    const monthlySell = <?php echo json_encode(array_values($monthlySell)); ?>;
    const monthlyRent = <?php echo json_encode(array_values($monthlyRent)); ?>;
    const ctx = document.getElementById('dashboardChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: monthLabels,
            datasets: [
                {
                    label: 'All',
                    data: monthlyCounts,
                    backgroundColor: '#1D3557',
                },
                {
                    label: 'Sell',
                    data: monthlySell,
                    backgroundColor: '#F59E42',
                },
                {
                    label: 'Rent',
                    data: monthlyRent,
                    backgroundColor: '#1D4ED8',
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            }
        }
    });
    // Agent pie chart
    const agentPieLabels = <?php echo json_encode(array_column($topAgents, 'name')); ?>;
    const agentPieData = <?php echo json_encode(array_map('intval', array_column($topAgents, 'count'))); ?>;
    const agentPieColors = ['#1D3557', '#F59E42', '#1D4ED8', '#FFD700', '#2B2D42'];
    const agentPieCtx = document.getElementById('agentPieChart').getContext('2d');
    new Chart(agentPieCtx, {
        type: 'pie',
        data: {
            labels: agentPieLabels,
            datasets: [{
                data: agentPieData,
                backgroundColor: agentPieColors,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            }
        }
    });
    // City pie chart
    const cityPieLabels = <?php echo json_encode(array_column($topCities, 'name')); ?>;
    const cityPieData = <?php echo json_encode(array_map('intval', array_column($topCities, 'count'))); ?>;
    const cityPieColors = ['#1D3557', '#F59E42', '#1D4ED8', '#FFD700', '#2B2D42'];
    const cityPieCtx = document.getElementById('cityPieChart').getContext('2d');
    new Chart(cityPieCtx, {
        type: 'pie',
        data: {
            labels: cityPieLabels,
            datasets: [{
                data: cityPieData,
                backgroundColor: cityPieColors,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            }
        }
    });
    // State pie chart
    const statePieLabels = <?php echo json_encode(array_column($topStates, 'name')); ?>;
    const statePieData = <?php echo json_encode(array_map('intval', array_column($topStates, 'count'))); ?>;
    const statePieColors = ['#1D3557', '#F59E42', '#1D4ED8', '#FFD700', '#2B2D42'];
    const statePieCtx = document.getElementById('statePieChart').getContext('2d');
    new Chart(statePieCtx, {
        type: 'pie',
        data: {
            labels: statePieLabels,
            datasets: [{
                data: statePieData,
                backgroundColor: statePieColors,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            }
        }
    });
    // Status doughnut chart
    const statusLabels = <?php echo json_encode(array_keys($statusCounts)); ?>;
    const statusData = <?php echo json_encode(array_values($statusCounts)); ?>;
    const statusColors = ['#1D3557', '#F59E42', '#1D4ED8', '#FFD700'];
    const statusCtx = document.getElementById('statusDoughnutChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusData,
                backgroundColor: statusColors,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            }
        }
    });
    function downloadCardPDF(cardId, title) {
        const card = document.getElementById(cardId);
        const btn = card.querySelector('button');
        const icon = btn.querySelector('i');
        // Animate icon to spinner
        icon.classList.remove('fa-download');
        icon.classList.add('fa-spinner', 'fa-spin');
        html2canvas(card, { scale: 2, useCORS: true }).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            // Calculate PDF size based on canvas
            const pdfWidth = canvas.width / 4;
            const pdfHeight = canvas.height / 4;
            const pdf = new window.jspdf.jsPDF({
                orientation: pdfWidth > pdfHeight ? 'l' : 'p',
                unit: 'mm',
                format: [pdfWidth, pdfHeight]
            });
            pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
            pdf.save(`${title}.pdf`);
            // Animate to check icon
            icon.classList.remove('fa-spinner', 'fa-spin');
            icon.classList.add('fa-check', 'fa-bounce');
            Swal.fire({
                icon: 'success',
                title: 'Downloaded!',
                text: `${title} card has been saved as PDF.`,
                timer: 1500,
                showConfirmButton: false
            });
            setTimeout(() => {
                icon.classList.remove('fa-check', 'fa-bounce');
                icon.classList.add('fa-download');
            }, 1000);
        });
    }
    </script>
    <script>AOS.init();</script>
</body>
</html> 





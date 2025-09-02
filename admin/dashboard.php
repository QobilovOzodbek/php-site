<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/db.php';
$pageTitle = "Dashboard";

// Statistikalar
$tot = $conn->query("SELECT COUNT(*) c FROM shartnomalar")->fetch_assoc()['c'] ?? 0;
$today = $conn->query("SELECT COUNT(*) c FROM shartnomalar WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'] ?? 0;

// Oxirgi 7 kun bo'yicha guruhlash (Chart)
$labels = $data = [];
$q = $conn->query("
  SELECT DATE(created_at) d, COUNT(*) c
  FROM shartnomalar
  WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
  GROUP BY DATE(created_at)
  ORDER BY d
");
$map = [];
while ($r = $q->fetch_assoc())
    $map[$r['d']] = (int) $r['c'];
for ($i = 6; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("-$i day"));
    $labels[] = $day;
    $data[] = $map[$day] ?? 0;
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<div class="container">
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Jami shartnomalar</div>
                        <div class="h5 mb-0 fw-bold text-gray-800"><?= (int) $tot ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-database fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-left-success shadow h-100">
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Bugun qo'shildi</div>
                        <div class="h5 mb-0 fw-bold text-gray-800"><?= (int) $today ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-calendar-day fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mt-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Oxirgi 7 kun: shartnoma soni</h6>
        </div>
        <div class="card-body"><canvas id="contractsChart" height="80"></canvas></div>
    </div>
</div>
<script>
    const ctx = document.getElementById('contractsChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Shartnomalar',
                data: <?= json_encode($data) ?>,
                tension: .3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
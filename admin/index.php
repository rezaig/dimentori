<?php
require __DIR__ . '/bootstrap.php';
requireAdmin();
$active = 'index.php';
$title = 'Dashboard';
$daily = ($_GET['period'] ?? '') === 'day';
$labels = $daily ? ['1 Des', '2 Des', '3 Des', '4 Des', '5 Des', '6 Des', '7 Des'] : ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$users = $daily ? [21, 28, 24, 37, 31, 42, 35] : [106, 132, 125, 174, 190, 218];
$purchases = $daily ? [7, 12, 9, 15, 11, 19, 16] : [35, 48, 45, 62, 78, 89];
require __DIR__ . '/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div><h1>Dashboard</h1><p class="admin-muted mb-0">Aktivitas pendaftaran dan pembelian · Data demo 2026</p></div>
  <nav class="btn-group" aria-label="Periode dashboard">
    <a href="?period=day" class="btn <?= $daily ? 'admin-primary' : 'btn-outline-light' ?>" <?= $daily ? 'aria-current="page"' : '' ?>>Harian</a>
    <a href="?period=month" class="btn <?= !$daily ? 'admin-primary' : 'btn-outline-light' ?>" <?= !$daily ? 'aria-current="page"' : '' ?>>Bulanan</a>
  </nav>
</div>
<div class="row g-3 mb-4">
  <?php foreach (['Pengguna terdaftar' => $users, 'Kursus dibeli' => $purchases] as $label => $values): ?>
    <div class="col-sm-6"><section class="admin-panel h-100">
      <h2 class="h6 admin-muted"><?= e($label) ?></h2>
      <p class="display-5 mb-1"><?= array_sum($values) ?></p>
      <p class="mb-0 admin-muted"><?= $daily ? '1–7 Desember' : 'Juli–Desember' ?> 2026</p>
    </section></div>
  <?php endforeach; ?>
</div>
<section class="admin-panel">
  <h2 class="h5 mb-3">Tren aktivitas</h2>
  <div class="chart-frame" hidden><canvas id="activity-chart" aria-label="Grafik pendaftaran dan pembelian" role="img"></canvas></div>
  <details id="activity-data" open class="mt-3">
    <summary>Lihat angka per periode</summary>
    <div class="table-responsive mt-2"><table class="table table-dark mb-0">
      <thead><tr><th>Periode</th><th>Pengguna terdaftar</th><th>Kursus dibeli</th></tr></thead>
      <tbody>
        <?php foreach ($labels as $i => $label): ?>
          <tr><th scope="row"><?= e($label) ?></th><td><?= $users[$i] ?></td><td><?= $purchases[$i] ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  </details>
</section>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>
<script>
  if (window.Chart) {
    const canvas = document.getElementById('activity-chart');
    canvas.parentElement.hidden = false;
    new Chart(canvas, {
      type: 'line',
      data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [
          {label: 'Pengguna terdaftar', data: <?= json_encode($users) ?>, borderColor: '#ef8fd0', backgroundColor: '#ef8fd0', tension: 0.3},
          {label: 'Kursus dibeli', data: <?= json_encode($purchases) ?>, borderColor: '#fcea3f', backgroundColor: '#fcea3f', tension: 0.3}
        ]
      },
      options: {
        color: '#eee4ef',
        maintainAspectRatio: false,
        interaction: {mode: 'index', intersect: false},
        scales: {
          x: {ticks: {color: '#d8c8da'}, grid: {display: false}},
          y: {beginAtZero: true, ticks: {color: '#d8c8da', precision: 0}, grid: {color: '#49364d'}}
        }
      }
    });
    document.getElementById('activity-data').open = false;
  }
</script>
<?php require __DIR__ . '/footer.php'; ?>

<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Activity Reports</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>body{background:#f0f2f5}.sidebar{background:#1e3c72;min-height:100vh;color:#fff;padding:20px}.sidebar .nav-link{color:#fff}.main-content{padding:40px}.card{border:0;border-radius:15px;box-shadow:0 4px 12px rgba(0,0,0,.05);margin-bottom:20px}.stat{color:#fff;border-radius:12px;padding:20px}.stat1{background:#1e3c72}.stat2{background:#11998e}.stat3{background:#f09819}.stat4{background:#6a11cb}@media print{.sidebar,.print-btn{display:none}.main-content{padding:0}}</style></head><body>
<div class="container-fluid"><div class="row"><aside class="col-md-2 sidebar d-none d-md-block"><h3 class="text-center">💪 Fitness</h3><?php require __DIR__.'/sidebar.php'; ?></aside>
<main class="col-md-10 main-content">
<div class="d-flex justify-content-between mb-4"><h2>Activity Reports</h2><button class="btn btn-dark print-btn" onclick="window.print()">Print Report</button></div>
<?php
$burned = array_sum(array_column($activities,'calories_burned'));
$consumed = array_sum(array_column($nutritionList,'calories_consumed'));
$duration = array_sum(array_column($activities,'duration_minutes'));
$burnedByDate = [];
$consumedByDate = [];
$activityTypes = [];
foreach ($activities as $activity) {
    $date = (string) $activity['activity_date'];
    $burnedByDate[$date] = ($burnedByDate[$date] ?? 0) + (int) $activity['calories_burned'];
    $type = (string) $activity['activity_type'];
    $activityTypes[$type] = ($activityTypes[$type] ?? 0) + 1;
}
foreach ($nutritionList as $nutrition) {
    $date = (string) $nutrition['log_date'];
    $consumedByDate[$date] = ($consumedByDate[$date] ?? 0) + (int) $nutrition['calories_consumed'];
}
$chartDates = array_unique(array_merge(array_keys($burnedByDate), array_keys($consumedByDate)));
sort($chartDates);
$goalPercentages = array_map(static function ($goal) {
    return (float) $goal['target_value'] > 0
        ? min(100, (float) $goal['current_value'] / (float) $goal['target_value'] * 100)
        : 0;
}, $goals);
$averageGoalProgress = $goalPercentages ? array_sum($goalPercentages) / count($goalPercentages) : 0;
$chartFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT;
?>
<div class="card p-4"><h4><?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></h4><p class="text-muted mb-0"><?= htmlspecialchars($user['email']) ?> | Joined: <?= htmlspecialchars(substr((string)($user['created_at'] ?? ''),0,7)) ?></p></div>
<div class="row g-3 mb-4">
<div class="col-md-3"><div class="stat stat1"><small>Calories Burned</small><h3><?= number_format((int)$burned) ?> kcal</h3></div></div>
<div class="col-md-3"><div class="stat stat3"><small>Calories Consumed</small><h3><?= number_format((int)$consumed) ?> kcal</h3></div></div>
<div class="col-md-3"><div class="stat stat2"><small>Workouts</small><h3><?= count($activities) ?> sessions</h3></div></div>
<div class="col-md-3"><div class="stat stat4"><small>Net Balance</small><h3><?= number_format((int)$consumed-(int)$burned) ?> kcal</h3></div></div>
</div>
<div class="row">
<div class="col-lg-8"><div class="card p-4"><h4>Calories by date</h4><div style="height:320px"><canvas id="calorieChart"></canvas></div></div></div>
<div class="col-lg-4"><div class="card p-4"><h4>Workout distribution</h4><div style="height:280px"><canvas id="typeChart"></canvas></div></div>
<div class="card p-4 text-center"><h4>Challenge performance</h4><div class="display-5 fw-bold text-primary"><?= (int)$averageGoalProgress ?>%</div><p class="text-muted">Average progress across your goals</p><div class="progress"><div class="progress-bar progress-bar-striped" style="width:<?= $averageGoalProgress ?>%"></div></div></div></div>
</div>
<div class="row"><div class="col-md-8"><div class="card p-4"><h4>Goal Progress</h4><table class="table"><thead><tr><th>Goal</th><th>Target</th><th>Progress</th><th>Deadline</th><th>Status</th></tr></thead><tbody>
<?php foreach($goals as $g): $pct=(float)$g['target_value']>0?min(100,(float)$g['current_value']/(float)$g['target_value']*100):0; ?>
<tr><td><?= htmlspecialchars($g['title']) ?></td><td><?= htmlspecialchars((string)$g['target_value']) ?></td><td><div class="progress"><div class="progress-bar" style="width:<?= $pct ?>%"></div></div><?= round($pct) ?>%</td><td><?= htmlspecialchars((string)$g['deadline']) ?></td><td><?= htmlspecialchars($g['status']) ?></td></tr>
<?php endforeach; if(!$goals): ?><tr><td colspan="5" class="text-center text-muted">No goals found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="col-md-4"><div class="card p-4"><h4>Summary</h4><p>Total workout duration: <strong><?= number_format((int)$duration) ?> minutes</strong></p><p>Nutrition logs: <strong><?= count($nutritionList) ?></strong></p><p>Goals: <strong><?= count($goals) ?></strong></p></div></div></div>
</main></div></div>
<script>
const chartDates = <?= json_encode($chartDates, $chartFlags) ?>;
new Chart(document.getElementById('calorieChart'), {
    type: 'bar',
    data: {
        labels: chartDates,
        datasets: [
            {label: 'Calories burned', data: <?= json_encode(array_map(static fn ($date) => $burnedByDate[$date] ?? 0, $chartDates), $chartFlags) ?>, backgroundColor: 'rgba(30,60,114,.75)'},
            {label: 'Calories consumed', data: <?= json_encode(array_map(static fn ($date) => $consumedByDate[$date] ?? 0, $chartDates), $chartFlags) ?>, backgroundColor: 'rgba(240,152,25,.75)'}
        ]
    },
    options: {responsive: true, maintainAspectRatio: false, scales: {y: {beginAtZero: true}}}
});
new Chart(document.getElementById('typeChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_keys($activityTypes), $chartFlags) ?>,
        datasets: [{data: <?= json_encode(array_values($activityTypes), $chartFlags) ?>, backgroundColor: ['#1e3c72','#11998e','#f09819','#6a11cb','#e74c3c','#34495e']}]
    },
    options: {responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'bottom'}}}
});
</script>
</body></html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Fitness Challenge Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body{background:#f8f9fa}.sidebar{background:#1e3c72;min-height:100vh;color:#fff;padding:20px}
        .sidebar .nav-link{color:rgba(255,255,255,.75);border-radius:8px;margin:4px}.sidebar .nav-link.active{background:rgba(255,255,255,.12);color:#fff;border-left:4px solid #00d2ff}
        .main-content{padding:30px}.card{border:0;border-radius:15px;box-shadow:0 4px 12px rgba(0,0,0,.05)}
        .profile-avatar{width:48px;height:48px;object-fit:cover;border-radius:50%;border:2px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.18)}
        .profile-header{display:flex;flex-direction:column;align-items:center}.profile-username{font-size:.78rem;font-weight:600;line-height:1;margin-top:5px}
        .stat-card{background:linear-gradient(45deg,#1e3c72,#2a5298);color:#fff}.badge-completed{background:#198754}.badge-in_progress{background:#0dcaf0}.badge-pending{background:#ffc107;color:#000}.badge-overdue{background:#dc3545}
    </style>
</head>
<body>
<div class="container-fluid"><div class="row">
    <aside class="col-md-2 sidebar d-none d-md-block"><h3 class="text-center mb-4">💪 Fitness</h3><?php require __DIR__ . '/sidebar.php'; ?></aside>
    <main class="col-md-10 main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Welcome, <?= htmlspecialchars($user['full_name'] ?? $user['username']) ?>!</h2>
            <div class="d-flex align-items-center gap-2">
                <?php if (!empty($user['profile_photo'])): ?>
                    <div class="profile-header">
                        <img class="profile-avatar" src="<?= htmlspecialchars($user['profile_photo']) ?>" alt="Profile photo">
                        <div class="profile-username"><?= htmlspecialchars($user['username']) ?></div>
                    </div>
                <?php endif; ?>
                <?php if ($section === '' || $section === 'goals'): ?>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#goalModal">Add Goal</button>
                <?php endif; ?>
                <?php if ($section === '' || $section === 'activities'): ?>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#activityModal">Log Activity</button>
                <?php endif; ?>
                <?php if ($section === '' || $section === 'nutrition'): ?>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#nutritionModal">Log Nutrition</button>
                <?php endif; ?>
            </div>
        </div>
        <?php if (!empty($flash)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($flash) ?></div>
        <?php endif; ?>
        <?php
            $burned = array_sum(array_column($activities, 'calories_burned'));
            $today = date('Y-m-d');
            $todayCount = count(array_filter($activities, fn($a) => $a['activity_date'] === $today));
            $activeGoals = count(array_filter($goals, fn($g) => $g['status'] !== 'COMPLETED'));
        ?>
        <?php if ($section === ''): ?>
        <div class="row mb-4">
            <div class="col-md-4"><div class="card stat-card p-4"><h5>Active Goals</h5><h2><?= $activeGoals ?></h2></div></div>
            <div class="col-md-4"><div class="card p-4"><h5>Activities Today</h5><h2 class="text-primary"><?= $todayCount ?></h2></div></div>
            <div class="col-md-4"><div class="card p-4"><h5>Calories Burned</h5><h2 class="text-success"><?= number_format((int)$burned) ?></h2></div></div>
        </div>
        <?php endif; ?>
        <?php if ($section === '' || $section === 'goals'): ?>
        <div class="card p-4 mb-4" id="goals">
            <h4>My Fitness Goals</h4>
            <div class="table-responsive"><table class="table">
                <thead><tr><th>Goal</th><th>Target</th><th>Progress</th><th>Start Date</th><th>Deadline</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (!$goals): ?><tr><td colspan="6" class="text-center text-muted">No goals found.</td></tr><?php endif; ?>
                <?php foreach ($goals as $g):
                    $pct = (float)$g['target_value'] > 0 ? min(100, (float)$g['current_value'] / (float)$g['target_value'] * 100) : 0;
                ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($g['title']) ?></strong></td><td><?= htmlspecialchars((string)$g['target_value']) ?></td>
                        <td><div class="progress"><div class="progress-bar" style="width:<?= $pct ?>%"></div></div><small><?= round($pct) ?>%</small></td>
                        <td><?= !empty($g['startdate']) ? htmlspecialchars((string)$g['startdate']) : 'Not set' ?></td><td><?= htmlspecialchars((string)$g['deadline']) ?></td>
                        <td><span class="badge badge-<?= strtolower($g['status']) ?>"><?= htmlspecialchars(str_replace('_',' ', $g['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        </div>
        <?php endif; ?>
        <?php if ($section === '' || $section === 'activities'): ?>
        <div class="<?= $section === '' ? 'row' : '' ?>" id="activities">
            <div class="<?= $section === '' ? 'col-md-6' : 'col-12' ?>">
                <div class="card p-4 mb-4">
                    <h4>My Activities</h4>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Activity</th><th>Date</th><th>Duration</th><th>Calories Burned</th></tr></thead>
                            <tbody>
                            <?php if (!$activities): ?>
                                <tr><td colspan="4" class="text-center text-muted">No activities found.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($activities as $a): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($a['activity_type']) ?></strong></td>
                                    <td><?= htmlspecialchars($a['activity_date']) ?></td>
                                    <td><?= (int) $a['duration_minutes'] ?> mins</td>
                                    <td><?= (int) $a['calories_burned'] ?> kcal</td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php if ($section === ''): ?>
            <div class="col-md-6" id="nutrition">
                <div class="card p-4 mb-4">
                    <h4>My Nutrition</h4>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Food Item</th><th>Date</th><th>Calories</th></tr></thead>
                            <tbody>
                            <?php if (!$nutritionList): ?>
                                <tr><td colspan="3" class="text-center text-muted">No nutrition records found.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($nutritionList as $n): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($n['food_item']) ?></strong></td>
                                    <td><?= htmlspecialchars($n['log_date']) ?></td>
                                    <td><?= (int) $n['calories_consumed'] ?> kcal</td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php if ($section === 'nutrition'): ?>
        <div id="nutrition">
            <div class="card p-4 mb-4">
                <h4>My Nutrition</h4>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Food Item</th><th>Date</th><th>Calories</th></tr></thead>
                        <tbody>
                        <?php if (!$nutritionList): ?>
                            <tr><td colspan="3" class="text-center text-muted">No nutrition records found.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($nutritionList as $n): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($n['food_item']) ?></strong></td>
                                <td><?= htmlspecialchars($n['log_date']) ?></td>
                                <td><?= (int) $n['calories_consumed'] ?> kcal</td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>
</div></div>

<div class="modal fade" id="goalModal"><div class="modal-dialog"><form class="modal-content" method="post" action="index.php?route=goal">
    <div class="modal-header"><h5>Add Goal</h5></div><div class="modal-body">
        <input type="hidden" name="action" value="add">
        <div class="mb-2"><label>Title</label><input class="form-control" name="title" required></div>
        <div class="mb-2"><label>Description</label><textarea class="form-control" name="description"></textarea></div>
        <div class="mb-2"><label>Target</label><input type="number" step=".01" class="form-control" name="target" required></div>
        <div class="row"><div class="col"><label>Start Date</label><input type="date" class="form-control" name="startDate" required></div><div class="col"><label>Deadline</label><input type="date" class="form-control" name="deadline" required></div></div>
    </div><div class="modal-footer"><button class="btn btn-primary">Save</button></div>
</form></div></div>
<div class="modal fade" id="activityModal"><div class="modal-dialog"><form class="modal-content" method="post" action="index.php?route=activity">
    <div class="modal-header"><h5>Log Activity</h5></div><div class="modal-body"><input type="hidden" name="action" value="add">
        <div class="mb-2"><label>Type</label><input class="form-control" name="type" required></div>
        <div class="mb-2"><label>Duration (minutes)</label><input type="number" class="form-control" name="duration" required></div>
        <div class="mb-2"><label>Calories Burned</label><input type="number" class="form-control" name="calories" required></div>
        <div><label>Date</label><input type="date" class="form-control" name="date" value="<?= date('Y-m-d') ?>" required></div>
    </div><div class="modal-footer"><button class="btn btn-success">Save</button></div>
</form></div></div>
<div class="modal fade" id="nutritionModal"><div class="modal-dialog"><form class="modal-content" method="post" action="index.php?route=nutrition">
    <div class="modal-header"><h5>Log Nutrition</h5></div><div class="modal-body"><input type="hidden" name="action" value="add">
        <div class="mb-2"><label>Food Item</label><input class="form-control" name="food" required></div>
        <div class="mb-2"><label>Calories</label><input type="number" class="form-control" name="calories" required></div>
        <div><label>Date</label><input type="date" class="form-control" name="date" value="<?= date('Y-m-d') ?>" required></div>
    </div><div class="modal-footer"><button class="btn btn-warning">Save</button></div>
</form></div></div>
</body></html>

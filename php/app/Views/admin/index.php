<?php
$base = 'index.php?route=' . rawurlencode($route);
$h = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$userOptions = static function (array $users, ?int $selected = null) use ($h): void {
    foreach ($users as $optionUser) {
        $id = (int) $optionUser['user_id'];
        echo '<option value="' . $id . '"' . ($selected === $id ? ' selected' : '') . '>'
            . $h($optionUser['username']) . '</option>';
    }
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $h(ucfirst($view)) ?> - Fitness Challenge Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f5f7fb}.sidebar{background:#1e3c72;min-height:100vh;color:#fff;padding:22px}
        .sidebar .nav-link{color:rgba(255,255,255,.82);border-radius:8px;margin:4px 0}
        .sidebar .nav-link.active,.sidebar .nav-link:hover{background:rgba(255,255,255,.14);color:#fff}
        .main-content{padding:30px}.card{border:0;border-radius:14px;box-shadow:0 4px 14px rgba(0,0,0,.06)}
        .profile-avatar{width:48px;height:48px;object-fit:cover;border-radius:50%;border:2px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.18)}
        .profile-header{display:flex;flex-direction:column;align-items:center}.profile-username{font-size:.78rem;font-weight:600;line-height:1;margin-top:5px}
        .table input,.table select{min-width:100px}.table .wide{min-width:160px}.actions{min-width:160px}
        @media(max-width:767px){.main-content{padding:16px}.sidebar{min-height:auto}}
    </style>
</head>
<body>
<div class="container-fluid"><div class="row">
    <aside class="col-md-2 sidebar">
        <h4 class="text-center mb-4">FITNESS <?= strtoupper($h($user['role'])) ?></h4>
        <nav class="nav flex-column">
            <?php foreach (['dashboard'=>'Dashboard','users'=>'Users','goals'=>'Goals','activities'=>'Activities','nutrition'=>'Nutrition','settings'=>'Settings'] as $key=>$label): ?>
                <a class="nav-link <?= $view === $key ? 'active' : '' ?>" href="<?= $h($base . '&view=' . $key) ?>"><?= $h($label) ?></a>
            <?php endforeach; ?>
            <a class="nav-link text-warning mt-3" href="index.php?route=logout">Logout</a>
        </nav>
    </aside>
    <main class="col-md-10 main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0"><?= $h(ucfirst($view)) ?></h2>
            <div class="d-flex align-items-center gap-2">
                <?php if (!empty($user['profile_photo'])): ?>
                    <div class="profile-header">
                        <img class="profile-avatar" src="<?= $h($user['profile_photo']) ?>" alt="Profile photo">
                        <div class="profile-username"><?= $h($user['username']) ?></div>
                    </div>
                <?php endif; ?>
                <span class="badge bg-primary"><?= $h($user['role']) ?></span>
            </div>
        </div>
        <?php if ($flash): ?>
            <div class="alert alert-<?= $h($flash['type']) ?>"><?= $h($flash['message']) ?></div>
        <?php endif; ?>

        <?php if ($view === 'dashboard'): ?>
            <div class="row g-3 mb-4">
                <?php foreach (['Users'=>$totalUsers,'Goals'=>$totalGoals,'Activities'=>$totalActivities,'Nutrition Logs'=>$totalNutrition] as $label=>$count): ?>
                    <div class="col-sm-6 col-xl-3"><div class="card p-4"><span class="text-muted"><?= $h($label) ?></span><strong class="display-6"><?= (int)$count ?></strong></div></div>
                <?php endforeach; ?>
            </div>
            <div class="card p-4 mb-4">
                <h4>Goals, activities and nutrition overview</h4>
                <p class="text-muted">Total records currently stored for each category.</p>
                <div style="height:320px"><canvas id="adminOverviewChart"></canvas></div>
            </div>
            <div class="card p-4">
                <h4>Management shortcuts</h4>
                <p class="text-muted">Choose an area to view and manage its records.</p>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach (['users'=>'Manage users','goals'=>'Manage goals','activities'=>'Manage activities','nutrition'=>'Manage nutrition','settings'=>'Account settings'] as $key=>$label): ?>
                        <a class="btn btn-outline-primary" href="<?= $h($base . '&view=' . $key) ?>"><?= $h($label) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php elseif ($view === 'users'): ?>
            <?php if ($user['role'] === 'ADMIN'): ?>
            <div class="card p-4 mb-4">
                <h4>Add user</h4>
                <form method="post" action="<?= $h($base) ?>" class="row g-2">
                    <input type="hidden" name="action" value="addUser"><input type="hidden" name="redirectView" value="users">
                    <div class="col-md-3"><input class="form-control" name="username" placeholder="Username" required></div>
                    <div class="col-md-3"><input class="form-control" name="fullName" placeholder="Full name" required></div>
                    <div class="col-md-3"><input type="email" class="form-control" name="email" placeholder="Email" required></div>
                    <div class="col-md-3"><input type="password" class="form-control" name="password" placeholder="Password (8+ chars)" minlength="8" required></div>
                    <?php if ($user['role'] === 'ADMIN'): ?>
                        <div class="col-md-3"><select class="form-select" name="role"><option>USER</option><option>MANAGER</option><option>ADMIN</option></select></div>
                    <?php else: ?><input type="hidden" name="role" value="USER"><?php endif; ?>
                    <div class="col-md-2"><input type="number" min="0" class="form-control" name="age" placeholder="Age"></div>
                    <div class="col-md-2"><input type="number" min="0" step=".01" class="form-control" name="weight" placeholder="Weight kg"></div>
                    <div class="col-md-2"><input type="number" min="0" step=".01" class="form-control" name="height" placeholder="Height cm"></div>
                    <div class="col-md-3"><button class="btn btn-primary">Add user</button></div>
                </form>
            </div>
            <?php endif; ?>
            <div class="card p-3"><div class="table-responsive"><table class="table align-middle">
                <thead><tr><th>ID</th><th>Username</th><th>Name</th><th>Email</th><th>Role</th><th>Age</th><th>Weight</th><th>Height</th><th>Actions</th></tr></thead><tbody>
                <?php foreach ($users as $row): $id=(int)$row['user_id']; $canEditUser=$user['role']==='ADMIN' || $row['role']==='USER'; ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= $h($row['username']) ?></td>
                        <td><?= $h($row['full_name']) ?></td>
                        <td><?= $h($row['email']) ?></td>
                        <td><span class="badge bg-secondary"><?= $h($row['role']) ?></span></td>
                        <td><?= $h($row['age']) ?></td>
                        <td><?= $h($row['weight_kg']) ?></td>
                        <td><?= $h($row['height_cm']) ?></td>
                        <td class="actions">
                            <?php if ($canEditUser): ?>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#userEditModal"
                                    data-id="<?= $id ?>" data-username="<?= $h($row['username']) ?>"
                                    data-full-name="<?= $h($row['full_name']) ?>" data-email="<?= $h($row['email']) ?>"
                                    data-role="<?= $h($row['role']) ?>" data-age="<?= $h($row['age']) ?>"
                                    data-weight="<?= $h($row['weight_kg']) ?>" data-height="<?= $h($row['height_cm']) ?>">
                                    Edit / Update
                                </button>
                            <?php endif; ?>
                            <?php if ((int)$row['user_id'] !== (int)$user['user_id'] && ($user['role']==='ADMIN' || $row['role']==='USER')): ?>
                                <form method="post" action="<?= $h($base) ?>" class="d-inline" onsubmit="return confirm('Delete this user and their records?')">
                                    <input type="hidden" name="action" value="deleteUser"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="redirectView" value="users">
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody></table></div></div>

        <?php elseif ($view === 'goals'): ?>
            <div class="card p-4 mb-4"><h4>Add goal</h4><form method="post" action="<?= $h($base) ?>" class="row g-2">
                <input type="hidden" name="action" value="addGoal"><input type="hidden" name="redirectView" value="goals">
                <div class="col-md-2"><select class="form-select" name="userId" required><option value="">User</option><?php $userOptions($users); ?></select></div>
                <div class="col-md-2"><input class="form-control" name="title" placeholder="Title" required></div>
                <div class="col-md-2"><input class="form-control" name="description" placeholder="Description"></div>
                <div class="col-md-2"><input type="number" min=".01" step=".01" class="form-control" name="targetValue" placeholder="Target" required></div>
                <div class="col-md-2"><input type="date" class="form-control" name="startDate" required></div>
                <div class="col-md-2"><input type="date" class="form-control" name="deadline" required></div>
                <div class="col-12"><button class="btn btn-primary">Add goal</button></div>
            </form></div>
            <div class="card p-3"><div class="table-responsive"><table class="table align-middle">
                <thead><tr><th>ID</th><th>User</th><th>Title</th><th>Description</th><th>Target</th><th>Start</th><th>Deadline</th><th>Status</th><th>Actions</th></tr></thead><tbody>
                <?php foreach ($goals as $row): $id=(int)$row['goal_id']; ?>
                    <tr><td><?= $id ?></td><td><?= $h($row['username']) ?></td>
                        <td><?= $h($row['title']) ?></td>
                        <td><?= $h($row['description']) ?></td>
                        <td><?= $h($row['target_value']) ?></td>
                        <td><?= $h($row['startdate']) ?></td>
                        <td><?= $h($row['deadline']) ?></td>
                        <td><span class="badge bg-secondary"><?= $h($row['status']) ?></span></td>
                        <td class="actions">
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#goalEditModal"
                                data-id="<?= $id ?>" data-title="<?= $h($row['title']) ?>"
                                data-description="<?= $h($row['description']) ?>" data-target-value="<?= $h($row['target_value']) ?>"
                                data-start-date="<?= $h($row['startdate']) ?>" data-deadline="<?= $h($row['deadline']) ?>"
                                data-status="<?= $h($row['status']) ?>">Edit / Update</button>
                            <form method="post" action="<?= $h($base) ?>" class="d-inline" onsubmit="return confirm('Delete this goal?')"><input type="hidden" name="action" value="deleteGoal"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="redirectView" value="goals"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
                        </td></tr>
                <?php endforeach; ?>
                </tbody></table></div></div>

        <?php elseif ($view === 'activities'): ?>
            <div class="card p-4 mb-4"><h4>Add activity</h4><form method="post" action="<?= $h($base) ?>" class="row g-2">
                <input type="hidden" name="action" value="addActivity"><input type="hidden" name="redirectView" value="activities">
                <div class="col-md-2"><select class="form-select" name="userId" required><option value="">User</option><?php $userOptions($users); ?></select></div>
                <div class="col-md-2"><input class="form-control" name="activityType" placeholder="Activity" required></div>
                <div class="col-md-2"><input type="number" min="0" class="form-control" name="durationMinutes" placeholder="Minutes" required></div>
                <div class="col-md-2"><input type="number" min="0" class="form-control" name="caloriesBurned" placeholder="Calories" required></div>
                <div class="col-md-2"><input type="date" class="form-control" name="activityDate" required></div>
                <div class="col-md-2"><button class="btn btn-primary">Add activity</button></div>
            </form></div>
            <div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>ID</th><th>User</th><th>Type</th><th>Minutes</th><th>Calories</th><th>Date</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($activities as $row): $id=(int)$row['activity_id']; ?>
                <tr><td><?= $id ?></td><td><?= $h($row['username']) ?></td>
                    <td><?= $h($row['activity_type']) ?></td>
                    <td><?= $h($row['duration_minutes']) ?></td>
                    <td><?= $h($row['calories_burned']) ?></td>
                    <td><?= $h($row['activity_date']) ?></td>
                    <td class="actions">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#activityEditModal"
                            data-id="<?= $id ?>" data-activity-type="<?= $h($row['activity_type']) ?>"
                            data-duration="<?= $h($row['duration_minutes']) ?>" data-calories="<?= $h($row['calories_burned']) ?>"
                            data-date="<?= $h($row['activity_date']) ?>">Edit / Update</button>
                        <?php if ($user['role']==='ADMIN'): ?><form method="post" action="<?= $h($base) ?>" class="d-inline" onsubmit="return confirm('Delete this activity?')"><input type="hidden" name="action" value="deleteActivity"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="redirectView" value="activities"><button class="btn btn-sm btn-outline-danger">Delete</button></form><?php endif; ?>
                    </td></tr>
            <?php endforeach; ?>
            </tbody></table></div></div>

        <?php elseif ($view === 'nutrition'): ?>
            <div class="card p-4 mb-4"><h4>Add nutrition record</h4><form method="post" action="<?= $h($base) ?>" class="row g-2">
                <input type="hidden" name="action" value="addNutrition"><input type="hidden" name="redirectView" value="nutrition">
                <div class="col-md-2"><select class="form-select" name="userId" required><option value="">User</option><?php $userOptions($users); ?></select></div>
                <div class="col-md-3"><input class="form-control" name="foodItem" placeholder="Food item" required></div>
                <div class="col-md-2"><input type="number" min="0" class="form-control" name="caloriesConsumed" placeholder="Calories" required></div>
                <div class="col-md-2"><input type="date" class="form-control" name="logDate" required></div>
                <div class="col-md-2"><button class="btn btn-primary">Add record</button></div>
            </form></div>
            <div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>ID</th><th>User</th><th>Food</th><th>Calories</th><th>Date</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($nutritionList as $row): $id=(int)$row['log_id']; ?>
                <tr><td><?= $id ?></td><td><?= $h($row['username']) ?></td>
                    <td><?= $h($row['food_item']) ?></td>
                    <td><?= $h($row['calories_consumed']) ?></td>
                    <td><?= $h($row['log_date']) ?></td>
                    <td class="actions">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#nutritionEditModal"
                            data-id="<?= $id ?>" data-food="<?= $h($row['food_item']) ?>"
                            data-calories="<?= $h($row['calories_consumed']) ?>" data-date="<?= $h($row['log_date']) ?>">Edit / Update</button>
                        <?php if ($user['role']==='ADMIN'): ?><form method="post" action="<?= $h($base) ?>" class="d-inline" onsubmit="return confirm('Delete this nutrition record?')"><input type="hidden" name="action" value="deleteNutrition"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="redirectView" value="nutrition"><button class="btn btn-sm btn-outline-danger">Delete</button></form><?php endif; ?>
                    </td></tr>
            <?php endforeach; ?>
            </tbody></table></div></div>

        <?php elseif ($view === 'settings'): ?>
            <div class="card p-4 mb-4" style="max-width:760px"><h4>Profile photo</h4>
                <?php if (!empty($user['profile_photo'])): ?>
                    <img src="<?= $h($user['profile_photo']) ?>" alt="Profile photo" style="width:120px;height:120px;object-fit:cover;border-radius:50%" class="mb-3">
                <?php else: ?>
                    <p class="text-muted">No profile photo uploaded.</p>
                <?php endif; ?>
                <form method="post" action="<?= $h($base) ?>" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="uploadPhoto"><input type="hidden" name="redirectView" value="settings">
                    <input type="file" class="form-control mb-3" name="profilePhoto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                    <button class="btn btn-primary">Upload profile photo</button>
                </form>
            </div>
            <div class="card p-4 mb-4" style="max-width:760px"><h4>Update profile</h4>
                <form method="post" action="<?= $h($base) ?>" class="row g-3">
                    <input type="hidden" name="action" value="updateProfile"><input type="hidden" name="redirectView" value="settings">
                    <div class="col-md-6"><label class="form-label">Full name</label><input class="form-control" name="fullName" value="<?= $h($user['full_name']) ?>" required></div>
                    <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= $h($user['email']) ?>" required></div>
                    <div class="col-12"><button class="btn btn-primary">Save profile</button></div>
                </form>
            </div>
            <div class="card p-4" style="max-width:760px"><h4>Change password</h4>
                <form method="post" action="<?= $h($base) ?>" class="row g-3">
                    <input type="hidden" name="action" value="changePassword"><input type="hidden" name="redirectView" value="settings">
                    <div class="col-md-4"><label class="form-label">Current password</label><input type="password" class="form-control" name="currentPassword" required></div>
                    <div class="col-md-4"><label class="form-label">New password</label><input type="password" class="form-control" name="newPassword" minlength="8" required></div>
                    <div class="col-md-4"><label class="form-label">Confirm new password</label><input type="password" class="form-control" name="confirmPassword" minlength="8" required></div>
                    <div class="col-12"><button class="btn btn-primary">Change password</button></div>
                </form>
            </div>
        <?php endif; ?>
    </main>
</div></div>

<div class="modal fade" id="userEditModal" tabindex="-1" aria-labelledby="userEditTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg"><form class="modal-content" method="post" action="<?= $h($base) ?>">
        <div class="modal-header"><h5 class="modal-title" id="userEditTitle">Edit user</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body row g-3">
            <input type="hidden" name="action" value="editUser"><input type="hidden" name="redirectView" value="users"><input type="hidden" name="userId">
            <div class="col-md-6"><label class="form-label">Username</label><input class="form-control" name="username" required></div>
            <div class="col-md-6"><label class="form-label">Full name</label><input class="form-control" name="fullName" required></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required></div>
            <?php if ($user['role'] === 'ADMIN'): ?>
                <div class="col-md-6"><label class="form-label">Role</label><select class="form-select" name="role"><?php foreach(['USER','MANAGER','ADMIN'] as $role): ?><option value="<?= $h($role) ?>"><?= $h($role) ?></option><?php endforeach; ?></select></div>
            <?php else: ?><input type="hidden" name="role" value="USER"><?php endif; ?>
            <div class="col-md-4"><label class="form-label">Age</label><input type="number" min="0" class="form-control" name="age"></div>
            <div class="col-md-4"><label class="form-label">Weight (kg)</label><input type="number" min="0" step=".01" class="form-control" name="weight"></div>
            <div class="col-md-4"><label class="form-label">Height (cm)</label><input type="number" min="0" step=".01" class="form-control" name="height"></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Update</button></div>
    </form></div>
</div>
<div class="modal fade" id="goalEditModal" tabindex="-1" aria-labelledby="goalEditTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg"><form class="modal-content" method="post" action="<?= $h($base) ?>">
        <div class="modal-header"><h5 class="modal-title" id="goalEditTitle">Edit goal</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body row g-3">
            <input type="hidden" name="action" value="editGoal"><input type="hidden" name="redirectView" value="goals"><input type="hidden" name="goalId">
            <div class="col-md-6"><label class="form-label">Title</label><input class="form-control" name="title" required></div>
            <div class="col-md-6"><label class="form-label">Description</label><input class="form-control" name="description"></div>
            <div class="col-md-3"><label class="form-label">Target</label><input type="number" min=".01" step=".01" class="form-control" name="targetValue" required></div>
            <div class="col-md-3"><label class="form-label">Start date</label><input type="date" class="form-control" name="startDate" required></div>
            <div class="col-md-3"><label class="form-label">Deadline</label><input type="date" class="form-control" name="deadline" required></div>
            <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach(['PENDING','IN_PROGRESS','COMPLETED','OVERDUE'] as $status): ?><option value="<?= $h($status) ?>"><?= $h($status) ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Update</button></div>
    </form></div>
</div>
<div class="modal fade" id="activityEditModal" tabindex="-1" aria-labelledby="activityEditTitle" aria-hidden="true">
    <div class="modal-dialog"><form class="modal-content" method="post" action="<?= $h($base) ?>">
        <div class="modal-header"><h5 class="modal-title" id="activityEditTitle">Edit activity</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
            <input type="hidden" name="action" value="editActivity"><input type="hidden" name="redirectView" value="activities"><input type="hidden" name="activityId">
            <div class="mb-3"><label class="form-label">Activity type</label><input class="form-control" name="activityType" required></div>
            <div class="mb-3"><label class="form-label">Duration (minutes)</label><input type="number" min="0" class="form-control" name="durationMinutes" required></div>
            <div class="mb-3"><label class="form-label">Calories burned</label><input type="number" min="0" class="form-control" name="caloriesBurned" required></div>
            <div><label class="form-label">Date</label><input type="date" class="form-control" name="activityDate" required></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Update</button></div>
    </form></div>
</div>
<div class="modal fade" id="nutritionEditModal" tabindex="-1" aria-labelledby="nutritionEditTitle" aria-hidden="true">
    <div class="modal-dialog"><form class="modal-content" method="post" action="<?= $h($base) ?>">
        <div class="modal-header"><h5 class="modal-title" id="nutritionEditTitle">Edit nutrition record</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body">
            <input type="hidden" name="action" value="editNutrition"><input type="hidden" name="redirectView" value="nutrition"><input type="hidden" name="logId">
            <div class="mb-3"><label class="form-label">Food item</label><input class="form-control" name="foodItem" required></div>
            <div class="mb-3"><label class="form-label">Calories consumed</label><input type="number" min="0" class="form-control" name="caloriesConsumed" required></div>
            <div><label class="form-label">Date</label><input type="date" class="form-control" name="logDate" required></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Update</button></div>
    </form></div>
</div>
<?php if ($view === 'dashboard'): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('adminOverviewChart'), {
    type: 'bar',
    data: {
        labels: ['Goals', 'Activities', 'Nutrition'],
        datasets: [{
            label: 'Records',
            data: [<?= (int)$totalGoals ?>, <?= (int)$totalActivities ?>, <?= (int)$totalNutrition ?>],
            backgroundColor: ['#1e3c72', '#11998e', '#f09819'],
            borderColor: ['#1e3c72', '#11998e', '#f09819'],
            borderWidth: 1,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {display: false},
            tooltip: {
                callbacks: {
                    label: (context) => `${context.label}: ${context.parsed.y}`
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {precision: 0}
            }
        }
    }
});
</script>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.modal').forEach((modal) => {
    modal.addEventListener('show.bs.modal', (event) => {
        const data = event.relatedTarget.dataset;
        const fields = {
            userEditModal: {userId: 'id', username: 'username', fullName: 'fullName', email: 'email', role: 'role', age: 'age', weight: 'weight', height: 'height'},
            goalEditModal: {goalId: 'id', title: 'title', description: 'description', targetValue: 'targetValue', startDate: 'startDate', deadline: 'deadline', status: 'status'},
            activityEditModal: {activityId: 'id', activityType: 'activityType', durationMinutes: 'duration', caloriesBurned: 'calories', activityDate: 'date'},
            nutritionEditModal: {logId: 'id', foodItem: 'food', caloriesConsumed: 'calories', logDate: 'date'}
        }[modal.id];
        Object.entries(fields).forEach(([name, key]) => {
            const input = modal.querySelector(`[name="${name}"]`);
            if (input) input.value = data[key] ?? '';
        });
    });
});
</script>
</body>
</html>

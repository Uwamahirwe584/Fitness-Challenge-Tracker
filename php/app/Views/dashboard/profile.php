<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Profile</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<style>body{background:#f8f9fa}.sidebar{background:#1e3c72;min-height:100vh;color:#fff;padding:20px}.sidebar .nav-link{color:#fff}.main-content{padding:30px}.card{border:0;border-radius:15px}</style></head><body>
<div class="container-fluid"><div class="row"><aside class="col-md-2 sidebar d-none d-md-block"><h3 class="text-center">💪 Fitness</h3><?php require __DIR__.'/sidebar.php'; ?></aside>
<main class="col-md-10 main-content"><h2 class="mb-4">My Profile</h2>
<?php if(!empty($message)): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?><?php if(!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card p-4" style="max-width:700px"><div class="row mb-2"><div class="col-4 fw-bold">Username</div><div class="col"><?= htmlspecialchars($user['username']) ?></div></div>
<div class="row mb-2"><div class="col-4 fw-bold">Full Name</div><div class="col"><?= htmlspecialchars($user['full_name'] ?? '') ?></div></div><div class="row mb-2"><div class="col-4 fw-bold">Email</div><div class="col"><?= htmlspecialchars($user['email']) ?></div></div>
<div class="row mb-2"><div class="col-4 fw-bold">Age</div><div class="col"><?= htmlspecialchars((string)($user['age'] ?? '')) ?></div></div><div class="row mb-2"><div class="col-4 fw-bold">Weight</div><div class="col"><?= htmlspecialchars((string)($user['weight_kg'] ?? '')) ?> kg</div></div><div class="row mb-4"><div class="col-4 fw-bold">Height</div><div class="col"><?= htmlspecialchars((string)($user['height_cm'] ?? '')) ?> cm</div></div>
<div class="mb-3"><strong>Profile Photo</strong><br>
<?php if (!empty($user['profile_photo'])): ?><img src="<?= htmlspecialchars($user['profile_photo']) ?>" alt="Profile photo" style="width:120px;height:120px;object-fit:cover;border-radius:50%" class="mt-2"><?php else: ?><span class="text-muted">No profile photo uploaded.</span><?php endif; ?>
</div>
<form method="post" action="index.php?route=profile" enctype="multipart/form-data">
<input type="hidden" name="action" value="uploadPhoto">
<input type="file" class="form-control mb-2" name="profilePhoto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
<button class="btn btn-primary">Upload Profile Photo</button>
</form>
</div></main></div></div></body></html>

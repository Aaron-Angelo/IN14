<?php
require __DIR__.'/includes/db.php';
require __DIR__.'/includes/helpers.php';
$page_title = 'View Faculty Profile – QF-IN14';

$id = (int)($_GET['id'] ?? 0);
$r = $mysqli->query("SELECT * FROM faculty_profiles WHERE id={$id}")->fetch_assoc() or die('Not found');

require __DIR__.'/partials/header.php';
?>
<div class="card p-4">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h5 class="mb-1"><?= full_name($r) ?></h5>
      <small class="text-muted"><?= h($r['employee_no'] ?? '') ?> • <?= h($r['department'] ?? '') ?></small>
    </div>
    <div class="noprint d-flex gap-2">
      <a class="btn btn-outline-success btn-sm" href="edit.php?id=<?= $r['id'] ?>"><i class="bi bi-pencil"></i> Edit</a>
      <a class="btn btn-outline-danger btn-sm" href="delete.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete this profile?')"><i class="bi bi-trash"></i> Delete</a>
    </div>
  </div>
  <hr>
  <div class="row g-4">
    <div class="col-md-3 d-flex justify-content-center">
      <?php if (!empty($r['photo_path'])): ?>
        <img src="<?= h($r['photo_path']) ?>" class="photo-lg" alt="Photo">
      <?php else: ?>
        <div class="photo-lg d-flex align-items-center justify-content-center text-muted">No Photo</div>
      <?php endif; ?>
    </div>
    <div class="col-md-9">
      <div class="row g-3">
        <div class="col-md-4">
          <strong>Rank</strong>
          <div><?= h($r['academic_rank'] ?? '') ?></div>
        </div>
        <div class="col-md-4">
          <strong>Designation</strong>
          <div><?= h($r['designation'] ?? '') ?></div>
        </div>
        <div class="col-md-4">
          <strong>Status</strong>
          <div>
            <span class="badge <?= ($r['status'] ?? '') === 'Active' ? 'text-bg-success' : 'text-bg-secondary' ?>">
              <?= h($r['status'] ?? '') ?>
            </span>
          </div>
        </div>

        <div class="col-md-6"><strong>Email</strong><div><?= h($r['email'] ?? '') ?></div></div>
        <div class="col-md-6"><strong>Phone</strong><div><?= h($r['phone'] ?? '') ?></div></div>

        <div class="col-12"><strong>Address</strong><div class="p-2 rounded border bg-white"><?= h($r['address'] ?? '') ?></div></div>

        <div class="col-12"><strong>Bio</strong><div class="p-2 rounded border bg-white"><?= nl2br(h($r['bio'] ?? '')) ?></div></div>

        <div class="col-12"><strong>Specialization</strong><div class="p-2 rounded border bg-white"><?= h($r['specialization'] ?? '') ?></div></div>

        <div class="col-md-4"><strong>BS</strong><div><?= h($r['degree_bs'] ?? '') ?></div></div>
        <div class="col-md-4"><strong>MS</strong><div><?= h($r['degree_ms'] ?? '') ?></div></div>
        <div class="col-md-4"><strong>PhD</strong><div><?= h($r['degree_phd'] ?? '') ?></div></div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>

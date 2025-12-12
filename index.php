<?php
require __DIR__.'/includes/db.php';
require __DIR__.'/includes/helpers.php';

$page_title = 'QF-IN14 – Faculty Profile';

$q   = trim($_GET['q'] ?? '');
$dep = trim($_GET['department'] ?? '');
$st  = trim($_GET['status'] ?? '');

$sql = "SELECT * FROM faculty_profiles";
$where=[]; $params=[]; $types='';

if ($q !== '') {
  $where[] = "(employee_no LIKE ? OR last_name LIKE ? OR first_name LIKE ? OR department LIKE ? OR specialization LIKE ?)";
  for($i=0;$i<5;$i++){ $params[]="%$q%"; $types.='s'; }
}
if ($dep !== '') { $where[] = "department=?"; $params[]=$dep; $types.='s'; }
if ($st  !== '') { $where[] = "status=?";     $params[]=$st;  $types.='s'; }
if ($where) $sql .= " WHERE ".implode(" AND ", $where);
$sql .= " ORDER BY last_name, first_name";

$stmt = $mysqli->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute(); $rows=$stmt->get_result();

// For filter dropdown (distinct departments)
$deps = $mysqli->query("SELECT DISTINCT department FROM faculty_profiles WHERE department<>'' ORDER BY department");

require __DIR__.'/partials/header.php';
?>
<div class="card p-3">
  <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
    <form class="d-flex gap-2" method="get">
      <input class="form-control form-control-sm" name="q" value="<?=h($q)?>" placeholder="Search name/employee no./dept/specialization">
      <select class="form-select form-select-sm" name="department">
        <option value="">All Departments</option>
        <?php while($d=$deps->fetch_assoc()): ?>
          <option <?= $dep===$d['department']?'selected':''; ?>><?= h($d['department']) ?></option>
        <?php endwhile; ?>
      </select>
      <select class="form-select form-select-sm" name="status">
        <option value="">All Status</option>
        <option <?= $st==='Active'?'selected':''; ?>>Active</option>
        <option <?= $st==='Inactive'?'selected':''; ?>>Inactive</option>
      </select>
      <button class="btn btn-outline-success btn-sm"><i class="bi bi-search"></i></button>
    </form>
    <div class="d-flex gap-2">
      <a class="btn btn-slsu btn-sm" href="create_faculty.php">
        <i class="bi bi-person-plus"></i> New Profile
      </a>
      <!-- Link to add a training record for a faculty -->
      <a class="btn btn-slsu btn-sm" href="create.php">
        <i class="bi bi-bookmark-plus"></i> Add Training
      </a>
      <!-- Link to the print-view of all trainings -->
      <a class="btn btn-outline-secondary btn-sm" href="faculty_trainings.php">
        <i class="bi bi-collection"></i> View All Trainings
      </a>
    </div>
  </div>

  <div class="table-responsive mt-3">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th></th><th>Name</th><th>Department</th><th>Rank</th><th>Email</th><th>Phone</th><th>Status</th><th style="width:140px">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if($rows->num_rows===0): ?>
          <tr><td colspan="8" class="text-center text-muted py-4">No faculty found.</td></tr>
        <?php endif; while($r=$rows->fetch_assoc()): ?>
        <tr>
          <td>
            <?php if($r['photo_path']): ?>
              <img src="<?=h($r['photo_path'])?>" class="photo-thumb" alt="Photo">
            <?php else: ?>
              <div class="photo-thumb d-flex align-items-center justify-content-center text-muted">—</div>
            <?php endif; ?>
          </td>
          <td>
            <div class="fw-semibold"><?= full_name($r) ?></div>
            <div class="small text-muted"><?= h($r['employee_no']) ?></div>
          </td>
          <td><?= h($r['department']) ?></td>
          <td><?= h($r['academic_rank']) ?></td>
          <td><?= h($r['email']) ?></td>
          <td><?= h($r['phone']) ?></td>
          <td>
            <span class="badge <?= $r['status']==='Active'?'text-bg-success':'text-bg-secondary' ?>"><?= h($r['status']) ?></span>
          </td>
          <td>
            <div class="btn-group btn-group-sm">
              <a class="btn btn-outline-primary" href="view.php?id=<?=$r['id']?>"><i class="bi bi-eye"></i></a>
              <a class="btn btn-outline-success" href="edit.php?id=<?=$r['id']?>"><i class="bi bi-pencil"></i></a>
              <a class="btn btn-outline-danger" href="delete.php?id=<?=$r['id']?>" onclick="return confirm('Delete this profile?')"><i class="bi bi-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endwhile; $stmt->close(); ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>


<?php
require __DIR__.'/includes/db.php'; require __DIR__.'/includes/helpers.php';
$page_title = 'Edit Faculty Profile – QF-IN14';

$id = (int)($_GET['id'] ?? 0);
$old = $mysqli->query("SELECT * FROM faculty_profiles WHERE id={$id}")->fetch_assoc() or die('Not found');

if($_SERVER['REQUEST_METHOD']==='POST'){
  $newPhoto = save_photo('photo') ?: $old['photo_path'];
  $stmt=$mysqli->prepare("UPDATE faculty_profiles SET
    employee_no=?, last_name=?, first_name=?, middle_name=?, department=?, academic_rank=?, designation=?, email=?, phone=?, address=?, bio=?, specialization=?, degree_bs=?, degree_ms=?, degree_phd=?, status=?, photo_path=?
    WHERE id=?");
  $stmt->bind_param('sssssssssssssssssi',
    $_POST['employee_no'], $_POST['last_name'], $_POST['first_name'], $_POST['middle_name'],
    $_POST['department'], $_POST['rank'], $_POST['designation'], $_POST['email'],
    $_POST['phone'], $_POST['address'], $_POST['bio'], $_POST['specialization'],
    $_POST['degree_bs'], $_POST['degree_ms'], $_POST['degree_phd'], $_POST['status'],
    $newPhoto, $id
  );
  $stmt->execute(); header('Location: view.php?id='.$id); exit;
}

require __DIR__.'/partials/header.php';
?>
<form method="post" enctype="multipart/form-data">
  <div class="card p-3">
    <h5 class="mb-3">Edit Profile</h5>
    <div class="row g-3">
      <div class="col-md-3"><label class="form-label">Employee No.</label><input name="employee_no" class="form-control" value="<?=h($old['employee_no'])?>" required></div>
      <div class="col-md-3"><label class="form-label">Last Name</label><input name="last_name" class="form-control" value="<?=h($old['last_name'])?>" required></div>
      <div class="col-md-3"><label class="form-label">First Name</label><input name="first_name" class="form-control" value="<?=h($old['first_name'])?>" required></div>
      <div class="col-md-3"><label class="form-label">Middle Name</label><input name="middle_name" class="form-control" value="<?=h($old['middle_name'])?>"></div>

      <div class="col-md-4"><label class="form-label">Department</label><input name="department" class="form-control" value="<?=h($old['department'])?>" required></div>
      <div class="col-md-4"><label class="form-label">Rank</label><input name="rank" class="form-control" value="<?=h($old['academic_rank'])?>"></div>
      <div class="col-md-4"><label class="form-label">Designation</label><input name="designation" class="form-control" value="<?=h($old['designation'])?>"></div>

      <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?=h($old['email'])?>"></div>
      <div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control" value="<?=h($old['phone'])?>"></div>
      <div class="col-md-4"><label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option <?php select_opt($old['status'],'Active');  ?>>Active</option>
          <option <?php select_opt($old['status'],'Inactive');?>>Inactive</option>
        </select>
      </div>

      <div class="col-md-12"><label class="form-label">Address</label><input name="address" class="form-control" value="<?=h($old['address'])?>"></div>
      <div class="col-md-12"><label class="form-label">Bio</label><textarea name="bio" class="form-control" rows="3"><?=h($old['bio'])?></textarea></div>
      <div class="col-md-12"><label class="form-label">Specialization (comma-separated)</label><input name="specialization" class="form-control" value="<?=h($old['specialization'])?>"></div>

      <div class="col-md-4"><label class="form-label">BS Degree</label><input name="degree_bs" class="form-control" value="<?=h($old['degree_bs'])?>"></div>
      <div class="col-md-4"><label class="form-label">MS Degree</label><input name="degree_ms" class="form-control" value="<?=h($old['degree_ms'])?>"></div>
      <div class="col-md-4"><label class="form-label">PhD Degree</label><input name="degree_phd" class="form-control" value="<?=h($old['degree_phd'])?>"></div>

      <div class="col-md-4">
        <label class="form-label">Replace Photo (JPG/PNG)</label>
        <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control">
        <?php if($old['photo_path']): ?>
          <div class="mt-2"><img src="<?=h($old['photo_path'])?>" class="photo-thumb" alt="Photo"></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-slsu"><i class="bi bi-save"></i> Update</button>
      <a class="btn btn-outline-secondary" href="view.php?id=<?=$id?>">Cancel</a>
    </div>
  </div>
</form>
<?php require __DIR__.'/partials/footer.php'; ?>

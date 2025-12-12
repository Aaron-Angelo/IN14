<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/helpers.php';

$page_title = 'New Faculty Profile – QF-IN14';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // We are assuming the helper.php file has a function called save_photo()
  // If not, you might need to handle file uploads differently.
  $photo = save_photo('photo'); // 'photo' is the name of the file input

  // The column name in the database is 'academic_rank', not 'rank'
  $stmt = $mysqli->prepare("INSERT INTO faculty_profiles
    (employee_no, last_name, first_name, middle_name, department, academic_rank, designation, email, phone, address, bio, specialization, degree_bs, degree_ms, degree_phd, status, photo_path)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

  if (!$stmt) {
    die('SQL Error: ' . $mysqli->error);
  }

  $stmt->bind_param(
    'sssssssssssssssss',
    $_POST['employee_no'],
    $_POST['last_name'],
    $_POST['first_name'],
    $_POST['middle_name'],
    $_POST['department'],
    $_POST['academic_rank'], // Matches the form input name
    $_POST['designation'],
    $_POST['email'],
    $_POST['phone'],
    $_POST['address'],
    $_POST['bio'],
    $_POST['specialization'],
    $_POST['degree_bs'],
    $_POST['degree_ms'],
    $_POST['degree_phd'],
    $_POST['status'],
    $photo
  );

  if ($stmt->execute()) {
    header('Location: index.php'); // Redirect to the main list after saving
    exit;
  } else {
    die('Insert failed: ' . $stmt->error);
  }
}

require __DIR__ . '/partials/header.php';
?>

<form method="post" enctype="multipart/form-data">
  <div class="card p-3">
    <h5 class="mb-3">Add Faculty Profile</h5>
    <div class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Employee No.</label>
        <input name="employee_no" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Last Name</label>
        <input name="last_name" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">First Name</label>
        <input name="first_name" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label">Middle Name</label>
        <input name="middle_name" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label">Department</label>
        <input name="department" class="form-control" placeholder="e.g., College of Computing" required>
      </div>
      <div class="col-md-4">
        <!-- The form input name must match the database column 'academic_rank' -->
        <label class="form-label">Rank</label>
        <input name="academic_rank" class="form-control" placeholder="e.g., Assistant Professor">
      </div>
      <div class="col-md-4">
        <label class="form-label">Designation</label>
        <input name="designation" class="form-control" placeholder="e.g., Program Chair">
      </div>

      <div class="col-md-4">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label">Phone</label>
        <input name="phone" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option>Active</option>
          <option>Inactive</option>
        </select>
      </div>

      <div class="col-md-12">
        <label class="form-label">Address</label>
        <input name="address" class="form-control">
      </div>

      <div class="col-md-12">
        <label class="form-label">Bio</label>
        <textarea name="bio" class="form-control" rows="3" placeholder="Short academic bio"></textarea>
      </div>

      <div class="col-md-12">
        <label class="form-label">Specialization (comma-separated)</label>
        <input name="specialization" class="form-control" placeholder="e.g., AI, Databases, Networking">
      </div>

      <div class="col-md-4">
        <label class="form-label">BS Degree</label>
        <input name="degree_bs" class="form-control" placeholder="e.g., BSIT">
      </div>
      <div class="col-md-4">
        <label class="form-label">MS Degree</label>
        <input name="degree_ms" class="form-control" placeholder="e.g., MSCS">
      </div>
      <div class="col-md-4">
        <label class="form-label">PhD Degree</label>
        <input name="degree_phd" class="form-control" placeholder="e.g., PhD CS">
      </div>

      <div class="col-md-4">
        <label class="form-label">Photo (JPG/PNG)</label>
        <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control">
      </div>
    </div>

    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-slsu"><i class="bi bi-save"></i> Save</button>
      <a class="btn btn-outline-secondary" href="index.php">Cancel</a>
    </div>
  </div>
</form>

<?php require __DIR__ . '/partials/footer.php'; ?>

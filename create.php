<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/helpers.php'; // Assuming you still need this

// --- Fetch all faculty members for the dropdown ---
$faculty_result = $mysqli->query("SELECT id, first_name, last_name, employee_no FROM faculty_profiles ORDER BY last_name, first_name");
if (!$faculty_result) {
    die("Error fetching faculty list: " . $mysqli->error);
}

$page_title = 'Add Faculty Training – QF-IN14';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
  // We just need to make sure a faculty_id was selected from the dropdown
  if (!isset($_POST['faculty_id']) || empty($_POST['faculty_id'])) {
      die('Error: You must select a faculty member.');
  }

  $stmt = $mysqli->prepare("INSERT INTO faculty_trainings
    (faculty_id, title, training_date, sponsoring_agency, venue)
    VALUES (?, ?, ?, ?, ?)");

  if (!$stmt) {
    die('SQL Error: ' . $mysqli->error);
  }

  $stmt->bind_param(
    'issss',
    $_POST['faculty_id'],
    $_POST['title'],
    $_POST['training_date'],
    $_POST['sponsoring_agency'],
    $_POST['venue']
  );

  if ($stmt->execute()) {
    // Redirect back to the faculty's profile page (or index)
    // You might want to create a profile.php?id=... page
    header('Location: index.php'); // Or: header('Location: profile.php?id=' . $_POST['faculty_id']);
    exit;
  } else {
    die('Insert failed: ' . $stmt->error);
  }
}

require __DIR__ . '/partials/header.php';
?>

<form method="post">
  <div class="card p-3">
    <h5 class="mb-3">Add Faculty Training/Seminar/Workshop</h5>
    
    <div class="row g-3">
      <!-- --- New Dropdown --- -->
      <div class="col-md-12">
        <label class="form-label">Select Faculty Member</label>
        <select name="faculty_id" class="form-select" required>
          <option value="">-- Please select a faculty --</option>
          <?php while ($faculty = $faculty_result->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($faculty['id']) ?>">
              <?= htmlspecialchars($faculty['last_name'] . ', ' . $faculty['first_name'] . ' (' . $faculty['employee_no'] . ')') ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <!-- --- End New Dropdown --- -->

      <div class="col-md-12">
        <label class="form-label">Title of Training</label>
        <input name="title" class="form-control" required>
      </div>
      
      <div class="col-md-4">
        <label class="form-label">Date</label>
        <input type="date" name="training_date" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label">Sponsoring Agency</label>
        <input name="sponsoring_agency" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label">Venue</label>
        <input name="venue" class="form-control">
      </div>
    </div>

    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-slsu"><i class="bi bi-save"></i> Save Training</button>
      <a class="btn btn-outline-secondary" href="index.php">Cancel</a>
    </div>
  </div>
</form>

<?php require __DIR__ . '/partials/footer.php'; ?>


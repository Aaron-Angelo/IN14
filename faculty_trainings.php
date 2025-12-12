<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/helpers.php';

$sql = "
    SELECT 
        t.id AS training_id,
        t.faculty_id,
        t.title, t.training_date, t.sponsoring_agency, t.venue,
        p.first_name, p.last_name, p.middle_name
    FROM 
        faculty_trainings AS t
    JOIN 
        faculty_profiles AS p ON t.faculty_id = p.id
    ORDER BY 
        p.last_name, p.first_name, t.training_date DESC
";
$result = $mysqli->query($sql) or die('Error fetching trainings: ' . $mysqli->error);

$page_title = 'All Faculty Trainings (Print View)';
require __DIR__ . '/partials/header.php';
?>

<div class="card p-3">
  <div class="d-flex justify-content-between align-items-center mb-2 noprint">
    <div>
      <h5 class="mb-0">All Faculty Trainings / Seminars / Workshops</h5>
      <small class="text-muted">Use checkboxes to print multiple faculty at once.</small>
    </div>
    <div>
      <button class="btn btn-primary btn-sm" onclick="printSelected()"><i class="bi bi-printer"></i> Print Selected</button>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle table-bordered" id="trainingTable">
      <thead>
        <tr>
          <th class="noprint"><input type="checkbox" id="selectAll"></th>
          <th>Faculty Name</th>
          <th>Title of Training</th>
          <th>Date</th>
          <th>Sponsoring Agency</th>
          <th>Venue</th>
          <th class="noprint">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows === 0): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">No training records found.</td></tr>
        <?php endif; ?>

        <?php
        $current_faculty = null;
        while ($tr = $result->fetch_assoc()):
          $faculty_name = full_name($tr);
          $is_new_faculty = $current_faculty !== $faculty_name;
          $current_faculty = $faculty_name;
        ?>
          <tr data-faculty-id="<?= $tr['faculty_id'] ?>" data-faculty-name="<?= h($faculty_name) ?>">
            <td class="noprint">
              <?php if ($is_new_faculty): ?>
                <input type="checkbox" class="faculty-checkbox" value="<?= $tr['faculty_id'] ?>">
              <?php endif; ?>
            </td>
            <td><?= $is_new_faculty ? "<strong>" . h($faculty_name) . "</strong>" : '<span class="text-muted ms-2">»</span>' ?></td>
            <td><?= h($tr['title']) ?></td>
            <td><?= h($tr['training_date']) ?></td>
            <td><?= h($tr['sponsoring_agency']) ?></td>
            <td><?= h($tr['venue']) ?></td>
            <td class="noprint">
              <?php if ($is_new_faculty): ?>
                <button class="btn btn-outline-success btn-sm" onclick="openModal(<?= $tr['faculty_id'] ?>, '<?= h(addslashes($faculty_name)) ?>')">
                  <i class="bi bi-plus-lg"></i> Add
                </button>
                <button class="btn btn-outline-primary btn-sm" onclick="printFaculty(this)">
                  <i class="bi bi-printer"></i> Print
                </button>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ADD TRAINING MODAL -->
<div class="modal fade" id="addTrainingModal" tabindex="-1" aria-labelledby="addTrainingLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addTrainingForm">
        <div class="modal-header">
          <h5 class="modal-title" id="addTrainingLabel">Add Faculty Training</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="faculty_id" id="facultyId">
          <div class="mb-3">
            <label class="form-label">Faculty Name</label>
            <input type="text" class="form-control" id="facultyName" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label">Title of Training</label>
            <input type="text" class="form-control" name="title" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" class="form-control" name="training_date" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Sponsoring Agency</label>
            <input type="text" class="form-control" name="sponsoring_agency">
          </div>
          <div class="mb-3">
            <label class="form-label">Venue</label>
            <input type="text" class="form-control" name="venue">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// open modal
function openModal(facultyId, facultyName) {
  document.getElementById('facultyId').value = facultyId;
  document.getElementById('facultyName').value = facultyName;
  new bootstrap.Modal(document.getElementById('addTrainingModal')).show();
}

// handle modal form submit
document.getElementById('addTrainingForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const formData = new FormData(this);
  const res = await fetch('add_training.php', { method: 'POST', body: formData });
  const data = await res.json();

  if (data.success) {
    alert('Training added successfully!');
    location.reload();
  } else {
    alert('Error: ' + data.error);
  }
});

// select all
document.getElementById('selectAll').addEventListener('change', e => {
  document.querySelectorAll('.faculty-checkbox').forEach(cb => cb.checked = e.target.checked);
});

// print selected
function printSelected() {
  const selected = [...document.querySelectorAll('.faculty-checkbox:checked')].map(cb => cb.value);
  if (selected.length === 0) return alert('Please select at least one faculty.');
  selected.forEach(fid => {
    const btn = document.querySelector(`tr[data-faculty-id='${fid}'] button.btn-outline-primary`);
    if (btn) printFaculty(btn);
  });
}

// print with header/footer images
function printFaculty(button) {
  const row = button.closest('tr');
  const facultyId = row.dataset.facultyId;
  const facultyName = row.dataset.facultyName;
  const allRows = [...document.querySelectorAll(`#trainingTable tbody tr[data-faculty-id='${facultyId}']`)];
  let trainingRows = "";

  allRows.forEach(r => {
    const cells = r.querySelectorAll('td');
    trainingRows += `
      <tr>
        <td>${cells[2].innerText.trim()}</td>
        <td>${cells[3].innerText.trim()}</td>
        <td>${cells[4].innerText.trim()}</td>
        <td>${cells[5].innerText.trim()}</td>
      </tr>`;
  });

  const w = window.open('', '', 'width=900,height=700');
  w.document.write(`
    <html>
    <head>
      <title>QF-IN14 Faculty Training Record</title>
      <style>
        @page { size: A4; margin: 25mm 20mm; }
        body {
          font-family: 'Times New Roman', serif;
          font-size: 12pt;
          margin: 0;
          padding: 0;
          position: relative;
        }
        .header-img {
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          height: auto;
          z-index: -1;
        }
        .footer-img {
          position: fixed;
          bottom: 0;
          left: 0;
          width: 100%;
          height: auto;
          z-index: -1;
        }
        .content {
          margin-top: 50mm;
          margin-bottom: 35mm;
          padding: 0 20mm;
        }
        .title {
          text-align: center;
          font-weight: bold;
          margin-bottom: 15px;
        }
        table {
          width: 100%;
          border-collapse: collapse;
          margin-top: 10px;
        }
        th, td {
          border: 1px solid #000;
          padding: 6px;
          text-align: center;
        }
        .footer-text {
          margin-top: 40px;
        }
        @media print {
          .header-img, .footer-img { display: block; }
        }
      </style>
    </head>
    <body>
      <img src="1.png" class="header-img" alt="Header">
      <img src="2.png" class="footer-img" alt="Footer">

      <div class="content">
        <center><p>College of _____________________________</p></center>
        <div class="title">
          Faculty Profile on Training/Seminar/Workshop Attended<br>
          (in-house, regional, national, international)
        </div>
        <table>
          <thead>
            <tr><th>Title of Training</th><th>Date</th><th>Sponsoring Agency</th><th>Venue</th></tr>
          </thead>
          <tbody>${trainingRows}</tbody>
        </table>
        <div class="footer-text">
          <p>Submitted by:</p>
          <p>______________________________________<br>
          Name & Signature of Faculty<br></p>
        </div>
      </div>
    </body>
    </html>
  `);
  w.document.close();
  w.print();
}
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>

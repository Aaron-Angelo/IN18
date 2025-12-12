<?php
require __DIR__.'/includes/db.php';
require __DIR__.'/includes/helpers.php';

$page_title = 'New Make-Up Class Request (GS) – QF-IN18';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle attachment (optional)
    $att = save_upload('attachment'); 
    $status = 'Pending';

    // Get and validate make-up date
    $make_up_date = trim($_POST['make_up_date'] ?? '');

    if (empty($make_up_date)) {
        die('Make-up date is required.');
    }

    // Ensure the value is a valid date in YYYY-MM-DD format
    $dt = date_create_from_format('Y-m-d', $make_up_date);
    if (!$dt || $dt->format('Y-m-d') !== $make_up_date) {
        die('Invalid make-up date. Please use the format YYYY-MM-DD.');
    }

    // Prepare SQL statement
    $stmt = $mysqli->prepare("INSERT INTO make_up_requests
        (semester, academic_year, request_date, faculty_name, 
         course_code, course_title, program, section,
         number_of_hours, make_up_date, room, topics, reason, 
         status, remarks, attachment_path)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    if (!$stmt) {
        die('Prepare failed: ' . $mysqli->error);
    }

    // Bind parameters (use 's' for make_up_date since it’s a string)
    $stmt->bind_param(
        'ssssssssssssssss',
        $_POST['semester'],
        $_POST['academic_year'],
        $_POST['request_date'],
        $_POST['faculty_name'],
        $_POST['course_code'],
        $_POST['course_title'],
        $_POST['program'],
        $_POST['section'],
        $_POST['number_of_hours'],
        $make_up_date,
        $_POST['room'],
        $_POST['topics'],
        $_POST['reason'],
        $status,
        $_POST['remarks'],
        $att
    );

    // Execute and check for SQL errors
    if (!$stmt->execute()) {
        die('Database error: ' . $stmt->error);
    }

    // Redirect after successful submission
    header('Location: index.php');
    exit;
}

require __DIR__.'/partials/header.php';
?>

<!-- FORM STARTS HERE -->
<form method="post" enctype="multipart/form-data">
  <div class="card p-3">
    <h5 class="mb-3">Request for Make-Up Class (Graduate School)</h5>
    <div class="row g-3">

      <!-- Semester -->
      <div class="col-md-3">
        <label class="form-label">Semester</label>
        <select name="semester" class="form-select" required>
          <option value="">-- Select Semester --</option>
          <option>1st Semester</option>
          <option>2nd Semester</option>
          <option>Midyear</option>
        </select>
      </div>

      <!-- Academic Year -->
      <div class="col-md-3">
        <label class="form-label">A.Y.</label>
        <select name="academic_year" class="form-select" required>
          <option value="">-- Select A.Y. --</option>
          <?php
            $currentYear = date('Y');
            for ($i = $currentYear; $i <= $currentYear + 3; $i++) {
              $next = $i + 1;
              echo "<option>{$i}-{$next}</option>";
            }
          ?>
        </select>
      </div>

      <!-- Request Date -->
      <div class="col-md-3">
        <label class="form-label">Date Filed</label>
        <input type="date" name="request_date" class="form-control" required>
      </div>

      <!-- Faculty Name -->
      <div class="col-md-3">
        <label class="form-label">Faculty Name</label>
        <input name="faculty_name" class="form-control" required>
      </div>

      <!-- Course Code -->
      <div class="col-md-4">
        <label class="form-label">Course Code</label>
        <input name="course_code" class="form-control" required>
      </div>

      <!-- Course Title -->
      <div class="col-md-5">
        <label class="form-label">Course Title</label>
        <input name="course_title" class="form-control" required>
      </div>

      <!-- Program -->
      <div class="col-md-3">
        <label class="form-label">Program</label>
        <select name="program" class="form-select" required>
          <option value="">-- Select Program --</option>
          <option>IT</option>
          <option>BSA</option>
          <option>BSFI</option>
          <option>BSMB</option>
        </select>
      </div>

      <!-- Section -->
      <div class="col-md-3">
        <label class="form-label">Section</label>
        <input name="section" class="form-control" placeholder="e.g., GS-A">
      </div>

      <!-- Number of Hours -->
      <div class="col-md-3">
        <label class="form-label">Number of Hours</label>
        <input type="number" step="0.5" name="number_of_hours" class="form-control" value="3.0">
      </div>

      <!-- Make-Up Date -->
      <div class="col-md-3">
        <label class="form-label">Make-Up Date</label>
        <input type="date" name="make_up_date" class="form-control" required>
      </div>

      <!-- Room -->
      <div class="col-md-3">
        <label class="form-label">Room</label>
        <select name="room" class="form-select">
          <option value="">-- Select Room --</option>
          <option>GS-101</option>
          <option>GS-102</option>
          <option>GS-201</option>
          <option>GS-202</option>
          <option>Online (Zoom)</option>
        </select>
      </div>

      <!-- Topics -->
      <div class="col-md-12">
        <label class="form-label">Topics</label>
        <textarea name="topics" class="form-control" rows="3"></textarea>
      </div>

      <!-- Reason -->
      <div class="col-md-12">
        <label class="form-label">Reason(s) of Absence</label>
        <textarea name="reason" class="form-control" rows="3"></textarea>
      </div>

      <!-- Remarks -->
      <div class="col-md-12">
        <label class="form-label">Remarks (optional)</label>
        <textarea name="remarks" class="form-control" rows="2"></textarea>
      </div>

      <!-- Attachment -->
      <div class="col-md-12">
        <label class="form-label">Attachment (PDF/JPG/PNG)</label>
        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" class="form-control">
      </div>
    </div>

    <!-- Buttons -->
    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-slsu"><i class="bi bi-send"></i> Submit</button>
      <a class="btn btn-outline-secondary" href="index.php">Cancel</a>
    </div>
  </div>
</form>

<?php require __DIR__.'/partials/footer.php'; ?>

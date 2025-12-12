<?php
require __DIR__.'/includes/db.php';
require __DIR__.'/includes/helpers.php';

$page_title = 'Edit Make-Up Class Request – QF-IN18 (GS)';
$id = (int)($_GET['id'] ?? 0);
$old = $mysqli->query("SELECT * FROM make_up_requests WHERE id={$id}")->fetch_assoc() or die('Not found');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $att = save_upload('attachment') ?: $old['attachment_path'];

    $stmt = $mysqli->prepare("UPDATE make_up_requests SET
        semester=?, academic_year=?, request_date=?, faculty_name=?, course_code=?, course_title=?, program=?, section=?,
        number_of_hours=?, make_up_date=?, room=?, topics=?, reason=?, status=?, remarks=?, attachment_path=?
        WHERE id=?");

    $stmt->bind_param(
        'sssssssssdssssssi',
        $_POST['semester'], $_POST['academic_year'], $_POST['request_date'], $_POST['faculty_name'],
        $_POST['course_code'], $_POST['course_title'], $_POST['program'], $_POST['section'],
        $_POST['number_of_hours'], $_POST['make_up_date'], $_POST['room'], $_POST['topics'],
        $_POST['reason'], $_POST['status'], $_POST['remarks'], $att, $id
    );

    $stmt->execute();
    header('Location: view.php?id='.$id);
    exit;
}

require __DIR__.'/partials/header.php';
?>

<form method="post" enctype="multipart/form-data">
  <div class="card p-3">
    <h5 class="mb-3">Edit Make-Up Request</h5>
    <div class="row g-3">

      <div class="col-md-3">
        <label class="form-label">Semester</label>
        <select name="semester" class="form-select" required>
          <?php foreach(['1st Semester','2nd Semester','Midyear'] as $s): ?>
            <option <?= $old['semester']===$s?'selected':''; ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">A.Y.</label>
        <input name="academic_year" class="form-control" value="<?=h($old['academic_year'])?>" required>
      </div>

      <div class="col-md-3">
        <label class="form-label">Date Filed</label>
        <input type="date" name="request_date" class="form-control" value="<?=h($old['request_date'])?>" required>
      </div>

      <div class="col-md-3">
        <label class="form-label">Faculty Name</label>
        <input name="faculty_name" class="form-control" value="<?=h($old['faculty_name'])?>" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Course Code</label>
        <input name="course_code" class="form-control" value="<?=h($old['course_code'])?>" required>
      </div>

      <div class="col-md-5">
        <label class="form-label">Course Title</label>
        <input name="course_title" class="form-control" value="<?=h($old['course_title'])?>" required>
      </div>

      <div class="col-md-3">
        <label class="form-label">Program</label>
        <select name="program" class="form-select" required>
          <?php foreach(['IT','BSA','BSFI','BSMB'] as $p): ?>
            <option <?= $old['program']===$p?'selected':''; ?>><?= $p ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Section</label>
        <input name="section" class="form-control" value="<?=h($old['section'])?>">
      </div>

      <div class="col-md-3">
        <label class="form-label">Number of Hours</label>
        <input type="number" step="0.5" name="number_of_hours" class="form-control" value="<?=h($old['number_of_hours'])?>">
      </div>

      <div class="col-md-3">
        <label class="form-label">Make-Up Date</label>
        <input type="date" name="make_up_date" class="form-control" value="<?=h($old['make_up_date'])?>">
      </div>

      <div class="col-md-3">
        <label class="form-label">Room</label>
        <select name="room" class="form-select">
          <?php foreach(['GS-101','GS-102','GS-201','GS-202','Online (Zoom)'] as $room): ?>
            <option <?= $old['room']===$room?'selected':''; ?>><?= $room ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-12">
        <label class="form-label">Topics</label>
        <textarea name="topics" class="form-control" rows="3"><?=h($old['topics'])?></textarea>
      </div>

      <div class="col-md-12">
        <label class="form-label">Reason(s) of Absence</label>
        <textarea name="reason" class="form-control" rows="3"><?=h($old['reason'])?></textarea>
      </div>

      <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <?php foreach(['Pending','Approved','Denied','Completed'] as $s): ?>
            <option <?= $old['status']===$s?'selected':''; ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-9">
        <label class="form-label">Remarks</label>
        <textarea name="remarks" class="form-control" rows="2"><?=h($old['remarks'])?></textarea>
      </div>

      <div class="col-md-12">
        <label class="form-label">Replace Attachment</label>
        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" class="form-control">
      </div>
    </div>

    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-slsu"><i class="bi bi-save"></i> Update</button>
      <a class="btn btn-outline-secondary" href="view.php?id=<?=$id?>">Cancel</a>
    </div>
  </div>
</form>
<?php require __DIR__.'/partials/footer.php'; ?>

<?php
require __DIR__.'/includes/db.php';
require __DIR__.'/includes/helpers.php';
$page_title='QF-IN18 – Make-Up Class Requests (GS)';

$q = trim($_GET['q'] ?? '');
$stat = trim($_GET['status'] ?? '');
$from = trim($_GET['from'] ?? '');
$to   = trim($_GET['to'] ?? '');

$sql = "SELECT * FROM make_up_requests";
$w=[]; $params=[]; $types='';

// ✅ Adjusted search fields to match actual database columns
if($q!==''){
  $w[]="(faculty_name LIKE ? OR program LIKE ? OR section LIKE ? OR course_code LIKE ? OR course_title LIKE ?)";
  for($i=0;$i<5;$i++){ $params[]="%$q%"; $types.='s'; }
}
if($stat!==''){ $w[]="status=?"; $params[]=$stat; $types.='s'; }
if($from!==''){ $w[]="request_date>=?"; $params[]=$from; $types.='s'; }
if($to!==''){   $w[]="request_date<=?"; $params[]=$to;   $types.='s'; }

if($w) $sql .= " WHERE ".implode(" AND ",$w);
$sql .= " ORDER BY request_date DESC, created_at DESC";

$stmt = $mysqli->prepare($sql);
if($params) $stmt->bind_param($types, ...$params);
$stmt->execute(); 
$rows = $stmt->get_result();

require __DIR__.'/partials/header.php';
?>

<div class="card p-3">
  <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
    <form class="row g-2 align-items-end" method="get">
      <div class="col-md-3">
        <label class="form-label small mb-1">Search</label>
        <input name="q" class="form-control form-control-sm" value="<?=h($q)?>" placeholder="Faculty/Program/Course">
      </div>

      <div class="col-md-2">
        <label class="form-label small mb-1">Status</label>
        <select class="form-select form-select-sm" name="status">
          <option value="">All</option>
          <?php foreach(['Pending','Approved','Denied','Completed'] as $s): ?>
            <option <?= $stat===$s?'selected':''; ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-2">
        <label class="form-label small mb-1">From</label>
        <input type="date" name="from" class="form-control form-control-sm" value="<?=h($from)?>">
      </div>

      <div class="col-md-2">
        <label class="form-label small mb-1">To</label>
        <input type="date" name="to" class="form-control form-control-sm" value="<?=h($to)?>">
      </div>

      <div class="col-md-1">
        <button class="btn btn-outline-success btn-sm w-100"><i class="bi bi-search"></i></button>
      </div>
    </form>

    <div class="d-flex gap-2">
      <a class="btn btn-slsu btn-sm" href="create.php"><i class="bi bi-plus-lg"></i> New Request</a>
      <button class="btn btn-outline-secondary btn-sm noprint" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
    </div>
  </div>

  <div class="table-responsive mt-3">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Date</th>
          <th>Faculty</th>
          <th>Program / Section</th>
          <th>Course</th>
          <th>Room</th>
          <th>Status</th>
          <th style="width:140px">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if($rows->num_rows===0): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">No requests found.</td></tr>
        <?php endif; while($r=$rows->fetch_assoc()): ?>
          <tr>
            <td><?=h($r['request_date'])?></td>
            <td><?=h($r['faculty_name'])?></td>
            <td><?=h($r['program'])?><?= $r['section'] ? ' / '.h($r['section']) : '' ?></td>
            <td>
              <div class="fw-semibold"><?=h($r['course_code'])?></div>
              <div class="small text-muted"><?=h($r['course_title'])?></div>
            </td>
            <td><?=h($r['room'])?></td>
            <td><?=badge_status($r['status'])?></td>
            <td>
              <div class="btn-group btn-group-sm">
                <a class="btn btn-outline-primary" href="view.php?id=<?=$r['id']?>"><i class="bi bi-eye"></i></a>
                <a class="btn btn-outline-success" href="edit.php?id=<?=$r['id']?>"><i class="bi bi-pencil"></i></a>
                <a class="btn btn-outline-danger" href="delete.php?id=<?=$r['id']?>" onclick="return confirm('Delete this request?')"><i class="bi bi-trash"></i></a>
              </div>
            </td>
          </tr>
        <?php endwhile; $stmt->close(); ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__.'/partials/footer.php'; ?>

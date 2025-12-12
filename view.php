<?php
require __DIR__.'/includes/db.php';
require __DIR__.'/includes/helpers.php';
$page_title = 'QF-IN18 – Request for Make-Up Class (GS)';

$id = (int)($_GET['id'] ?? 0);
$r = $mysqli->query("SELECT * FROM make_up_requests WHERE id={$id}")->fetch_assoc() or die('Not found');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>QF-IN18 – Request for Make-Up Class (GS)</title>
<style>
  body {
    font-family: "Times New Roman", Times, serif;
    font-size: 10pt;
    margin: 0;
    padding: 0;
    line-height: 1.25;
  }

  @page {
    size: A4;
    margin: 20mm 25mm;
  }

  @media print {
    body { margin: 0; }
    header, footer {
      position: fixed;
      left: 0;
      right: 0;
      width: 100%;
      text-align: center;
    }
    header {
      top: 0;
      height: 30mm;
    }
    footer {
      bottom: 0;
      height: 25mm;
    }
    header img {
      max-height: 25mm;
      width: auto;
    }
    footer img {
      max-height: 20mm;
      width: auto;
    }
    .content {
      margin-top: 35mm !important;
      margin-bottom: 50mm !important;
    }
    .print-button { display: none; }
  }

  header, footer {
    text-align: center;
  }

  .content {
    margin: 35mm 25mm 25mm 25mm;
    text-align: left;
  }

  h3 {
    text-align: center;
    font-weight: bold;
    text-transform: uppercase;
    margin: 0;
    letter-spacing: 0.5px;
  }

  .office-title {
    text-align: center;
    margin-bottom: 5px;
  }

  .semester-line {
    text-align: center;
    margin-top: 3px;
    margin-bottom: 25px;
  }

  .section {
    margin-bottom: 10px;
  }

  .signature-line {
    border-top: 1px solid #000;
    display: inline-block;
    width: 250px;
    margin-top: 25px;
  }

  .signature-label {
    display: block;
    margin-top: 5px;
    text-align: center;
  }

  p {
    text-align: justify;
    margin: 8px 0;
  }

  .underline {
    border-bottom: 1px solid #000;
    display: inline-block;
    min-width: 180px;
  }

  .wide-underline {
    border-bottom: 1px solid #000;
    display: block;
    min-height: 20px;
    width: 100%;
    margin-top: 5px;
  }

  .print-button {
    text-align: center;
    margin: 20px;
  }

  .print-button button {
    padding: 8px 18px;
    font-size: 14pt;
    background: #007bff;
    border: none;
    color: white;
    border-radius: 5px;
    cursor: pointer;
  }

  .print-button button:hover {
    background: #0056b3;
  }
</style>
</head>
<body>

<header>
  <img src="1.png" alt="Header Image">
</header>

<footer>
  <img src="2.png" alt="Footer Image">
</footer>

<div class="print-button">
  <button onclick="window.print()">🖨️ Print</button>
</div>

<div class="content">
  <div class="office-title"><b>Office of the Graduate School</b></div>
  <h3>REQUEST FOR MAKE UP CLASS</h3>
  <div class="semester-line">
    <?=h($r['semester'])?> Semester, AY <?=h($r['academic_year'])?>
  </div>

  <div class="section">
    <b>Date:</b> <?=h($r['request_date'])?><br><br>
    ______________________________________<br>
    Dean, Graduate School
  </div>

  <div class="section">
    <p>
      The undersigned would like to request for a conduct of make-up class(es)
      to complete the topics/activities as reflected in the syllabus.
    </p>
  </div>

  <div class="section">
    <b>Reason(s) of Absence:</b>
    <div class="wide-underline"><?=nl2br(h($r['reason']))?></div>
    <div class="wide-underline"></div>
  </div>

  <div class="section">
    <b>Below is the detailed schedule:</b><br><br>
    <div><b>Number of Hours:</b> <?=h($r['number_of_hours'])?></div>
    <div><b>Date:</b> <?=h($r['make_up_date'])?></div>
    <div><b>Room:</b> <?=h($r['room'])?></div>
    <div><b>Topic(s):</b></div>
    <div class="wide-underline"><?=nl2br(h($r['topics']))?></div>
    <div class="wide-underline"></div>
    <div class="wide-underline"></div>
  </div>

  <p>The reflected schedule has no conflict both the teacher and the students.</p>

  <!-- Faculty Signature -->
  <div class="section" style="text-align:center; margin-top:20px;">
    <div class="signature-line"></div>
    <div class="signature-label">Printed Name & Signature of Faculty</div>
  </div>

  <!-- Side-by-side signatures -->
  <div class="section" style="margin-top:15px;">
    <table style="width:100%; border:none; border-collapse:collapse;">
      <tr>
        <td style="width:50%; vertical-align:top; text-align:left; padding-right:10px;">
          <b>Recommended by:</b><br><br>
          <div style="border-top:1px solid #000; width:85%; margin-top:25px;"></div>
          <div style="text-align:center; margin-top:5px;">Name & Signature of Program Chair</div>
        </td>
        <td style="width:50%; vertical-align:top; text-align:right; padding-left:10px;">
          <b>Approved by:</b><br><br>
          <div style="border-top:1px solid #000; width:85%; margin-left:auto; margin-top:25px;"></div>
          <div style="text-align:center; margin-top:5px;">Dean, Graduate School</div>
        </td>
      </tr>
    </table>
  </div>
</div>

</body>
</html>

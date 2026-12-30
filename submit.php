<?php
date_default_timezone_set('Asia/Kolkata');

function clean($v) {
    return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$errors = [];

if ($isPost) {
    $fullName    = clean($_POST['fullName'] ?? '');
    $email       = clean($_POST['email'] ?? '');
    $phone       = clean($_POST['phone'] ?? '');
    $city        = clean($_POST['city'] ?? '');
    $dob         = clean($_POST['dob'] ?? '');
    $gender      = clean($_POST['gender'] ?? '');
    $college     = clean($_POST['college'] ?? '');
    $degree      = clean($_POST['degree'] ?? '');
    $gradYear    = clean($_POST['gradYear'] ?? '');
    $cgpa        = clean($_POST['cgpa'] ?? '');
    $github      = clean($_POST['github'] ?? '');
    $role        = clean($_POST['role'] ?? '');
    $workMode    = clean($_POST['workMode'] ?? '');
    $hasExp      = clean($_POST['hasExp'] ?? 'Fresher');
    $company     = clean($_POST['company'] ?? '');
    $summary     = clean($_POST['summary'] ?? '');
    $declaration = clean($_POST['declaration'] ?? '');

    $skills = [];
    if (isset($_POST['skills']) && is_array($_POST['skills'])) {
        foreach ($_POST['skills'] as $sk) {
            $cs = clean($sk);
            if ($cs !== '') $skills[] = $cs;
        }
    }

    if ($fullName === '') $errors[] = 'Full Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid Email is required.';
    if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) $errors[] = 'Valid 10-digit Mobile Number is required.';
    if ($city === '') $errors[] = 'Current City is required.';
    if ($dob === '') $errors[] = 'Date of Birth is required.';
    if ($gender === '') $errors[] = 'Gender is required.';
    if ($college === '') $errors[] = 'College / University is required.';
    if ($degree === '') $errors[] = 'Degree & Branch is required.';
    if ($gradYear === '') $errors[] = 'Graduation Year is required.';
    if (!is_numeric($cgpa) || $cgpa < 0 || $cgpa > 10) $errors[] = 'Valid CGPA (0 to 10) is required.';
    if ($role === '') $errors[] = 'Role selection is required.';
    if (count($skills) === 0) $errors[] = 'Select at least one skill.';
    if (strlen($summary) < 10) $errors[] = 'Short pitch is required.';
    if ($declaration !== 'Confirmed') $errors[] = 'Declaration must be accepted.';

    $appId = 'INT-' . date('Y') . '-' . strtoupper(substr(md5($email . microtime(true)), 0, 6));
    $submittedAt = date('d M Y, h:i A') . ' IST';
    $dobFmt = $dob !== '' ? date('d M Y', strtotime($dob)) : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Candidate Dossier | CareerPulse</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="bg-grid" aria-hidden="true"></div>
  <div class="orb orb-1" aria-hidden="true"></div>
  <div class="orb orb-2" aria-hidden="true"></div>

  <header class="site-header">
    <div class="container header-bar">
      <div class="brand">CAREER<span>PULSE</span></div>
      <a href="index.html" class="status-pill no-print">&#8592; Back to Form</a>
    </div>
  </header>

  <main class="section">
    <div class="container shell">
      <div class="app-card reveal visible">
        <?php if (!$isPost): ?>
          <div class="err-banner" style="display:block;">No application data received. Please submit the form first.</div>
          <a href="index.html" class="btn btn-primary">Open Application Form</a>

        <?php elseif (!empty($errors)): ?>
          <div class="err-banner" style="display:block;">
            <strong>Unable to process application:</strong>
            <ul style="margin:0.45rem 0 0;padding-left:1.25rem;">
              <?php foreach ($errors as $e): ?>
                <li><?php echo $e; ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <a href="index.html" class="btn btn-primary">Return to Form</a>

        <?php else: ?>
          <div class="ok-banner">
            <div>
              <h2>Application Received Successfully!</h2>
              <p>Candidate: <strong><?php echo $fullName; ?></strong> &bull; Submitted on <?php echo $submittedAt; ?></p>
            </div>
            <div class="app-id"><?php echo $appId; ?></div>
          </div>

          <h3 class="sec-h">Candidate Information</h3>
          <table class="info-tbl">
            <tbody>
              <tr><th scope="row">Full Name</th><td><?php echo $fullName; ?></td></tr>
              <tr><th scope="row">Email Address</th><td><?php echo $email; ?></td></tr>
              <tr><th scope="row">Mobile Number</th><td>+91 <?php echo $phone; ?></td></tr>
              <tr><th scope="row">Current City</th><td><?php echo $city; ?></td></tr>
              <tr><th scope="row">Date of Birth</th><td><?php echo $dobFmt; ?></td></tr>
              <tr><th scope="row">Gender</th><td><?php echo $gender; ?></td></tr>
            </tbody>
          </table>

          <h3 class="sec-h">Academic Profile</h3>
          <table class="info-tbl">
            <tbody>
              <tr><th scope="row">College / University</th><td><?php echo $college; ?></td></tr>
              <tr><th scope="row">Degree &amp; Branch</th><td><?php echo $degree; ?></td></tr>
              <tr><th scope="row">Graduation Year</th><td><?php echo $gradYear; ?></td></tr>
              <tr><th scope="row">Current CGPA</th><td><strong><?php echo $cgpa; ?> / 10</strong></td></tr>
              <tr><th scope="row">GitHub / LinkedIn</th><td><?php echo $github !== '' ? $github : '<em>Not provided</em>'; ?></td></tr>
            </tbody>
          </table>

          <h3 class="sec-h">Role &amp; Technical Profile</h3>
          <table class="info-tbl">
            <tbody>
              <tr><th scope="row">Applied Role</th><td><strong><?php echo $role; ?></strong></td></tr>
              <tr><th scope="row">Work Mode</th><td><?php echo $workMode; ?></td></tr>
              <tr>
                <th scope="row">Skills</th>
                <td>
                  <div class="tag-list">
                    <?php foreach ($skills as $sk): ?>
                      <span><?php echo $sk; ?></span>
                    <?php endforeach; ?>
                  </div>
                </td>
              </tr>
              <tr>
                <th scope="row">Experience</th>
                <td><?php echo ($hasExp === 'Experienced' && $company !== '') ? $company : $hasExp; ?></td>
              </tr>
              <tr><th scope="row">Applicant Pitch</th><td><?php echo nl2br($summary); ?></td></tr>
            </tbody>
          </table>

          <div class="actions no-print" style="margin-top:1.5rem;">
            <button type="button" class="btn btn-primary" onclick="window.print();">Print / Save PDF</button>
            <a href="index.html" class="btn btn-ghost">Submit New Application</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container foot-inner">
      <p>&copy; 2026 CareerPulse Portal &bull; BCSL504 Web Technology Lab</p>
      <p>Formatted via PHP Server-Side Script</p>
    </div>
  </footer>
</body>
</html>

<?php
function clean($value) { return trim((string)$value); }
$errors = [];
$fields = [
  'full_name' => clean($_POST['full_name'] ?? ''),
  'email' => clean($_POST['email'] ?? ''),
  'phone' => clean($_POST['phone'] ?? ''),
  'dob' => clean($_POST['dob'] ?? ''),
  'gender' => clean($_POST['gender'] ?? ''),
  'course' => clean($_POST['course'] ?? ''),
  'institution' => clean($_POST['institution'] ?? ''),
  'address' => clean($_POST['address'] ?? '')
];
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: registration.php'); exit; }
if ($fields['full_name'] === '') $errors[] = 'Full name is required.';
if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if (!preg_match('/^[0-9+\-\s]{8,16}$/', $fields['phone'])) $errors[] = 'Enter a valid phone number.';
if ($fields['course'] === '') $errors[] = 'Course / programme is required.';
if (empty($_POST['confirm'])) $errors[] = 'Please confirm that the information is accurate.';
function h($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
$pageTitle = 'Submission Result'; $activePage = 'registration'; require __DIR__ . '/includes/header.php';
?>
<section class="page-intro wrap"><p class="eyebrow">FORM SUBMISSION</p><h1><?= $errors ? 'Please review your details.' : 'Application received.' ?><span>.</span></h1></section>
<section class="result-wrap wrap">
<?php if ($errors): ?>
  <div class="result-card"><div class="result-icon error">!</div><h2>There are a few things to fix</h2><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul><a class="btn btn-primary" href="registration.php">Back to form</a></div>
<?php else: ?>
  <div class="result-card"><div class="result-icon">✓</div><p class="eyebrow">SUCCESSFUL SUBMISSION</p><h2>Thank you, <?= h($fields['full_name']) ?>!</h2><p class="muted">Your submitted information is displayed below.</p>
    <div class="submitted-grid">
      <?php $labels = ['full_name'=>'Full name','email'=>'Email address','phone'=>'Phone number','dob'=>'Date of birth','gender'=>'Gender','course'=>'Course / programme','institution'=>'Institution','address'=>'Address / additional details']; foreach ($labels as $key=>$label): if ($fields[$key] !== ''): ?>
      <div><small><?= h($label) ?></small><strong><?= nl2br(h($fields[$key])) ?></strong></div>
      <?php endif; endforeach; ?>
    </div>
    <button class="btn btn-outline" onclick="window.print()">Print application</button> <a class="btn btn-primary" href="registration.php">Submit another</a>
  </div>
<?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

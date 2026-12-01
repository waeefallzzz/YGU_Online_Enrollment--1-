<?php
session_start();
require_once __DIR__ . '/includes/lib.php';
require_once __DIR__ . '/includes/applications.php';

$application = ['name' => '', 'email' => '', 'type' => '', 'program' => ''];
$errors = [];
$receipt = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($application as $field => $value) {
        $application[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    }

    if (!is_string($_POST['csrf'] ?? null) || !ygu_csrf_ok()) {
        $errors[] = 'The form expired or the upload was too large. Select your files and try again.';
    } else {
        if (!preg_match('/^[^\p{C}]{1,120}$/uD', $application['name'])) {
            $errors[] = 'Enter your full name.';
        }
        if (strlen($application['email']) > 254 || !filter_var($application['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }
        if (!isset(YGU_APPLICATION_TYPES[$application['type']])) {
            $errors[] = 'Select an applicant type.';
        }
        if (!isset(YGU_APPLICATION_PROGRAMS[$application['program']])) {
            $errors[] = 'Select a degree program.';
        }

        $documents = [];
        if (!$errors) {
            $required = ygu_application_required_documents($application['type']);
            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            foreach (YGU_APPLICATION_DOCUMENTS as $key => $label) {
                $file = $_FILES[$key] ?? [];
                $uploadError = $file['error'] ?? UPLOAD_ERR_NO_FILE;
                if ($uploadError === UPLOAD_ERR_NO_FILE && !in_array($key, $required, true)) {
                    continue;
                }
                if ($uploadError !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null) ||
                    !is_uploaded_file($file['tmp_name']) || $file['size'] <= 0 ||
                    $file['size'] > YGU_APPLICATION_FILE_LIMIT) {
                    $errors[] = $label . ' requires a file up to 2 MB.';
                    continue;
                }
                $mime = $fileInfo->file($file['tmp_name']);
                if (!isset(YGU_APPLICATION_FILE_TYPES[$mime])) {
                    $errors[] = $label . ' must be a PDF, JPG or PNG.';
                    continue;
                }
                $content = file_get_contents($file['tmp_name']);
                if ($content === false) {
                    $errors[] = $label . ' could not be read. Select the file again.';
                    continue;
                }
                $documents[$key] = [$mime, $content];
            }
        }

        if (!$errors) {
            $allowDatabaseUnavailable = true;
            require __DIR__ . '/conn.php';
            $application['school_year'] = $BRAND['school_year'];
            $application['semester'] = $BRAND['semester'];
            $reference = $conn && mysqli_set_charset($conn, 'utf8mb4') && ygu_application_tables($conn)
                ? ygu_save_application($conn, $application, $documents)
                : null;
            if ($reference !== null) {
                unset($_SESSION['csrf']);
                $_SESSION['application_receipt'] = $reference;
                header('Location: apply.php?submitted=1', true, 303);
                exit;
            }
            $errors[] = 'The application could not be saved. Select your files and try again later.';
            http_response_code(503);
        }
    }
} elseif (isset($_GET['submitted'])) {
    $receipt = $_SESSION['application_receipt'] ?? '';
}

header('Cache-Control: no-store');
$role = 'public';
$pageTitle = 'Apply Online';
$activeNav = 'admissions.php';
$wide = true;
include __DIR__ . '/includes/header.php';
?>

<div class="page-banner">
  <div class="inner">
    <div class="crumbs">Admissions</div>
    <h1>Apply online</h1>
    <p>A.Y. <?php echo e($BRAND['school_year']); ?> &middot; <?php echo e($BRAND['semester']); ?></p>
  </div>
</div>

<section class="section">
  <div class="inner">
    <?php if ($receipt !== '') { ?>
      <div class="alert alert-success" role="status">
        <h2>Application received</h2>
        <p>Save your reference number <strong><?php echo e($receipt); ?></strong>. The Admissions Office can use it to locate your application when you follow up.</p>
      </div>
      <a class="btn-outline" href="admissions.php">Back to Admissions</a>
    <?php } else { ?>
      <?php if ($errors) { ?>
        <div class="alert alert-error" role="alert">
          <p>Please review the following and reselect your files before submitting.</p>
          <ul><?php foreach ($errors as $error) { ?><li><?php echo e($error); ?></li><?php } ?></ul>
        </div>
      <?php } ?>
      <form method="post" action="apply.php" enctype="multipart/form-data" class="form-narrow">
        <?php echo ygu_csrf_field(); ?>
        <div class="card">
          <h2>Applicant details</h2>
          <div class="form-grid">
            <div class="field">
              <label for="name">Full name</label>
              <input id="name" name="name" autocomplete="name" maxlength="120" required value="<?php echo e($application['name']); ?>">
            </div>
            <div class="field">
              <label for="email">Email address</label>
              <input type="email" id="email" name="email" autocomplete="email" maxlength="254" required value="<?php echo e($application['email']); ?>">
            </div>
            <div class="field">
              <label for="type">Applicant type</label>
              <select id="type" name="type" required>
                <option value="">Select applicant type</option>
                <?php foreach (YGU_APPLICATION_TYPES as $value => $label) { ?>
                  <option value="<?php echo e($value); ?>" <?php echo $application['type'] === $value ? 'selected' : ''; ?>><?php echo e($label); ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="field">
              <label for="program">Degree program</label>
              <select id="program" name="program" required>
                <option value="">Select a program</option>
                <?php foreach (YGU_APPLICATION_PROGRAMS as $value => $label) { ?>
                  <option value="<?php echo e($value); ?>" <?php echo $application['program'] === $value ? 'selected' : ''; ?>><?php echo e($value . ' — ' . $label); ?></option>
                <?php } ?>
              </select>
            </div>
          </div>
        </div>
        <div class="card">
          <h2>Required documents</h2>
          <p>Upload a PDF, JPG or PNG up to 2 MB per document. Signed-in administrators use these files to review your application.</p>
          <?php foreach (YGU_APPLICATION_DOCUMENTS as $key => $label) {
              $common = in_array($key, ['good_moral', 'birth_certificate', 'id_photos'], true);
              $note = $common ? '' : ($key === 'report_card' ? ' · New students' : ' · Transferees');
          ?>
            <div class="field">
              <label for="<?php echo e($key); ?>"><?php echo e($label . $note); ?></label>
              <input type="file" id="<?php echo e($key); ?>" name="<?php echo e($key); ?>" accept=".pdf,.jpg,.jpeg,.png"<?php echo $common ? ' required' : ''; ?>>
            </div>
          <?php } ?>
        </div>
        <div class="form-actions-end"><button class="btn btn-gold" type="submit">Submit application</button></div>
      </form>
    <?php } ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

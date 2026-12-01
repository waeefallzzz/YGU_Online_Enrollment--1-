<?php
session_start();
require __DIR__ . '/logcheck.php';
require __DIR__ . '/includes/conn.php';
require_once __DIR__ . '/../includes/lib.php';
require_once __DIR__ . '/../includes/applications.php';

header('Cache-Control: no-store');
if (!mysqli_set_charset($conn, 'utf8mb4') || !ygu_application_tables($conn)) {
    http_response_code(503);
    exit('Applications are temporarily unavailable.');
}

if (isset($_GET['document'])) {
    $documentId = (int) filter_input(INPUT_GET, 'document', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $stmt = mysqli_prepare($conn, "SELECT document_type, mime_type, content FROM admission_documents WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $documentId);
    mysqli_stmt_execute($stmt);
    $document = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if (!$document || !isset(YGU_APPLICATION_FILE_TYPES[$document['mime_type']], YGU_APPLICATION_DOCUMENTS[$document['document_type']])) {
        http_response_code(404);
        exit('Document not found.');
    }

    $filename = $document['document_type'] . '.' . YGU_APPLICATION_FILE_TYPES[$document['mime_type']];
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('X-Content-Type-Options: nosniff');
    header('Content-Length: ' . strlen($document['content']));
    echo $document['content'];
    exit;
}

$id = (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$pendingOnly = ($_GET['status'] ?? '') === 'pending';
$listUrl = 'applications.php' . ($pendingOnly ? '?status=pending' : '');
$pageParam = $pendingOnly ? '&page=' : '?page=';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$id || !is_string($_POST['csrf'] ?? null) || !ygu_csrf_ok()) {
        http_response_code(400);
        $error = 'The review form expired. Try again.';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE admission_applications SET reviewed_at = CURRENT_TIMESTAMP
            WHERE id = ? AND reviewed_at IS NULL");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        $saved = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        if ($saved) {
            header('Location: applications.php?id=' . $id, true, 303);
            exit;
        }
        $error = 'Could not save the review. Try again.';
    }
}

$application = null;
$documents = [];
$applications = [];
if ($id) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM admission_applications WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $application = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if ($application) {
        $stmt = mysqli_prepare($conn, "SELECT id, document_type FROM admission_documents
            WHERE application_id = ? ORDER BY id");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $documents = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);
    } else {
        http_response_code(404);
    }
} else {
    $page = (int) filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100000]]) ?: 1;
    $offset = ($page - 1) * 25;
    $where = $pendingOnly ? ' WHERE reviewed_at IS NULL' : '';
    $result = mysqli_query($conn, "SELECT id, reference, full_name, program, submitted_at, reviewed_at
        FROM admission_applications$where ORDER BY id DESC LIMIT 26 OFFSET $offset");
    if ($result) {
        $applications = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $error = 'Applications could not be loaded. Try again.';
    }
}

$role = 'admin';
$pageTitle = 'Admission Applications';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div><h1>Admission applications</h1><p>Review submissions from prospective students.</p></div>
  <?php if ($id) { ?><a class="btn-outline" href="applications.php">Back to applications</a><?php } ?>
</div>

<?php if ($error !== '') { ?><p class="alert alert-error" role="alert"><?php echo e($error); ?></p><?php } ?>
<?php if ($id && !$application) { ?>
  <p>Application not found.</p>
<?php } elseif ($application) { ?>
  <section class="card">
    <h2><?php echo e($application['full_name']); ?></h2>
    <div class="kv-row"><span>Reference</span><strong><?php echo e($application['reference']); ?></strong></div>
    <div class="kv-row"><span>Email</span><strong><?php echo e($application['email']); ?></strong></div>
    <div class="kv-row"><span>Applicant type</span><strong><?php echo e(YGU_APPLICATION_TYPES[$application['applicant_type']]); ?></strong></div>
    <div class="kv-row"><span>Program</span><strong><?php echo e($application['program']); ?></strong></div>
    <div class="kv-row"><span>Term</span><strong><?php echo e($application['school_year'] . ' · ' . $application['semester']); ?></strong></div>
    <div class="kv-row"><span>Submitted</span><strong><?php echo e($application['submitted_at']); ?></strong></div>
  </section>
  <section class="card">
    <h2>Submitted documents</h2>
    <ul class="checklist">
      <?php foreach ($documents as $document) { ?>
        <li><a href="applications.php?document=<?php echo e($document['id']); ?>" download><?php echo e(YGU_APPLICATION_DOCUMENTS[$document['document_type']]); ?></a></li>
      <?php } ?>
    </ul>
    <?php if ($application['reviewed_at']) { ?>
      <p>Reviewed on <?php echo e($application['reviewed_at']); ?></p>
    <?php } else { ?>
      <form method="post" action="applications.php?id=<?php echo e($id); ?>">
        <?php echo ygu_csrf_field(); ?>
        <button class="btn" type="submit">Mark as reviewed</button>
      </form>
    <?php } ?>
  </section>
<?php } else { ?>
  <div class="tabs">
    <a href="applications.php"<?php echo !$pendingOnly ? ' class="on" aria-current="page"' : ''; ?>>All applications</a>
    <a href="applications.php?status=pending"<?php echo $pendingOnly ? ' class="on" aria-current="page"' : ''; ?>>Pending review</a>
  </div>
  <div class="card table-wrap">
    <?php if (!$applications) { ?>
      <p class="empty">No applications to display.</p>
    <?php } else { ?>
      <table class="table">
        <thead><tr><th>Applicant</th><th>Program</th><th>Submitted</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach (array_slice($applications, 0, 25) as $row) { ?>
            <tr>
              <td><?php echo e($row['full_name']); ?><br><span class="muted"><?php echo e($row['reference']); ?></span></td>
              <td><?php echo e($row['program']); ?></td>
              <td><?php echo e($row['submitted_at']); ?></td>
              <td><?php echo $row['reviewed_at'] ? 'Reviewed' : 'Awaiting review'; ?></td>
              <td><a href="applications.php?id=<?php echo e($row['id']); ?>">View application</a></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    <?php } ?>
    <?php if ($page > 1) { ?><a class="btn-outline" href="<?php echo e($listUrl . $pageParam . ($page - 1)); ?>">Previous page</a><?php } ?>
    <?php if (count($applications) > 25) { ?><a class="btn-outline" href="<?php echo e($listUrl . $pageParam . ($page + 1)); ?>">Next page</a><?php } ?>
  </div>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

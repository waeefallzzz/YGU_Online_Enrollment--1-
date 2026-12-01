<?php
session_start();
require __DIR__ . '/logcheck.php';
require_once __DIR__ . '/../includes/lib.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    header('Location: userreg.php#students');
    exit;
}

require __DIR__ . '/includes/conn.php';
$stmt = mysqli_prepare($conn, "SELECT account.username, student.studnum, student.fname, student.lname
    FROM studenttbl AS student JOIN usertbl AS account ON account.ID = student.accountID
    WHERE student.ID = ? AND account.user_type = 'student'");
if (!$stmt) {
    http_response_code(503);
    exit('Student login accounts are temporarily unavailable.');
}
mysqli_stmt_bind_param($stmt, 'i', $id);
$result = mysqli_stmt_execute($stmt) ? mysqli_stmt_get_result($stmt) : false;
$account = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($stmt);

$error = '';
$username = $account['username'] ?? '';
if (!$account) {
    http_response_code(404);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(is_string($_POST['username'] ?? null) ? $_POST['username'] : '');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirmation = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

    if (!is_string($_POST['csrf'] ?? null) || !ygu_csrf_ok()) {
        $error = 'Your form expired. Try saving again.';
    } elseif (!preg_match('/^.{1,11}$/usD', $username)) {
        $error = 'Enter a username with 1 to 11 characters.';
    } elseif ($password !== $confirmation) {
        $error = 'The new passwords do not match.';
    } elseif (strlen($password) > 72 || strpos($password, "\0") !== false) {
        $error = 'Use a password of up to 72 bytes.';
    } else {
        $hash = null;
        if ($password !== '') {
            $hash = ygu_password_hash_for_storage($conn, $password);
            if ($hash === null) {
                $error = 'The database could not prepare secure password storage.';
            }
        }

        if ($error === '') {
            // Check for a conflicting username in the same statement as the update.
            $stmt = mysqli_prepare($conn, "UPDATE usertbl AS account
                JOIN studenttbl AS student ON student.accountID = account.ID
                LEFT JOIN usertbl AS existing ON existing.username = ? AND existing.ID <> account.ID
                SET account.username = ?, account.password = COALESCE(?, account.password)
                WHERE student.ID = ? AND account.user_type = 'student' AND existing.ID IS NULL");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'sssi', $username, $username, $hash, $id);
                $saved = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0;
                mysqli_stmt_close($stmt);
            }
            if (!empty($saved)) {
                $_SESSION['student_account_notice'] = 'Student credentials updated.';
                header('Location: userreg.php#students', true, 303);
                exit;
            }
            $error = $username === $account['username'] && $password === ''
                ? 'Enter a new username or password.'
                : 'Could not save these credentials. The username may already be in use.';
        }
    }
}

$role = 'admin';
$pageTitle = 'Edit Student Login';
$activeNav = 'userreg.php';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div><h1>Edit student login</h1><p><?php if ($account) { echo e(trim($account['fname'] . ' ' . $account['lname']) . ' / ' . $account['studnum']); } ?></p></div>
  <a class="btn btn-ghost" href="userreg.php#students">&larr; Back to users</a>
</div>

<?php if (!$account) { ?>
  <p class="alert alert-error" role="alert">Student login account not found.</p>
<?php } else { ?>
  <?php if ($error !== '') { ?><p class="alert alert-error" role="alert"><?php echo e($error); ?></p><?php } ?>
  <form method="post" class="form-narrow" action="studentaccount.php?id=<?php echo e($id); ?>">
    <?php echo ygu_csrf_field(); ?>
    <div class="card">
      <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" autocomplete="username" required maxlength="11" value="<?php echo e($username); ?>">
      </div>
      <div class="field">
        <label for="password">New password</label>
        <input type="password" id="password" name="password" autocomplete="new-password" maxlength="72" aria-describedby="password-hint">
        <p class="muted" id="password-hint">Leave both password fields blank to keep the current password.</p>
      </div>
      <div class="field">
        <label for="confirm_password">Confirm new password</label>
        <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" maxlength="72">
      </div>
    </div>
    <div class="form-actions-end"><button type="submit" class="btn btn-gold">Save changes</button></div>
  </form>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

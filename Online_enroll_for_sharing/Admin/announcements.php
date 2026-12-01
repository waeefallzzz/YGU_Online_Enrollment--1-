<?php
session_start();
include('logcheck.php');
include('includes/conn.php');
require_once __DIR__ . '/../includes/lib.php';
ygu_schema($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!ygu_csrf_ok()) {
        $_SESSION['flash'] = ['error', 'Your session expired. Please try again.'];
    } elseif ($_POST['action'] === 'add') {
        $title = trim((string)(isset($_POST['title']) ? $_POST['title'] : ''));
        $body  = trim((string)(isset($_POST['body']) ? $_POST['body'] : ''));
        if ($title === '' || $body === '') {
            $_SESSION['flash'] = ['error', 'Please enter both a title and a message.'];
        } else {
            $title = ygu_cut($title, 150);
            $body  = ygu_cut($body, 2000);
            $by    = $_SESSION['username'];
            $st = mysqli_prepare($conn, "INSERT INTO announcements_tbl (title, body, posted_by) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($st, 'sss', $title, $body, $by);
            mysqli_stmt_execute($st);
            mysqli_stmt_close($st);
            $_SESSION['flash'] = ['success', 'Announcement posted.'];
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = (int)(isset($_POST['aid']) ? $_POST['aid'] : 0);
        $st = mysqli_prepare($conn, "DELETE FROM announcements_tbl WHERE ID = ?");
        mysqli_stmt_bind_param($st, 'i', $id);
        mysqli_stmt_execute($st);
        mysqli_stmt_close($st);
        $_SESSION['flash'] = ['success', 'Announcement deleted.'];
    }
    header('Location: announcements.php');
    exit;
}

$flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : null;
unset($_SESSION['flash']);
$list = ygu_announcements($conn, 50);

$role = 'admin';
$pageTitle = 'Announcements';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>Announcements</h1>
    <p>Posts appear on the public website and on every student's home page.</p>
  </div>
</div>

<?php if ($flash) { ?><div class="alert alert-<?php echo e($flash[0]); ?>"><?php echo e($flash[1]); ?></div><?php } ?>

<div class="two-col">
  <div class="card">
    <h2>Posted announcements</h2>
    <?php if (!$list) { ?><p class="empty">Nothing has been posted yet.</p><?php } ?>
    <?php foreach ($list as $a) { ?>
      <div class="announce">
        <div class="when"><?php echo e(date('M j, Y g:i A', strtotime($a['created_at']))); ?> &middot; <?php echo e($a['posted_by']); ?></div>
        <h3><?php echo e($a['title']); ?></h3>
        <p><?php echo e($a['body']); ?></p>
        <form method="POST" class="inline-form" onsubmit="return confirm('Delete this announcement?');">
          <?php echo ygu_csrf_field(); ?>
          <input type="hidden" name="aid" value="<?php echo (int)$a['ID']; ?>">
          <button class="btn-link no" name="action" value="delete" style="margin-top:8px">Delete</button>
        </form>
      </div>
    <?php } ?>
  </div>

  <form method="POST" class="card">
    <h2>New announcement</h2>
    <?php echo ygu_csrf_field(); ?>
    <div class="form-grid" style="grid-template-columns:1fr">
      <div class="field"><label for="title">Title <em>*</em></label>
        <input type="text" id="title" name="title" maxlength="150" required></div>
      <div class="field"><label for="body">Message <em>*</em></label>
        <textarea id="body" name="body" maxlength="2000" required style="min-height:140px"></textarea></div>
    </div>
    <div class="form-actions" style="margin-top:16px">
      <button class="btn btn-gold" name="action" value="add">Post announcement</button>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

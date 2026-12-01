<?php
session_start();
require_once __DIR__ . '/includes/brand.php';

/* Already signed in? Go straight to the right portal. */
if (isset($_SESSION['logcheck']) && isset($_SESSION['type']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . ($_SESSION['type'] === 'admin' ? 'Admin/adminindex.php' : 'student/studentindex.php'));
    exit;
}

$MAX_TRIES = 5;      /* failed attempts allowed ... */
$LOCK_SECONDS = 30;  /* ... before sign-in is paused for this long */

$selected = (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'admin' : 'student';
$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

    if (!empty($_SESSION['login_lock']) && time() < $_SESSION['login_lock']) {
        $wait = $_SESSION['login_lock'] - time();
        $loginError = 'Too many failed attempts. Please wait ' . $wait . ' second' . ($wait === 1 ? '' : 's') . ' and try again.';
    } else {
        $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';
        $row = null;

        if ($username !== '' && $password !== '' && strlen($username) <= 100 && strlen($password) <= 100) {
            require __DIR__ . '/conn.php';
            require_once __DIR__ . '/includes/lib.php';
            $isAdmin = $selected === 'admin';
            $typeSql = $isAdmin ? "user_type = 'admin'" : "user_type <> 'admin'";
            $st = mysqli_prepare($conn, "SELECT ID, username, password, user_type FROM usertbl WHERE username = ? AND $typeSql ORDER BY ID");
            if ($st) {
                mysqli_stmt_bind_param($st, 's', $username);
                mysqli_stmt_execute($st);
                $res = mysqli_stmt_get_result($st);
                while ($res && ($account = mysqli_fetch_assoc($res))) {
                    if (ygu_password_matches($password, $account['password'])) {
                        $row = $account;
                        break;
                    }
                }
                mysqli_stmt_close($st);
            }
        }

        if (!$row) {
            $_SESSION['login_fail'] = (isset($_SESSION['login_fail']) ? $_SESSION['login_fail'] : 0) + 1;
            if ($_SESSION['login_fail'] >= $MAX_TRIES) {
                $_SESSION['login_lock'] = time() + $LOCK_SECONDS;
                $_SESSION['login_fail'] = 0;
            }
            $loginError = 'Incorrect username or password. Please check that the correct account type is selected.';
        } else {
            unset($_SESSION['login_fail'], $_SESSION['login_lock']);
            session_regenerate_id(true);
            $_SESSION['username'] = $row['username'];
            $_SESSION['logcheck'] = 1;
            $_SESSION['userID'] = $row['ID'];

            if ($row['user_type'] === 'admin') {
                $_SESSION['type'] = 'admin';
                header('Location: Admin/adminindex.php');
                exit;
            }

            $_SESSION['type'] = 'student';
            $sid = (string)$row['ID'];
            $s2 = mysqli_prepare($conn, "SELECT studnum FROM studenttbl WHERE accountID = ? LIMIT 1");
            mysqli_stmt_bind_param($s2, 's', $sid);
            mysqli_stmt_execute($s2);
            $r2 = mysqli_stmt_get_result($s2);
            if ($r2 && ($srow = mysqli_fetch_assoc($r2))) { $_SESSION['studnum'] = $srow['studnum']; }
            header('Location: student/studentindex.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in &middot; <?php echo e($BRAND['name']); ?></title>
<link rel="icon" type="image/svg+xml" href="<?php echo e($BRAND['favicon']); ?>">
<link rel="stylesheet" href="assets/ygu.css">
</head>
<body class="auth-page">

<main class="auth-split">

  <section class="auth-form">
    <a class="auth-logo" href="index.php">
      <img src="<?php echo e($BRAND['logo']); ?>" alt="">
      <span><?php echo e($BRAND['name']); ?></span>
    </a>

    <div class="auth-main">
      <p class="auth-eyebrow">Welcome back</p>
      <h1>Sign in to your portal</h1>

      <form method="POST" autocomplete="on">
      <div class="seg" role="radiogroup" aria-label="Account type">
        <input type="radio" name="role" id="role-student" value="student" <?php echo $selected === 'student' ? 'checked' : ''; ?>>
        <label for="role-student">Student</label>
        <input type="radio" name="role" id="role-admin" value="admin" <?php echo $selected === 'admin' ? 'checked' : ''; ?>>
        <label for="role-admin">Administrator</label>
      </div>

      <?php if ($loginError !== '') { ?><div class="alert alert-error" role="alert"><?php echo e($loginError); ?></div><?php } ?>

      <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="100" required autofocus autocomplete="username"
               value="<?php echo isset($username) ? e($username) : ''; ?>" placeholder="Your school username">
      </div>

      <div class="field">
        <label for="password">Password</label>
        <div class="pw">
          <input type="password" id="password" name="password" maxlength="100" required autocomplete="current-password" placeholder="Your password">
          <button type="button" class="pw-toggle" id="pw-toggle" aria-label="Show password">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>

      <input type="submit" name="submit" value="Sign in" class="btn auth-submit">
    </form>
    </div>

    <div class="auth-foot">
      <p>Forgot your password? Visit the Registrar's Office with your school ID.</p>
      <p>New to <?php echo e($BRAND['short']); ?>? <a href="admissions.php">See how to enroll</a> &middot; <a href="index.php">&larr; Back to the website</a></p>
    </div>
  </section>

  <aside class="auth-visual">
    <div class="auth-quote">
      <div class="auth-motto"><?php echo e($BRAND['motto']); ?></div>
      <div class="auth-sub"><?php echo e($BRAND['tagline']); ?></div>
    </div>
  </aside>

</main>

<script>
  (function () {
    var btn = document.getElementById('pw-toggle'), input = document.getElementById('password');
    btn.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      btn.classList.toggle('on', show);
    });
  })();
</script>

</body>
</html>

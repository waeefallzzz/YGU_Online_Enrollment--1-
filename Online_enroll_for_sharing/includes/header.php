<?php
// Set the page title and role before including this file.
// A form can set $activeNav to highlight its parent page.
require_once __DIR__ . '/lib.php';

$role      = isset($role) ? $role : 'public';
$pageTitle = isset($pageTitle) ? $pageTitle : '';
$extraHead = isset($extraHead) ? $extraHead : '';
$wide      = isset($wide) ? $wide : false;
$root      = ($role === 'public') ? '' : '../';
$current   = isset($activeNav) ? $activeNav : basename($_SERVER['PHP_SELF']);
$menuHomeLabel = 'Home';

if (isset($conn)) { ygu_schema($conn); }

if ($role === 'admin') {
    $menuHome = 'adminindex.php';
    $menuHomeLabel = 'Dashboard';
    $menuGroups = [
        'Student records' => [
            'Admission applications' => 'applications.php',
            'Users' => 'userreg.php',
            'Enrollments' => 'enrollments.php',
        ],
    ];
    $menuLinks = [
        'Courses' => 'subjectreg.php',
        'Announcements' => 'announcements.php',
        'Reports' => 'report.php',
    ];
    $nav = [
        $menuHomeLabel => $menuHome,
    ] + $menuGroups['Student records'] + $menuLinks;
} elseif ($role === 'student') {
    $menuGroups = [
        'Academics' => [
            'My Courses' => 'myenrollment.php',
            'Enroll in Courses' => 'enroll.php',
            'Curriculum' => 'curriculum.php',
            'Enrollment Calendar' => 'enrollmentcalendar.php',
        ],
    ];
    $menuHome = 'studentindex.php';
    $menuLinks = ['Profile' => 'studentprofile.php'];
    $nav = [
        'Home'        => 'studentindex.php',
        'Profile'     => 'studentprofile.php',
        'My Courses' => 'myenrollment.php',
        'Enroll in Courses' => 'enroll.php',
        'Curriculum'  => 'curriculum.php',
        'Enrollment Calendar' => 'enrollmentcalendar.php',
    ];
} else {
    $menuGroups = $PUBLIC_NAV_GROUPS;
    $menuHome = 'index.php';
    $menuLinks = ['Admissions' => 'admissions.php', 'News' => 'news.php'];
    $nav = [
        'Home'       => 'index.php',
    ] + $PUBLIC_NAV_GROUPS['About'] + $PUBLIC_NAV_GROUPS['Academics'] + [
        'Admissions' => 'admissions.php',
        'News'       => 'news.php',
    ];
    /* Portal button: "My Portal" if signed in, otherwise "Portal Login" */
    if (isset($_SESSION['logcheck']) && isset($_SESSION['type'])) {
        $cta = ['My Portal', $_SESSION['type'] === 'admin' ? 'Admin/adminindex.php' : 'student/studentindex.php'];
    } else {
        $cta = ['Portal Login', 'login.php'];
    }
}
$logout = 'includes/logout.php';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($pageTitle ? $pageTitle . ' · ' : ''); ?><?php echo e($BRAND['name']); ?></title>
<link rel="icon" type="image/svg+xml" href="<?php echo $root . e($BRAND['favicon']); ?>">
<link rel="stylesheet" href="<?php echo $root; ?>assets/ygu.css">
<?php echo $extraHead; ?>
</head>
<body>

<div class="site-header compact-header header-<?php echo e($role); ?>">

  <div class="topbar">
    <div class="inner topbar-inner">
      <a class="brand" href="<?php echo e(reset($nav)); ?>">
        <img src="<?php echo $root . e($BRAND['logo']); ?>" alt="" class="brand-logo">
        <span class="brand-text">
          <span class="brand-name"><?php echo e($BRAND['name']); ?></span>
          <span class="brand-tag">
            <?php if ($role !== 'admin') { ?>
              A.Y. <?php echo e(str_replace(' - ', '–', $BRAND['school_year'])); ?>
            <?php } else { ?>
              Administration<?php if (!empty($_SESSION['username'])) { ?> &middot; <?php echo e($_SESSION['username']); ?><?php } ?>
            <?php } ?>
          </span>
        </span>
      </a>

      <?php include __DIR__ . '/navigation.php'; ?>
      <?php if ($role === 'public') { ?>
        <div class="public-header-actions">
          <details class="header-search">
            <summary aria-label="Site search">
              <svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="6"/><path d="m14.5 14.5 5 5"/></svg>
            </summary>
            <form class="site-search" action="search.php" method="get" role="search">
              <input type="search" name="q" aria-label="Search the website" placeholder="Search the website" maxlength="120" required value="<?php echo e($searchQuery ?? ''); ?>">
              <button type="submit">Search</button>
            </form>
          </details>
          <a class="public-portal" href="<?php echo e($cta[1]); ?>"><?php echo e($cta[0]); ?></a>
        </div>
      <?php } else { ?>
        <div class="portal-header-actions">
          <a class="btn-outline" href="../index.php">School website</a>
          <a class="public-portal" href="<?php echo e($logout); ?>">Log out</a>
        </div>
      <?php } ?>
    </div>
  </div>

  <script src="<?php echo $root; ?>assets/public-nav.js" defer></script>

</div>

<main class="<?php echo $wide ? 'main-wide' : 'container'; ?>">

<?php
session_start();
require __DIR__ . '/logcheck.php';
require __DIR__ . '/includes/conn.php';
require_once __DIR__ . '/../includes/lib.php';

$student = ygu_student($conn);
$latest = $student ? ygu_latest_enrollment($conn, $student['studnum']) : null;
$canEnroll = $student && (!$latest || $latest['approved'] === '2');
$courses = [];
if ($canEnroll) {
    foreach (ygu_program_subjects($conn, $student['course']) as $row) {
        // Enrollment records identify courses by their catalog code.
        if ($row['subjectcode'] !== '' && strpos($row['subjectcode'], ',') === false) {
            $courses[$row['subjectcode']] = $courses[$row['subjectcode']] ?? $row;
        }
    }
}
$selected = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requested = $_POST['courses'] ?? [];
    if (!$canEnroll) {
        $error = 'Your current enrollment is pending or approved. Contact the Registrar to request changes.';
    } elseif (!is_string($_POST['csrf'] ?? null) || !ygu_csrf_ok()) {
        $error = 'The form expired. Select your courses again.';
    } elseif (!is_array($requested) || !$requested) {
        $error = 'Select at least one course.';
    } else {
        foreach ($requested as $code) {
            if (!is_string($code) || !isset($courses[$code])) {
                $error = 'Select only courses listed for your degree program.';
                break;
            }
            $selected[$code] = $courses[$code];
        }
        if ($error === '') {
            $codes = implode(',', array_keys($selected));
            $units = ygu_fees($selected)['units'];
            $studentNumber = $student['studnum'];
            // Check the latest status again as part of the insert.
            $stmt = mysqli_prepare($conn, "INSERT INTO student_subject (studentID, subjects, totalunits, approved)
                SELECT ?, ?, ?, '0' FROM DUAL
                WHERE COALESCE((SELECT approved FROM student_subject WHERE studentID = ? ORDER BY ID DESC LIMIT 1), '2') = '2'");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssis', $studentNumber, $codes, $units, $studentNumber);
                $saved = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
                mysqli_stmt_close($stmt);
                if ($saved) {
                    $_SESSION['flash'] = ['success', 'Your course selections were sent to the Registrar for review.'];
                    header('Location: myenrollment.php', true, 303);
                    exit;
                }
            }
            $error = 'Your enrollment could not be saved. Check My Courses before trying again.';
        }
    }
}

$role = 'student';
$pageTitle = 'Enroll in Courses';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>Enroll in courses</h1>
    <?php if ($student) { ?><p><?php echo e(ygu_course_name($student['course'])); ?></p><?php } ?>
  </div>
  <a class="btn-outline" href="myenrollment.php">My Courses</a>
</div>

<?php if ($error !== '') { ?><p class="alert alert-error" role="alert"><?php echo e($error); ?></p><?php } ?>

<?php if (!$student) { ?>
  <p class="alert alert-info">Contact the Registrar to link a student record to your account.</p>
<?php } elseif (!$canEnroll) { ?>
  <p class="alert alert-info">Your current enrollment is pending or approved. View its status under My Courses.</p>
<?php } elseif (!$courses) { ?>
  <p class="alert alert-info">There are no available courses for your degree program. Contact the Registrar for help.</p>
<?php } else { ?>
  <form method="post" action="enroll.php">
    <?php echo ygu_csrf_field(); ?>
    <section class="card table-wrap">
      <h2>Available courses</h2>
      <p>Choose one or more courses to send to the Registrar for approval.</p>
      <table class="table">
        <thead><tr><th scope="col">Select</th><th scope="col">Course</th><th scope="col">Units</th><th scope="col">Schedule</th></tr></thead>
        <tbody>
          <?php foreach ($courses as $code => $course) { ?>
            <tr>
              <td><input type="checkbox" name="courses[]" value="<?php echo e($code); ?>" aria-label="Select <?php echo e($course['subjecttitle']); ?>"<?php echo isset($selected[$code]) ? ' checked' : ''; ?>></td>
              <td><strong><?php echo e($code); ?></strong><br><?php echo e($course['subjecttitle']); ?></td>
              <td><?php echo e($course['numofunits']); ?></td>
              <td><?php echo e(trim($course['day'] . ' ' . $course['time']) ?: 'TBA'); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </section>
    <div class="form-actions-end"><button class="btn btn-gold" type="submit">Submit course enrollment</button></div>
  </form>
<?php } ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>

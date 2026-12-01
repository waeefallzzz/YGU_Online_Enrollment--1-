<?php
// Shared account, enrollment, and calendar functions.
require_once __DIR__ . '/brand.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

function ygu_password_matches(string $password, string $stored): bool {
    return password_get_info($stored)['algo']
        ? password_verify($password, $stored)
        : hash_equals($stored, $password);
}

function ygu_password_hash_for_storage($conn, string $password): ?string {
    $column = mysqli_query($conn, "SHOW COLUMNS FROM usertbl LIKE 'password'");
    $type = $column ? (mysqli_fetch_assoc($column)['Type'] ?? '') : '';
    if (!preg_match('/^varchar\((\d+)\)$/i', $type, $size)) {
        return null;
    }
    // Older database imports use varchar(11) for this column.
    if ((int) $size[1] < 255 &&
        !mysqli_query($conn, "ALTER TABLE usertbl MODIFY password VARCHAR(255) NOT NULL")) {
        return null;
    }
    return password_hash($password, PASSWORD_DEFAULT) ?: null;
}

// Bring older database imports up to date once per session.
function ygu_schema($conn) {
    if (!empty($_SESSION['schema_ok'])) { return; }

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS announcements_tbl (
        ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        body TEXT NOT NULL,
        posted_by VARCHAR(100) NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $r = mysqli_query($conn, "SELECT CHARACTER_MAXIMUM_LENGTH AS len FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'studenttbl' AND COLUMN_NAME = 'emailaddress'");
    if ($r && ($row = mysqli_fetch_assoc($r)) && (int)$row['len'] < 100) {
        mysqli_query($conn, "ALTER TABLE studenttbl MODIFY emailaddress VARCHAR(100) NOT NULL");
    }
    $_SESSION['schema_ok'] = 1;
}

/* Enrollment status codes stored in student_subject.approved:
   '0' = pending, '1' = approved, '2' = declined */
function ygu_status($code) {
    switch ((string)$code) {
        case '1': return ['Approved', 'approved'];
        case '2': return ['Declined', 'declined'];
        default:  return ['Pending',  'pending'];
    }
}

/* "IT201,IT202," or ",IT201,IT202" -> ['IT201','IT202'] (no blanks, no repeats) */
function ygu_codes($text) {
    $out = [];
    foreach (explode(',', (string)$text) as $c) {
        $c = trim($c);
        if ($c !== '' && !in_array($c, $out, true)) { $out[] = $c; }
    }
    return $out;
}

/* The student row that belongs to the logged-in account (or null). */
function ygu_student($conn) {
    if (empty($_SESSION['userID'])) { return null; }
    $id = (string)$_SESSION['userID'];
    $st = mysqli_prepare($conn, "SELECT * FROM studenttbl WHERE accountID = ? LIMIT 1");
    mysqli_stmt_bind_param($st, 's', $id);
    mysqli_stmt_execute($st);
    $res = mysqli_stmt_get_result($st);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($st);
    return $row ?: null;
}

/* Most recent enrollment form submitted by a student number (or null). */
function ygu_latest_enrollment($conn, $studnum) {
    $st = mysqli_prepare($conn, "SELECT * FROM student_subject WHERE studentID = ? ORDER BY ID DESC LIMIT 1");
    mysqli_stmt_bind_param($st, 's', $studnum);
    mysqli_stmt_execute($st);
    $res = mysqli_stmt_get_result($st);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($st);
    return $row ?: null;
}

/* Subjects (full rows) for a list of subject codes. */
function ygu_subjects_by_codes($conn, array $codes) {
    $rows = [];
    $st = mysqli_prepare($conn, "SELECT * FROM subjecttbl WHERE subjectcode = ? LIMIT 1");
    foreach ($codes as $c) {
        mysqli_stmt_bind_param($st, 's', $c);
        mysqli_stmt_execute($st);
        $res = mysqli_stmt_get_result($st);
        if ($res && ($r = mysqli_fetch_assoc($res))) { $rows[] = $r; }
    }
    mysqli_stmt_close($st);
    return $rows;
}

function ygu_program_subjects($conn, string $program): array {
    if ($program === '') {
        return [];
    }
    $stmt = mysqli_prepare($conn, "SELECT * FROM subjecttbl WHERE course_con = ? ORDER BY subjectcode, ID");
    if (!$stmt) {
        return [];
    }
    mysqli_stmt_bind_param($stmt, 's', $program);
    $result = mysqli_stmt_execute($stmt) ? mysqli_stmt_get_result($stmt) : false;
    $rows = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmt);
    return $rows;
}

function ygu_announcements($conn, $limit = 5) {
    $limit = max(1, (int)$limit);
    $rows = [];
    $res = mysqli_query($conn, "SELECT * FROM announcements_tbl ORDER BY created_at DESC, ID DESC LIMIT $limit");
    if ($res) { while ($r = mysqli_fetch_assoc($res)) { $rows[] = $r; } }
    return $rows;
}

/* Calendar entries that have not finished yet, soonest first. */
function ygu_upcoming(array $calendar, $limit = 4) {
    $today = date('Y-m-d');
    $out = [];
    foreach ($calendar as $ev) {
        $end = $ev[1] ? $ev[1] : $ev[0];
        if ($end >= $today) { $out[] = $ev; }
    }
    return array_slice($out, 0, $limit);
}

function ygu_date_range($start, $end) {
    $a = strtotime($start);
    if (!$end) { return date('M j, Y', $a); }
    $b = strtotime($end);
    if (date('Y-m', $a) === date('Y-m', $b)) { return date('M j', $a) . ' - ' . date('j, Y', $b); }
    return date('M j', $a) . ' - ' . date('M j, Y', $b);
}

/* Simple CSRF protection for admin forms that change data. */
function ygu_csrf() {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
    return $_SESSION['csrf'];
}
function ygu_csrf_field() {
    return '<input type="hidden" name="csrf" value="' . e(ygu_csrf()) . '">';
}
function ygu_csrf_ok() {
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

/* "Current" enrollment = the latest form each real student has submitted.
   Older forms from the same student are treated as superseded history.
   $status: null for all, or '0' / '1' / '2'. Returns rows joined with the student. */
function ygu_current_enrollments($conn, $status = null, $limit = 0) {
    $sql = "SELECT ss.ID AS eid, ss.studentID, ss.subjects, ss.totalunits, ss.approved,
                   s.fname, s.minitial, s.lname, s.course, s.yearlvl
            FROM student_subject ss
            JOIN studenttbl s ON s.studnum = ss.studentID
            WHERE ss.ID = (SELECT MAX(x.ID) FROM student_subject x WHERE x.studentID = ss.studentID)";
    if ($status !== null) { $sql .= " AND ss.approved = '" . mysqli_real_escape_string($conn, (string)$status) . "'"; }
    $sql .= " ORDER BY ss.ID DESC";
    if ($limit > 0) { $sql .= " LIMIT " . (int)$limit; }
    $rows = [];
    $res = mysqli_query($conn, $sql);
    if ($res) { while ($r = mysqli_fetch_assoc($res)) { $rows[] = $r; } }
    return $rows;
}

/* Fee computation (same rules as the original enrollment form):
   296 per unit, 1,500 per laboratory or tutorial subject,
   plus entrance 2,050, internet 150 and miscellaneous 50. */
function ygu_fees(array $subjectRows) {
    $units = 0; $extras = 0;
    foreach ($subjectRows as $s) {
        $units += (int)$s['numofunits'];
        if ((int)$s['islab'] === 1)      { $extras += 1500; }
        if ((int)$s['istutorial'] === 1) { $extras += 1500; }
    }
    $tuition = $units * 296;
    $fixed = 2050 + 150 + 50;
    return ['units' => $units, 'tuition' => $tuition, 'extras' => $extras, 'fixed' => $fixed, 'total' => $tuition + $extras + $fixed];
}

function ygu_course_name($code) {
    $names = ['bsit' => 'Bachelor of Science in Information Technology', 'bscs' => 'Bachelor of Science in Computer Science'];
    $k = strtolower(trim((string)$code));
    return isset($names[$k]) ? $names[$k] : strtoupper((string)$code);
}

/* Shorten text to $n characters (works with or without the mbstring extension). */
function ygu_cut($text, $n) {
    return function_exists('mb_substr') ? mb_substr($text, 0, $n) : substr($text, 0, $n);
}

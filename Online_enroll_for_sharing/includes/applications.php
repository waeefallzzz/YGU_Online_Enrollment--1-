<?php

const YGU_APPLICATION_FILE_LIMIT = 2 * 1024 * 1024;
const YGU_APPLICATION_TYPES = ['freshman' => 'New student', 'transfer' => 'Transferee'];
const YGU_APPLICATION_PROGRAMS = ['BSIT' => 'Information Technology', 'BSCS' => 'Computer Science'];
const YGU_APPLICATION_DOCUMENTS = [
    'report_card' => 'Report card (Form 138)',
    'good_moral' => 'Certificate of good moral character',
    'birth_certificate' => 'PSA birth certificate',
    'id_photos' => 'Two 2×2 ID photos in one file',
    'transcript' => 'Transcript of records',
    'dismissal' => 'Honorable dismissal',
];
const YGU_APPLICATION_FILE_TYPES = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];

function ygu_application_tables(mysqli $conn): bool {
    return mysqli_query($conn, "CREATE TABLE IF NOT EXISTS admission_applications (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        reference CHAR(16) NOT NULL UNIQUE,
        full_name VARCHAR(120) NOT NULL,
        email VARCHAR(254) NOT NULL,
        applicant_type VARCHAR(12) NOT NULL,
        program VARCHAR(4) NOT NULL,
        school_year VARCHAR(20) NOT NULL,
        semester VARCHAR(30) NOT NULL,
        submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        reviewed_at DATETIME DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4")
        && mysqli_query($conn, "CREATE TABLE IF NOT EXISTS admission_documents (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            application_id INT UNSIGNED NOT NULL,
            document_type VARCHAR(24) NOT NULL,
            mime_type VARCHAR(32) NOT NULL,
            content MEDIUMBLOB NOT NULL,
            UNIQUE KEY (application_id, document_type),
            FOREIGN KEY (application_id) REFERENCES admission_applications(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function ygu_application_required_documents(string $type): array {
    $common = ['good_moral', 'birth_certificate', 'id_photos'];
    return $type === 'transfer'
        ? array_merge($common, ['transcript', 'dismissal'])
        : array_merge(['report_card'], $common);
}

function ygu_pending_applications(mysqli $conn, int $limit): ?array {
    if (!ygu_application_tables($conn)) {
        return null;
    }
    $count = mysqli_query($conn, "SELECT COUNT(*) FROM admission_applications WHERE reviewed_at IS NULL");
    if (!$count) {
        return null;
    }
    $rows = [];
    if ($limit > 0) {
        $result = mysqli_query($conn, "SELECT id, reference, full_name, program, submitted_at
            FROM admission_applications WHERE reviewed_at IS NULL ORDER BY id DESC LIMIT $limit");
        if (!$result) {
            return null;
        }
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    return [
        'count' => (int) mysqli_fetch_row($count)[0],
        'rows' => $rows,
    ];
}

function ygu_save_application(mysqli $conn, array $application, array $documents): ?string {
    $reference = strtoupper(bin2hex(random_bytes(8)));
    if (!mysqli_begin_transaction($conn)) {
        return null;
    }

    // Save the application and all of its documents together.
    $saved = false;
    try {
        $stmt = mysqli_prepare($conn, "INSERT INTO admission_applications
            (reference, full_name, email, applicant_type, program, school_year, semester)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            return null;
        }
        mysqli_stmt_bind_param($stmt, 'sssssss', $reference, $application['name'], $application['email'],
            $application['type'], $application['program'], $application['school_year'], $application['semester']);
        $inserted = mysqli_stmt_execute($stmt);
        $id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        if (!$inserted) {
            return null;
        }

        $stmt = mysqli_prepare($conn, "INSERT INTO admission_documents
            (application_id, document_type, mime_type, content) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            return null;
        }
        $blob = null;
        mysqli_stmt_bind_param($stmt, 'issb', $id, $type, $mime, $blob);
        foreach ($documents as $type => [$mime, $content]) {
            if (!mysqli_stmt_send_long_data($stmt, 3, $content) || !mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                return null;
            }
        }
        mysqli_stmt_close($stmt);
        $saved = mysqli_commit($conn);
        return $saved ? $reference : null;
    } finally {
        if (!$saved) {
            mysqli_rollback($conn);
        }
    }
}

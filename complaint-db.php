<?php
/** Shared MySQL connection and table setup for the Frago complaint form. */

function FragoDb(): mysqli
{
    // Use the same database connection as the Book Call system.
    $config = require __DIR__ . '/book-call-config.php';
    $db = $config['db'] ?? [];

    $host = trim((string) ($db['host'] ?? '')) ?: 'localhost';
    $port = (int) ($db['port'] ?? 3306);
    // Local and live credentials are supplied by book-call-config.local.php
    // or by the corresponding environment variables.
    $user = (string) ($db['username'] ?? '') ?: 'root';
    $password = (string) ($db['password'] ?? '');
    $database = trim((string) ($db['database'] ?? '')) ?: 'tech_2026_manish';

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    // The Book Call database already exists and the database user may not have
    // permission to create databases, so connect directly to it.
    $mysqli = new mysqli($host, $user, $password, $database, $port);
    $mysqli->set_charset('utf8mb4');
    $mysqli->query("CREATE TABLE IF NOT EXISTS Frago_complaints (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        complaint_id VARCHAR(40) NOT NULL UNIQUE,
        customer_name VARCHAR(150) NOT NULL,
        department VARCHAR(150) NOT NULL,
        complaint_issue TEXT NOT NULL,
        mobile_number VARCHAR(20) NOT NULL,
        email VARCHAR(150) NOT NULL,
        attachment_name VARCHAR(255) DEFAULT NULL,
        attachment_path VARCHAR(500) DEFAULT NULL,
        complaint_status VARCHAR(30) NOT NULL DEFAULT 'Pending',
        status_updated_by VARCHAR(150) DEFAULT NULL,
        status_updated_at DATETIME DEFAULT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_Frago_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Keep installations created before the status feature compatible.
    $columns = [];
    $columnResult = $mysqli->query('SHOW COLUMNS FROM Frago_complaints');
    while ($column = $columnResult->fetch_assoc()) {
        $columns[$column['Field']] = true;
    }
    if (!isset($columns['complaint_status'])) {
        $mysqli->query("ALTER TABLE Frago_complaints ADD complaint_status VARCHAR(30) NOT NULL DEFAULT 'Pending' AFTER email");
    }
    if (!isset($columns['attachment_name'])) {
        $mysqli->query('ALTER TABLE Frago_complaints ADD attachment_name VARCHAR(255) DEFAULT NULL AFTER email');
    }
    if (!isset($columns['attachment_path'])) {
        $mysqli->query('ALTER TABLE Frago_complaints ADD attachment_path VARCHAR(500) DEFAULT NULL AFTER attachment_name');
    }
    if (!isset($columns['status_updated_by'])) {
        $mysqli->query('ALTER TABLE Frago_complaints ADD status_updated_by VARCHAR(150) DEFAULT NULL AFTER complaint_status');
    }
    if (!isset($columns['status_updated_at'])) {
        $mysqli->query('ALTER TABLE Frago_complaints ADD status_updated_at DATETIME DEFAULT NULL AFTER status_updated_by');
    }

    return $mysqli;
}

function FragoComplaintId(): string
{
    return 'FRG-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

/**
 * Validates and saves an optional image or document attached to a complaint.
 * Returns [original filename, web-relative path, absolute saved path].
 */
function FragoStoreAttachment(array $file, string $complaintId): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return [null, null, null];
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The attachment could not be uploaded. Please try again.');
    }
    if (($file['size'] ?? 0) > 10 * 1024 * 1024) {
        throw new RuntimeException('Attachment size must be 10 MB or less.');
    }

    $originalName = basename((string) ($file['name'] ?? 'attachment'));
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'doc', 'docx'];
    if (!in_array($extension, $allowedExtensions, true)) {
        throw new RuntimeException('Only JPG, PNG, WEBP, GIF, PDF, DOC, and DOCX files are allowed.');
    }

    $directory = __DIR__ . '/uploads/Frago-complaints';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('Attachment storage could not be created.');
    }
    $storedName = $complaintId . '-' . bin2hex(random_bytes(5)) . '.' . $extension;
    $absolutePath = $directory . '/' . $storedName;
    if (!move_uploaded_file($file['tmp_name'], $absolutePath)) {
        throw new RuntimeException('Attachment could not be saved. Please try again.');
    }

    return [$originalName, 'uploads/Frago-complaints/' . $storedName, $absolutePath];
}

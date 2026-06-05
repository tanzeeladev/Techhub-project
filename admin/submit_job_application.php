<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// ============================================================
//  Get & validate form fields
// ============================================================
$full_name     = trim($_POST['full_name']     ?? '');
$email         = trim($_POST['email']         ?? '');
$phone         = trim($_POST['phone']         ?? '');
$experience    = trim($_POST['experience']    ?? '');
$skills        = trim($_POST['skills']        ?? '');
$linkedin_url  = trim($_POST['linkedin_url']  ?? '');
$portfolio_url = trim($_POST['portfolio_url'] ?? '');
$cover_message = trim($_POST['cover_message'] ?? '');
$job_id        = trim($_POST['job_id']        ?? '');
$job_title     = trim($_POST['job_title']     ?? '');

if (empty($full_name) || empty($email) || empty($experience) || empty($skills)) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

// ============================================================
//  Handle Resume Upload
// ============================================================
$resume_path = null;

if (!empty($_FILES['resume']['name'])) {
    $file    = $_FILES['resume'];
    $maxSize = 5 * 1024 * 1024;
    $allowed = ['pdf', 'doc', 'docx'];
    $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['size'] > $maxSize) {
        echo json_encode(['success' => false, 'message' => 'Resume file is too large. Max 5MB allowed.']);
        exit;
    }
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Only PDF, DOC, DOCX files are allowed.']);
        exit;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'File upload error. Please try again.']);
        exit;
    }

    $uploadDir = __DIR__ . '/uploads/resumes/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $newFileName = 'resume_' . time() . '_' . uniqid() . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
        echo json_encode(['success' => false, 'message' => 'Could not save resume. Please try again.']);
        exit;
    }

    $resume_path = 'uploads/resumes/' . $newFileName;
}

// ============================================================
//  Save to Database
// ============================================================
try {
    $stmt = $pdo->prepare("
        INSERT INTO job_applications
            (job_id, job_title, full_name, email, phone, experience, skills,
             linkedin_url, portfolio_url, cover_message, resume_path, status, created_at)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
    ");

    $stmt->execute([
        $job_id        ?: null,
        $job_title,
        $full_name,
        $email,
        $phone,
        $experience,
        $skills,
        $linkedin_url  ?: null,
        $portfolio_url ?: null,
        $cover_message ?: null,
        $resume_path
    ]);

    echo json_encode([
        'success'   => true,
        'applicant' => $full_name,
        'position'  => $job_title ?: 'Open Application'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error. Please try again later.'
    ]);
}
?>
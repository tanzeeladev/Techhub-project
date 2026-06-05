<?php
// submit_application.php
// Yeh file apply.html ke same folder mein honi chahiye

require_once 'admin/config/db.php';

// File upload helper function
function uploadFile($fieldName, $allowedTypes, $maxSize = 5 * 1024 * 1024) {
    if (empty($_FILES[$fieldName]['name'])) return null;

    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $size = $_FILES[$fieldName]['size'];
    $ext  = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));

    if ($size > $maxSize) {
        die("<script>alert('$fieldName: File 5MB se bari hai.'); history.back();</script>");
    }
    if (!in_array($ext, $allowedTypes)) {
        die("<script>alert('$fieldName: File type allowed nahi.'); history.back();</script>");
    }

    $newName = uniqid('doc_', true) . '.' . $ext;
    move_uploaded_file($_FILES[$fieldName]['tmp_name'], $uploadDir . $newName);
    return $newName;
}

// Sirf POST allow karo
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: apply.html');
    exit;
}

// Input clean karo
function clean($val) {
    return htmlspecialchars(strip_tags(trim($val)));
}

$candidate_name    = clean($_POST['candidate_name']    ?? '');
$father_name       = clean($_POST['father_name']       ?? '');
$cnic              = clean($_POST['cnic']              ?? '');
$branch            = clean($_POST['branch']            ?? '');
$dob               = clean($_POST['dob']               ?? '');
$phone             = clean($_POST['phone']             ?? '');
$email             = filter_var(trim($_POST['email']   ?? ''), FILTER_SANITIZE_EMAIL);
$domicile          = clean($_POST['domicile']          ?? '');
$qualification     = clean($_POST['qualification']     ?? '');
$address           = clean($_POST['address']           ?? '');
$first_preference  = clean($_POST['first_preference']  ?? '');
$second_preference = clean($_POST['second_preference'] ?? '');

// File upload karo
$passport_photo = uploadFile('passport_photo', ['jpg','jpeg','png','webp']);
$cnic_photo     = uploadFile('cnic_photo',     ['jpg','jpeg','png','webp']);
$last_degree    = uploadFile('last_degree',    ['jpg','jpeg','png','webp','pdf']);

// Database mein save karo
try {
    $stmt = $pdo->prepare("
        INSERT INTO applications
            (candidate_name, father_name, cnic, branch, dob, phone, email,
             domicile, qualification, address, first_preference, second_preference,
             passport_photo, cnic_photo, last_degree, status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
    ");

    $stmt->execute([
        $candidate_name, $father_name, $cnic, $branch, $dob, $phone, $email,
        $domicile, $qualification, $address, $first_preference, $second_preference,
        $passport_photo, $cnic_photo, $last_degree
    ]);

    header('Location: apply.html?success=1');
    exit;

} catch (PDOException $e) {
    error_log('Error: ' . $e->getMessage());
    die("<script>alert('Database error: " . addslashes($e->getMessage()) . "'); history.back();</script>");
}
?>
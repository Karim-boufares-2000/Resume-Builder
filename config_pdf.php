<?php
require_once __DIR__ . '/vendor/autoload.php';

// دالة التحقق من البيانات
function hasData($value) {
    if (is_array($value)) {
        return !empty(array_filter($value));
    }
    return !empty(trim($value));
}

// استقبال وتطهير البيانات الأساسية
$first_name = htmlspecialchars($_POST['first_name'] ?? '');
$last_name  = htmlspecialchars($_POST['last_name'] ?? '');
$job_title  = htmlspecialchars($_POST['job_title'] ?? '');
$email      = htmlspecialchars($_POST['email'] ?? '');
$phone      = htmlspecialchars($_POST['phone'] ?? '');
$address    = htmlspecialchars($_POST['address'] ?? '');
$summary    = htmlspecialchars($_POST['summary'] ?? '');
$linkedin   = htmlspecialchars($_POST['linkedin'] ?? '');
$github     = htmlspecialchars($_POST['github'] ?? '');
$portfolio  = htmlspecialchars($_POST['portfolio'] ?? '');
$projects   = htmlspecialchars($_POST['projects'] ?? '');
$certs      = htmlspecialchars($_POST['certs'] ?? '');

// استقبال المصفوفات
$skills    = $_POST['skills'] ?? []; 
$languages = $_POST['languages'] ?? [];

// معالجة الصورة
$image_html = '';
if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] == 0) {
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    $img_path = $upload_dir . time() . '_' . $_FILES['profile_img']['name'];
    if (move_uploaded_file($_FILES['profile_img']['tmp_name'], $img_path)) {
        $image_html = '<img src="' . $img_path . '" class="profile-img">';
    }
}
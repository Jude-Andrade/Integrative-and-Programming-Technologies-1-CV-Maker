<?php
$name = '';
$job_title = '';
$email = '';
$phone = '';
$location = '';
$profile = '';
$experience = '';
$education = '';
$skills = '';
$projects = '';
$certifications = '';
$achievements = '';
$profile_image = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $job_title = $_POST['job_title'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $location = $_POST['location'] ?? '';
    $profile = $_POST['profile'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $education = $_POST['education'] ?? '';
    $skills = $_POST['skills'] ?? '';
    $projects = $_POST['projects'] ?? '';
    $certifications = $_POST['certifications'] ?? '';
    $achievements = $_POST['achievements'] ?? '';

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['size'] > 0) {
        $upload_dir = './assets/uploads/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file = $_FILES['profile_image'];
        $filename = time() . '_' . basename($file['name']);
        $filepath = $upload_dir . $filename;

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($file['type'], $allowed_types)) {
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $profile_image = $filepath;
            }
        }
    }
}

require_once 'views/displayinfo.php';
?>
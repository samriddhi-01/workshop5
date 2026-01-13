<?php

function formatName($name) {
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    $skills = explode(',', $string);
    return array_map('trim', $skills);
}

function saveStudent($name, $email, $skillsArray) {
    $file = fopen("students.txt", "a");
    if (!$file) {
        throw new Exception("Unable to open students file");
    }

    $skills = implode('|', $skillsArray);
    fwrite($file, "$name,$email,$skills\n");
    fclose($file);
}

function uploadPortfolioFile($file) {
    $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    if ($file['error'] !== 0) {
        throw new Exception("File upload error");
    }

    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception("Invalid file type");
    }

    if ($file['size'] > $maxSize) {
        throw new Exception("File size exceeds 2MB");
    }

    if (!is_dir('uploads')) {
        throw new Exception("Uploads directory does not exist");
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = 'portfolio_' . time() . '.' . $extension;

    if (!move_uploaded_file($file['tmp_name'], 'uploads/' . $newName)) {
        throw new Exception("Failed to move uploaded file");
    }

    return $newName;
}

?>
<?php
include "db_connection.php";

function testValidation($data) {
    $first_name = isset($data['first_name']) ? trim($data['first_name']) : '';
    $last_name = isset($data['last_name']) ? trim($data['last_name']) : '';
    $dob = isset($data['dob']) ? $data['dob'] : '';
    $email = isset($data['email']) ? trim($data['email']) : '';
    $mobile = isset($data['mobile']) ? trim($data['mobile']) : '';

    $errors = [];

    if (empty($first_name)) {
        $errors[] = "First name is required.";
    } else if (!preg_match("/^[a-zA-Z-' ]*$/", $first_name)) {
        $errors[] = "First name contains invalid characters.";
    } else if (strlen($first_name) > 50) {
        $errors[] = "First name must not exceed 50 characters.";
    }

    if (empty($last_name)) {
        $errors[] = "Last name is required.";
    } else if (!preg_match("/^[a-zA-Z-' ]*$/", $last_name)) {
        $errors[] = "Last name contains invalid characters.";
    } else if (strlen($last_name) > 50) {
        $errors[] = "Last name must not exceed 50 characters.";
    }

    if (empty($dob)) {
        $errors[] = "Date of birth is required.";
    } else {
        $birth_date = new DateTime($dob);
        $current_date = new DateTime();
        $age = $current_date->diff($birth_date)->y;

        if ($age < 1 || $age > 120) {
            $errors[] = "Invalid date of birth. Age must be between 1 and 120 years.";
        }
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } else if (strlen($email) > 100) {
        $errors[] = "Email must not exceed 100 characters.";
    }

    if (empty($mobile)) {
        $errors[] = "Mobile number is required.";
    } else if (!preg_match('/^[\+]?[1-9][\d]{0,15}$/', $mobile)) {
        $errors[] = "Invalid mobile number format.";
    } else if (strlen($mobile) > 15) {
        $errors[] = "Mobile number must not exceed 15 digits.";
    }

    return $errors;
}

echo "<h2>Input Validation Test Results</h2>\n";

$test_cases = [
    "Valid input" => [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'dob' => '1990-01-01',
        'email' => 'john.doe@example.com',
        'mobile' => '+1234567890'
    ],
    "Empty first name" => [
        'first_name' => '',
        'last_name' => 'Doe',
        'dob' => '1990-01-01',
        'email' => 'john.doe@example.com',
        'mobile' => '+1234567890'
    ],
    "Invalid characters in name" => [
        'first_name' => 'John123',
        'last_name' => 'Doe',
        'dob' => '1990-01-01',
        'email' => 'john.doe@example.com',
        'mobile' => '+1234567890'
    ],
    "Invalid date of birth (too young)" => [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'dob' => '2024-01-01',
        'email' => 'john.doe@example.com',
        'mobile' => '+1234567890'
    ],
    "Invalid email format" => [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'dob' => '1990-01-01',
        'email' => 'invalid-email',
        'mobile' => '+1234567890'
    ],
    "Invalid mobile number" => [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'dob' => '1990-01-01',
        'email' => 'john.doe@example.com',
        'mobile' => 'invalid-mobile'
    ]
];

foreach ($test_cases as $test_name => $test_data) {
    echo "<h3>Test: $test_name</h3>\n";
    $errors = testValidation($test_data);
    
    if (empty($errors)) {
        echo "<p style='color: green;'>Result: PASSED - No validation errors</p>\n";
    } else {
        echo "<p style='color: red;'>Result: FAILED - Validation errors:</p>\n";
        echo "<ul>\n";
        foreach ($errors as $error) {
            echo "<li>$error</li>\n";
        }
        echo "</ul>\n";
    }
    echo "<hr>\n";
}

echo "<p><a href='index.php'>Return to Registration Form</a></p>\n";
?>
<?php
// Database configuration
$host = 'localhost';
$dbname = 'educonnect_db';
$username = 'root';
$password = '';

// Form data
$student_name = $_POST['student_name'] ?? '';
$student_email = $_POST['student_email'] ?? '';
$student_phone = $_POST['student_phone'] ?? '';
$parents_phone = $_POST['parents_phone'] ?? '';
$address = $_POST['address'] ?? '';
$class = $_POST['class'] ?? '';

// Validation
$errors = [];

if (empty($student_name)) {
    $errors[] = 'Student name is required';
}

if (empty($student_email) || !filter_var($student_email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid student email is required';
}

if (empty($student_phone)) {
    $errors[] = 'Student phone number is required';
}

if (empty($parents_phone)) {
    $errors[] = 'Parents phone number is required';
}

if (empty($address)) {
    $errors[] = 'Address is required';
}

if (empty($class)) {
    $errors[] = 'Class selection is required';
}

// If there are validation errors, return error response
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

try {
    // Create database connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create table if it doesn't exist
    $createTable = "CREATE TABLE IF NOT EXISTS contact_submissions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_name VARCHAR(255) NOT NULL,
        student_email VARCHAR(255) NOT NULL,
        student_phone VARCHAR(50) NOT NULL,
        parents_phone VARCHAR(50) NOT NULL,
        address TEXT NOT NULL,
        class VARCHAR(100) NOT NULL,
        submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($createTable);
    
    // Prepare and execute the insert statement
    $stmt = $pdo->prepare("INSERT INTO contact_submissions (student_name, student_email, student_phone, parents_phone, address, class) VALUES (?, ?, ?, ?, ?, ?)");
    
    $stmt->execute([$student_name, $student_email, $student_phone, $parents_phone, $address, $class]);
    
    // Send email notification (optional)
    $to = "admin@educonnect.ae";
    $subject = "New Contact Form Submission";
    $message = "
    New contact form submission received:
    
    Student Name: $student_name
    Student Email: $student_email
    Student Phone: $student_phone
    Parents Phone: $parents_phone
    Address: $address
    Class: $class
    Submission Date: " . date('Y-m-d H:i:s') . "
    ";
    
    $headers = "From: noreply@educonnect.ae\r\n";
    $headers .= "Reply-To: $student_email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Uncomment the line below to enable email notifications
    // mail($to, $subject, $message, $headers);
    
    // Return success response
    echo json_encode(['success' => true, 'message' => 'Form submitted successfully!']);
    
} catch (PDOException $e) {
    // Log error to file
    error_log("Database Error: " . $e->getMessage());
    
    // Return error response
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'An error occurred while processing your request. Please try again later.']);
}

// Alternative: Save to file if database is not available
if (!isset($pdo)) {
    $data = [
        'student_name' => $student_name,
        'student_email' => $student_email,
        'student_phone' => $student_phone,
        'parents_phone' => $parents_phone,
        'address' => $address,
        'class' => $class,
        'submission_date' => date('Y-m-d H:i:s')
    ];
    
    $filename = 'contact_submissions.json';
    $submissions = [];
    
    if (file_exists($filename)) {
        $submissions = json_decode(file_get_contents($filename), true) ?? [];
    }
    
    $submissions[] = $data;
    
    if (file_put_contents($filename, json_encode($submissions, JSON_PRETTY_PRINT))) {
        echo json_encode(['success' => true, 'message' => 'Form submitted successfully!']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'An error occurred while saving your submission. Please try again later.']);
    }
}
?> 
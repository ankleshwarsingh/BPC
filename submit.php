<?php
// DB connection details
$host = "localhost";
$username = "root"; // change if needed
$password = "";     // change if needed
$database = "bit_virat"; // change to your DB

// Create DB connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data safely
$student_name = $_POST['student_name'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$father_name = $_POST['father_name'];
$state = $_POST['state'];
$city = $_POST['city'];
$course = $_POST['course'];
$authorization = isset($_POST['authorization']) ? 1 : 0;

// Insert into DB
$sql = "INSERT INTO admissions (student_name, mobile, email, father_name, state, city, course, authorization)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssi", $student_name, $mobile, $email, $father_name, $state, $city, $course, $authorization);

if ($stmt->execute()) {
    // Email to you
    $to = "gmail_id@gmail.com";
    $subject = "New Admission Application Received";
    $message = "
    <h3>New Admission Form Submitted</h3>
    <p><strong>Name:</strong> $student_name</p>
    <p><strong>Mobile:</strong> +91 $mobile</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Father's Name:</strong> $father_name</p>
    <p><strong>State:</strong> $state</p>
    <p><strong>City:</strong> $city</p>
    <p><strong>Course:</strong> $course</p>
    <p><strong>Authorization:</strong> " . ($authorization ? 'Yes' : 'No') . "</p>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: admission-form@yourdomain.com";

    mail($to, $subject, $message, $headers);

    echo "<script>alert('Form submitted successfully!'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

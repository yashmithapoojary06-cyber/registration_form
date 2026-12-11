
<?php
session_start();

function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

if (
    !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    die("Invalid form submission. Please go back and try again.");
}

$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$dob = trim($_POST['dob'] ?? '');
$gender = trim($_POST['gender'] ?? '');
$application = trim($_POST['application'] ?? '');
$qualification = trim($_POST['qualification'] ?? '');
$address = trim($_POST['address'] ?? '');

if ($fullname === '') {
    $errors[] = "Full name is required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}

if (!preg_match('/^[0-9]{10}$/', $mobile)) {
    $errors[] = "Mobile number must contain exactly 10 digits.";
}

$allowedGenders = ['Male', 'Female', 'Other'];
if (!in_array($gender, $allowedGenders, true)) {
    $errors[] = "Please select a valid gender.";
}

$allowedApplications = [
    'Student Registration',
    'Job Application',
    'Course Registration',
    'General Registration'
];

if (!in_array($application, $allowedApplications, true)) {
    $errors[] = "Please select a valid application type.";
}

if ($dob === '') {
    $errors[] = "Date of birth is required.";
}

if ($qualification === '') {
    $errors[] = "Qualification is required.";
}

if ($address === '') {
    $errors[] = "Address is required.";
}

if (!isset($_POST['declaration'])) {
    $errors[] = "Please accept the declaration.";
}

if (!empty($errors)) {
    echo "<h2>Form Submission Failed</h2><ul>";
    foreach ($errors as $error) {
        echo "<li>" . clean($error) . "</li>";
    }
    echo "</ul><a href='index.php'>Go Back</a>";
    exit;
}

$details = [
    "Full Name" => $fullname,
    "Email Address" => $email,
    "Mobile Number" => $mobile,
    "Date of Birth" => $dob,
    "Gender" => $gender,
    "Application Type" => $application,
    "Qualification" => $qualification,
    "Address" => $address
];

session_regenerate_id(true);
unset($_SESSION['csrf_token']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="success-container">

    <div class="success-icon">✓</div>

    <h1>Registration Successful!</h1>

    <p class="success-message">
        Your application has been submitted successfully.
    </p>

    <h2>Application Details</h2>

    <table>
        <?php foreach ($details as $label => $value): ?>
            <tr>
                <th><?php echo clean($label); ?></th>
                <td><?php echo clean($value); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <button onclick="window.print()">Print Application</button>

    <a href="index.php" class="back-link">Back to Home</a>

</div>

</body>
</html>

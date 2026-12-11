
<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Registration Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Smart Registration Portal</h1>
    <p>Simple • Secure • Online Registration</p>
</header>

<div class="container">
    <h2>Application Form</h2>
    <p class="subtitle">Please fill in your details below.</p>

    <form action="process.php" method="POST" id="registrationForm">

        <input type="hidden" name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="fullname" placeholder="Enter your full name" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="example@gmail.com" required>
        </div>

        <div class="form-group">
            <label>Mobile Number</label>
            <input type="tel" name="mobile" placeholder="10-digit mobile number"
                   pattern="[0-9]{10}" maxlength="10" required>
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="dob" required>
        </div>

        <div class="form-group">
            <label>Gender</label>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Application Type</label>
            <select name="application" required>
                <option value="">Select Application</option>
                <option>Student Registration</option>
                <option>Job Application</option>
                <option>Course Registration</option>
                <option>General Registration</option>
            </select>
        </div>

        <div class="form-group">
            <label>Qualification</label>
            <input type="text" name="qualification"
                   placeholder="Enter your qualification" required>
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address" rows="4"
                      placeholder="Enter your address" required></textarea>
        </div>

        <div class="checkbox">
            <input type="checkbox" name="declaration" value="yes" required>
            <label>I confirm that the information provided is correct.</label>
        </div>

        <button type="submit">Submit Application</button>
        <button type="reset" class="reset-btn">Reset Form</button>

    </form>
</div>

<footer>
    <p>© 2026 Smart Registration Portal</p>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>

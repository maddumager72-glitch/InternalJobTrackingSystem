
<?php
require_once 'config/database.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name'] ?? '');
    $employee_id = trim($_POST['employee_id'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $job_title = trim($_POST['job_title'] ?? '');
    $requested_role = $_POST['requested_role'] ?? 'applicant';

    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Allowed registration roles
    $allowed_roles = [
        'applicant',
        'admin',
        'recruitment',
        'interviewer',
        'management'
    ];

    if (
        $full_name === '' ||
        $email === '' ||
        $password === '' ||
        $confirm_password === ''
    ) {
        $error = 'Please fill in all required fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';

    } elseif (
    $phone !== '' &&
    !preg_match('/^(?:0|94|\+94)7[0-9]{8}$/', $phone)
    ) {
    $error = 'Please enter a valid Sri Lankan mobile number.';


    } elseif (!in_array($requested_role, $allowed_roles, true)) {
        $error = 'Invalid account type selected.';

    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';

    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';

    } else {

        try {

            // Check duplicate email or employee ID
            $check = $pdo->prepare(
                "SELECT user_id FROM users
                 WHERE email = ?
                 OR (employee_id = ? AND ? <> '')"
            );

            $check->execute([
                $email,
                $employee_id,
                $employee_id
            ]);

            if ($check->fetch()) {

                $error = 'Email address or Employee ID already exists.';

            } else {

                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Applicant accounts are activated automatically.
                // Privileged accounts require administrator approval.

                if ($requested_role === 'applicant') {

                    $actual_role = 'applicant';
                    $saved_requested_role = null;
                    $account_status = 'active';

                } else {

                    $actual_role = 'applicant';
                    $saved_requested_role = $requested_role;
                    $account_status = 'pending';
                }

                $sql = "INSERT INTO users
                    (
                        full_name,
                        employee_id,
                        email,
                        phone,
                        department,
                        job_title,
                        password,
                        role,
                        requested_role,
                        account_status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $full_name,
                    $employee_id !== '' ? $employee_id : null,
                    $email,
                    $phone,
                    $department,
                    $job_title,
                    $hashed_password,
                    $actual_role,
                    $saved_requested_role,
                    $account_status
                ]);

                if ($requested_role === 'applicant') {

                    $success = 'Registration successful! You can now log in.';

                } else {

                    $success = 'Registration submitted successfully! Your account is waiting for administrator approval.';
                }
            }

        } catch (PDOException $e) {

            $error = 'Registration failed. Please try again.';

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Sign Up - Internal Job Tracking System</title>

<style>

* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f4f9;
    margin: 0;
    padding: 30px 15px;
}

.container {
    max-width: 550px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #17365d;
}

p {
    text-align: center;
    color: #666;
}

label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}

input, select {
    width: 100%;
    padding: 11px;
    margin-top: 7px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    width: 100%;
    padding: 13px;
    margin-top: 25px;
    background: #17365d;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background: #24548a;
}

.success {
    background: #d4edda;
    color: #155724;
    padding: 12px;
    border-radius: 5px;
}

.error {
    background: #f8d7da;
    color: #721c24;
    padding: 12px;
    border-radius: 5px;
}

.info {
    background: #e8f0fe;
    color: #17365d;
    padding: 12px;
    border-radius: 5px;
    margin-top: 15px;
    font-size: 13px;
}

.login-link {
    margin-top: 20px;
    text-align: center;
}

</style>

</head>

<body>

<div class="container">

<h2>Create Your Account</h2>

<p>Internal Job Application Tracking System</p>

<?php if ($success): ?>

    <div class="success">
        <?= htmlspecialchars($success) ?>
    </div>

<?php endif; ?>

<?php if ($error): ?>

    <div class="error">
        <?= htmlspecialchars($error) ?>
    </div>

<?php endif; ?>

<form method="POST" action="">

    <label>Full Name *</label>

    <input type="text"
    name="full_name"
    maxlength="150"
    required>

    <label>Employee ID</label>

    <input type="text"
    name="employee_id"
    maxlength="50">

    <label>Email Address *</label>

    <input type="email"
    name="email"
    maxlength="150"
    required>

   

    <label>Phone Number</label>

    <input
    type="tel"
    name="phone"
    maxlength="12"
    placeholder="0771234567"
    pattern="(0|94|\+94)7[0-9]{8}"
    title="Enter a valid Sri Lankan mobile number (0771234567 or +94771234567)"
>

    <label>Department</label>

    <input type="text"
    name="department"
    maxlength="150">

    <label>Job Title</label>

    <input type="text"
    name="job_title"
    maxlength="150">

    <label>Select Account Type *</label>

    <select name="requested_role" required>

        <option value="applicant">Employee / Applicant</option>

        <option value="admin">Administrator</option>

        <option value="recruitment">Recruitment Officer</option>

        <option value="interviewer">Interview Panel Member</option>

        <option value="management">Management Officer</option>

    </select>

 

    <label>Password *</label>

    <input type="password"
    name="password"
    minlength="8"
    required>

    <label>Confirm Password *</label>

    <input type="password"
    name="confirm_password"
    minlength="8"
    required>

    <button type="submit">
        Create Account
    </button>

</form>

<div class="login-link">

    Already have an account?

    <a href="login.php">Login</a>

</div>

</div>

</body>
</html>

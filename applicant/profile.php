
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicant Profile</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            color: #263247;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #172b4d;
            color: white;
            position: fixed;
            padding: 25px 18px;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #dce5f5;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 8px;
            border-radius: 7px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #315b9b;
            color: white;
        }

        .main {
            margin-left: 240px;
            padding: 30px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header p {
            color: #718096;
            margin-top: 8px;
        }

        .profile-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 1000px;
        }

        .profile-top {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 25px;
            border-bottom: 1px solid #edf0f5;
            margin-bottom: 25px;
        }

        .avatar {
            width: 85px;
            height: 85px;
            background: #315b9b;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            font-weight: bold;
        }

        .profile-top p {
            color: #718096;
            margin-top: 7px;
        }

        .section {
            margin-bottom: 30px;
        }

        .section h2 {
            font-size: 19px;
            color: #315b9b;
            margin-bottom: 20px;
            border-bottom: 1px solid #edf0f5;
            padding-bottom: 12px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .field {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, textarea {
            padding: 12px;
            border: 1px solid #dce2eb;
            border-radius: 6px;
            font-size: 14px;
        }

        input:disabled {
            background: #f1f3f7;
            color: #718096;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .button {
            background: #315b9b;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 6px;
            cursor: pointer;
        }

        .password-section {
            background: #f8faff;
            padding: 22px;
            border-radius: 10px;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .profile-top {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Job Tracking System</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="vacancies.php">Available Vacancies</a>
    <a href="my_applications.php">My Applications</a>
    <a href="application_status.php">Application Status</a>
    <a href="profile.php" class="active">My Profile</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">

    <div class="header">
        <h1>My Profile</h1>
        <p>View and update your personal information.</p>
    </div>

    <div class="profile-container">

        <div class="profile-top">

            <div class="avatar">JD</div>

            <div>
                <h2>John Doe</h2>
                <p>Applicant | Employee ID: EMP-001</p>
                <p>john.doe@gmail.com</p>
            </div>

        </div>

        <div class="section">

            <h2>Personal Information</h2>

            <form>

                <div class="form-grid">

                    <div class="field">
                        <label>Full Name</label>
                        <input type="text" value="John Doe">
                    </div>

                    <div class="field">
                        <label>Employee ID</label>
                        <input type="text" value="EMP-001" disabled>
                    </div>

                    <div class="field">
                        <label>Email Address</label>
                        <input type="email" value="john.doe@gmail.com" disabled>
                    </div>

                    <div class="field">
                        <label>Contact Number</label>
                        <input type="tel" value="0771234567">
                    </div>

                    <div class="field">
                        <label>Department</label>
                        <input type="text" value="Information Technology">
                    </div>

                    <div class="field">
                        <label>Current Designation</label>
                        <input type="text" value="Development Officer">
                    </div>

                    <div class="field">
                        <label>NIC Number</label>
                        <input type="text" value="199012345678">
                    </div>

                    <div class="field">
                        <label>Date of Birth</label>
                        <input type="date" value="1990-05-15">
                    </div>

                    <div class="field" style="grid-column: 1 / -1;">
                        <label>Address</label>
                        <textarea>Colombo, Sri Lanka</textarea>
                    </div>

                </div>

                <br>

                <button type="button" class="button">
                    Update Profile
                </button>

            </form>

        </div>

        <div class="section password-section">

            <h2>Change Password</h2>

            <div class="form-grid">

                <div class="field">
                    <label>Current Password</label>
                    <input type="password" placeholder="Enter current password">
                </div>

                <div class="field">
                    <label>New Password</label>
                    <input type="password" placeholder="Enter new password">
                </div>

                <div class="field">
                    <label>Confirm New Password</label>
                    <input type="password" placeholder="Confirm new password">
                </div>

            </div>

            <br>

            <button type="button" class="button">
                Change Password
            </button>

        </div>

    </div>

</div>

</body>
</html>

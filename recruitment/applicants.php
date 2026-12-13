
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application Details</title>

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
            width: 245px;
            height: 100vh;
            background: #172b4d;
            color: white;
            position: fixed;
            padding: 25px 18px;
        }

        .sidebar h2 {
            font-size: 19px;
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
            margin-left: 245px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .user {
            background: white;
            padding: 12px 18px;
            border-radius: 8px;
        }

        .profile-header {
            background: #315b9b;
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .profile-header h2 {
            margin-bottom: 10px;
        }

        .profile-header p {
            margin-top: 7px;
            color: #e5edfa;
        }

        .status {
            display: inline-block;
            background: #d9f5e5;
            color: #187544;
            padding: 7px 13px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            padding: 24px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .panel h3 {
            font-size: 18px;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f5;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail label {
            display: block;
            color: #718096;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .detail p {
            font-size: 14px;
            font-weight: bold;
            color: #263247;
        }

        .document {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px 0;
            border-bottom: 1px solid #edf0f5;
            gap: 12px;
        }

        .document a {
            color: #315b9b;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }

        .summary p {
            padding: 11px 0;
            border-bottom: 1px solid #edf0f5;
            font-size: 14px;
        }

        .summary strong {
            display: block;
            margin-bottom: 5px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .button {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }

        .primary {
            background: #315b9b;
            color: white;
        }

        .secondary {
            background: #e8edf5;
            color: #263247;
        }

        .note {
            color: #718096;
            font-size: 13px;
            margin-top: 18px;
        }

        @media(max-width: 950px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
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

            .topbar {
                flex-wrap: wrap;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Recruitment Portal</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="manage_vacancies.php">Manage Vacancies</a>
    <a href="applicants.php" class="active">Applications</a>
    <a href="shortlisting.php">Shortlisting</a>
    <a href="interviews.php">Interview Scheduling</a>
    <a href="panel_members.php">Interview Panel</a>
    <a href="reports.php">Reports</a>
    <a href="profile.php">My Profile</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <h1>Application Details</h1>
        <div class="user">Recruitment Officer</div>
    </div>

    <div class="profile-header">
        <span class="status">Shortlisted</span>
        <h2>Nimal</h2>
        <p>Application ID: APP-001</p>
        <p>Employee ID: EMP-001</p>
        <p>Applied for: Information Technology Officer</p>
    </div>

    <div class="content-grid">

        <div>

            <div class="panel">
                <h3>Personal Information</h3>

                <div class="details-grid">
                    <div class="detail">
                        <label>Full Name</label>
                        <p>Nimal</p>
                    </div>

                    <div class="detail">
                        <label>Employee ID</label>
                        <p>EMP-001</p>
                    </div>

                    <div class="detail">
                        <label>Email Address</label>
                        <p>nimal@gmail.com</p>
                    </div>

                    <div class="detail">
                        <label>Phone Number</label>
                        <p>0771234567</p>
                    </div>

                    <div class="detail">
                        <label>Department</label>
                        <p>Information Technology</p>
                    </div>

                    <div class="detail">
                        <label>Current Designation</label>
                        <p>Development Officer</p>
                    </div>
                </div>
            </div>

            <div class="panel">
                <h3>Educational Qualifications</h3>

                <div class="details-grid">
                    <div class="detail">
                        <label>Highest Qualification</label>
                        <p>BSc Honours in Information Technology</p>
                    </div>

                    <div class="detail">
                        <label>Institution</label>
                        <p>University / Higher Education Institute</p>
                    </div>

                    <div class="detail">
                        <label>Year Completed</label>
                        <p>2022</p>
                    </div>

                    <div class="detail">
                        <label>Field of Study</label>
                        <p>Information Technology</p>
                    </div>
                </div>
            </div>

            <div class="panel">
                <h3>Work Experience</h3>

                <div class="detail">
                    <label>Current / Previous Position</label>
                    <p>Development Officer</p>
                </div>

                <br>

                <div class="detail">
                    <label>Work Experience</label>
                    <p>Experience in IT support, system implementation and documentation.</p>
                </div>
            </div>

            <div class="panel">
                <h3>Uploaded Documents</h3>

                <div class="document">
                    <span>CV / Resume.pdf</span>
                    <a href="#">View Document</a>
                </div>

                <div class="document">
                    <span>Degree Certificate.pdf</span>
                    <a href="#">View Document</a>
                </div>

                <div class="document">
                    <span>Other Certificates.pdf</span>
                    <a href="#">View Document</a>
                </div>
            </div>

        </div>

        <div>

            <div class="panel summary">
                <h3>Application Summary</h3>

                <p>
                    <strong>Application ID</strong>
                    APP-001
                </p>

                <p>
                    <strong>Vacancy</strong>
                    IT Officer
                </p>

                <p>
                    <strong>Applied Date</strong>
                    05 Nov 2026
                </p>

                <p>
                    <strong>Application Status</strong>
                    Shortlisted
                </p>

                <p>
                    <strong>Review Status</strong>
                    Completed
                </p>
            </div>

            <div class="panel">
                <h3>Recruitment Actions</h3>

                <div class="buttons">
                    <button type="button" class="button primary">
                        Shortlist Applicant
                    </button>

                    <button type="button" class="button secondary">
                        Reject Application
                    </button>

                    <a href="applicants.php" class="button secondary">
                        Back to Applications
                    </a>
                </div>
            </div>

        </div>

    </div>

    

</div>

</body>
</html>

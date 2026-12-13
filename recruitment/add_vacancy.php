
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Vacancy</title>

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

        .vacancy-header {
            background: #315b9b;
            color: white;
            padding: 28px;
            border-radius: 10px;
            margin-bottom: 22px;
        }

        .vacancy-header h2 {
            margin-bottom: 12px;
        }

        .vacancy-header p {
            margin-top: 8px;
            color: #e5edfa;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .panel h3 {
            margin-bottom: 17px;
            font-size: 18px;
        }

        .panel p {
            color: #566277;
            line-height: 1.7;
            margin-bottom: 12px;
        }

        .panel ul {
            padding-left: 22px;
            color: #566277;
            line-height: 1.9;
        }

        .details p {
            padding: 10px 0;
            border-bottom: 1px solid #edf0f5;
            margin: 0;
        }

        .details strong {
            color: #263247;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            background: #d9f5e5;
            color: #187544;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .button {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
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
            font-size: 13px;
            color: #718096;
        }

        @media(max-width: 900px) {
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
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Recruitment Portal</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="manage_vacancies.php" class="active">Manage Vacancies</a>
    <a href="applicants.php">Applications</a>
    <a href="shortlisting.php">Shortlisting</a>
    <a href="interviews.php">Interview Scheduling</a>
    <a href="panel_members.php">Interview Panel</a>
    <a href="reports.php">Reports</a>
    <a href="profile.php">My Profile</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <h1>Vacancy Details</h1>
        <div class="user">Recruitment Officer</div>
    </div>

    <div class="vacancy-header">
        <span class="status">Published</span>
        <h2>Information Technology Officer</h2>
        <p>Vacancy ID: VAC-001</p>
        <p>Department: Information Technology Division</p>
    </div>

    <div class="content-grid">

        <div>

            <div class="panel">
                <h3>Job Description</h3>
                <p>
                    The Information Technology Officer is responsible for
                    supporting and maintaining the organization's IT systems,
                    networks, applications and digital services.
                </p>
            </div>

            <div class="panel">
                <h3>Key Responsibilities</h3>
                <ul>
                    <li>Maintain computer systems and network infrastructure.</li>
                    <li>Provide technical support to officers.</li>
                    <li>Assist with software and system implementation.</li>
                    <li>Maintain IT documentation and records.</li>
                    <li>Support website and digital service activities.</li>
                </ul>
            </div>

            <div class="panel">
                <h3>Required Qualifications</h3>
                <ul>
                    <li>Degree or recognized qualification in Information Technology.</li>
                    <li>Knowledge of computer networks and databases.</li>
                    <li>Good communication and problem-solving skills.</li>
                    <li>Relevant working experience will be an advantage.</li>
                </ul>
            </div>

        </div>

        <div>

            <div class="panel details">
                <h3>Vacancy Summary</h3>

                <p><strong>Job Title:</strong><br>IT Officer</p>
                <p><strong>Vacancy ID:</strong><br>VAC-001</p>
                <p><strong>Department:</strong><br>IT Division</p>
                <p><strong>Employment Type:</strong><br>Permanent</p>
                <p><strong>Number of Vacancies:</strong><br>01</p>
                <p><strong>Published Date:</strong><br>01 Nov 2026</p>
                <p><strong>Closing Date:</strong><br>30 Nov 2026</p>
                <p><strong>Applications:</strong><br>01</p>
            </div>

            <div class="panel">
                <h3>Vacancy Actions</h3>

                <div class="buttons">
                    <a href="edit_vacancy.php" class="button primary">Edit Vacancy</a>
                    <a href="manage_vacancies.php" class="button secondary">Back to List</a>
                </div>
            </div>

        </div>

    </div>

    
</div>

</body>
</html>

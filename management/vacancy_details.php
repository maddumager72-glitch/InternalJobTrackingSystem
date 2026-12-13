
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vacancy Details</title>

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

        .back {
            display: inline-block;
            color: #315b9b;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .vacancy-header {
            background: #315b9b;
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .vacancy-header h1 {
            margin-bottom: 12px;
        }

        .vacancy-header p {
            line-height: 1.7;
        }

        .content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 22px;
        }

        .section, .summary {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .section h2, .summary h2 {
            margin-bottom: 18px;
            font-size: 19px;
        }

        .section p {
            line-height: 1.8;
            color: #596579;
        }

        ul {
            padding-left: 22px;
            color: #596579;
            line-height: 2;
        }

        .summary p {
            padding: 12px 0;
            border-bottom: 1px solid #edf0f5;
            line-height: 1.5;
        }

        .apply-button {
            display: block;
            background: #315b9b;
            color: white;
            text-align: center;
            padding: 13px;
            border-radius: 7px;
            text-decoration: none;
            margin-top: 20px;
        }

        .apply-button:hover {
            background: #234575;
        }

        @media(max-width: 900px) {
            .content {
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
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Job Tracking System</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="vacancies.php" class="active">Available Vacancies</a>
    <a href="my_applications.php">My Applications</a>
    <a href="application_status.php">Application Status</a>
    <a href="profile.php">My Profile</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">

    <a href="vacancies.php" class="back">← Back to Vacancies</a>

    <div class="vacancy-header">
        <h1>Information Technology Officer</h1>
        <p>Information Technology Division</p>
        <p>Permanent Employment | 02 Vacancies</p>
    </div>

    <div class="content">

        <div>

            <div class="section">
                <h2>Job Description</h2>
                <p>
                    The selected candidate will be responsible for supporting
                    information technology operations, maintaining computer
                    systems, assisting users and supporting digital services
                    within the organization.
                </p>
            </div>

            <div class="section">
                <h2>Key Responsibilities</h2>
                <ul>
                    <li>Maintain computer systems and IT equipment.</li>
                    <li>Provide technical support to employees.</li>
                    <li>Assist with software and network administration.</li>
                    <li>Maintain IT records and documentation.</li>
                    <li>Support implementation of digital projects.</li>
                </ul>
            </div>

            <div class="section">
                <h2>Required Qualifications</h2>
                <ul>
                    <li>Recognized qualification in Information Technology or a related field.</li>
                    <li>Knowledge of computer hardware and software.</li>
                    <li>Basic knowledge of networking and databases.</li>
                    <li>Good communication and teamwork skills.</li>
                </ul>
            </div>

            <div class="section">
                <h2>Application Instructions</h2>
                <p>
                    Applicants should complete the online application form
                    and upload the required supporting documents before
                    the closing date.
                </p>
            </div>

        </div>

        <div>

            <div class="summary">
                <h2>Vacancy Information</h2>

                <p><strong>Vacancy ID:</strong><br>VAC-001</p>

                <p><strong>Department:</strong><br>Information Technology Division</p>

                <p><strong>Employment Type:</strong><br>Permanent</p>

                <p><strong>Number of Vacancies:</strong><br>02</p>

                <p><strong>Published Date:</strong><br>01 November 2026</p>

                <p><strong>Closing Date:</strong><br>30 November 2026</p>

                <a href="apply.php" class="apply-button">Apply Now</a>
            </div>

        </div>

    </div>

</div>

</body>
</html>

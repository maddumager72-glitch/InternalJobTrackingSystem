
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status</title>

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

        .application-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px #0000000d;
        }

        .application-card h2 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .application-info {
            color: #718096;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .status-label {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .green {
            background: #d9f5e5;
            color: #187544;
        }

        .yellow {
            background: #fff1cc;
            color: #946200;
        }

        .timeline {
            border-left: 3px solid #dce5f5;
            margin-left: 10px;
            padding-left: 25px;
        }

        .step {
            position: relative;
            margin-bottom: 25px;
        }

        .step::before {
            content: "";
            position: absolute;
            left: -34px;
            top: 3px;
            width: 15px;
            height: 15px;
            background: #315b9b;
            border-radius: 50%;
        }

        .step.pending::before {
            background: #cbd5e0;
        }

        .step h3 {
            font-size: 15px;
            margin-bottom: 6px;
        }

        .step p {
            color: #718096;
            font-size: 13px;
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
    <a href="vacancies.php">Available Vacancies</a>
    <a href="my_applications.php">My Applications</a>
    <a href="application_status.php" class="active">Application Status</a>
    <a href="profile.php">My Profile</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">

    <div class="header">
        <h1>Application Status</h1>
        <p>Track the progress of your submitted applications.</p>
    </div>

    <!-- Application 1 -->

    <div class="application-card">

        <h2>Information Technology Officer</h2>

        <div class="application-info">
            <p><strong>Application ID:</strong> APP-001</p>
            <p><strong>Applied Date:</strong> 05 November 2026</p>
            <p><strong>Department:</strong> IT Division</p>
            <p><strong>Current Status:</strong>
                <span class="status-label green">Shortlisted</span>
            </p>
        </div>

        <h3>Application Progress</h3>
        <br>

        <div class="timeline">

            <div class="step">
                <h3>Application Submitted</h3>
                <p>05 November 2026</p>
            </div>

            <div class="step">
                <h3>Application Reviewed</h3>
                <p>08 November 2026</p>
            </div>

            <div class="step">
                <h3>Shortlisted</h3>
                <p>12 November 2026</p>
            </div>

            <div class="step pending">
                <h3>Interview Scheduled</h3>
                <p>Awaiting interview schedule</p>
            </div>

            <div class="step pending">
                <h3>Final Decision</h3>
                <p>Not yet completed</p>
            </div>

        </div>

    </div>

    <!-- Application 2 -->

    <div class="application-card">

        <h2>Management Assistant</h2>

        <div class="application-info">
            <p><strong>Application ID:</strong> APP-002</p>
            <p><strong>Applied Date:</strong> 10 November 2026</p>
            <p><strong>Department:</strong> Administration</p>
            <p><strong>Current Status:</strong>
                <span class="status-label yellow">Under Review</span>
            </p>
        </div>

        <h3>Application Progress</h3>
        <br>

        <div class="timeline">

            <div class="step">
                <h3>Application Submitted</h3>
                <p>10 November 2026</p>
            </div>

            <div class="step">
                <h3>Application Under Review</h3>
                <p>Application is being reviewed by the Recruitment Officer</p>
            </div>

            <div class="step pending">
                <h3>Shortlisting</h3>
                <p>Pending</p>
            </div>

            <div class="step pending">
                <h3>Interview</h3>
                <p>Pending</p>
            </div>

            <div class="step pending">
                <h3>Final Decision</h3>
                <p>Pending</p>
            </div>

        </div>

    </div>

</div>

</body>
</html>

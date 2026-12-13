
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications</title>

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

        .header h1 {
            margin-bottom: 8px;
        }

        .header p {
            color: #718096;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
        }

        .summary-card p {
            color: #718096;
            margin-bottom: 10px;
        }

        .summary-card h2 {
            font-size: 28px;
        }

        .application-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .application-section h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
        }

        th {
            background: #f5f7fb;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .review {
            background: #fff1cc;
            color: #946200;
        }

        .shortlisted {
            background: #d9f5e5;
            color: #187544;
        }

        .view-button {
            display: inline-block;
            background: #315b9b;
            color: white;
            text-decoration: none;
            padding: 8px 13px;
            border-radius: 5px;
            font-size: 13px;
        }

        .bottom-link {
            display: inline-block;
            margin-top: 20px;
            color: #315b9b;
            text-decoration: none;
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .application-section {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Job Tracking System</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="vacancies.php">Available Vacancies</a>
    <a href="my_applications.php" class="active">My Applications</a>
    <a href="application_status.php">Application Status</a>
    <a href="profile.php">My Profile</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">

    <div class="header">
        <h1>My Applications</h1>
        <p>View and manage your submitted job applications.</p>
    </div>

    <div class="summary">

        <div class="summary-card">
            <p>Total Applications</p>
            <h2>02</h2>
        </div>

        <div class="summary-card">
            <p>Shortlisted Applications</p>
            <h2>01</h2>
        </div>

    </div>

    <div class="application-section">

        <h2>Application History</h2>

        <table>
            <thead>
                <tr>
                    <th>Application ID</th>
                    <th>Vacancy</th>
                    <th>Applied Date</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>APP-001</td>
                    <td>Information Technology Officer</td>
                    <td>05 Nov 2026</td>
                    <td>IT Division</td>
                    <td>
                        <span class="status shortlisted">Shortlisted</span>
                    </td>
                    <td>
                        <a href="application_status.php" class="view-button">
                            View
                        </a>
                    </td>
                </tr>

                <tr>
                    <td>APP-002</td>
                    <td>Management Assistant</td>
                    <td>10 Nov 2026</td>
                    <td>Administration</td>
                    <td>
                        <span class="status review">Under Review</span>
                    </td>
                    <td>
                        <a href="application_status.php" class="view-button">
                            View
                        </a>
                    </td>
                </tr>

            </tbody>
        </table>

        <a href="vacancies.php" class="bottom-link">
            + Apply for Another Vacancy
        </a>

    </div>

</div>

</body>
</html>

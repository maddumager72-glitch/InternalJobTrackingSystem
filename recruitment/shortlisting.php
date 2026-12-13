
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicant Shortlisting</title>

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

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #0000000d;
        }

        .card p {
            color: #718096;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .card h2 {
            font-size: 28px;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .section h2 {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .filters {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        input, select {
            padding: 11px;
            border: 1px solid #dce1e9;
            border-radius: 6px;
            font-size: 14px;
        }

        input {
            min-width: 220px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 14px;
        }

        th {
            background: #f5f7fb;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .selected {
            background: #d9f5e5;
            color: #187544;
        }

        .pending {
            background: #fff1cc;
            color: #946200;
        }

        .actions a {
            color: #315b9b;
            text-decoration: none;
            font-weight: bold;
        }

        .decision-panel {
            margin-top: 25px;
            background: #f5f7fb;
            padding: 20px;
            border-radius: 8px;
        }

        .decision-panel h3 {
            margin-bottom: 10px;
        }

        .decision-panel p {
            color: #718096;
            font-size: 13px;
            line-height: 1.6;
        }

        .note {
            margin-top: 18px;
            color: #718096;
            font-size: 13px;
        }

        @media(max-width: 1050px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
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

            .cards {
                grid-template-columns: 1fr;
            }

            .section {
                overflow-x: auto;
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
    <a href="manage_vacancies.php">Manage Vacancies</a>
    <a href="applicants.php">Applications</a>
    <a href="shortlisting.php" class="active">Shortlisting</a>
    <a href="interviews.php">Interview Scheduling</a>
    <a href="panel_members.php">Interview Panel</a>
    <a href="reports.php">Reports</a>
    <a href="profile.php">My Profile</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <h1>Applicant Shortlisting</h1>
        <div class="user">Recruitment Officer</div>
    </div>

    <div class="cards">

        <div class="card">
            <p>Total Applications</p>
            <h2>02</h2>
        </div>

        <div class="card">
            <p>Shortlisted Applicants</p>
            <h2>01</h2>
        </div>

        <div class="card">
            <p>Pending Decisions</p>
            <h2>01</h2>
        </div>

    </div>

    <div class="section">

        <h2>Shortlisting Candidates</h2>

        <div class="filters">
            <input type="text" placeholder="Search applicant name...">

            <select>
                <option>All Vacancies</option>
                <option>Information Technology Officer</option>
                <option>Management Assistant</option>
            </select>

            <select>
                <option>All Decisions</option>
                <option>Shortlisted</option>
                <option>Pending Review</option>
                <option>Not Shortlisted</option>
            </select>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Application ID</th>
                    <th>Applicant</th>
                    <th>Vacancy</th>
                    <th>Qualification</th>
                    <th>Experience</th>
                    <th>Decision</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>APP-001</td>
                    <td>Nimal</td>
                    <td>IT Officer</td>
                    <td>Degree in IT</td>
                    <td>Relevant</td>
                    <td>
                        <span class="status selected">Shortlisted</span>
                    </td>
                    <td class="actions">
                        <a href="view_application.php">View</a>
                    </td>
                </tr>

                <tr>
                    <td>APP-002</td>
                    <td>Kamal</td>
                    <td>Management Assistant</td>
                    <td>Relevant qualification</td>
                    <td>Relevant</td>
                    <td>
                        <span class="status pending">Pending Review</span>
                    </td>
                    <td class="actions">
                        <a href="view_application.php">View</a>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="decision-panel">
            <h3>Shortlisting Information</h3>
            <p>
                <Infomation class=""></Infomation>
            </p>
        </div>

        

    </div>

</div>

</body>
</html>

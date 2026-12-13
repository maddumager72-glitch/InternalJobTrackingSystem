
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vacancies</title>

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
            margin-bottom: 25px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .user {
            background: white;
            padding: 12px 18px;
            border-radius: 8px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #0000000d;
        }

        .summary-card p {
            color: #718096;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .summary-card h2 {
            font-size: 28px;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .section-header h2 {
            font-size: 19px;
        }

        .add-button {
            background: #315b9b;
            color: white;
            padding: 11px 17px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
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
            background: white;
            font-size: 14px;
        }

        input {
            min-width: 230px;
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
            padding: 6px 11px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .published {
            background: #d9f5e5;
            color: #187544;
        }

        .draft {
            background: #fff1cc;
            color: #946200;
        }

        .actions a {
            text-decoration: none;
            margin-right: 9px;
            font-weight: bold;
            color: #315b9b;
        }

        .note {
            color: #718096;
            font-size: 13px;
            margin-top: 18px;
        }

        @media(max-width: 1050px) {
            .summary {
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

            .summary {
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
        <h1>Manage Vacancies</h1>
        <div class="user">Recruitment Officer</div>
    </div>

    <div class="summary">

        <div class="summary-card">
            <p>Total Vacancies</p>
            <h2>02</h2>
        </div>

        <div class="summary-card">
            <p>Published Vacancies</p>
            <h2>01</h2>
        </div>

        <div class="summary-card">
            <p>Draft Vacancies</p>
            <h2>01</h2>
        </div>

    </div>

    <div class="section">

        <div class="section-header">
            <h2>Vacancy List</h2>
            <a href="add_vacancy.php" class="add-button">+ Add New Vacancy</a>
        </div>

        <div class="filters">
            <input type="text" placeholder="Search vacancy title...">

            <select>
                <option>All Departments</option>
                <option>Information Technology</option>
                <option>Administration</option>
            </select>

            <select>
                <option>All Statuses</option>
                <option>Published</option>
                <option>Draft</option>
            </select>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Vacancy ID</th>
                    <th>Job Title</th>
                    <th>Department</th>
                    <th>Closing Date</th>
                    <th>Applications</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>VAC-001</td>
                    <td>Information Technology Officer</td>
                    <td>IT Division</td>
                    <td>30 Nov 2026</td>
                    <td>01</td>
                    <td><span class="status published">Published</span></td>
                    <td class="actions">
                        <a href="view_vacancy.php">View</a>
                        <a href="edit_vacancy.php">Edit</a>
                    </td>
                </tr>

                <tr>
                    <td>VAC-002</td>
                    <td>Management Assistant</td>
                    <td>Administration</td>
                    <td>15 Dec 2026</td>
                    <td>01</td>
                    <td><span class="status draft">Draft</span></td>
                    <td class="actions">
                        <a href="view_vacancy.php">View</a>
                        <a href="edit_vacancy.php">Edit</a>
                    </td>
                </tr>
            </tbody>
        </table>

        

    </div>

</div>

</body>
</html>

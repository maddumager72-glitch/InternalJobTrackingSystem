
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Vacancies</title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 26px;
        }

        .search-area {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        input, select {
            padding: 12px;
            border: 1px solid #dce2eb;
            border-radius: 6px;
            font-size: 14px;
            flex: 1;
            min-width: 180px;
        }

        .vacancy-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .vacancy-card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #0000000d;
        }

        .vacancy-card h2 {
            font-size: 19px;
            margin-bottom: 12px;
        }

        .department {
            color: #315b9b;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .details {
            color: #718096;
            line-height: 1.9;
            font-size: 14px;
        }

        .vacancy-card a {
            display: inline-block;
            background: #315b9b;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 18px;
        }

        .vacancy-card a:hover {
            background: #234575;
        }

        .tag {
            display: inline-block;
            background: #e7f0ff;
            color: #315b9b;
            padding: 6px 10px;
            border-radius: 15px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        @media(max-width: 900px) {
            .vacancy-list {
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

            .header {
                flex-wrap: wrap;
                gap: 10px;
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

    <div class="header">
        <h1>Available Vacancies</h1>
        <p>Applicant Portal</p>
    </div>

    <div class="search-area">
        <input type="text" placeholder="Search job title...">

        <select>
            <option value="">All Departments</option>
            <option>Administration</option>
            <option>Information Technology</option>
            <option>Planning</option>
            <option>Finance</option>
        </select>

        <select>
            <option value="">All Employment Types</option>
            <option>Permanent</option>
            <option>Contract</option>
            <option>Temporary</option>
        </select>
    </div>

    <div class="vacancy-list">

        <div class="vacancy-card">
            <span class="tag">Open for Applications</span>
            <h2>Information Technology Officer</h2>
            <p class="department">Information Technology Division</p>

            <div class="details">
                <p><strong>Vacancy ID:</strong> VAC-001</p>
                <p><strong>Employment:</strong> Permanent</p>
                <p><strong>Number of Vacancies:</strong> 02</p>
                <p><strong>Closing Date:</strong> 30 November 2026</p>
            </div>

            <a href="vacancy_details.php">View Details</a>
        </div>

        <div class="vacancy-card">
            <span class="tag">Open for Applications</span>
            <h2>Management Assistant</h2>
            <p class="department">Administration Division</p>

            <div class="details">
                <p><strong>Vacancy ID:</strong> VAC-002</p>
                <p><strong>Employment:</strong> Permanent</p>
                <p><strong>Number of Vacancies:</strong> 03</p>
                <p><strong>Closing Date:</strong> 05 December 2026</p>
            </div>

            <a href="vacancy_details.php">View Details</a>
        </div>

        <div class="vacancy-card">
            <span class="tag">Open for Applications</span>
            <h2>Development Officer</h2>
            <p class="department">Planning Division</p>

            <div class="details">
                <p><strong>Vacancy ID:</strong> VAC-003</p>
                <p><strong>Employment:</strong> Contract</p>
                <p><strong>Number of Vacancies:</strong> 01</p>
                <p><strong>Closing Date:</strong> 10 December 2026</p>
            </div>

            <a href="vacancy_details.php">View Details</a>
        </div>

        <div class="vacancy-card">
            <span class="tag">Open for Applications</span>
            <h2>Accounts Assistant</h2>
            <p class="department">Finance Division</p>

            <div class="details">
                <p><strong>Vacancy ID:</strong> VAC-004</p>
                <p><strong>Employment:</strong> Permanent</p>
                <p><strong>Number of Vacancies:</strong> 02</p>
                <p><strong>Closing Date:</strong> 15 December 2026</p>
            </div>

            <a href="vacancy_details.php">View Details</a>
        </div>

    </div>

</div>

</body>
</html>

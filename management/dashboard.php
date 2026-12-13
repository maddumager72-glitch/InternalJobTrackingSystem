
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicant Dashboard</title>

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

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .profile {
            background: white;
            padding: 12px 18px;
            border-radius: 8px;
        }

        .welcome {
            background: #315b9b;
            color: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 10px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #0000000d;
        }

        .card p {
            color: #718096;
            margin-bottom: 12px;
        }

        .card h2 {
            font-size: 30px;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .section h2 {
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
            background: #fff1cc;
            color: #946200;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
        }

        .button {
            display: inline-block;
            background: #315b9b;
            color: white;
            padding: 10px 17px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 15px;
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

            .topbar {
                gap: 15px;
                flex-wrap: wrap;
            }

            .section {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Job Tracking System</h2>

    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="vacancies.php">Available Vacancies</a>
    <a href="my_applications.php">My Applications</a>
    <a href="apply.php">Online job Application</a>
    <a href="application_status.php">Application Status</a>
    <a href="profile.php">My Profile</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <h1>Applicant Dashboard</h1>
        <div class="profile">Welcome, Applicant</div>
    </div>

    <div class="welcome">
        <h2>Welcome to Your Dashboard!</h2>
        <p>Find internal job opportunities and track your applications easily.</p>
        <a href="vacancies.php" class="button">
            Explore Vacancies
        </a>
    </div>

    <div class="cards">

        <div class="card">
            <p>Available Vacancies</p>
            
        </div>

        <div class="card">
            <p>My Applications</p>
            
        </div>

        <div class="card">
            <p>Shortlisted Applications</p>
            
        </div>

    </div>

    <div class="section">
        <h2>Recent Applications</h2>

        <table>
            <thead>
                <tr>
                    <th>Vacancy</th>
                    <th>Applied Date</th>
                    <th>Department</th>
                    <th>Status</th>
                </tr>
            </thead>

            
        </table>
    </div>

    <div class="section">
        <h2>Latest Announcements</h2>
        <p>New internal vacancies are available. Please check the vacancy section regularly.</p>
    </div>

</div>

</body>
</html>

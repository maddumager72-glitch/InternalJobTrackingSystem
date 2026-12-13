
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vacancy</title>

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

        .form-container {
            background: white;
            padding: 28px;
            border-radius: 10px;
            max-width: 1000px;
        }

        .form-container h2 {
            font-size: 19px;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #edf0f5;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            font-size: 14px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce1e9;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .required {
            color: #d93025;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        button, .back-button {
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .update {
            background: #315b9b;
            color: white;
        }

        .cancel {
            background: #e8edf5;
            color: #263247;
        }

        .note {
            margin-top: 20px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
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
        <h1>Edit Vacancy</h1>
        <div class="user">Recruitment Officer</div>
    </div>

    <div class="form-container">

        <h2>Update Vacancy Information</h2>

        <form>

            <div class="form-grid">

                <div class="form-group">
                    <label>Vacancy ID</label>
                    <input type="text" > </div>
                 </div>

                <div class="form-group">
                    <label>Job Title <span class="required">*</span></label>
                    <input type="text" > </div>
                </div>

                <div class="form-group">
                    <label>Department</label>
                    <select>
                        <option selected>Information Technology</option>
                        <option>Administration</option>
                        <option>Accounts</option>
                        <option>Planning</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Employment Type</label>
                    <select>
                        <option selected>Permanent</option>
                        <option>Contract</option>
                        <option>Temporary</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Number of Vacancies</label>
                    <input type="text" > </div>
                 </div>

                <div class="form-group">
                    <label>Closing Date</label>
                    <input type="text" > </div>

                <div class="form-group">
                    <label>Minimum Qualification</label>
                    <input type="text" > </div>

                <div class="form-group">
                    <label>Required Experience</label>
                    <input type="text" >
                </div>

                <div class="form-group full-width">
                    <label>Job Description</label>
                    <textarea></textarea>
                </div>

                <div class="form-group full-width">
                    <label>Key Responsibilities</label>
                    <textarea></textarea>
                </div>

                <div class="form-group full-width">
                    <label>Additional Requirements</label>
                    <textarea></textarea>
                </div>

                <div class="form-group">
                    <label>Vacancy Status</label>
                    <select>
                        <option selected>Published</option>
                        <option>Draft</option>
                        <option>Closed</option>
                    </select>
                </div>

            </div>

            <div class="buttons">
                <button type="button" class="update">Update Vacancy</button>
                <a href="manage_vacancies.php" class="back-button cancel">Cancel</a>
            </div>

        </form>

       

    </div>

</div>

</body>
</html>

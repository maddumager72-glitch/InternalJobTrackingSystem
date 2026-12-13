
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Job Application</title>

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

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin-bottom: 10px;
        }

        .page-header p {
            color: #718096;
        }

        .form-container {
            background: white;
            padding: 28px;
            border-radius: 12px;
            max-width: 1050px;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-section h2 {
            font-size: 19px;
            color: #315b9b;
            border-bottom: 1px solid #e5eaf2;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .field {
            display: flex;
            flex-direction: column;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce2eb;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        input[type="file"] {
            background: #f8faff;
        }

        .note {
            color: #718096;
            font-size: 12px;
            margin-top: 7px;
        }

        .declaration {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .declaration input {
            width: auto;
            margin-top: 4px;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        button {
            border: none;
            padding: 13px 22px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .submit {
            background: #315b9b;
            color: white;
        }

        .cancel {
            background: #e8edf5;
            color: #263247;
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

            .form-container {
                padding: 18px;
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

    <div class="page-header">
        <h1>Online Job Application</h1>
        <p>Complete the following information to apply for the vacancy.</p>
    </div>

    <div class="form-container">

        <form>

            <div class="form-section">
                <h2>Vacancy Information</h2>

                <div class="form-grid">
                    <div class="field full">
                        <label>Applying For</label>
                        <input type="text"
                               value="Information Technology Officer"
                               readonly>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h2>1. Personal Information</h2>

                <div class="form-grid">

                    <div class="field">
                        <label>Full Name</label>
                        <input type="text" placeholder="Enter full name">
                    </div>

                    <div class="field">
                        <label>Employee ID</label>
                        <input type="text" placeholder="Enter employee ID">
                    </div>

                    <div class="field">
                        <label>NIC Number</label>
                        <input type="text" placeholder="Enter NIC number">
                    </div>

                    <div class="field">
                        <label>Date of Birth</label>
                        <input type="date">
                    </div>

                    <div class="field">
                        <label>Email Address</label>
                        <input type="email" placeholder="Enter email">
                    </div>

                    <div class="field">
                        <label>Contact Number</label>
                        <input type="tel" placeholder="Enter phone number">
                    </div>

                    <div class="field full">
                        <label>Permanent Address</label>
                        <textarea placeholder="Enter permanent address"></textarea>
                    </div>

                </div>
            </div>

            <div class="form-section">
                <h2>2. Employment Information</h2>

                <div class="form-grid">

                    <div class="field">
                        <label>Current Department</label>
                        <input type="text" placeholder="Enter department">
                    </div>

                    <div class="field">
                        <label>Current Designation</label>
                        <input type="text" placeholder="Enter designation">
                    </div>

                    <div class="field">
                        <label>Date of Appointment</label>
                        <input type="date">
                    </div>

                    <div class="field">
                        <label>Years of Service</label>
                        <input type="number" placeholder="Enter years of service">
                    </div>

                </div>
            </div>

            <div class="form-section">
                <h2>3. Educational Qualifications</h2>

                <div class="form-grid">

                    <div class="field">
                        <label>Highest Qualification</label>
                        <select>
                            <option value="">Select qualification</option>
                            <option>G.C.E. Ordinary Level</option>
                            <option>G.C.E. Advanced Level</option>
                            <option>Diploma</option>
                            <option>Higher Diploma</option>
                            <option>Bachelor's Degree</option>
                            <option>Master's Degree</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Field of Study</label>
                        <input type="text" placeholder="Enter field of study">
                    </div>

                    <div class="field full">
                        <label>Other Qualifications</label>
                        <textarea placeholder="Enter additional qualifications"></textarea>
                    </div>

                </div>
            </div>

            <div class="form-section">
                <h2>4. Work Experience</h2>

                <div class="form-grid">

                    <div class="field">
                        <label>Previous Organization</label>
                        <input type="text" placeholder="Organization name">
                    </div>

                    <div class="field">
                        <label>Previous Designation</label>
                        <input type="text" placeholder="Job designation">
                    </div>

                    <div class="field full">
                        <label>Work Experience Details</label>
                        <textarea placeholder="Describe your relevant work experience"></textarea>
                    </div>

                </div>
            </div>

            <div class="form-section">
                <h2>5. Supporting Documents</h2>

                <div class="form-grid">

                    <div class="field">
                        <label>Upload CV / Resume</label>
                        <input type="file" accept=".pdf,.doc,.docx">
                        <span class="note">Accepted formats: PDF, DOC, DOCX</span>
                    </div>

                    <div class="field">
                        <label>Upload Educational Certificates</label>
                        <input type="file" accept=".pdf,.jpg,.jpeg,.png" multiple>
                        <span class="note">Upload relevant certificates.</span>
                    </div>

                    <div class="field full">
                        <label>Other Supporting Documents</label>
                        <input type="file" multiple>
                    </div>

                </div>
            </div>

            <div class="form-section">
                <h2>6. Declaration</h2>

                <div class="declaration">
                    <input type="checkbox">
                    <span>
                        I declare that the information provided in this
                        application is true and accurate to the best of
                        my knowledge.
                    </span>
                </div>

            </div>

            <div class="actions">
                <button type="button" class="submit">
                    Submit Application
                </button>

                <button type="reset" class="cancel">
                    Clear Form
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>

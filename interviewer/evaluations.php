
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Interview Evaluations</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:#f4f6fa;color:#263247}
.sidebar{position:fixed;width:235px;height:100vh;background:#172b4d;color:white;padding:25px 15px}
.sidebar h2{font-size:20px;margin-bottom:30px}
.sidebar a{display:block;color:#dce5f3;text-decoration:none;padding:13px 15px;border-radius:6px;margin-bottom:5px}
.sidebar a:hover,.sidebar a.active{background:#29466f}
.main{margin-left:235px;padding:30px}
.header{margin-bottom:25px}
.header h1{margin:0;font-size:26px}
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:22px}
.card{background:white;padding:22px;border-radius:10px;box-shadow:0 2px 8px #0000000d;margin-bottom:22px}
.stat p{margin:0;color:#68758a}
.stat h2{margin:8px 0;color:#234b80;font-size:28px}
table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{padding:14px 12px;text-align:left;border-bottom:1px solid #e8edf3;font-size:14px}
th{background:#f7f9fc;color:#53627a}
.btn{border:0;padding:10px 14px;border-radius:5px;background:#24558c;color:white;cursor:pointer}
.btn.secondary{background:#e8eef6;color:#24476f}
.badge{padding:6px 10px;border-radius:15px;font-size:12px;background:#dff5e8;color:#187443}
.badge.pending{background:#fff0d5;color:#946000}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:17px}
label{display:block;font-size:13px;font-weight:bold;margin-bottom:7px}
input,select,textarea{width:100%;padding:11px;border:1px solid #d6deea;border-radius:5px;font-family:Arial}
textarea{min-height:90px;resize:vertical}
.criteria{display:grid;grid-template-columns:2fr 1fr;gap:12px;align-items:center;margin:14px 0}
.criteria select{max-width:180px}
.actions{margin-top:20px}
@media(max-width:800px){
.sidebar{position:static;width:100%;height:auto}
.main{margin:0;padding:18px}
.stats,.form-grid{grid-template-columns:1fr}
.criteria{grid-template-columns:1fr}
}
</style>
</head>
<body>

<div class="sidebar">
<h2>Interview Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a href="assigned_interviews.php">Assigned Interviews</a>
<a href="applicants.php">Applicant Details</a>
<a class="active" href="evaluations.php">Interview Evaluations</a>
<a href="profile.php">My Profile</a>
<a href="../logout.php">Logout</a>
</div>

<div class="main">

<div class="header">
<h1>Interview Evaluations</h1>
<p>Record applicant interview scores, comments and recommendations.</p>
</div>

<div class="stats">
<div class="card stat">
<p>Total Evaluations</p>
<h2>02</h2>
</div>
<div class="card stat">
<p>Completed</p>
<h2>01</h2>
</div>
<div class="card stat">
<p>Pending</p>
<h2>01</h2>
</div>
</div>

<div class="card">
<h3>Applicant Evaluation List</h3>
<table>
<thead>
<tr>
<th>Interview ID</th>
<th>Applicant</th>
<th>Vacancy</th>
<th>Interview Date</th>
<th>Evaluation Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<tr>
<td>INT-001</td>
<td>Nimal</td>
<td>IT Officer</td>
<td>20 Nov 2026</td>
<td><span class="badge">Completed</span></td>
<td><button type="button" class="btn secondary" onclick="loadEvaluation('nimal')">View Evaluation</button></td>
</tr>
<tr>
<td>INT-002</td>
<td>Kamal</td>
<td>Management Assistant</td>
<td>25 Nov 2026</td>
<td><span class="badge pending">Pending</span></td>
<td><button type="button" class="btn" onclick="loadEvaluation('kamal')">Evaluate</button></td>
</tr>
</tbody>
</table>
</div>

<div class="card">
<h3>Interview Evaluation Form</h3>

<div class="form-grid">
<div>
<label>Interview ID</label>
<select id="interviewId">
<option value="">Select Interview</option>
<option value="INT-001">INT-001 - Nimal</option>
<option value="INT-002">INT-002 - Kamal</option>
</select>
</div>

<div>
<label>Applicant Name</label>
<input type="text" id="applicantName" placeholder="Applicant name">
</div>
</div>

<h4>Evaluation Criteria</h4>

<div class="criteria">
<label>Technical / Job Knowledge (Maximum 20)</label>
<select><option>Select Score</option><option>10</option><option>15</option><option>18</option><option>20</option></select>
</div>

<div class="criteria">
<label>Communication Skills (Maximum 20)</label>
<select><option>Select Score</option><option>10</option><option>15</option><option>18</option><option>20</option></select>
</div>

<div class="criteria">
<label>Problem Solving Ability (Maximum 20)</label>
<select><option>Select Score</option><option>10</option><option>15</option><option>18</option><option>20</option></select>
</div>

<div class="criteria">
<label>Experience and Qualifications (Maximum 20)</label>
<select><option>Select Score</option><option>10</option><option>15</option><option>18</option><option>20</option></select>
</div>

<div class="criteria">
<label>Overall Suitability (Maximum 20)</label>
<select><option>Select Score</option><option>10</option><option>15</option><option>18</option><option>20</option></select>
</div>

<div class="form-grid">
<div>
<label>Panel Comments</label>
<textarea placeholder="Enter interview comments"></textarea>
</div>
<div>
<label>Recommendation</label>
<select>
<option>Select Recommendation</option>
<option>Highly Recommended</option>
<option>Recommended</option>
<option>Not Recommended</option>
</select>
</div>
</div>

<div class="actions">
<button type="button" class="btn">Submit Evaluation</button>
<button type="button" class="btn secondary">Save Draft</button>
</div>

</div>

</div>

<script>
function loadEvaluation(person) {
    const interview = document.getElementById("interviewId");
    const applicant = document.getElementById("applicantName");

    if(person === "nimal") {
        interview.value = "INT-001";
        applicant.value = "Nimal";
    } else {
        interview.value = "INT-002";
        applicant.value = "Kamal";
    }

    document.querySelector(".card:last-child").scrollIntoView({
        behavior: "smooth"
    });
}
</script>

</body>
</html>

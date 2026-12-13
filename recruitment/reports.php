
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recruitment Reports</title>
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
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:22px}
.card{background:white;padding:22px;border-radius:10px;box-shadow:0 2px 8px #0000000d;margin-bottom:22px}
.stat p{margin:0;color:#68758a}
.stat h2{margin:8px 0;color:#234b80;font-size:28px}
table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{padding:14px 12px;text-align:left;border-bottom:1px solid #e8edf3;font-size:14px}
th{background:#f7f9fc;color:#53627a}
.btn{border:0;padding:10px 14px;border-radius:5px;background:#24558c;color:white;cursor:pointer}
.btn.secondary{background:#e8eef6;color:#24476f}
.filters{display:flex;gap:12px;flex-wrap:wrap;margin-top:15px}
select,input{padding:10px;border:1px solid #d6deea;border-radius:5px}
.report-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.report-item{padding:17px;border:1px solid #e5eaf1;border-radius:8px}
.report-item h3{margin:0 0 8px;color:#234b80}
.report-item p{color:#68758a;font-size:14px}
@media(max-width:900px){.stats{grid-template-columns:repeat(2,1fr)}}
@media(max-width:800px){
.sidebar{position:static;width:100%;height:auto}
.main{margin:0;padding:18px}
.stats,.report-grid{grid-template-columns:1fr}
}
</style>
</head>
<body>

<div class="sidebar">
<h2>Recruitment Portal</h2>
<a href="dashboard.php">Dashboard</a>
<a href="manage_vacancies.php">Manage Vacancies</a>
<a href="applicants.php">Applications</a>
<a href="shortlisting.php">Shortlisting</a>
<a href="interviews.php">Interview Scheduling</a>
<a href="panel_members.php">Panel Members</a>
<a class="active" href="reports.php">Reports</a>
<a href="profile.php">My Profile</a>
<a href="../logout.php">Logout</a>
</div>

<div class="main">

<div class="header">
<h1>Recruitment Reports</h1>
<p>View recruitment progress, application statistics and interview information.</p>
</div>

<div class="stats">
<div class="card stat">
<p>Total Vacancies</p>
<h2>02</h2>
</div>
<div class="card stat">
<p>Total Applications</p>
<h2>02</h2>
</div>
<div class="card stat">
<p>Shortlisted</p>
<h2>01</h2>
</div>
<div class="card stat">
<p>Interviews Scheduled</p>
<h2>01</h2>
</div>
</div>

<div class="card">
<h3>Generate Recruitment Report</h3>
<div class="filters">
<select>
<option>All Vacancies</option>
<option>Information Technology Officer</option>
<option>Management Assistant</option>
</select>

<select>
<option>All Report Types</option>
<option>Vacancy Summary</option>
<option>Application Summary</option>
<option>Shortlisting Report</option>
<option>Interview Report</option>
</select>

<input type="date" aria-label="Start date">
<input type="date" aria-label="End date">

<button type="button" class="btn">Generate Report</button>
</div>
</div>

<div class="card">
<h3>Vacancy Recruitment Summary</h3>
<table>
<thead>
<tr>
<th>Vacancy ID</th>
<th>Position</th>
<th>Applications</th>
<th>Shortlisted</th>
<th>Interview Scheduled</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<tr>
<td>VAC-001</td>
<td>Information Technology Officer</td>
<td>01</td>
<td>01</td>
<td>01</td>
<td>Published</td>
</tr>
<tr>
<td>VAC-002</td>
<td>Management Assistant</td>
<td>01</td>
<td>00</td>
<td>00</td>
<td>Draft</td>
</tr>
</tbody>
</table>
</div>

<div class="card">
<h3>Available Reports</h3>
<div class="report-grid">

<div class="report-item">
<h3>Vacancy Report</h3>
<p>Summary of published and draft vacancies.</p>
<button type="button" class="btn secondary">View Report</button>
</div>

<div class="report-item">
<h3>Application Report</h3>
<p>Details of applications received for each vacancy.</p>
<button type="button" class="btn secondary">View Report</button>
</div>

<div class="report-item">
<h3>Shortlisting Report</h3>
<p>Summary of shortlisted and pending applicants.</p>
<button type="button" class="btn secondary">View Report</button>
</div>

<div class="report-item">
<h3>Interview Report</h3>
<p>Interview schedules and panel assignment summary.</p>
<button type="button" class="btn secondary">View Report</button>
</div>

</div>
</div>

</div>
</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Assigned Interviews</title>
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
.btn{border:0;padding:9px 13px;border-radius:5px;background:#24558c;color:white;cursor:pointer}
.btn.secondary{background:#e8eef6;color:#24476f}
.badge{padding:6px 10px;border-radius:15px;font-size:12px;background:#dff5e8;color:#187443}
.badge.pending{background:#fff0d5;color:#946000}
@media(max-width:800px){
.sidebar{position:static;width:100%;height:auto}
.main{margin:0;padding:18px}
.stats{grid-template-columns:1fr}
}
</style>
</head>
<body>

<div class="sidebar">
<h2>Interview Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a class="active" href="assigned_interviews.php">Assigned Interviews</a>
<a href="applicants.php">Applicant Details</a>
<a href="evaluations.php">Interview Evaluations</a>
<a href="profile.php">My Profile</a>
<a href="../logout.php">Logout</a>
</div>

<div class="main">

<div class="header">
<h1>Assigned Interviews</h1>
<p>View interviews assigned to you and check their schedules.</p>
</div>

<div class="stats">
<div class="card stat">
<p>Total Assigned</p>
<h2>02</h2>
</div>
<div class="card stat">
<p>Completed</p>
<h2>01</h2>
</div>
<div class="card stat">
<p>Upcoming</p>
<h2>01</h2>
</div>
</div>

<div class="card">
<h3>My Interview Schedule</h3>

<table>
<thead>
<tr>
<th>Interview ID</th>
<th>Applicant</th>
<th>Vacancy</th>
<th>Date</th>
<th>Time</th>
<th>Location</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<tr>
<td>INT-001</td>
<td>Nimal</td>
<td>IT Officer</td>
<td>20 Nov 2026</td>
<td>09:00 AM</td>
<td>Meeting Room 01</td>
<td><span class="badge">Completed</span></td>
<td><button type="button" class="btn secondary">View Details</button></td>
</tr>
<tr>
<td>INT-002</td>
<td>Kamal</td>
<td>Management Assistant</td>
<td>25 Nov 2026</td>
<td>10:00 AM</td>
<td>Meeting Room 02</td>
<td><span class="badge pending">Upcoming</span></td>
<td><button type="button" class="btn secondary">View Details</button></td>
</tr>
</tbody>
</table>
</div>

<div class="card">
<h3>Interview Instructions</h3>
<ul>

</ul>
</div>

</div>
</body>
</html>

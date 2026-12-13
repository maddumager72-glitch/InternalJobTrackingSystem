
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recruitment Officer Profile</title>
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
.card{background:white;padding:25px;border-radius:10px;box-shadow:0 2px 8px #0000000d;margin-bottom:22px}
.profile-header{display:flex;align-items:center;gap:20px}
.avatar{width:85px;height:85px;border-radius:50%;background:#dce8f7;color:#234b80;display:flex;align-items:center;justify-content:center;font-size:30px;font-weight:bold}
.profile-header h2{margin:0 0 8px}
.profile-header p{margin:4px 0;color:#68758a}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
label{display:block;font-size:13px;font-weight:bold;margin-bottom:7px}
input,select{width:100%;padding:11px;border:1px solid #d6deea;border-radius:5px}
input:disabled{background:#f2f4f7;color:#68758a}
.btn{border:0;padding:10px 15px;border-radius:5px;background:#24558c;color:white;cursor:pointer}
.btn.secondary{background:#e8eef6;color:#24476f}
.actions{margin-top:20px}
@media(max-width:800px){
.sidebar{position:static;width:100%;height:auto}
.main{margin:0;padding:18px}
.form-grid{grid-template-columns:1fr}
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
<a href="reports.php">Reports</a>
<a class="active" href="profile.php">My Profile</a>
<a href="../logout.php">Logout</a>
</div>

<div class="main">

<div class="header">
<h1>My Profile</h1>
<p>View your Recruitment Officer account details.</p>
</div>

<div class="card">
<div class="profile-header">
<div class="avatar">RO</div>
<div>
<h2>Recruitment Officer</h2>
<p>Recruitment Division</p>
<p>Account Role: Recruitment Officer</p>
</div>
</div>
</div>

<div class="card">
<h3>Personal Information</h3>

<div class="form-grid">
<div>
<label>Full Name</label>
<input type="text" value="Recruitment Officer">
</div>

<div>
<label>Employee ID</label>
<input type="text" value="EMP-003" disabled>
</div>

<div>
<label>Email Address</label>
<input type="email" value="recruitment@example.com">
</div>

<div>
<label>Contact Number</label>
<input type="text" value="0771234567">
</div>

<div>
<label>Department</label>
<input type="text" value="Recruitment Division">
</div>

<div>
<label>Designation</label>
<input type="text" value="Recruitment Officer">
</div>
</div>

<div class="actions">
<button type="button" class="btn">Update Profile</button>
</div>
</div>

<div class="card">
<h3>Change Password</h3>

<div class="form-grid">
<div>
<label>Current Password</label>
<input type="password" placeholder="Enter current password">
</div>

<div>
<label>New Password</label>
<input type="password" placeholder="Enter new password">
</div>

<div>
<label>Confirm New Password</label>
<input type="password" placeholder="Confirm new password">
</div>
</div>

<div class="actions">
<button type="button" class="btn">Change Password</button>
<button type="button" class="btn secondary">Cancel</button>
</div>
</div>

</div>
</body>
</html>

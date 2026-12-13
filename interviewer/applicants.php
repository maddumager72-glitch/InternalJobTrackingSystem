
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Applicant Details</title>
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
.card{background:white;padding:22px;border-radius:10px;box-shadow:0 2px 8px #0000000d;margin-bottom:22px}
table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{padding:14px 12px;text-align:left;border-bottom:1px solid #e8edf3;font-size:14px}
th{background:#f7f9fc;color:#53627a}
.btn{border:0;padding:9px 13px;border-radius:5px;background:#24558c;color:white;cursor:pointer}
.btn.secondary{background:#e8eef6;color:#24476f}
.badge{padding:6px 10px;border-radius:15px;font-size:12px;background:#dff5e8;color:#187443}
.details-grid{display:grid;grid-template-columns:1fr 1fr;gap:15px}
.detail{padding:12px;background:#f7f9fc;border-radius:6px}
.detail small{display:block;color:#68758a;margin-bottom:6px}
.document{display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid #e8edf3}
@media(max-width:800px){
.sidebar{position:static;width:100%;height:auto}
.main{margin:0;padding:18px}
.details-grid{grid-template-columns:1fr}
}
</style>
</head>
<body>

<div class="sidebar">
<h2>Interview Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a href="assigned_interviews.php">Assigned Interviews</a>
<a class="active" href="applicants.php">Applicant Details</a>
<a href="evaluations.php">Interview Evaluations</a>
<a href="profile.php">My Profile</a>
<a href="../logout.php">Logout</a>
</div>

<div class="main">

<div class="header">
<h1>Applicant Details</h1>
<p>Review applicant information and supporting documents.</p>
</div>

<div class="card">
<h3>Assigned Applicants</h3>
<table>
<thead>
<tr>
<th>Application ID</th>
<th>Applicant Name</th>
<th>Employee ID</th>
<th>Vacancy</th>
<th>Interview ID</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<tr>
<td>APP-001</td>
<td>Nimal</td>
<td>EMP-001</td>
<td>IT Officer</td>
<td>INT-001</td>
<td><button type="button" class="btn" onclick="showApplicant('nimal')">View Profile</button></td>
</tr>
<tr>
<td>APP-002</td>
<td>Kamal</td>
<td>EMP-002</td>
<td>Management Assistant</td>
<td>INT-002</td>
<td><button type="button" class="btn" onclick="showApplicant('kamal')">View Profile</button></td>
</tr>
</tbody>
</table>
</div>

<div class="card" id="applicantProfile">
<h3>Applicant Profile</h3>
<p>Select an applicant from the table above to view their details.</p>
</div>

</div>

<script>
const applicants = {
    nimal: {
        name: "Nimal",
        application: "APP-001",
        employee: "EMP-001",
        vacancy: "Information Technology Officer",
        email: "nimal@example.com",
        phone: "0771234567",
        department: "IT Division",
        education: "BSc in Information Technology",
        experience: "3 years",
        interview: "INT-001"
    },
    kamal: {
        name: "Kamal",
        application: "APP-002",
        employee: "EMP-002",
        vacancy: "Management Assistant",
        email: "kamal@example.com",
        phone: "0711234567",
        department: "Administration",
        education: "Diploma in Management",
        experience: "2 years",
        interview: "INT-002"
    }
};

function showApplicant(id) {
    const a = applicants[id];

    document.getElementById("applicantProfile").innerHTML = `
        <h3>Applicant Profile - ${a.name}</h3>
        <div class="details-grid">
            <div class="detail"><small>Application ID</small>${a.application}</div>
            <div class="detail"><small>Employee ID</small>${a.employee}</div>
            <div class="detail"><small>Full Name</small>${a.name}</div>
            <div class="detail"><small>Vacancy</small>${a.vacancy}</div>
            <div class="detail"><small>Email Address</small>${a.email}</div>
            <div class="detail"><small>Contact Number</small>${a.phone}</div>
            <div class="detail"><small>Department</small>${a.department}</div>
            <div class="detail"><small>Education</small>${a.education}</div>
            <div class="detail"><small>Work Experience</small>${a.experience}</div>
            <div class="detail"><small>Interview ID</small>${a.interview}</div>
        </div>
        <br>
        <h3>Supporting Documents</h3>
        <div class="document">
            <span>CV / Resume - ${a.name}.pdf</span>
            <span class="badge">Uploaded</span>
        </div>
        <div class="document">
            <span>Educational Certificates.pdf</span>
            <span class="badge">Uploaded</span>
        </div>
    `;
}
</script>

</body>
</html>

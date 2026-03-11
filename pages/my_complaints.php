<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Complaints</title>
    <link rel="stylesheet" href="my_complaints.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="main-header">
    <div class="header-left">
        <img src="images/SJCLOGO.png" alt="College Logo">
        <div>
            <h1>St. Joseph's College of Arts and Science (Autonomous), Cuddalore</h1>
            <p>Student Complaint Management System</p>
        </div>
    </div>

    <nav class="header-nav">
        <a href="stu_page.php">Dashboard</a>
        <a href="raise_complaint.php">Raise Complaint</a>
        <a href="my_complaints.php" class="active">My Complaints</a>
        <a href="stu_profile.php">Profile</a>
        <a href="login.html" class="logout">Logout</a>
    </nav>
</header>

<!-- ===== PAGE CONTENT ===== -->
<main class="content">
    <div class="complaints-card">
        <h2>My Complaints</h2>
        <p>View and track the status of your submitted complaints</p>

        <table>
            <thead>
                <tr>
                    <th>Complaint ID</th>
                    <th>Category</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>CMP101</td>
                    <td>Canteen</td>
                    <td>Food quality issue</td>
                    <td>20-01-2026</td>
                    <td><span class="status pending">Pending</span></td>
                    <td><a href="#" class="view-btn">View</a></td>
                </tr>

                <tr>
                    <td>CMP102</td>
                    <td>Restroom</td>
                    <td>Cleaning required</td>
                    <td>18-01-2026</td>
                    <td><span class="status progress">In Progress</span></td>
                    <td><a href="#" class="view-btn">View</a></td>
                </tr>

                <tr>
                    <td>CMP103</td>
                    <td>Laboratory</td>
                    <td>System not working</td>
                    <td>15-01-2026</td>
                    <td><span class="status resolved">Resolved</span></td>
                    <td><a href="#" class="view-btn">View</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>
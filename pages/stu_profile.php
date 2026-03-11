<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link rel="stylesheet" href="stu_profile.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>

<header class="main-header">
    <div class="header-left">
        <img src="images/SJCLOGO.png">
        <div>
            <h1>St. Joseph's College of Arts and Science (Autonomous), Cuddalore</h1>
            <p>Student Complaint Management System</p>
        </div>
    </div>

    <nav class="header-nav">
        <a href="stu_page.php">Dashboard</a>
        <a href="raise_complaint.php">Raise Complaint</a>
        <a href="my_complaints.php">My Complaints</a>
        <a href="stu_profile.php" class="active">Profile</a>
        <a href="#" class="logout">Logout</a>
    </nav>
</header>

<main class="profile-wrapper">

    <div class="profile-row">

        <!-- LEFT CARD -->
        <div class="profile-card left-card">
            <div class="avatar">D</div>
            <h2>Divya G</h2>
            <button class="btn-outline">Change Password</button>
        </div>

        <!-- RIGHT CARD -->
        <div class="profile-card right-card">
            <div class="info">
                <span>Student ID</span>
                <strong>22BCA045</strong>
            </div>
            <div class="info">
                <span>Email</span>
                <strong>divya@mail.com</strong>
            </div>
            <div class="info">
                <span>Department</span>
                <strong>BCA</strong>
            </div>
            <div class="info">
                <span>Year</span>
                <strong>III Year</strong>
            </div>

            <div class="edit-area">
                <button class="btn-fill">Edit Profile</button>
            </div>
        </div>

    </div>

</main>

</body>
</html>
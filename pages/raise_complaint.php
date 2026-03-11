<?php
session_start();

// Redirect to login page if student is not authenticated
if (!isset($_SESSION['stuid'])) {
    header('Location: stu_signuplogin.html');
    exit();
}

// Safety: define readonly values for currently logged in student
$studentId = htmlspecialchars($_SESSION['stuid'], ENT_QUOTES, 'UTF-8');
$studentEmail = isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email'], ENT_QUOTES, 'UTF-8') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raise Complaint</title>

    <!-- Stylesheets -->
    <link rel="stylesheet" href="raise_complaint.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Web fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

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
        <a href="raise_complaint.php" class="active">Raise Complaint</a>
        <a href="my_complaints.php">My Complaints</a>
        <a href="stu_profile.php">Profile</a>
        <a href="stu_logout.php" class="logout">Logout</a>
    </nav>
</header>

<main class="content">
    <div class="form-card">
        <h2>Raise a Complaint</h2>
        <p>Please fill the form below to submit your complaint.</p>

        <form action="stu_complaints.php" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="field">
                    <label for="stuid">Student ID</label>
                    <input id="stuid" type="text" name="stuid" value="<?= $studentId ?>" readonly>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="<?= $studentEmail ?>" readonly>
                </div>
            </div>

            <div class="field">
                <label for="category">Complaint Category</label>
                <select id="category" name="category" required>
                    <option disabled selected value="">Select Category</option>
                    <option value="Canteen">Canteen</option>
                    <option value="Restroom">Restroom</option>
                    <option value="Classroom">Classroom</option>
                    <option value="Laboratory">Laboratory</option>
                    <option value="Library">Library</option>
                    <option value="Electrical / Maintenance">Electrical / Maintenance</option>
                </select>
            </div>

            <div class="field">
                <label for="subject">Complaint Subject</label>
                <input id="subject" type="text" name="subject" placeholder="Enter complaint subject" required>
            </div>

            <div class="field">
                <label for="description">Complaint Description</label>
                <textarea id="description" name="description" placeholder="Describe your complaint in detail" rows="6" required></textarea>
            </div>

            <div class="field">
                <label for="file">Upload Proof (Image / PDF)</label>
                <input id="file" type="file" name="file" accept="image/*,.pdf">
            </div>

            <button type="submit" class="submit-btn">Submit Complaint</button>
        </form>
    </div>
</main>

</body>
</html>
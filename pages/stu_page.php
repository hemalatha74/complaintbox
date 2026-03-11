<?php
session_start();

if (!isset($_SESSION['stuid'])) {
    header("Location: stu_signuplogin.html");
    exit();
}

$conn = mysqli_connect("localhost","root","","admin");

$stuid = $_SESSION['stuid'];

$result = mysqli_query($conn, 
    "SELECT * FROM stu_complaint WHERE stuid='$stuid'"
);

$complaints = [];

while($row = mysqli_fetch_assoc($result)){
    $complaints[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="stuu_page.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<header class="main-header">
    <div class="logo-section">
        <img src="images/SJCLOGO.png" alt="College Logo">
        <div class="logo-text">
            <h2>St.Joseph's College of Arts and Science (Autonomous), Cuddalore</h2>
            <p>Student Complaint Management System</p>
        </div>
    </div>

    <nav class="navbar">
        <a href="stu_page.php">Dashboard</a>
        <a href="raise_complaint.php">Raise Complaint</a>
        <a href="my_complaints.php">My Complaints</a>
        <a href="stu_profile.php">Profile</a>
        <a href="stu_logout.php" class="logout">Logout</a>
    </nav>
</header>
<section class="welcome-section">
    <h1>Hello, <?php echo $_SESSION['stuid']; ?> 👋</h1>
    <p>Track your complaints and submit new issues easily.</p>
</section>

<?php
$total = count($complaints);

$pending = 0;
$resolved = 0;

foreach ($complaints as $c) {
    if (isset($c['status']) && $c['status'] == 'Pending') {
        $pending++;
    }
    if (isset($c['status']) && $c['status'] == 'Resolved') {
        $resolved++;
    }
}
?>

<section class="summary-section">
    <div class="card">
        <h3>Total Complaints</h3>
        <p><?php echo $total; ?></p>
    </div>

    <div class="card">
        <h3>Pending</h3>
        <p><?php echo $pending; ?></p>
    </div>

    <div class="card">
        <h3>Resolved</h3>
        <p><?php echo $resolved; ?></p>
    </div>
</section>

<section class="table-section">
    <h2>My Complaints</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Description</th>
            <th>Date</th>
            <th>Status</th>
        </tr>

        <?php if(count($complaints) > 0): ?>
            <?php foreach($complaints as $c): ?>
                <tr>
                    <td><?php echo $c['sno']; ?></td>
                    <td><?php echo $c['category']; ?></td>
                    <td><?php echo $c['description']; ?></td>
                    <td>
                        <?php 
                            echo date("d-m-Y", strtotime($c['complaint_date']));
                        ?>
                    </td>
                   <td class="<?php echo isset($c['status']) ? strtolower($c['status']) : ''; ?>">
    <?php echo isset($c['status']) ? $c['status'] : 'Pending'; ?>
</td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No complaints found</td>
            </tr>
        <?php endif; ?>
    </table>
</section>
<!-- ===== CALENDAR SECTION ===== -->
<section class="calendar-section">

    <h2>Complaint Calendar</h2>

    <div class="calendar-container">

        <!-- LEFT SIDE CALENDAR -->
        <div class="calendar-box">
            <div class="calendar-header">
                <button id="prevMonth">&lt;</button>
                <h3 id="monthYear"></h3>
                <button id="nextMonth">&gt;</button>
            </div>

            <div class="calendar-days">
                <div>Su</div>
                <div>Mo</div>
                <div>Tu</div>
                <div>We</div>
                <div>Th</div>
                <div>Fr</div>
                <div>Sa</div>
            </div>

            <div class="calendar-dates" id="calendarDates"></div>
        </div>

        <!-- RIGHT SIDE COMPLAINT CARDS -->
        <div class="complaint-result" id="complaintResult">
            <h3>Select a date to view complaints</h3>
        </div>

       
    </div>
</section>

<script>
    
const complaints = <?php echo json_encode($complaints); ?>;


    const monthYear = document.getElementById("monthYear");
    const calendarDates = document.getElementById("calendarDates");
    const complaintResult = document.getElementById("complaintResult");

    let currentDate = new Date();

    function renderCalendar() {
        calendarDates.innerHTML = "";

        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        const firstDay = new Date(year, month, 1).getDay();
        const lastDate = new Date(year, month + 1, 0).getDate();

        monthYear.innerText = currentDate.toLocaleString("default", { month: "long", year: "numeric" });

        for (let i = 0; i < firstDay; i++) {
            calendarDates.innerHTML += "<div></div>";
        }

        for (let i = 1; i <= lastDate; i++) {
            const fullDate = `${year}-${String(month + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
            const dayDiv = document.createElement("div");
            dayDiv.innerText = i;
            // highlight complaint dates
if (complaints.some(c => c.complaint_date.startsWith(fullDate))) {
    dayDiv.classList.add("complaint-day");
}

            dayDiv.addEventListener("click", function () {
                document.querySelectorAll(".calendar-dates div").forEach(d => d.classList.remove("active-date"));
                this.classList.add("active-date");
                showComplaints(fullDate);
            });

            calendarDates.appendChild(dayDiv);
        }
    }

    function showComplaints(date) {
       const filtered = complaints.filter(c => {
    return c.complaint_date.startsWith(date);
});
        if (filtered.length === 0) {
            complaintResult.innerHTML = "<h3>No complaints on this date</h3>";
            return;
        }

        let output = `<h3>Complaints on ${date}</h3>`;

        filtered.forEach(c => {
            output += `
                <div class="complaint-card">
                    <p><strong>Category:</strong> ${c.category}</p>
                    <p><strong>Description:</strong> ${c.description}</p>
                    <p><strong>Status:</strong> ${c.status}</p>
                </div>
            `;
        });

        complaintResult.innerHTML = output;
    }

    document.getElementById("prevMonth").onclick = () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    };

    document.getElementById("nextMonth").onclick = () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    };

    renderCalendar();
</script>
</body>
</html>
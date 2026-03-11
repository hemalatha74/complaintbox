<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_page.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/main.min.css" rel="stylesheet">
</head>

<body>

<!-- ===== HEADER ===== -->
<header class="main-header">
    <div class="logo-section">
        <img src="images/SJCLOGO.png" alt="College Logo">
        <div class="logo-text">
            <h2>St.Joseph's College of Arts and Science (Autonomous), Cuddalore</h2>
            <p>Student Complaint Management System</p>
        </div>
    </div>

    <nav class="navbar">
        <a href="admin_page.html" class="active">Dashboard</a>
        <a href="complaints.html">Complaints</a>
        <a href="categories.html">Categories</a>
        <a href="admin_signuplogin.html" class="logout">Logout</a>
    </nav>
</header>

<!-- ===== SUMMARY CARDS ===== -->
<section class="summary-section">
    <div class="card students">
        <h3>Total Students</h3>
        <p>1200</p>
    </div>

    <div class="card departments">
        <h3>Total Departments</h3>
        <p>8</p>
    </div>

    <div class="card complaints">
        <h3>Total Complaints</h3>
        <p>56</p>
    </div>

    <div class="card pending">
        <h3>Pending</h3>
        <p>12</p>
    </div>

    <div class="card resolved">
        <h3>Resolved</h3>
        <p>30</p>
    </div>
</section>

<!-- ===== RECENT COMPLAINTS ===== -->
<section class="reports-section">
    <div class="recent-report">
        <h3>Recent Complaints</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Category</th>
                <th>Status</th>
            </tr>
            <tr>
                <td>101</td>
                <td>Anjali</td>
                <td>Infrastructure</td>
                <td>Pending</td>
            </tr>
            <tr>
                <td>102</td>
                <td>Rahul</td>
                <td>Academics</td>
                <td>Resolved</td>
            </tr>
            <tr>
                <td>103</td>
                <td>Priya</td>
                <td>Hostel</td>
                <td>Pending</td>
            </tr>
        </table>
    </div>
</section>

<!-- ===== CALENDAR + COMPLAINT BOX ===== -->
<div class="main-container">

    <div class="calendar-box">
        <h2>Complaint Calendar</h2>
        <div id="calendar"></div>
    </div>

    <div class="complaint-box">
        <h2>Complaints on Selected Date</h2>
        <div id="complaint-list">
            <p>Select a date to view complaints.</p>
        </div>
    </div>

</div>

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
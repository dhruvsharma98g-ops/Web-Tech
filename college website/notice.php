
<?php
session_start();

if (!isset($_SESSION["student"])) {
    header("Location: login.php");
    exit();
}

$student = $_SESSION["student"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GCET Jammu - Notice Board</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="dashboard-header">
    <div class="dashboard-logo">
        <img src="college.jpg" alt="GCET Logo">
        <div>
            <h2>GCET Jammu</h2>
            <p>Student Portal</p>
        </div>
    </div>

    <div class="student-top">
        <span><?php echo htmlspecialchars($student["name"]); ?></span>
        <span><?php echo htmlspecialchars($student["roll"]); ?></span>
    </div>
</header>

<div class="dashboard-container">

    <aside class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">My Profile</a>
        <a href="courses.php">My Courses</a>
        <a href="results.php">My Results</a>
        <a href="notice.php">Notice Board</a>
        <a href="logout.php">Logout</a>
    </aside>

    <main class="dashboard-main">

        <h1>Notice Board</h1>
        <p>Latest academic announcements and updates.</p>

        <div class="dashboard-section">
            <div class="personal-info">

                <h3>Student Information</h3>

                <p><b>Name:</b>
                    <?php echo htmlspecialchars($student["name"]); ?>
                </p>

                <p><b>Roll Number:</b>
                    <?php echo htmlspecialchars($student["roll"]); ?>
                </p>

            </div>
        </div>

        <div class="dashboard-section">
            <div class="personal-info">

                <h3>Latest Notices</h3>

                <p>1. Academic Schedule Updates</p>
                <p>2. Examination Notifications</p>
                <p>3. CSE Department Announcements</p>
                <p>4. Attendance Guidelines</p>
                <p>5. Semester Examination Updates</p>

            </div>
        </div>

    </main>
</div>

</body>
</html>

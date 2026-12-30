
document.addEventListener("DOMContentLoaded", function () {

    // Get logged-in student
    const student = JSON.parse(
        sessionStorage.getItem("loggedInStudent")
    );

    // If student is not logged in, redirect to login page
    if (!student) {
        window.location.href = "studentlogin.html";
        return;
    }

    // Student details
    const details = {
        welcome: "Welcome, " + student.name + "!",
        topName: student.name,
        topRoll: student.roll,
        name: student.name,
        roll: student.roll,
        branch: student.branch,
        semester: student.semester,
        personalRoll: student.roll,
        personalBranch: student.branch,
        personalSemester: student.semester,
        email: student.email || "Not provided"
    };

    // Display student details
    for (const id in details) {
        const element = document.getElementById(id);

        if (element) {
            element.textContent = details[id];
        }
    }

    // Logout
    const logoutLink = document.getElementById("logoutLink");

    if (logoutLink) {
        logoutLink.addEventListener("click", function (event) {
            event.preventDefault();

            if (confirm("Are you sure you want to logout?")) {
                sessionStorage.removeItem("loggedInStudent");
                window.location.href = "studentlogin.html";
            }
        });
    }

});

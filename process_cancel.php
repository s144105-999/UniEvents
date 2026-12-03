<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta charset="UTF-8" />
    <title>UniEvents - Cancellation Request Result</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body class="bg-light">
<main class="container my-5">
<?php
include("db_connect.php");
echo "<div class=\"card shadow-sm mb-4\"><div class=\"card-body p-4\">";
echo "<h2 class=\"text-primary fw-bold mb-3\">Registration Cancellation Request</h2>";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname =isset($_POST["fullname"]) ? test_input($_POST["fullname"]) : "";
    $studentid =isset($_POST["studentid"]) ? test_input($_POST["studentid"]) : "";
    $event =isset($_POST["event"]) ? test_input($_POST["event"]) : "";
    $reason =isset($_POST["reason"]) ? test_input($_POST["reason"]) : "";
    $confirm =isset($_POST["confirm"]) ? test_input($_POST["confirm"]) : "No";
    echo "<table class=\"table table-bordered mb-4\">";
    echo "<thead class=\"table-dark\"><tr><th>Field</th><th>Submitted Information</th></tr></thead><tbody>";
    echo "<tr><td>Full Name</td><td>$fullname</td></tr>";
    echo "<tr><td>Student ID</td><td>$studentid</td></tr>";
    echo "<tr><td>Event</td><td>$event</td></tr>";
    echo "<tr><td>Reason</td><td>$reason</td></tr>";
    echo "<tr><td>Confirmed</td><td>$confirm</td></tr>";
    echo "</tbody></table>";
    echo "<h3 class=\"text-primary mb-3\">Event Record from Database</h3>";
    $safeEvent = mysqli_real_escape_string($conn, $event);
    $sql = "SELECT e.name, e.location, s.event_date, s.event_time
     FROM events e
            LEFT JOIN eventschedule s ON e.event_id = s.event_id
        WHERE e.name = '$safeEvent'";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) > 0){
        echo "<table class=\"table table-striped table-bordered\">";
        echo "<thead class=\"table-dark\"><tr><th>Event Name</th><th>Location</th><th>Date</th><th>Time</th></tr></thead><tbody>";
        while ($row = mysqli_fetch_assoc($result)) {echo "<tr><td>{$row['name']}</td><td>{$row['location']}</td><td>{$row['event_date']}</td><td>{$row['event_time']}</td></tr>";}
        echo "</tbody></table>";}
        else {echo "<p>Event not found in database.</p>";}}
mysqli_close($conn);
echo "<a href=\"my-events.html\" class=\"btn btn-primary mt-3\">Back to My Events</a>";
echo "</div></div>";
?>
</main>
</body>
</html>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta charset="UTF-8" />
    <title>UniEvents - Event Registration Result</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body class="bg-light">
<main class="container my-5">
<?php
include("db_connect.php");
echo "<div class=\"card shadow-sm mb-4\"><div class=\"card-body p-4\">";
echo "<h2 class=\"text-primary fw-bold mb-3\">Event Registration Confirmation</h2>";
if($_SERVER["REQUEST_METHOD"] =="POST"){
    $fullname =isset($_POST["fullname"]) ? test_input($_POST["fullname"]) : "";
    $studentid =isset($_POST["studentid"]) ? test_input($_POST["studentid"]) : "";
    $email =isset($_POST["email"]) ? test_input($_POST["email"]) : "";
    $event =isset($_POST["event"]) ? test_input($_POST["event"]) : "";
    $agree =isset($_POST["agree"]) ? test_input($_POST["agree"]) : "No";
    echo "<table class=\"table table-bordered mb-4\">";
    echo "<thead class=\"table-dark\"><tr><th>Field</th><th>Details</th></tr></thead><tbody>";
    echo "<tr><td>Full Name</td><td>$fullname</td></tr>";
    echo "<tr><td>Student ID</td><td>$studentid</td></tr>";
    echo "<tr><td>Email Address</td><td>$email</td></tr>";
    echo "<tr><td>Selected Event</td><td>$event</td></tr>";
    echo "<tr><td>Agreement</td><td>$agree</td></tr>";
    echo "</tbody></table>";
    echo "<h3 class=\"text-primary mb-3\">Selected Event Details from Database</h3>";
    $safeEvent = mysqli_real_escape_string($conn, $event);
    $sql = "SELECT e.name, e.location, e.status, s.event_date, s.event_time, o.capacity, o.registered
        FROM events e 
        LEFT JOIN eventschedule s ON e.event_id = s.event_id
        LEFT JOIN organizerevents o ON e.event_id = o.event_id
     WHERE e.name = '$safeEvent'";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) >0){
        echo "<table class=\"table table-striped table-bordered\">";
        echo "<thead class=\"table-dark\"><tr><th>Event</th><th>Location</th><th>Date</th><th>Time</th><th>Available Seats</th><th>Status</th></tr></thead><tbody>";
        while ($row = mysqli_fetch_assoc($result)) {
            $available = $row["capacity"] -$row["registered"];
            echo "<tr><td>{$row['name']}</td><td>{$row['location']}</td><td>{$row['event_date']}</td><td>{$row['event_time']}</td><td>$available</td><td>{$row['status']}</td></tr>";
        }
        echo "</tbody></table>";}
            else {echo "<p>No matching event details found in database.</p>";}}
mysqli_close($conn);
echo "<a href=\"details.html\" class=\"btn btn-primary mt-3\">Back to Event Details</a>";
echo "</div></div>";
?>
</main>
</body>
</html>
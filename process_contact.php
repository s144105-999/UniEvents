<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta charset="UTF-8" />
    <title>UniEvents - Contact Message Received</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body class="bg-light">
<main class="container my-5">
<?php
include("db_connect.php");
echo "<div class=\"card shadow-sm mb-4\"><div class=\"card-body p-4\">";
echo "<h2 class=\"text-primary fw-bold mb-3\">Contact Message Received</h2>";
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = isset($_POST["fullname"]) ? test_input($_POST["fullname"]) : "";
    $email = isset($_POST["email"]) ? test_input($_POST["email"]) : "";
    $subject = isset($_POST["subject"]) ? test_input($_POST["subject"]) : "";
    $message = isset($_POST["message"]) ? test_input($_POST["message"]) : "";
    echo "<table class=\"table table-bordered mb-4\">";
    echo "<thead class=\"table-dark\"><tr><th>Field</th><th>Details</th></tr></thead><tbody>";
    echo "<tr><td>Full Name</td><td>$fullname</td></tr>";
    echo "<tr><td>Email</td><td>$email</td></tr>";
    echo "<tr><td>Subject</td><td>$subject</td></tr>";
    echo "<tr><td>Message</td><td>$message</td></tr>";
    echo "</tbody></table>";
}
echo "<h3 class=\"text-primary mb-3\">Upcoming Events Schedule (from Database)</h3>";
$sql = "SELECT e.name, e.location, s.event_date, s.event_time
        FROM events e
        INNER JOIN eventschedule s ON e.event_id = s.event_id";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    echo "<table class=\"table table-striped table-bordered\">";
    echo "<thead class=\"table-dark\"><tr><th>Event Name</th><th>Location</th><th>Date</th><th>Time</th></tr></thead><tbody>";
    while ($row = mysqli_fetch_assoc($result)) {echo "<tr><td>{$row['name']}</td><td>{$row['location']}</td><td>{$row['event_date']}</td><td>{$row['event_time']}</td></tr>";}
    echo "</tbody></table>";}
mysqli_close($conn);
echo "<a href=\"contact.html\" class=\"btn btn-primary mt-3\">Back to Contact Us</a>";
echo "</div></div>";
?>
</main>
</body>
</html>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta charset="UTF-8" />
    <title>UniEvents - Feedback Submitted</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body class="bg-light">
<main class="container my-5">
<?php
include("db_connect.php");

echo "<div class=\"card shadow-sm mb-4\"><div class=\"card-body p-4\">";
echo "<h2 class=\"text-primary fw-bold mb-3\">Event Feedback Summary</h2>";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $fullname = isset($_POST["fullname"]) ? test_input($_POST["fullname"]) : "";
    $email = isset($_POST["email"]) ? test_input($_POST["email"]) : "";
    $event = isset($_POST["event"]) ? test_input($_POST["event"]) : "";
    $rating = isset($_POST["rating"]) ? test_input($_POST["rating"]) : "";
    $liked = isset($_POST["liked"]) ? test_input($_POST["liked"]) : "";
    $improvements = isset($_POST["improvements"]) ? test_input($_POST["improvements"]) : "";
    $recommend = isset($_POST["recommend"]) ? test_input($_POST["recommend"]) : "No";
    echo "<table class=\"table table-bordered mb-4\">";
    echo "<thead class=\"table-dark\"><tr><th>Field</th><th>Your Feedback</th></tr></thead><tbody>";
    echo "<tr><td>Full Name</td><td>$fullname</td></tr>";
    echo "<tr><td>Email</td><td>$email</td></tr>";
    echo "<tr><td>Event</td><td>$event</td></tr>";
    echo "<tr><td>Rating</td><td>$rating / 5</td></tr>";
    echo "<tr><td>What You Liked</td><td>$liked</td></tr>";
    echo "<tr><td>Improvements</td><td>$improvements</td></tr>";
    echo "<tr><td>Recommend</td><td>$recommend</td></tr>";
    echo "</tbody></table>";
    $safeEvent = mysqli_real_escape_string($conn, $event);
    $sql = "SELECT name, location, status FROM events WHERE name = '$safeEvent'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        echo "<h3 class=\"text-primary mb-3\">Event Information from Database</h3>";
        echo "<table class=\"table table-striped table-bordered\">";
        echo "<thead class=\"table-dark\"><tr><th>Event Name</th><th>Location</th><th>Status</th></tr></thead><tbody>";
        while ($row = mysqli_fetch_assoc($result)) {echo "<tr><td>{$row['name']}</td><td>{$row['location']}</td><td>{$row['status']}</td></tr>";}
        echo "</tbody></table>";}}
mysqli_close($conn);
echo "<a href=\"feedback.html\" class=\"btn btn-primary mt-3\">Back to Feedback</a>";
echo "</div></div>";
?>
</main>
</body>
</html>
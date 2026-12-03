<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta charset="UTF-8" />
    <title>UniEvents - Organizer Event Processing</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body class="bg-light">
<main class="container my-5">
<?php
include("db_connect.php");
echo "<div class=\"card shadow-sm mb-4\"><div class=\"card-body p-4\">";
echo "<h2 class=\"text-primary fw-bold mb-3\">Submitted Organizer Event</h2>";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eventName = isset($_POST["eventName"]) ? test_input($_POST["eventName"]) : "";
    $eventDate = isset($_POST["eventDate"]) ? test_input($_POST["eventDate"]) : "";
    $eventTime = isset($_POST["eventTime"]) ? test_input($_POST["eventTime"]) : "";
    $location = isset($_POST["location"]) ? test_input($_POST["location"]) : "";
    $category = isset($_POST["category"]) ? test_input($_POST["category"]) : "";
    $capacity = isset($_POST["capacity"]) ? test_input($_POST["capacity"]) : "";
    $description = isset($_POST["description"]) ? test_input($_POST["description"]) : "";
    $confirm = isset($_POST["confirm"]) ? test_input($_POST["confirm"]) : "No";
    echo "<table class=\"table table-bordered mb-4\">";
    echo "<thead class=\"table-dark\"><tr><th>Field</th><th>Value</th></tr></thead><tbody>";
    echo "<tr><td>Event Name</td><td>$eventName</td></tr>";
    echo "<tr><td>Date</td><td>$eventDate</td></tr>";
    echo "<tr><td>Time</td><td>$eventTime</td></tr>";
    echo "<tr><td>Location</td><td>$location</td></tr>";
    echo "<tr><td>Category</td><td>$category</td></tr>";
    echo "<tr><td>Capacity</td><td>$capacity</td></tr>";
    echo "<tr><td>Description</td><td>$description</td></tr>";
    echo "<tr><td>Confirmed</td><td>$confirm</td></tr>";
    echo "</tbody></table>";
}
echo "<h3 class=\"text-primary mb-3\">University Events Summary from Database</h3>";
$sql = "SELECT e.name, o.capacity, o.registered
        FROM organizerevents o
        INNER JOIN events e ON o.event_id = e.event_id";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    echo "<table class=\"table table-striped table-bordered\">";
    echo "<thead class=\"table-dark\"><tr><th>Event Name</th><th>Capacity</th><th>Registered</th><th>Available Places</th></tr></thead><tbody>";
    while ($row = mysqli_fetch_assoc($result)) {
        $available = $row["capacity"] - $row["registered"];
        echo "<tr><td>{$row['name']}</td><td>{$row['capacity']}</td><td>{$row['registered']}</td><td>$available</td></tr>";}
    echo "</tbody></table>";}
mysqli_close($conn);
echo "<a href=\"organizer.html\" class=\"btn btn-primary mt-3\">Back to Organizer Page</a>";
echo "</div></div>";
?>
</main>
</body>
</html>
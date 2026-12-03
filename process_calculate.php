<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta charset="UTF-8" />
    <title>UniEvents - Capacity Calculation Result</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body class="bg-light">
<main class="container my-5">
<?php
include("db_connect.php");
echo "<div class=\"card shadow-sm mb-4\"><div class=\"card-body p-4\">";
echo "<h2 class=\"text-primary fw-bold mb-3\">Event Capacity Calculation Results</h2>";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eventName = isset($_POST["eventName"]) ? test_input($_POST["eventName"]) : "";
    $eventType = isset($_POST["eventType"]) ? test_input($_POST["eventType"]) : "";
    $capacity = isset($_POST["capacity"]) ? intval($_POST["capacity"]) : 0;
    $registered = isset($_POST["registered"]) ? intval($_POST["registered"]) : 0;
    $newRegistrations = isset($_POST["newRegistrations"]) ? intval($_POST["newRegistrations"]) : 0;
    $totalRegistered = $registered + $newRegistrations;
    $availableSeats = $capacity - $totalRegistered;
    $occupancy = ($capacity > 0) ? ($totalRegistered * 100) / $capacity : 0;
    switch ($eventType){
        case "Technology": $category = "Technology Event"; break;
        case "Sports": $category = "Sports Event"; break;
        case "Cultural": $category = "Cultural Event"; break;
        case "Academic": $category = "Academic Event"; break;
        default: $category = "Unknown Event";}
    if ($totalRegistered > $capacity) {$status = "The event is over capacity.";} 
    elseif($totalRegistered == $capacity) {$status = "The event is fully booked.";} 
    elseif ($occupancy >= 80 && $occupancy < 100) {$status = "The event is almost full.";}
    else{ $status = "There are available seats.";}
    echo "<table class=\"table table-bordered mb-4\">";
    echo "<thead class=\"table-dark\"><tr><th>Metric</th><th>Calculated Value</th></tr></thead><tbody>";
    echo "<tr><td>Event Name</td><td>$eventName</td></tr>";
    echo "<tr><td>Category</td><td>$category</td></tr>";
    echo "<tr><td>Total Capacity</td><td>$capacity</td></tr>";
    echo "<tr><td>Total Registered</td><td>$totalRegistered</td></tr>";
    echo "<tr><td>Available Seats</td><td>$availableSeats</td></tr>";
    echo "<tr><td>Occupancy</td><td>" . number_format($occupancy, 2) . "%</td></tr>";
    echo "<tr><td>Status</td><td><strong>$status</strong></td></tr>";
    echo "</tbody></table>";}
echo "<h3 class=\"text-primary mb-3\">Database Event Capacities</h3>";
$sql = "SELECT e.name, o.capacity, o.registered FROM organizerevents o INNER JOIN events e ON o.event_id = e.event_id";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result) > 0){
    echo "<table class=\"table table-striped table-bordered\">";
    echo "<thead class=\"table-dark\"><tr><th>Event Name</th><th>Capacity</th><th>Registered</th><th>Available</th></tr></thead><tbody>";
    while ($row = mysqli_fetch_assoc($result)) {$avail = $row["capacity"] - $row["registered"];
        echo "<tr><td>{$row['name']}</td><td>{$row['capacity']}</td><td>{$row['registered']}</td><td>$avail</td></tr>";}
    echo "</tbody></table>";}
mysqli_close($conn);
echo "<a href=\"calculate.html\" class=\"btn btn-primary mt-3\">Back to Calculator</a>";
echo "</div></div>";
?>
</main>
</body>
</html>
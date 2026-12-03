<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta charset="UTF-8" />
    <title>UniEvents - Event Submission &amp; Schedule</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body class="bg-light">
<main class="container my-5">
<?php
include("db_connect.php");

//Class representing a single record from the events table
class EventRecord {
    private $event_id;
    private $name;
    private $location;
    private $status;

    function __construct($event_id, $name, $location, $status) {
        $this->event_id = $event_id;
        $this->name = $name;
        $this->location = $location;
        $this->status = $status;}
    function get_event_id() { return $this->event_id;}
    function set_event_id($event_id) { $this->event_id = $event_id;}

    function get_name() { return $this->name;}
    function set_name($name) { $this->name = $name;}

    function get_location() { return $this->location; }
    function set_location($location) { $this->location = $location; }

    function get_status() { return $this->status; }
    function set_status($status) { $this->status = $status; }

    function is_open() {
        return ($this->status == "Open for registration");
    }
}

// Function to iterate over array of objects and display XHTML table
function displayEventsTable($eventsList) {
    if (count($eventsList) > 0) {
        echo "<table class=\"table table-striped table-bordered\">";
        echo "<thead class=\"table-dark\"><tr><th>Event ID</th><th>Event Name</th><th>Location</th><th>Status</th></tr></thead><tbody>";
        foreach ($eventsList as $ev) {
            echo "<tr>";
            echo "<td>" . $ev->get_event_id() . "</td>";
            echo "<td>" . $ev->get_name() . "</td>";
            echo "<td>" . $ev->get_location() . "</td>";
            if ($ev->is_open()) {echo "<td><span class=\"badge bg-success\">" . $ev->get_status() . "</span></td>";}
             else {echo "<td><span class=\"badge bg-secondary\">" . $ev->get_status() . "</span></td>";}
            echo "</tr>";}
        echo "</tbody></table>";}
        else {echo "<p>No events found in the database.</p>";}
}

echo "<div class=\"card shadow-sm mb-4\"><div class=\"card-body p-4\">";
echo "<h2 class=\"text-primary fw-bold mb-3\">Submitted Event Information</h2>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $eventName = isset($_POST["eventName"]) ? test_input($_POST["eventName"]) : "";
    $eventDate = isset($_POST["eventDate"]) ? test_input($_POST["eventDate"]) : "";
    $eventTime = isset($_POST["eventTime"]) ? test_input($_POST["eventTime"]) : "";
    $eventLocation = isset($_POST["eventLocation"]) ? test_input($_POST["eventLocation"]) : "";
    $eventStatus = isset($_POST["eventStatus"]) ? test_input($_POST["eventStatus"]) : "";
    echo "<table class=\"table table-bordered\">";
    echo "<thead class=\"table-dark\"><tr><th>Field</th><th>Submitted Value</th></tr></thead><tbody>";
    echo "<tr><td>Event Name</td><td>$eventName</td></tr>";
    echo "<tr><td>Date</td><td>$eventDate</td></tr>";
    echo "<tr><td>Time</td><td>$eventTime</td></tr>";
    echo "<tr><td>Location</td><td>$eventLocation</td></tr>";
    echo "<tr><td>Status</td><td>$eventStatus</td></tr>";
    echo "</tbody></table>";}
    else {echo "<p>No form data submitted.</p>";
}
echo "</div></div>";
echo "<div class=\"card shadow-sm\"><div class=\"card-body p-4\">";
echo "<h2 class=\"text-primary fw-bold mb-3\">All Events from Database (OOP Array of Objects)</h2>";
$sql = "SELECT event_id, name, location, status FROM events";
$result = mysqli_query($conn, $sql);
$eventsArray = array();
if(mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $obj = new EventRecord($row["event_id"], $row["name"], $row["location"], $row["status"]);
        array_push($eventsArray, $obj);}}
        
displayEventsTable($eventsArray);
mysqli_close($conn);
echo "<a href=\"events.html\" class=\"btn btn-primary mt-3\">Back to Events</a>";
echo "</div></div>";
?>
</main>
</body>
</html>
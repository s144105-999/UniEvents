<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta charset="UTF-8" />
    <title>UniEvents - Questionnaire Submitted</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body class="bg-light">
<main class="container my-5">
<?php
include("db_connect.php");
echo "<div class=\"card shadow-sm mb-4\"><div class=\"card-body p-4\">";
echo "<h2 class=\"text-primary fw-bold mb-3\">Student Questionnaire Response</h2>";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $fullName = isset($_POST["fullName"]) ? test_input($_POST["fullName"]) : "";
    $studentId = isset($_POST["studentId"]) ? test_input($_POST["studentId"]) : "";
    $email = isset($_POST["email"]) ? test_input($_POST["email"]) : "";
    $rating = isset($_POST["rating"]) ? test_input($_POST["rating"]) : "";
    $comments = isset($_POST["comments"]) ? test_input($_POST["comments"]) : "";
    $recommend = isset($_POST["recommend"]) ? "Yes" : "No";
    echo "<table class=\"table table-bordered mb-4\">";
    echo "<thead class=\"table-dark\"><tr><th>Question</th><th>Response</th></tr></thead><tbody>";
    echo "<tr><td>Full Name</td><td>$fullName</td></tr>";
    echo "<tr><td>Student ID</td><td>$studentId</td></tr>";
    echo "<tr><td>Email</td><td>$email</td></tr>";
    echo "<tr><td>Website Rating</td><td>$rating</td></tr>";
    echo "<tr><td>Suggestions</td><td>$comments</td></tr>";
    echo "<tr><td>Recommend Website</td><td>$recommend</td></tr>";
    echo "</tbody></table>";
}
echo "<h3 class=\"text-primary mb-3\">Current University Events in Database</h3>";
$sql = "SELECT name, location, status FROM events";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result) > 0){
    echo "<table class=\"table table-striped table-bordered\">";
    echo "<thead class=\"table-dark\"><tr><th>Event Name</th><th>Location</th><th>Status</th></tr></thead><tbody>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>{$row['name']}</td><td>{$row['location']}</td><td>{$row['status']}</td></tr>";}
    echo "</tbody></table>";}
mysqli_close($conn);
echo "<a href=\"questionnaire.html\" class=\"btn btn-primary mt-3\">Back to Questionnaire</a>";
echo "</div></div>";
?>
</main>
</body>
</html>
<?php
require_once('includes/mysqli_connect.php');
// Edit these to be the correct column names
$measurementID= mysqli_real_escape_string($dbc, $_POST['measurementID']);
$bust= mysqli_real_escape_string($dbc, $_POST['bust']);

$shoulders= mysqli_real_escape_string($dbc, $_POST['shoulders']);
$arms= mysqli_real_escape_string($dbc, $_POST['arms']);

$waist= mysqli_real_escape_string($dbc, $_POST['waist']);
$inseam= mysqli_real_escape_string($dbc, $_POST['inseam']);

$hatSize= mysqli_real_escape_string($dbc, $_POST['hatSize']);
$measurementNote = mysqli_real_escape_string($dbc, $_POST['measurementNote']);

$actorOwner= mysqli_real_escape_string($dbc, $_POST['actorOwner']);

// edit to correct number of variables
$query = "UPDATE measurement SET bust='$bust', shoulders='$shoulders', arms='$arms', 
waist='$waist', inseam='$inseam', hatSize='$hatSize', 
measurementNote='$measurementNote', actorOwner='$actorOwner' 
WHERE measurementID='$measurementID'";

$result = @mysqli_query($dbc, $query);
if ($result){
    echo "<p>Record successfully updated!</p>";
    echo "<p><a href=\"measurementIndex.php\">Show all measurement records</a></p>";
}
else {
    echo "<p>Error: the record could not be updated due to a system error" . mysqli_error($dbc) . "</p>";
}

mysqli_close($dbc);
?>
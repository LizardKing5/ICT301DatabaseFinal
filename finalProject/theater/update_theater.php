<?php
require_once('includes/mysqli_connect.php');
// Edit these to be the correct column names, theaterID, theaterName, theaterAddress, playsAtTheater

$theaterID= mysqli_real_escape_string($dbc, $_POST['theaterID']);
$theaterName= mysqli_real_escape_string($dbc, $_POST['theaterName']);
$theaterAddress= mysqli_real_escape_string($dbc, $_POST['theaterAddress']);
$playsAtTheater = mysqli_real_escape_string($dbc, $_POST['playsAtTheater']);


// edit to correct variables
$query = "UPDATE theater SET theaterName='$theaterName', theaterAddress='$theaterAddress', 
            playsAtTheater='$playsAtTheater' WHERE theaterID='$theaterID'";

$result = @mysqli_query($dbc, $query);
if ($result){
    echo "<p>Record successfully updated!</p>";
    echo "<p><a href=\"theaterIndex.php\">Show all theaters</a></p>";
}
else {
    echo "<p>Error: the record could not be updated due to a system error" . mysqli_error($dbc) . "</p>";
}

mysqli_close($dbc);
?>
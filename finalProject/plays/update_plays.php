<?php
require_once('includes/mysqli_connect.php');
// Edit these to be the correct column names
$playsID= mysqli_real_escape_string($dbc, $_POST['playsID']);

$playsName= mysqli_real_escape_string($dbc, $_POST['playsName']);
$playsDate= mysqli_real_escape_string($dbc, $_POST['playsDate']);
$playsTheaterID= mysqli_real_escape_string($dbc, $_POST['playsTheaterID']);
$playsCostumes = mysqli_real_escape_string($dbc, $_POST['playsCostumes']);
$playsActors= mysqli_real_escape_string($dbc, $_POST['playsActors']);

// edit to correct variables
$query = "UPDATE plays SET playsName='$playsName', playsDate='$playsDate', playsTheaterID='$playsTheaterID',
            playsCostumes='$playsCostumes', playsActors='$playsActors' WHERE playsID='$playsID'";

$result = @mysqli_query($dbc, $query);
if ($result){
    echo "<p>Record successfully updated!</p>";
    echo "<p><a href=\"playsIndex.php\">Show all Plays</a></p>";
}
else {
    echo "<p>Error: the record could not be updated due to a system error" . mysqli_error($dbc) . "</p>";
}

mysqli_close($dbc);
?>
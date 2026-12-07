<?php
require_once('includes/mysqli_connect.php');
// Edit these to be the correct column names, shoesID, shoesName, shoesAddress, playsAtshoes

$shoesID= mysqli_real_escape_string($dbc, $_POST['shoesID']);
$shoesName= mysqli_real_escape_string($dbc, $_POST['shoesName']);
$shoesNote= mysqli_real_escape_string($dbc, $_POST['shoesNote']);
$shoesInPlay= mysqli_real_escape_string($dbc, $_POST['shoesInPlay']);
$shoesOwnerID= mysqli_real_escape_string($dbc, $_POST['shoesOwnerID']);

// edit to correct variables
$query = "UPDATE shoes SET shoesName='$shoesName', shoesNote='$shoesNote', 
            shoesInPlay='$shoesInPlay', shoesOwnerID='$shoesOwnerID' WHERE shoesID='$shoesID'";

$result = @mysqli_query($dbc, $query);
if ($result){
    echo "<p>Record successfully updated!</p>";
    echo "<p><a href=\"shoesIndex.php\">Show all costumes</a></p>";
}
else {
    echo "<p>Error: the record could not be updated due to a system error" . mysqli_error($dbc) . "</p>";
}

mysqli_close($dbc);
?>
<?php
require_once('includes/mysqli_connect.php');
// Edit these to be the correct column names, clothesID, clothesName, clothesAddress, playsAtclothes

$clothesID= mysqli_real_escape_string($dbc, $_POST['clothesID']);
$clothesName= mysqli_real_escape_string($dbc, $_POST['clothesName']);
$clothesNote= mysqli_real_escape_string($dbc, $_POST['clothesNote']);
$clothesInPlay= mysqli_real_escape_string($dbc, $_POST['clothesInPlay']);
$clothesOwnerID= mysqli_real_escape_string($dbc, $_POST['clothesOwnerID']);

// edit to correct variables
$query = "UPDATE clothes SET clothesName='$clothesName', clothesNote='$clothesNote', 
            clothesInPlay='$clothesInPlay', clothesOwnerID='$clothesOwnerID' WHERE clothesID='$clothesID'";

$result = @mysqli_query($dbc, $query);
if ($result){
    echo "<p>Record successfully updated!</p>";
    echo "<p><a href=\"clothesIndex.php\">Show all costumes</a></p>";
}
else {
    echo "<p>Error: the record could not be updated due to a system error" . mysqli_error($dbc) . "</p>";
}

mysqli_close($dbc);
?>
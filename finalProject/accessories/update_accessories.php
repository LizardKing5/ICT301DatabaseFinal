<?php
require_once('includes/mysqli_connect.php');
// Edit these to be the correct column names, accessoriesID, accessoriesName, accessoriesAddress, playsAtaccessories

$accessoriesID= mysqli_real_escape_string($dbc, $_POST['accessoriesID']);
$accessoriesName= mysqli_real_escape_string($dbc, $_POST['accessoriesName']);
$accessoriesNote= mysqli_real_escape_string($dbc, $_POST['accessoriesNote']);
$accessoriesInPlay= mysqli_real_escape_string($dbc, $_POST['accessoriesInPlay']);
$accessoriesOwnerID= mysqli_real_escape_string($dbc, $_POST['accessoriesOwnerID']);

// edit to correct variables
$query = "UPDATE accessories SET accessoriesName='$accessoriesName', accessoriesNote='$accessoriesNote', 
            accessoriesInPlay='$accessoriesInPlay', accessoriesOwnerID='$accessoriesOwnerID' WHERE accessoriesID='$accessoriesID'";

$result = @mysqli_query($dbc, $query);
if ($result){
    echo "<p>Record successfully updated!</p>";
    echo "<p><a href=\"accessoriesIndex.php\">Show all costumes</a></p>";
}
else {
    echo "<p>Error: the record could not be updated due to a system error" . mysqli_error($dbc) . "</p>";
}

mysqli_close($dbc);
?>
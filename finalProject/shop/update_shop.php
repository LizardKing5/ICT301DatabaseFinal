<?php
require_once('includes/mysqli_connect.php');
// Edit these to be the correct column names
$shopID= mysqli_real_escape_string($dbc, $_POST['shopID']);
$shopName= mysqli_real_escape_string($dbc, $_POST['shopName']);
$shopAddress= mysqli_real_escape_string($dbc, $_POST['shopAddress']);
$shopNote= mysqli_real_escape_string($dbc, $_POST['shopNote']);
$actorClients= mysqli_real_escape_string($dbc, $_POST['actorClients']);

// edit to correct variables
$query = "UPDATE shop SET shopName='$shopName', shopAddress='$shopAddress',
            shopNote='$shopNote', actorClients='$actorClients' WHERE shopID='$shopID'";

$result = @mysqli_query($dbc, $query);
if ($result){
    echo "<p>Record successfully updated!</p>";
    echo "<p><a href=\"shopIndex.php\">Show all shop records</a></p>";
}
else {
    echo "<p>Error: the record could not be updated due to a system error" . mysqli_error($dbc) . "</p>";
}

mysqli_close($dbc);
?>
<?php
require_once('includes/mysqli_connect.php');
// Edit these to be the column names
$actorID= mysqli_real_escape_string($dbc, $_POST['actorID']);
$name= mysqli_real_escape_string($dbc, $_POST['name']);
$age= mysqli_real_escape_string($dbc, $_POST['age']);
$plays= mysqli_real_escape_string($dbc, $_POST['plays']);

$query = "UPDATE actor SET name='$name', age='$age', plays='$plays' WHERE actorID='$actorID'";
$result = @mysqli_query($dbc, $query);
if ($result){
    echo "<p>Record successfully updated!</p>";
    echo "<p><a href=\"actorIndex.php\">Show all actor records</a></p>";
}
else {
    echo "<p>Error: the record could not be updated due to a system error" . mysqli_error($dbc) . "</p>";
}

mysqli_close($dbc);
?>
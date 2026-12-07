<?php 
require_once('includes/mysqli_connect.php');
$actorID = $_GET['actorID'];
$query = "DELETE FROM actor WHERE actorID=$actorID";
$result = mysqli_query($dbc, $query);
if($result) {
    echo "The selected record has been deleted!";
} 
else {
    echo "The selected record could not be deleted!";
}
echo "<p><a href=actorIndex.php>Return to actor lookup page?</a></p>";
mysqli_close($dbc);
?>
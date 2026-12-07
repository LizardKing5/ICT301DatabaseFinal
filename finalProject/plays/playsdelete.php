<?php 
require_once('includes/mysqli_connect.php');
$playsID = $_GET['playsID'];
$query = "DELETE FROM plays WHERE playsID=$playsID";
$result = mysqli_query($dbc, $query);
if($result) {
    echo "The selected record has been deleted!";
} 
else {
    echo "The selected record could not be deleted!";
}
echo "<p><a href=playsIndex.php>Return to play lookup page?</a></p>";
mysqli_close($dbc);
?>
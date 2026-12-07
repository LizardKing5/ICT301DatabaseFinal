<?php 
require_once('includes/mysqli_connect.php');
$theaterID = $_GET['theaterID'];
$query = "DELETE FROM theater WHERE theaterID=$theaterID";
$result = mysqli_query($dbc, $query);
if($result) {
    echo "The selected record has been deleted!";
} 
else {
    echo "The selected record could not be deleted!";
}
echo "<p><a href=theaterIndex.php>Return to play lookup page?</a></p>";
mysqli_close($dbc);
?>
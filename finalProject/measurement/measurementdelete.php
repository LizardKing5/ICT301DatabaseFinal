<?php 
require_once('includes/mysqli_connect.php');
$measurementID = $_GET['measurementID'];
$query = "DELETE FROM measurement WHERE measurementID=$measurementID";
$result = mysqli_query($dbc, $query);
if($result) {
    echo "The selected record has been deleted!";
} 
else {
    echo "The selected record could not be deleted!";
}
echo "<p><a href=measurementIndex.php>Return to measurement lookup page?</a></p>";
mysqli_close($dbc);
?>
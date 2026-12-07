<?php 
require_once('includes/mysqli_connect.php');
$clothesID = $_GET['clothesID'];
$query = "DELETE FROM clothes WHERE clothesID=$clothesID";
$result = mysqli_query($dbc, $query);
if($result) {
    echo "The selected record has been deleted!";
} 
else {
    echo "The selected record could not be deleted!";
}
echo "<p><a href=clothesIndex.php>Return to play lookup page?</a></p>";
mysqli_close($dbc);
?>
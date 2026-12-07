<?php 
require_once('includes/mysqli_connect.php');
$shopID = $_GET['shopID'];
$query = "DELETE FROM shop WHERE shopID=$shopID";
$result = mysqli_query($dbc, $query);
if($result) {
    echo "The selected record has been deleted!";
} 
else {
    echo "The selected record could not be deleted!";
}
echo "<p><a href=shopIndex.php>Return to shop lookup page?</a></p>";
mysqli_close($dbc);
?>
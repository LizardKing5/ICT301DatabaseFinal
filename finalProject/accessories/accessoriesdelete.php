<?php 
require_once('includes/mysqli_connect.php');
$accessoriesID = $_GET['accessoriesID'];
$query = "DELETE FROM accessories WHERE accessoriesID=$accessoriesID";
$result = mysqli_query($dbc, $query);
if($result) {
    echo "The selected record has been deleted!";
} 
else {
    echo "The selected record could not be deleted!";
}
echo "<p><a href=accessoriesIndex.php>Return to play lookup page?</a></p>";
mysqli_close($dbc);
?>
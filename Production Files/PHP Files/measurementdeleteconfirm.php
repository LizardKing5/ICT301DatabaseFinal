<?php
// Change for each entity
$measurementID = $_GET['measurementID'];

echo "<p> Are you sure you want to delete this record? </p>";
// Change to each entity delete, change each entity id = $entity id
echo "<p><a href=measurementdelete.php?measurementID=$measurementID>YES</a>";
echo " <a href=measurementIndex.php>NO</a></p>"
?>
<?php
// Change for each entity
$theaterID = $_GET['theaterID'];

echo "<p> Are you sure you want to delete this record? </p>";
// Change to each entity delete, change each entity id = $entity id
echo "<p><a href=theaterdelete.php?theaterID=$theaterID>YES</a>";
echo " <a href=theaterIndex.php>NO</a></p>"
?>
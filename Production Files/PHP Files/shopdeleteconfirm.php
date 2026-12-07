<?php
// Change for each entity
$shopID = $_GET['shopID'];

echo "<p> Are you sure you want to delete this record? </p>";
// Change to each entity delete, change each entity id = $entity id
echo "<p><a href=shopdelete.php?shopID=$shopID>YES</a>";
echo " <a href=shopIndex.php>NO</a></p>"
?>
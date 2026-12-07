<?php
// Change for each entity
$accessoriesID = $_GET['accessoriesID'];

echo "<p> Are you sure you want to delete this record? </p>";
// Change to each entity delete, change each entity id = $entity id
echo "<p><a href=accessoriesdelete.php?accessoriesID=$accessoriesID>YES</a>";
echo " <a href=accessoriesIndex.php>NO</a></p>"
?>
<?php
// Change for each entity
$shoesID = $_GET['shoesID'];

echo "<p> Are you sure you want to delete this record? </p>";
// Change to each entity delete, change each entity id = $entity id
echo "<p><a href=shoesdelete.php?shoesID=$shoesID>YES</a>";
echo " <a href=shoesIndex.php>NO</a></p>"
?>
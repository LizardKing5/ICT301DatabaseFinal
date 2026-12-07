<?php
// Change for each entity
$clothesID = $_GET['clothesID'];

echo "<p> Are you sure you want to delete this record? </p>";
// Change to each entity delete, change each entity id = $entity id
echo "<p><a href=clothesdelete.php?clothesID=$clothesID>YES</a>";
echo " <a href=clothesIndex.php>NO</a></p>"
?>
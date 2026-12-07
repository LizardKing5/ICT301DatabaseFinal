<?php
// Change for each entity
$playsID = $_GET['playsID'];

echo "<p> Are you sure you want to delete this record? </p>";
// Change to each entity delete, change each entity id = $entity id
echo "<p><a href=playsdelete.php?playsID=$playsID>YES</a>";
echo " <a href=playsIndex.php>NO</a></p>"
?>
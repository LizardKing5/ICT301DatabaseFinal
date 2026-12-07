<?php
// Change for each entity
$actorID = $_GET['actorID'];

echo "<p> Are you sure you want to delete this record? </p>";
// Change to each entity delete, change each entity id = $entity id
echo "<p><a href=actordelete.php?actorID=$actorID>YES</a>";
echo " <a href=actorIndex.php>NO</a></p>"
?>
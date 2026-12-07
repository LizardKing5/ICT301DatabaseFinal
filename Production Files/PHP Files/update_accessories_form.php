<!-- Change variables to be the correct ones for each entity-->
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Update the selected play record using form below<br></p>";

$accessoriesID= $_GET['accessoriesID'];
$query=  "SELECT * FROM accessories WHERE accessoriesID=$accessoriesID";
$result= @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
?>

<form action="update_accessories.php" method="POST">
    <p>
    <label for="accessoriesName">Costume accessories Name:</label><br>
    <input id= "accessoriesName" name="accessoriesName" size="50" value="<?php echo $row['accessoriesName'];?>"><br>
    
    <label for="accessoriesNote">Costume accessories description and notes:</label><br>
    <textarea id="accessoriesNote" name="accessoriesNote" rows="3" cols="50"><?php echo $row['accessoriesNote'];?></textarea><br>

    <label for="accessoriesInPlay">Plays using this accessory (for a list of plays, please visit the <a href="playsIndex.php" target="_blank">Plays Index</a>):</label><br>
    <textarea id="accessoriesInPlay" name="accessoriesInPlay" rows="3" cols="50"><?php echo $row['accessoriesInPlay'];?></textarea><br>
    
    <label for="accessoriesOwnerID">Costume accessories actor owner ID (Changes actor owner, for list of actor id's, please visit the <a href="actorIndex.php">Actor Index</a>):</label><br>
    <input id= "accessoriesOwnerID" name="accessoriesOwnerID" size="50" value="<?php echo $row['accessoriesOwnerID'];?>"><br>

    <input type="submit" name="submitted" value="Update">
    <input type="reset" value="Reset">
    <input type="hidden" name="accessoriesID" value="<?php echo $row['accessoriesID'];?>">
</p>
</form>
<p><br><a href="accessoriesIndex.php">Cancel and go back?</a></p>
<?php
}
mysqli_close($dbc);
?>
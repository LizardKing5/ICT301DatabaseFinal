<!-- Change variables to be the correct ones for each entity-->
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Update the selected play record using form below<br></p>";

$shoesID= $_GET['shoesID'];
$query=  "SELECT * FROM shoes WHERE shoesID=$shoesID";
$result= @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
?>

<form action="update_shoes.php" method="POST">
    <p>
    <label for="shoesName">Costume shoes Name:</label><br>
    <input id= "shoesName" name="shoesName" size="50" value="<?php echo $row['shoesName'];?>"><br>
    
    <label for="shoesNote">Costume shoes description and notes:</label><br>
    <textarea id="shoesNote" name="shoesNote" rows="3" cols="50"><?php echo $row['shoesNote'];?></textarea><br>

    <label for="shoesInPlay">Plays using these shoes (for a list of plays, please visit the <a href="playsIndex.php" target="_blank">Plays Index</a>):</label><br>
    <textarea id="shoesInPlay" name="shoesInPlay" rows="3" cols="50"><?php echo $row['shoesInPlay'];?></textarea><br>
    
    <label for="shoesOwnerID">Costume shoes actor owner ID (Changes actor owner, for list of actor id's, please visit the <a href="actorIndex.php">Actor Index</a>):</label><br>
    <input id= "shoesOwnerID" name="shoesOwnerID" size="50" value="<?php echo $row['shoesOwnerID'];?>"><br>

    <input type="submit" name="submitted" value="Update">
    <input type="reset" value="Reset">
    <input type="hidden" name="shoesID" value="<?php echo $row['shoesID'];?>">
</p>
</form>
<p><br><a href="shoesIndex.php">Cancel and go back?</a></p>
<?php
}
mysqli_close($dbc);
?>
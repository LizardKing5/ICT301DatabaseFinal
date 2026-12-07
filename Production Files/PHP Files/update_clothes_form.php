<!-- Change variables to be the correct ones for each entity-->
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Update the selected play record using form below<br></p>";

$clothesID= $_GET['clothesID'];
$query=  "SELECT * FROM clothes WHERE clothesID=$clothesID";
$result= @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
?>

<form action="update_clothes.php" method="POST">
    <p>
    <label for="clothesName">Costume clothes Name:</label><br>
    <input id= "clothesName" name="clothesName" size="50" value="<?php echo $row['clothesName'];?>"><br>
    
    <label for="clothesNote">Costume clothes description and notes:</label><br>
    <textarea id="clothesNote" name="clothesNote" rows="3" cols="50"><?php echo $row['clothesNote'];?></textarea><br>

    <label for="clothesInPlay">Plays using this costume (for a list of plays, please visit the <a href="playsIndex.php" target="_blank">Plays Index</a>):</label><br>
    <textarea id="clothesInPlay" name="clothesInPlay" rows="3" cols="50"><?php echo $row['clothesInPlay'];?></textarea><br>
    
    <label for="clothesOwnerID">Costume clothes actor owner ID (Changes actor owner, for list of actor id's, please visit the <a href="actorIndex.php">Actor Index</a>):</label><br>
    <input id= "clothesOwnerID" name="clothesOwnerID" size="50" value="<?php echo $row['clothesOwnerID'];?>"><br>

    <input type="submit" name="submitted" value="Update">
    <input type="reset" value="Reset">
    <input type="hidden" name="clothesID" value="<?php echo $row['clothesID'];?>">
</p>
</form>
<p><br><a href="clothesIndex.php">Cancel and go back?</a></p>
<?php
}
mysqli_close($dbc);
?>
<!-- Change variables to be the correct ones for each entity-->
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Update the selected shop record using form below<br></p>";

$shopID= $_GET['shopID'];
$query=  "SELECT * FROM shop WHERE shopID=$shopID";
$result= @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
?>

<form action="update_shop.php" method="POST">
    <p>
    <label for="shopName">Shop Name:</label><br>
    <input id= "shopName" name="shopName" size="50" value="<?php echo $row['shopName'];?>"><br>
    
    <label for="shopAddress">Shop Address:</label><br>
    <input id= "shopAddress" name="shopAddress" size="50" value="<?php echo $row['shopAddress'];?>"><br>
    
    <label for="shopNote">Shop Note:</label><br>
    <textarea id="shopNote" name="shopNote" rows="3" cols="50"><?php echo $row['shopNote'];?></textarea><br>

    
    <label for="actorClients">Actors whose costumes are worked on in this shop (for a list of actor names, please visit the <a href="actorIndex.php" target="_blank">Actor Index</a>, please separate names with a comma.):</label><br>
    <textarea id="actorClients" name="actorClients" rows="3" cols="50"><?php echo $row['actorClients'];?></textarea><br>
    
    <input type="submit" name="submitted" value="Update">
    <input type="reset" value="Reset">
    <input type="hidden" name="shopID" value="<?php echo $row['shopID'];?>">
</p>
</form>
<p><br><a href="shopIndex.php">Cancel and go back?</a></p>
<?php
}
mysqli_close($dbc);
?>
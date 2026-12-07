<!-- Change variables to be the correct ones for each entity-->
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Update the selected actor record using form below</p>";

$actorID= $_GET['actorID'];
$query=  "SELECT * FROM actor WHERE actorID=$actorID";
$result= @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
?>

<form action="update_actor.php" method="POST">
    <p>
    <label for="name">Name:</label><br>
    <input id= "name" name="name" size="50" value="<?php echo $row['name'];?>"><br>
    
    <label for="Age">Age:</label><br>
    <input id= "age" name="age" size="50" value="<?php echo $row['age'];?>"><br>
    
    <label for="Plays">Plays (separate with a comma):</label><br>
    <textarea id="plays" name="plays" rows="3" cols="50"><?php echo $row['plays'];?></textarea><br>

    <input type="submit" name="submitted" value="Update">
    <input type="reset" value="Reset">
    <input type="hidden" name="actorID" value="<?php echo $row['actorID'];?>">
</p>
</form>
<p><a href="actorIndex.php">Cancel and go home?</a></p>
<?php
}
mysqli_close($dbc);
?>
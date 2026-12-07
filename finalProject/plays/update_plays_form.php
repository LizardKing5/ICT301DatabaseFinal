<!-- Change variables to be the correct ones for each entity-->
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Update the selected play record using form below<br></p>";

$playsID= $_GET['playsID'];
$query=  "SELECT * FROM plays WHERE playsID=$playsID";
$result= @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
?>

<form action="update_plays.php" method="POST">
    <p>

    <label for="playsName">Name of Play:</label><br>
    <input id= "playsName" name="playsName" size="50" value="<?php echo $row['playsName'];?>"><br>    

    <label for="playsDate">Date of Play:</label><br>
    <input type="date" id= "playsDate" name="playsDate" size="50" value="<?php echo $row['playsDate'];?>"><br>

    <label for="playsActors">Actors in this play (for a list of actor names, please visit the <a href="actorIndex.php" target="_blank">Actor Index</a>, please separate names with a comma.):</label><br>
    <textarea id="playsActors" name="playsActors" rows="3" cols="50"><?php echo $row['playsActors'];?></textarea><br>

    <label for="playsTheaterID">Theater ID where this play is taking place (for a list of theater ID's, please visit the <a href="theaterIndex.php" target="_blank">Theater Index</a>):</label><br>
    <input id= "playsTheaterID" name="playsTheaterID" size="50" value="<?php echo $row['playsTheaterID'];?>"><br>
    
    <label for="playsCostumes"> Costume shop providing costumes for this play (for a list of shops, please visit the <a href="shopIndex.php" target="_blank">Shops Index</a>):</label><br>
    <textarea id="playsCostumes" name="playsCostumes" rows="3" cols="50"><?php echo $row['playsCostumes'];?></textarea><br>

    <input type="submit" name="submitted" value="Update">
    <input type="reset" value="Reset">
    <input type="hidden" name="playsID" value="<?php echo $row['playsID'];?>">
</p>
</form>
<p><br><a href="playsIndex.php">Cancel and go back?</a></p>
<?php
}
mysqli_close($dbc);
?>
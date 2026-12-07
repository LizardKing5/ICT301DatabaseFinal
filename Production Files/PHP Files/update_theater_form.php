<!-- Change variables to be the correct ones for each entity-->
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Update the selected play record using form below<br></p>";

$theaterID= $_GET['theaterID'];
$query=  "SELECT * FROM theater WHERE theaterID=$theaterID";
$result= @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
    // Edit these to be the correct column names, theaterID, theaterName, theaterAddress, playsAtTheater
?>

<form action="update_theater.php" method="POST">
    <p>
    <label for="theaterName">Theater Name:</label><br>
    <input id= "theaterName" name="theaterName" size="50" value="<?php echo $row['theaterName'];?>"><br>
    
    <label for="theaterAddress">Theater Address:</label><br>
    <input id= "theaterAddress" name="theaterAddress" size="50" value="<?php echo $row['theaterAddress'];?>"><br>
    
    <label for="playsAtTheater">Plays at this theater (for a list of plays, please visit the <a href="playsIndex.php" target="_blank">Plays Index</a>):</label><br>
    <textarea id="playsAtTheater" name="playsAtTheater" rows="3" cols="50"><?php echo $row['playsAtTheater'];?></textarea><br>

    <input type="submit" name="submitted" value="Update">
    <input type="reset" value="Reset">
    <input type="hidden" name="theaterID" value="<?php echo $row['theaterID'];?>">
</p>
</form>
<p><br><a href="theaterIndex.php">Cancel and go back?</a></p>
<?php
}
mysqli_close($dbc);
?>
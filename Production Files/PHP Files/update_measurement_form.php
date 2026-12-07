<!-- Change variables to be the correct ones for each entity-->
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Update the selected measurement record using form below<br> Please enter only numbers for measurements.</p>";

$measurementID= $_GET['measurementID'];
$query=  "SELECT * FROM measurement WHERE measurementID=$measurementID";
$result= @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
?>

<form action="update_measurement.php" method="POST">
    <p>
    <label for="bust">Bust:</label><br>
    <input id= "bust" name="bust" size="50" value="<?php echo $row['bust'];?>"><br>
    
    <label for="shoulders">Shoulders:</label><br>
    <input id= "shoulders" name="shoulders" size="50" value="<?php echo $row['shoulders'];?>"><br>
    
    <label for="arms">Arms:</label><br>
    <input id= "arms" name="arms" size="50" value="<?php echo $row['arms'];?>"><br>
    
    <label for="waist">Waist:</label><br>
    <input id= "waist" name="waist" size="50" value="<?php echo $row['waist'];?>"><br>
    
    <label for="inseam">Inseam:</label><br>
    <input id= "inseam" name="inseam" size="50" value="<?php echo $row['inseam'];?>"><br>
    
    <label for="hatSize">Shoulders:</label><br>
    <input id= "hatSize" name="hatSize" size="50" value="<?php echo $row['hatSize'];?>"><br>
    
    <label for="measurementNote">Note:</label><br>
    <textarea id="measurementNote" name="measurementNote" rows="3" cols="50"><?php echo $row['measurementNote'];?></textarea><br>

    <label for="actorOwner">Actor Owner ID (Changes owner, for list of actor id's, please visit the <a href="actorIndex.php">Actor Index</a>):</label><br>
    <input id= "actorOwner" name="actorOwner" size="50" value="<?php echo $row['actorOwner'];?>"><br>
    
    <input type="submit" name="submitted" value="Update">
    <input type="reset" value="Reset">
    <input type="hidden" name="measurementID" value="<?php echo $row['measurementID'];?>">
</p>
</form>
<p><br><a href="measurementIndex.php">Cancel and go back?</a></p>
<?php
}
mysqli_close($dbc);
?>
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Add a new measurement for an actor using form below</p>";

if (isset($_POST['submitted'])){
    $bust= mysqli_real_escape_string($dbc, $_POST['bust']);

    $shoulders= mysqli_real_escape_string($dbc, $_POST['shoulders']);
    $arms= mysqli_real_escape_string($dbc, $_POST['arms']);

    $waist= mysqli_real_escape_string($dbc, $_POST['waist']);
    $inseam= mysqli_real_escape_string($dbc, $_POST['inseam']);

    $hatSize= mysqli_real_escape_string($dbc, $_POST['hatSize']);
    $measurementNote = mysqli_real_escape_string($dbc, $_POST['measurementNote']);

    $actorOwner= mysqli_real_escape_string($dbc, $_POST['actorOwner']);
    

    $query = "INSERT INTO measurement (bust, shoulders, arms, waist, inseam, hatSize, measurementNote, actorOwner) VALUES ('$bust', '$shoulders', '$arms', '$waist', '$inseam', '$hatSize', '$measurementNote', '$actorOwner')";
    $result = @mysqli_query($dbc, $query);
    if ($result){
        echo "<p>New record successfully added!</p>";
        echo "<p><a href=\"measurementIndex.php\">Show all records</a></p>";

    }
    else {
        echo "<p>Error: the record could not be added due to a system error" . mysqli_error($dbc) . "</p>";
    }
}
mysqli_close($dbc);
?>
<form action="measurementadd.php" method="POST">
    <p>
    <label for="bust">Bust:</label><br>
    <input id= "bust" name="bust" size="50"><br>
    
    <label for="shoulders">Shoulders:</label><br>
    <input id= "shoulders" name="shoulders" size="50"><br>
    
    <label for="arms">Arms:</label><br>
    <input id= "arms" name="arms" size="50"><br>
    
    <label for="waist">Waist:</label><br>
    <input id= "waist" name="waist" size="50"><br>
    
    <label for="inseam">Inseam:</label><br>
    <input id= "inseam" name="inseam" size="50"><br>
    
    <label for="hatSize">Hat Size:</label><br>
    <input id= "hatSize" name="hatSize" size="50"><br>
    
    <label for="measurementNote">Note:</label><br>
    <textarea id="measurementNote" name="measurementNote" rows="3" cols="50"></textarea><br>
<!--Target=_blank may not work, remove if necessary -->
    <label for="actorOwner">Actor Owner ID (Assigns an owner, for list of actor id's, please visit the <a href="actorIndex.php" target="_blank">Actor Index</a>):</label><br>
    <input id= "actorOwner" name="actorOwner" size="50"><br>
    
    <input type="submit" name="submitted" value="Submit">
    <br><a href="measurementIndex.php">Cancel and go back?</a>
</p>
</form>
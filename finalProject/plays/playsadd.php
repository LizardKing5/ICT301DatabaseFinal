<?php
require_once('includes/mysqli_connect.php');

echo "<p>Add a new play to the record using the form below</p>";

if (isset($_POST['submitted'])){

    $playsName= mysqli_real_escape_string($dbc, $_POST['playsName']);
    $playsDate= mysqli_real_escape_string($dbc, $_POST['playsDate']);
    $playsTheaterID= mysqli_real_escape_string($dbc, $_POST['playsTheaterID']);
    $playsCostumes = mysqli_real_escape_string($dbc, $_POST['playsCostumes']);
    $playsActors= mysqli_real_escape_string($dbc, $_POST['playsActors']);

    $query = "INSERT INTO plays (playsName, playsDate, playsTheaterID, playsCostumes, playsActors) VALUES ('$playsName', '$playsDate', '$playsTheaterID', '$playsCostumes', '$playsActors')";
    $result = @mysqli_query($dbc, $query);
    if ($result){
        echo "<p>New record successfully added!</p>";
        echo "<p><a href=\"playsIndex.php\">Show all records</a></p>";

    }
    else {
        echo "<p>Error: the record could not be added due to a system error" . mysqli_error($dbc) . "</p>";
    }
}
mysqli_close($dbc);
?>
<form action="playsadd.php" method="POST">
    <p>
    <label for="playsName">Name of Play:</label><br>
    <input id= "playsName" name="playsName" size="50"><br>
    
    <label for="playsDate">Date of Play:</label><br>
    <input type="date" id= "playsDate" name="playsDate" size="50"><br>
    
    <label for="playsActors">Actors in this play (please separate with a comma):</label><br>
    <textarea id="playsActors" name="playsActors" rows="3" cols="50"></textarea><br>

    <label for="playsTheaterID">Theater ID where this play is taking place (for a list of theater ID's, please visit the <a href="theaterIndex.php" target="_blank">Theater Index</a>):</label><br>
    <input id= "playsTheaterID" name="playsTheaterID" size="50"><br>

    
    <label for="playsCostumes"> Costume shop providing costumes for this play (for a list of shops, please visit the <a href="shopIndex.php" target="_blank">Shops Index</a>):</label><br>
    <textarea id="playsCostumes" name="playsCostumes" rows="3" cols="50"></textarea><br>

    
    <input type="submit" name="submitted" value="Submit">
    <br><a href="playsIndex.php">Cancel and go back?</a>
</p>
</form>
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Add a new costume to the record using the form below</p>";

if (isset($_POST['submitted'])){

/*clothesID INT, clothesName VARCHAR(64), clothesNote VARCHAR(256), clothesInPlay VARCHAR(64), clothesOwnerID INT(9),*/


    $clothesName= mysqli_real_escape_string($dbc, $_POST['clothesName']);
    $clothesNote= mysqli_real_escape_string($dbc, $_POST['clothesNote']);
    $clothesInPlay= mysqli_real_escape_string($dbc, $_POST['clothesInPlay']);
    $clothesOwnerID= mysqli_real_escape_string($dbc, $_POST['clothesOwnerID']);

    $query = "INSERT INTO clothes (clothesName, clothesNote, clothesInPlay, clothesOwnerID) VALUES ('$clothesName', '$clothesNote', '$clothesInPlay', '$clothesOwnerID')";
    $result = @mysqli_query($dbc, $query);
    if ($result){
        echo "<p>New record successfully added!</p>";
        echo "<p><a href=\"clothesIndex.php\">Show all records</a></p>";

    }
    else {
        echo "<p>Error: the record could not be added due to a system error" . mysqli_error($dbc) . "</p>";
    }
}
mysqli_close($dbc);// clothesID, clothesName,  clothesAddress, playsAtclothes
?>

<!-- clothesName= mysqli_real_escape_string($dbc, $_POST['clothesName']);
    $clothesNote= mysqli_real_escape_string($dbc, $_POST['clothesNote']);
    $clothesInPlay= mysqli_real_escape_string($dbc, $_POST['clothesInPlay']);
    $clothesOwnerID= mysqli_real_escape_string($dbc, $_POST['clothesOwnerID']);
-->
<form action="clothesadd.php" method="POST">
    <p>
    <label for="clothesName">Costume clothes Name:</label><br>
    <input id= "clothesName" name="clothesName" size="50"><br>
    
    <label for="clothesNote">Costume clothes description and notes:</label><br>
    <textarea id="clothesNote" name="clothesNote" rows="3" cols="50"></textarea><br>

    <label for="clothesInPlay">Plays using this costume (for a list of plays, please visit the <a href="playsIndex.php" target="_blank">Plays Index</a>):</label><br>
    <textarea id="clothesInPlay" name="clothesInPlay" rows="3" cols="50"></textarea><br>

    <label for="clothesOwnerID">Costume clothes actor owner ID (Assigns an actor owner, for list of actor id's, please visit the <a href="actorIndex.php" target="_blank">Actor Index</a>):</label><br>
    <input id= "clothesOwnerID" name="clothesOwnerID" size="50"><br>

    <input type="submit" name="submitted" value="Submit">
    <br><a href="clothesIndex.php">Cancel and go back?</a>
</p>
</form>
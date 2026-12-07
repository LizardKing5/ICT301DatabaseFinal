<?php
require_once('includes/mysqli_connect.php');

echo "<p>Add a new costume to the record using the form below</p>";

if (isset($_POST['submitted'])){

/*shoesID INT, shoesName VARCHAR(64), shoesNote VARCHAR(256), shoesInPlay VARCHAR(64), shoesOwnerID INT(9),*/


    $shoesName= mysqli_real_escape_string($dbc, $_POST['shoesName']);
    $shoesNote= mysqli_real_escape_string($dbc, $_POST['shoesNote']);
    $shoesInPlay= mysqli_real_escape_string($dbc, $_POST['shoesInPlay']);
    $shoesOwnerID= mysqli_real_escape_string($dbc, $_POST['shoesOwnerID']);

    $query = "INSERT INTO shoes (shoesName, shoesNote, shoesInPlay, shoesOwnerID) VALUES ('$shoesName', '$shoesNote', '$shoesInPlay', '$shoesOwnerID')";
    $result = @mysqli_query($dbc, $query);
    if ($result){
        echo "<p>New record successfully added!</p>";
        echo "<p><a href=\"shoesIndex.php\">Show all records</a></p>";

    }
    else {
        echo "<p>Error: the record could not be added due to a system error" . mysqli_error($dbc) . "</p>";
    }
}
mysqli_close($dbc);// shoesID, shoesName,  shoesAddress, playsAtshoes
?>

<!-- shoesName= mysqli_real_escape_string($dbc, $_POST['shoesName']);
    $shoesNote= mysqli_real_escape_string($dbc, $_POST['shoesNote']);
    $shoesInPlay= mysqli_real_escape_string($dbc, $_POST['shoesInPlay']);
    $shoesOwnerID= mysqli_real_escape_string($dbc, $_POST['shoesOwnerID']);
-->
<form action="shoesadd.php" method="POST">
    <p>
    <label for="shoesName">Costume shoes Name:</label><br>
    <input id= "shoesName" name="shoesName" size="50"><br>
    
    <label for="shoesNote">Costume shoes description and notes:</label><br>
    <textarea id="shoesNote" name="shoesNote" rows="3" cols="50"></textarea><br>

    <label for="shoesInPlay">Plays using these shoes (for a list of plays, please visit the <a href="playsIndex.php" target="_blank">Plays Index</a>):</label><br>
    <textarea id="shoesInPlay" name="shoesInPlay" rows="3" cols="50"></textarea><br>

    <label for="shoesOwnerID">Costume shoes actor owner ID (Assigns an actor owner, for list of actor id's, please visit the <a href="actorIndex.php" target="_blank">Actor Index</a>):</label><br>
    <input id= "shoesOwnerID" name="shoesOwnerID" size="50"><br>

    <input type="submit" name="submitted" value="Submit">
    <br><a href="shoesIndex.php">Cancel and go back?</a>
</p>
</form>
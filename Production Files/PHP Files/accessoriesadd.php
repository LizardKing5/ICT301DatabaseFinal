<?php
require_once('includes/mysqli_connect.php');

echo "<p>Add a new costume to the record using the form below</p>";

if (isset($_POST['submitted'])){

/*accessoriesID INT, accessoriesName VARCHAR(64), accessoriesNote VARCHAR(256), accessoriesInPlay VARCHAR(64), accessoriesOwnerID INT(9),*/


    $accessoriesName= mysqli_real_escape_string($dbc, $_POST['accessoriesName']);
    $accessoriesNote= mysqli_real_escape_string($dbc, $_POST['accessoriesNote']);
    $accessoriesInPlay= mysqli_real_escape_string($dbc, $_POST['accessoriesInPlay']);
    $accessoriesOwnerID= mysqli_real_escape_string($dbc, $_POST['accessoriesOwnerID']);

    $query = "INSERT INTO accessories (accessoriesName, accessoriesNote, accessoriesInPlay, accessoriesOwnerID) VALUES ('$accessoriesName', '$accessoriesNote', '$accessoriesInPlay', '$accessoriesOwnerID')";
    $result = @mysqli_query($dbc, $query);
    if ($result){
        echo "<p>New record successfully added!</p>";
        echo "<p><a href=\"accessoriesIndex.php\">Show all records</a></p>";

    }
    else {
        echo "<p>Error: the record could not be added due to a system error" . mysqli_error($dbc) . "</p>";
    }
}
mysqli_close($dbc);// accessoriesID, accessoriesName,  accessoriesAddress, playsAtaccessories
?>

<!-- accessoriesName= mysqli_real_escape_string($dbc, $_POST['accessoriesName']);
    $accessoriesNote= mysqli_real_escape_string($dbc, $_POST['accessoriesNote']);
    $accessoriesInPlay= mysqli_real_escape_string($dbc, $_POST['accessoriesInPlay']);
    $accessoriesOwnerID= mysqli_real_escape_string($dbc, $_POST['accessoriesOwnerID']);
-->
<form action="accessoriesadd.php" method="POST">
    <p>
    <label for="accessoriesName">Costume accessories Name:</label><br>
    <input id= "accessoriesName" name="accessoriesName" size="50"><br>
    
    <label for="accessoriesNote">Costume accessories description and notes:</label><br>
    <textarea id="accessoriesNote" name="accessoriesNote" rows="3" cols="50"></textarea><br>

    <label for="accessoriesInPlay">Plays using this accessory (for a list of plays, please visit the <a href="playsIndex.php" target="_blank">Plays Index</a>):</label><br>
    <textarea id="accessoriesInPlay" name="accessoriesInPlay" rows="3" cols="50"></textarea><br>

    <label for="accessoriesOwnerID">Costume accessories actor owner ID (Assigns an actor owner, for list of actor id's, please visit the <a href="actorIndex.php" target="_blank">Actor Index</a>):</label><br>
    <input id= "accessoriesOwnerID" name="accessoriesOwnerID" size="50"><br>

    <input type="submit" name="submitted" value="Submit">
    <br><a href="accessoriesIndex.php">Cancel and go back?</a>
</p>
</form>
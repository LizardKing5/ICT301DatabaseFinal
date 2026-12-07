<?php
require_once('includes/mysqli_connect.php');

echo "<p>Add a new play to the record using the form below</p>";

if (isset($_POST['submitted'])){


    $theaterName= mysqli_real_escape_string($dbc, $_POST['theaterName']);
    $theaterAddress= mysqli_real_escape_string($dbc, $_POST['theaterAddress']);
    $playsAtTheater= mysqli_real_escape_string($dbc, $_POST['playsAtTheater']);

    $query = "INSERT INTO theater (theaterName, theaterAddress, playsAtTheater) VALUES ('$theaterName', '$theaterAddress', '$playsAtTheater')";
    $result = @mysqli_query($dbc, $query);
    if ($result){
        echo "<p>New record successfully added!</p>";
        echo "<p><a href=\"theaterIndex.php\">Show all records</a></p>";

    }
    else {
        echo "<p>Error: the record could not be added due to a system error" . mysqli_error($dbc) . "</p>";
    }
}
mysqli_close($dbc);// theaterID, theaterName,  theaterAddress, playsAtTheater
?>
<form action="theateradd.php" method="POST">
    <p>
    <label for="theaterName">Theater Name:</label><br>
    <input id= "theaterName" name="theaterName" size="50"><br>
    
    <label for="theaterAddress">Theater Address:</label><br>
    <input id= "theaterAddress" name="theaterAddress" size="50"><br>
    
    <label for="playsAtTheater">Plays at this theater (for a list of plays, please visit the <a href="playsIndex.php" target="_blank">Plays Index</a>):</label><br>
    <textarea id="playsAtTheater" name="playsAtTheater" rows="3" cols="50"></textarea><br>

    <input type="submit" name="submitted" value="Submit">
    <br><a href="theaterIndex.php">Cancel and go back?</a>
</p>
</form>
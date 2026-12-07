<!-- 
Objectives:
#SQL to insert new data (title, comment, url) into the bookmark table.
#HTML form to receive data (title, comment, url) from the user.
-->
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Add a new actor record using form below</p>";

if (isset($_POST['submitted'])){
    // Change name + age + plays to each entity columns
    $name = mysqli_real_escape_string($dbc, $_POST['name']);
    $age = mysqli_real_escape_string($dbc, $_POST['age']);
    $plays = mysqli_real_escape_string($dbc, $_POST['plays']);
    $query = "INSERT INTO actor (name, age, plays) VALUES ('$name', '$age', '$plays')";
    $result = @mysqli_query($dbc, $query);
    if ($result){
        echo "<p>New record successfully added!</p>";
        echo "<p><a href=\"actorIndex.php\">Show all records</a></p>";

    }
    else {
        echo "<p>Error: the record could not be added due to a system error" . mysqli_error($dbc) . "</p>";
    }
}
mysqli_close($dbc);
?>
<form action="actoradd.php" method="POST">
    <p>
    <label for="name">Name:</label><br>
    <input type="text" id="name" name="name"><br>
    <label for="age">Age:</label><br>
    <input type="text" id="age" name="age"><br>
    <label for="plays">Plays (separate with a comma):</label><br>
    <textarea id="plays" name="plays" rows="3" cols="50"></textarea><br>

    <input type="submit" name="submitted" value="Submit">
</p>
</form>
<?php
require_once('includes/mysqli_connect.php');

echo "<p>Add a new shop to the record using the form below</p>";

if (isset($_POST['submitted'])){
    $shopName= mysqli_real_escape_string($dbc, $_POST['shopName']);
    $shopAddress= mysqli_real_escape_string($dbc, $_POST['shopAddress']);
    $shopNote= mysqli_real_escape_string($dbc, $_POST['shopNote']);
    $actorClients= mysqli_real_escape_string($dbc, $_POST['actorClients']);



    $query = "INSERT INTO shop (shopName, shopAddress, shopNote, actorClients) VALUES ('$shopName', '$shopAddress', '$shopNote', '$actorClients')";
    $result = @mysqli_query($dbc, $query);
    if ($result){
        echo "<p>New record successfully added!</p>";
        echo "<p><a href=\"shopIndex.php\">Show all records</a></p>";

    }
    else {
        echo "<p>Error: the record could not be added due to a system error" . mysqli_error($dbc) . "</p>";
    }
}
mysqli_close($dbc);
?>
<form action="shopadd.php" method="POST">
    <p>
    <label for="shopName">Shop Name:</label><br>
    <input id= "shopName" name="shopName" size="50"><br>
    
    <label for="shopAddress">Shop Address:</label><br>
    <input id= "shopAddress" name="shopAddress" size="50"><br>
    
    <label for="shopNote">Shop Note:</label><br>
    <textarea id="shopNote" name="shopNote" rows="3" cols="50"></textarea><br>
    
    <label for="actorClients">Actors whose costumes are worked on in this shop (for a list of actor names, please visit the <a href="actorIndex.php" target="_blank">Actor Index</a>, please separate names with a comma.):</label><br>
    <textarea id="actorClients" name="actorClients" rows="3" cols="50"></textarea><br>
    
    <input type="submit" name="submitted" value="Submit">
    <br><a href="shopIndex.php">Cancel and go back?</a>
</p>
</form>
<?php
// Database connect function (mysqli_connect.php)
require_once('includes/mysqli_connect.php');
// Edit to FROM [entity]
$query = 'SELECT * FROM actor';
$result = @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

// Edit to [entity] table
echo "<h1>Actor table:</h1>
<p>Below are options to add records, along with a list of the current records and delete options.</p>";
?>

<form action="actorIndex.php" method="post">
    Search: <input name="query" size=50><input type="submit" value="search">
</form>

<?php
    if (!empty($_POST['query'])){
        $query = mysqli_real_escape_string($dbc, $_POST['query']);
        // change to table name + different OR for each column
        $query = "SELECT * FROM actor WHERE actorID LIKE '%$query%' OR (name LIKE '%$query%' ) OR (age LIKE '%$query%' ) OR (plays LIKE '%$query%' )";    
    }
    // FROM [CHANGE]
    else {
        $query = "SELECT * FROM actor";
    }
    $result = @mysqli_query($dbc, $query);
    $num = mysqli_num_rows($result);
    if($num > 0) {
        echo "<p>There are $num records</p>";
        // Change to be the correct columns
        echo "<table border=1 width=80%>
                <tr><td>Actor ID</td>
                <td>Name</td>
                <td>Age</td>
                <td>Plays</td>
                <td>Delete</td>
                <td>Update</td></tr>";
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            echo "<tr><td>".$row['actorID']. "</td>";
            echo "<td>".$row['name']. "</td>";
            echo "<td>".$row['age']. "</td>";
            echo "<td>".$row['plays']. "</td>";
            //Change to each entity delete/update
            echo "<td><a href=actordeleteconfirm.php?actorID=".$row['actorID']. ">Delete</a></td>";
            echo "<td><a href=update_actor_form.php?actorID=".$row['actorID']. ">Update</a></td></tr>";
        }
        echo "</table";
        mysqli_free_result($result);
    } 
    else {
        echo "<p>There is no record</p>";
        // Change to entity index
        echo "<p><a href=actorIndex.php>Show all to actor records?</p>";
    }
    //connection closing regardless of success
    mysqli_close($dbc);
    ?>
    <!-- Change to entity index and add_[entity]-->
     <p><a href=actorIndex.php>Show all actor records?</a><br>
<a href=actoradd.php>Add a new record?</a></p>
<?php include("/var/www/html/ict301/201/abra240/finalProject/includes/footer.php"); ?>    


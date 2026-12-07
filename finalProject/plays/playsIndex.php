<?php
// Database connect function (mysqli_connect.php)
require_once('includes/mysqli_connect.php');
// Edit to FROM [entity]
$query = 'SELECT * FROM plays';
$result = @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

// Edit to [entity] table
echo "<h1>Plays table:</h1>
<p>Below are options to add records, along with a list of the current records and delete options.</p>";
?>

<form action="playsIndex.php" method="post">
    Search: <input name="query" size=50><input type="submit" value="search">
</form>

<?php
    if (!empty($_POST['query'])){
        $query = mysqli_real_escape_string($dbc, $_POST['query']);
        // change to table name + different OR for each column
        $query = "SELECT * FROM plays WHERE playsID LIKE '%$query%' OR (playsName LIKE '%$query%' ) 
        OR (playsDate LIKE '%$query%' ) OR (playsTheaterID LIKE '%$query%' ) OR (playsCostumes LIKE '%$query%') OR (playsActors LIKE '%$query%') ";   
    }
    // FROM [CHANGE]
    else {
        $query = "SELECT * FROM plays";
    }
    $result = @mysqli_query($dbc, $query);
    $num = mysqli_num_rows($result);
    if($num > 0) {
        echo "<p>There are $num records</p>";
        // Change to be the correct columns
        // Ideally, theater address would reference the theaters table and then pull the address from there, but I'm running out of time.
        // plays (playsName, playsDate, playsTheaterID, playsCostumes, playsActors) 
        echo "<table border=1 width=80%>
                <tr><td>Play ID</td>
                <td>Play name</td>
                <td>Performance Date</td>
                <td>Theater ID</td> 
                <td>Shop providing costumes</td>
                <td>Starring actors</td>

                <td>Delete</td>
                <td>Update</td></tr>";
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            echo "<tr><td>".$row['playsID']. "</td>";
            echo "<td>".$row['playsName']. "</td>";
            echo "<td>".$row['playsDate']. "</td>";
            echo "<td>".$row['playsTheaterID']. "</td>";
            echo "<td>".$row['playsCostumes']. "</td>";
            echo "<td>".$row['playsActors']. "</td>";
            
            //Change to each entity delete/update
            echo "<td><a href=playsdeleteconfirm.php?playsID=".$row['playsID']. ">Delete</a></td>";
            echo "<td><a href=update_plays_form.php?playsID=".$row['playsID']. ">Update</a></td></tr>";
        }
        echo "</table>";
        mysqli_free_result($result);
    } 
    else {
        echo "<p>There is no record</p>";
        // Change to entity index
        echo "<p><a href=playsIndex.php>Show all to plays records?</p>";
    }
    //connection closing regardless of success
    mysqli_close($dbc);
    ?>

    <!-- Change to entityIndex and add_[entity]-->
<p><a href=playsIndex.php>Show all plays?</a><br>
<a href=playsadd.php>Add a new record?</a></p>

<?php include("/var/www/html/ict301/201/abra240/finalProject/includes/footer.php"); ?>    


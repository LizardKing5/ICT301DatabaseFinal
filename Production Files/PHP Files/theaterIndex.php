<?php
// Database connect function (mysqli_connect.php)
require_once('includes/mysqli_connect.php');
// Edit to FROM [entity]
$query = 'SELECT * FROM theater';
$result = @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

// Edit to [entity] table
echo "<h1>Theater table:</h1>
<p>Below are options to add records, along with a list of the current records and delete options.</p>";
?>

<form action="theaterIndex.php" method="post">
    Search: <input name="query" size=50><input type="submit" value="search">
</form>

<?php
    if (!empty($_POST['query'])){
        $query = mysqli_real_escape_string($dbc, $_POST['query']);
        // change to table name + different OR for each column: theaterID, theaterName,  theaterAddress, playsAtTheater
        $query = "SELECT * FROM theater WHERE theaterID LIKE '%$query%' OR (theaterName LIKE '%$query%' ) 
        OR (theaterAddress LIKE '%$query%' ) OR (playsAtTheater LIKE '%$query%' )";   
    }
    // FROM [CHANGE]
    else {
        $query = "SELECT * FROM theater";
    }
    $result = @mysqli_query($dbc, $query);
    $num = mysqli_num_rows($result);
    if($num > 0) {
        echo "<p>There are $num records</p>";
        // Change to be the correct columns
        // Ideally, theater address would reference the theaters table and then pull the address from there, but I'm running out of time.
        // theaterID, theaterName,  theaterAddress, playsAtTheater
        echo "<table border=1 width=80%>
                <tr><td>Theater ID</td>
                <td>Theater Name</td>
                <td>Theater Address</td> 
                <td>Plays at this theater</td>

                <td>Delete</td>
                <td>Update</td></tr>";
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            echo "<tr><td>".$row['theaterID']. "</td>";
            echo "<td>".$row['theaterName']. "</td>";
            echo "<td>".$row['theaterAddress']. "</td>";
            echo "<td>".$row['playsAtTheater']. "</td>";
            
            //Change to each entity delete/update
            echo "<td><a href=theaterdeleteconfirm.php?theaterID=".$row['theaterID']. ">Delete</a></td>";
            echo "<td><a href=update_theater_form.php?theaterID=".$row['theaterID']. ">Update</a></td></tr>";
        }
        echo "</table>";
        mysqli_free_result($result);
    } 
    else {
        echo "<p>There is no record</p>";
        // Change to entity index
        echo "<p><a href=theaterIndex.php>Show all to theater records?</p>";
    }
    //connection closing regardless of success
    mysqli_close($dbc);
    ?>

    <!-- Change to entityIndex and add_[entity]-->
<p><a href=theaterIndex.php>Show all theaters?</a><br>
<a href=theateradd.php>Add a new record?</a></p>

<?php include("/var/www/html/ict301/201/abra240/finalProject/includes/footer.php"); ?>    


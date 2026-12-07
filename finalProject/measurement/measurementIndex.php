<?php
// Database connect function (mysqli_connect.php)
require_once('includes/mysqli_connect.php');
// Edit to FROM [entity]
$query = 'SELECT * FROM measurement';
$result = @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

// Edit to [entity] table
echo "<h1>Measurement table:</h1>
<p>Below are options to add records, along with a list of the current records and delete options.</p>";
?>

<form action="measurementIndex.php" method="post">
    Search by Actor ID: <input name="query" size=50><input type="submit" value="search">
    <i>For list of actor id's, please visit the <a href="actorIndex.php" target="_blank">Actor Index</a></i>
</form>

<?php
    if (!empty($_POST['query'])){
        $query = mysqli_real_escape_string($dbc, $_POST['query']);
        // change to table name + different OR for each column
        $query = "SELECT * FROM measurement WHERE actorOwner LIKE '%$query%'";
        /*(bust LIKE '%$query%' ) 
        OR (shoulders LIKE '%$query%' ) OR (arms LIKE '%$query%' )
        OR (waist LIKE '%$query%' )OR (inseam LIKE '%$query%' )
        OR (hatSize LIKE '%$query%' )OR (measurementNote LIKE '%$query%' )
        OR (actorOwner LIKE '%$query%')";   */
    }
    // FROM [CHANGE]
    else {
        $query = "SELECT * FROM measurement";
    }
    $result = @mysqli_query($dbc, $query);
    $num = mysqli_num_rows($result);
    if($num > 0) {
        echo "<p>There are $num records</p>";
        // Change to be the correct columns
        echo "<table border=1 width=80%>
                <tr><td>Measurement ID</td>
                <td>Bust</td>
                <td>Shoulders</td>

                <td>Arms</td>
                <td>Waist</td>
                <td>Shoulders</td>

                <td>Inseam</td>
                <td>Hat Size</td>
                <td>Notes</td>
                <td>Actor Owner ID</td>

                <td>Delete</td>
                <td>Update</td></tr>";
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            echo "<tr><td>".$row['measurementID']. "</td>";
            echo "<td>".$row['bust']. "</td>";
            echo "<td>".$row['shoulders']. "</td>";
            echo "<td>".$row['arms']. "</td>";
            echo "<td>".$row['waist']. "</td>";
            echo "<td>".$row['shoulders']. "</td>";
            echo "<td>".$row['inseam']. "</td>";
            echo "<td>".$row['hatSize']. "</td>";
            echo "<td>".$row['measurementNote']. "</td>";
            echo "<td>".$row['actorOwner']. "</td>";

            //Change to each entity delete/update
            echo "<td><a href=measurementdeleteconfirm.php?measurementID=".$row['measurementID']. ">Delete</a></td>";
            echo "<td><a href=update_measurement_form.php?measurementID=".$row['measurementID']. ">Update</a></td></tr>";
        }
        echo "</table>";
        echo "<p><i>All measurements in inches, except hat size</i></p>";
        mysqli_free_result($result);
    } 
    else {
        echo "<p>There is no record</p>";
        // Change to entity index
        echo "<p><a href=measurementIndex.php>Show all to measurement records?</p>";
    }
    //connection closing regardless of success
    mysqli_close($dbc);
    ?>

    <!-- Change to entity index and add_[entity]-->
<p><a href=measurementIndex.php>Show all measurement records?</a><br>
<a href=measurementadd.php>Add a new record?</a></p>

<?php include("/var/www/html/ict301/201/abra240/finalProject/includes/footer.php"); ?>    


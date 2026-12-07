<?php
// Database connect function (mysqli_connect.php)
require_once('includes/mysqli_connect.php');
// Edit to FROM [entity]
$query = 'SELECT * FROM accessories';
$result = @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

// Edit to [entity] table
echo "<h1>Costume accessories table:</h1>
<p>Below are options to add records, along with a list of the current records and delete options.</p>";
?>

<form action="accessoriesIndex.php" method="post">
    Search: <input name="query" size=50><input type="submit" value="search">
</form>

<?php
    if (!empty($_POST['query'])){
        $query = mysqli_real_escape_string($dbc, $_POST['query']);
        // change to table name + different OR for each column: accessoriesID, accessoriesName, etc.
        $query = "SELECT * FROM accessories WHERE accessoriesID LIKE '%$query%' OR (accessoriesName LIKE '%$query%' ) 
        OR (accessoriesNote LIKE '%$query%' ) OR (accessoriesInPlay LIKE '%$query%' )  OR (accessoriesOwnerID LIKE '%$query%' )";   
    }
    // FROM [CHANGE]
    else {
        $query = "SELECT * FROM accessories";
    }
    $result = @mysqli_query($dbc, $query);
    $num = mysqli_num_rows($result);
    if($num > 0) {
        echo "<p>There are $num records</p>";
        // Change to be the correct columns
        // Ideally, accessories address would reference the accessoriess table and then pull the address from there, but I'm running out of time.
        /*  
    $accessoriesName= mysqli_real_escape_string($dbc, $_POST['accessoriesName']);
    $accessoriesNote= mysqli_real_escape_string($dbc, $_POST['accessoriesNote']);
    $accessoriesInPlay= mysqli_real_escape_string($dbc, $_POST['accessoriesInPlay']);
    $accessoriesOwnerID= mysqli_real_escape_string($dbc, $_POST['accessoriesOwnerID']);*/
        echo "<table border=1 width=80%>
                <tr><td>Costume accessories ID</td>
                <td>Costume accessories Name:</td>
                <td>Costume accessories description and note:</td>
                <td>Play using this costume</td> 
                <td>Costume accessories owner ID</td>

                <td>Delete</td>
                <td>Update</td></tr>";
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            echo "<tr><td>".$row['accessoriesID']. "</td>";
            echo "<td>".$row['accessoriesName']. "</td>";
            echo "<td>".$row['accessoriesNote']. "</td>";
            echo "<td>".$row['accessoriesInPlay']. "</td>";
            echo "<td>".$row['accessoriesOwnerID']. "</td>";
            
            //Change to each entity delete/update
            echo "<td><a href=accessoriesdeleteconfirm.php?accessoriesID=".$row['accessoriesID']. ">Delete</a></td>";
            echo "<td><a href=update_accessories_form.php?accessoriesID=".$row['accessoriesID']. ">Update</a></td></tr>";
        }
        echo "</table>";
        mysqli_free_result($result);
    } 
    else {
        echo "<p>There is no record</p>";
        // Change to entity index
        echo "<p><a href=accessoriesIndex.php>Show all costume accessories records?</p>";
    }
    //connection closing regardless of success
    mysqli_close($dbc);
    ?>

    <!-- Change to entityIndex and add_[entity]-->
<p><a href=accessoriesIndex.php>Show all costumes?</a><br>
<a href=accessoriesadd.php>Add a new record?</a></p>

<?php include("/var/www/html/ict301/201/abra240/finalProject/includes/footer.php"); ?>    


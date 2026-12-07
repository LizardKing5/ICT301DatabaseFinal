<?php
// Database connect function (mysqli_connect.php)
require_once('includes/mysqli_connect.php');
// Edit to FROM [entity]
$query = 'SELECT * FROM shoes';
$result = @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

// Edit to [entity] table
echo "<h1>Costume Shoes table:</h1>
<p>Below are options to add records, along with a list of the current records and delete options.</p>";
?>

<form action="shoesIndex.php" method="post">
    Search: <input name="query" size=50><input type="submit" value="search">
</form>

<?php
    if (!empty($_POST['query'])){
        $query = mysqli_real_escape_string($dbc, $_POST['query']);
        // change to table name + different OR for each column: shoesID, shoesName, etc.
        $query = "SELECT * FROM shoes WHERE shoesID LIKE '%$query%' OR (shoesName LIKE '%$query%' ) 
        OR (shoesNote LIKE '%$query%' ) OR (shoesInPlay LIKE '%$query%' )  OR (shoesOwnerID LIKE '%$query%' )";   
    }
    // FROM [CHANGE]
    else {
        $query = "SELECT * FROM shoes";
    }
    $result = @mysqli_query($dbc, $query);
    $num = mysqli_num_rows($result);
    if($num > 0) {
        echo "<p>There are $num records</p>";
        // Change to be the correct columns
        // Ideally, shoes address would reference the shoess table and then pull the address from there, but I'm running out of time.
        /*  
    $shoesName= mysqli_real_escape_string($dbc, $_POST['shoesName']);
    $shoesNote= mysqli_real_escape_string($dbc, $_POST['shoesNote']);
    $shoesInPlay= mysqli_real_escape_string($dbc, $_POST['shoesInPlay']);
    $shoesOwnerID= mysqli_real_escape_string($dbc, $_POST['shoesOwnerID']);*/
        echo "<table border=1 width=80%>
                <tr><td>Costume shoes ID</td>
                <td>Costume shoes Name:</td>
                <td>Costume shoes description and note:</td>
                <td>Play using this costume</td> 
                <td>Costume shoes owner ID</td>

                <td>Delete</td>
                <td>Update</td></tr>";
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            echo "<tr><td>".$row['shoesID']. "</td>";
            echo "<td>".$row['shoesName']. "</td>";
            echo "<td>".$row['shoesNote']. "</td>";
            echo "<td>".$row['shoesInPlay']. "</td>";
            echo "<td>".$row['shoesOwnerID']. "</td>";
            
            //Change to each entity delete/update
            echo "<td><a href=shoesdeleteconfirm.php?shoesID=".$row['shoesID']. ">Delete</a></td>";
            echo "<td><a href=update_shoes_form.php?shoesID=".$row['shoesID']. ">Update</a></td></tr>";
        }
        echo "</table>";
        mysqli_free_result($result);
    } 
    else {
        echo "<p>There is no record</p>";
        // Change to entity index
        echo "<p><a href=shoesIndex.php>Show all costume shoes records?</p>";
    }
    //connection closing regardless of success
    mysqli_close($dbc);
    ?>

    <!-- Change to entityIndex and add_[entity]-->
<p><a href=shoesIndex.php>Show all costumes?</a><br>
<a href=shoesadd.php>Add a new record?</a></p>

<?php include("/var/www/html/ict301/201/abra240/finalProject/includes/footer.php"); ?>    


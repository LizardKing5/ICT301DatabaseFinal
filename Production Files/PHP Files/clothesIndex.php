<?php
// Database connect function (mysqli_connect.php)
require_once('includes/mysqli_connect.php');
// Edit to FROM [entity]
$query = 'SELECT * FROM clothes';
$result = @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

// Edit to [entity] table
echo "<h1>Costume clothes table:</h1>
<p>Below are options to add records, along with a list of the current records and delete options.</p>";
?>

<form action="clothesIndex.php" method="post">
    Search: <input name="query" size=50><input type="submit" value="search">
</form>

<?php
    if (!empty($_POST['query'])){
        $query = mysqli_real_escape_string($dbc, $_POST['query']);
        // change to table name + different OR for each column: clothesID, clothesName,  clothesAddress, playsAtclothes
        $query = "SELECT * FROM clothes WHERE clothesID LIKE '%$query%' OR (clothesName LIKE '%$query%' ) 
        OR (clothesNote LIKE '%$query%' ) OR (clothesInPlay LIKE '%$query%' )  OR (clothesOwnerID LIKE '%$query%' )";   
    }
    // FROM [CHANGE]
    else {
        $query = "SELECT * FROM clothes";
    }
    $result = @mysqli_query($dbc, $query);
    $num = mysqli_num_rows($result);
    if($num > 0) {
        echo "<p>There are $num records</p>";
        // Change to be the correct columns
        // Ideally, clothes address would reference the clothess table and then pull the address from there, but I'm running out of time.
        /*  
    $clothesName= mysqli_real_escape_string($dbc, $_POST['clothesName']);
    $clothesNote= mysqli_real_escape_string($dbc, $_POST['clothesNote']);
    $clothesInPlay= mysqli_real_escape_string($dbc, $_POST['clothesInPlay']);
    $clothesOwnerID= mysqli_real_escape_string($dbc, $_POST['clothesOwnerID']);*/
        echo "<table border=1 width=80%>
                <tr><td>Costume clothes ID</td>
                <td>Costume clothes Name:</td>
                <td>Costume clothes description and note:</td>
                <td>Play using this costume</td> 
                <td>Costume clothes owner ID</td>

                <td>Delete</td>
                <td>Update</td></tr>";
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            echo "<tr><td>".$row['clothesID']. "</td>";
            echo "<td>".$row['clothesName']. "</td>";
            echo "<td>".$row['clothesNote']. "</td>";
            echo "<td>".$row['clothesInPlay']. "</td>";
            echo "<td>".$row['clothesOwnerID']. "</td>";
            
            //Change to each entity delete/update
            echo "<td><a href=clothesdeleteconfirm.php?clothesID=".$row['clothesID']. ">Delete</a></td>";
            echo "<td><a href=update_clothes_form.php?clothesID=".$row['clothesID']. ">Update</a></td></tr>";
        }
        echo "</table>";
        mysqli_free_result($result);
    } 
    else {
        echo "<p>There is no record</p>";
        // Change to entity index
        echo "<p><a href=clothesIndex.php>Show all costume clothes records?</p>";
    }
    //connection closing regardless of success
    mysqli_close($dbc);
    ?>

    <!-- Change to entityIndex and add_[entity]-->
<p><a href=clothesIndex.php>Show all costumes?</a><br>
<a href=clothesadd.php>Add a new record?</a></p>

<?php include("/var/www/html/ict301/201/abra240/finalProject/includes/footer.php"); ?>    


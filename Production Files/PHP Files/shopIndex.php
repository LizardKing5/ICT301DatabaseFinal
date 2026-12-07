<?php
// Database connect function (mysqli_connect.php)
require_once('includes/mysqli_connect.php');
// Edit to FROM [entity]
$query = 'SELECT * FROM shop';
$result = @mysqli_query($dbc, $query);
$num = mysqli_num_rows($result);

// Edit to [entity] table
echo "<h1>Shop table:</h1>
<p>Below are options to add records, along with a list of the current records and delete options.</p>";
?>

<form action="shopIndex.php" method="post">
    Search: <input name="query" size=50><input type="submit" value="search">
</form>

<?php
    if (!empty($_POST['query'])){
        $query = mysqli_real_escape_string($dbc, $_POST['query']);
        // change to table name + different OR for each column
        $query = "SELECT * FROM shop WHERE shopID LIKE '%$query%' OR (shopName LIKE '%$query%' ) 
        OR (shopAddress LIKE '%$query%' ) OR (shopNote LIKE '%$query%' ) OR (actorClients LIKE '%$query%')";   
    }
    // FROM [CHANGE]
    else {
        $query = "SELECT * FROM shop";
    }
    $result = @mysqli_query($dbc, $query);
    $num = mysqli_num_rows($result);
    if($num > 0) {
        echo "<p>There are $num records</p>";
        // Change to be the correct columns
        //shop (shopName, shopAddress, shopNote, actorClients) 
        echo "<table border=1 width=80%>
                <tr><td>Shop ID</td>
                <td>Shop name</td>
                <td>Address</td>

                <td>Note</td>
                <td>Actors whose costumes are worked on in this shop</td>

                <td>Delete</td>
                <td>Update</td></tr>";
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            echo "<tr><td>".$row['shopID']. "</td>";
            echo "<td>".$row['shopName']. "</td>";
            echo "<td>".$row['shopAddress']. "</td>";
            echo "<td>".$row['shopNote']. "</td>";
            echo "<td>".$row['actorClients']. "</td>";

            //Change to each entity delete/update
            echo "<td><a href=shopdeleteconfirm.php?shopID=".$row['shopID']. ">Delete</a></td>";
            echo "<td><a href=update_shop_form.php?shopID=".$row['shopID']. ">Update</a></td></tr>";
        }
        echo "</table>";
        mysqli_free_result($result);
    } 
    else {
        echo "<p>There is no record</p>";
        // Change to entity index
        echo "<p><a href=shopIndex.php>Show all to shop records?</p>";
    }
    //connection closing regardless of success
    mysqli_close($dbc);
    ?>

    <!-- Change to entity index and add_[entity]-->
<p><a href=shopIndex.php>Show all shop records?</a><br>
<a href=shopadd.php>Add a new record?</a></p>

<?php include("/var/www/html/ict301/201/abra240/finalProject/includes/footer.php"); ?>    


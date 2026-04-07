<?php
include("dbconfig.php");
 $sql="SELECT cId FROM Categories where NAME='Operating Systems'";
    $result=$conn->query($sql);
    $row=$result->fetch_assoc();
    $games=$row['cId'];
    $product="Select * from products where cId=$games";
            $result = $conn->query($product);
            while($row=$result->fetch_assoc()){
                echo $row['NAME']."<br>";
            }

?>
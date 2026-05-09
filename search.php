<?php
include 'db.php';

if(isset($_POST['search'])){
    $search = $_POST['search'];
    
    $query = "SELECT * FROM blogs WHERE title LIKE '%$search%' OR category LIKE '%$search%'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
            echo "<div>
                    <h3>" . $row['title'] . "</h3>
                    <p>Category: " . $row['category'] . "</p>
                    <p>Price: " . $row['price'] . "</p>
                  </div><hr>";
        }
    } else {
        echo "काहीही सापडले नाही (No results found).";
    }
}
?>

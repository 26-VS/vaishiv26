<?php
include 'db.php';

$category = $_POST['category'];
$date = $_POST['date'];

$sql = "SELECT * FROM blogs WHERE 1=1";

if($category != ''){
    $sql .= " AND category='$category'";
}

if($date != ''){
    $sql .= " AND DATE(created_at)='$date'";
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
?>

<div class="card mb-3 p-3">
    <h4><?php echo $row['title']; ?></h4>

    <img src="uploads/<?php echo $row['image']; ?>" width="150">

    <p><?php echo $row['short_description']; ?></p>

    <small><?php echo $row['category']; ?></small>
</div>

<?php } ?>
git init
git add .
git commit -m "jobyaari project first commit"
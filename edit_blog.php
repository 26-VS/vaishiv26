<?php
include("../db.php");

$id = $_GET['id'];

// old data fetch
$q = mysqli_query($conn,"SELECT * FROM blogs WHERE id=$id");
$data = mysqli_fetch_assoc($q);

// update logic
if(isset($_POST['update'])){
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $date = $_POST['date'];

    mysqli_query($conn,"UPDATE blogs SET 
        title='$title',
        content='$content',
        category='$category',
        date='$date'
        WHERE id=$id
    ");

    header("Location: dashboard.php");
}
?>

<h2>Edit Blog</h2>

<form method="POST">

<input name="title" value="<?php echo $data['title']; ?>"><br><br>

<textarea name="content"><?php echo $data['content']; ?></textarea><br><br>

<input name="category" value="<?php echo $data['category']; ?>"><br><br>

<input type="date" name="date" value="<?php echo $data['date']; ?>"><br><br>

<button name="update">Update Blog</button>

</form>
<?php include("db.php"); ?>

<h2 style="text-align:center;">All Blogs</h2>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function filterBlogs(){
    $.ajax({
        url: "filter.php",
        type: "POST",
        data: {
            category: $("#category").val(),
            date: $("#date").val()
        },
        success: function(data){
            $("#blogs").html(data);
        }
    });
}

$("#category, #date").on("change", filterBlogs);
</script>
<img src="images/<?php echo $row['image']; ?>" width="200">
<select id="category">
    <option value="">All Category</option>
    <option value="Tech">Tech</option>
    <option value="Result">Result</option>
</select>

<input type="date" id="date">

<div id="blogs" class="grid">

<?php
$q = mysqli_query($conn,"SELECT * FROM blogs ORDER BY id DESC");

while($row = mysqli_fetch_assoc($q)){
?>

<div class="card">

    <img src="images/<?php echo $row['image']; ?>">

    <h3><?php echo $row['title']; ?></h3>

    <p>
        <?php echo substr($row['content'],0,80); ?>...
    </p>

    <small>
        <?php echo $row['category']; ?> | <?php echo $row['date']; ?>
    </small>

    <button>Read More</button>

</div>

<?php } ?>

</div>
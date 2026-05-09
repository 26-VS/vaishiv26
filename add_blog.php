
<!DOCTYPE html>
<html>
<head>
    <title>Add Blog - Jobyaari</title>
    <form action="save_blog.php" method="POST" enctype="multipart/form-data">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-4">
    <h2>Add Blog</h2>

<form action="save_blog.php" method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Title"><br><br>

<textarea name="content" placeholder="Content"></textarea><br><br>

<input type="file" name="image"><br><br>

<button type="submit">Save Blog</button>

</form>

<h3>Add New Blog</h3>

<form action="save_blog.php" method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Category</label>
        <select name="category" class="form-control" required>
            <option value="Tech">Tech</option>
            <option value="News">News</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Short Description</label>
        <textarea name="short_description" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Save Blog</button>

</form>

</body>
</html>
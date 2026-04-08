<?php include 'db_config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Upload Movie - Movshell</title>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white"><h3>Add New Movie</h3></div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="mb-3"><label>Movie Title</label><input type="text" name="title" class="form-control" required></div>
                <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
                <div class="mb-3"><label>Thumbnail URL (Image Link)</label><input type="text" name="thumbnail" class="form-control" required></div>
                <div class="mb-3"><label>Video URL (.mp4 Link)</label><input type="text" name="video" class="form-control" required></div>
                <div class="mb-3">
                    <label>Category</label>
                    <select name="category" class="form-control">
                        <option value="Movie">Movie</option>
                        <option value="TV Show">TV Show</option>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn btn-success">Upload Movie</button>
                <a href="index.php" class="btn btn-secondary">Back to List</a>
            </form>
        </div>
    </div>
</div>

<?php
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $thumb = $_POST['thumbnail'];
    $video = $_POST['video'];
    $cat = $_POST['category'];

    $sql = "INSERT INTO movies (title, description, thumbnail_url, video_url, category) VALUES ('$title', '$desc', '$thumb', '$video', '$cat')";
    if($conn->query($sql)){
        echo "<script>alert('Movie Added Successfully!'); window.location='index.php';</script>";
    }
}
?>
</body>
</html>
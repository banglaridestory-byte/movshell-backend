<?php 
include 'db_config.php'; 
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM movies WHERE id=$id");
$row = $res->fetch_assoc();

if(isset($_POST['update'])){
    $title = $_POST['title']; $desc = $_POST['description']; $thumb = $_POST['thumbnail'];
    $video = $_POST['video']; $trailer = $_POST['trailer']; $casts = $_POST['casts'];
    $cat = $_POST['category'];

    $sql = "UPDATE movies SET title='$title', description='$desc', thumbnail_url='$thumb', video_url='$video', trailer_url='$trailer', casts='$casts', category='$cat' WHERE id=$id";
    if($conn->query($sql)){
        echo "<script>alert('Updated!'); window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Movie</title>
</head>
<body class="bg-dark text-white">
<div class="container mt-5">
    <h3>Edit Movie: <?php echo $row['title']; ?></h3>
    <form method="POST" class="row g-3">
        <div class="col-md-6"><label>Title</label><input type="text" name="title" class="form-control" value="<?php echo $row['title']; ?>"></div>
        <div class="col-md-6"><label>Thumbnail URL</label><input type="text" name="thumbnail" class="form-control" value="<?php echo $row['thumbnail_url']; ?>"></div>
        <div class="col-12"><label>Description</label><textarea name="description" class="form-control"><?php echo $row['description']; ?></textarea></div>
        <div class="col-md-6"><label>Video URL</label><input type="text" name="video" class="form-control" value="<?php echo $row['video_url']; ?>"></div>
        <div class="col-md-6"><label>Trailer URL</label><input type="text" name="trailer" class="form-control" value="<?php echo $row['trailer_url']; ?>"></div>
        <div class="col-md-12"><label>Casts (Comma separated)</label><input type="text" name="casts" class="form-control" value="<?php echo $row['casts']; ?>"></div>
        <div class="col-md-4">
            <label>Category</label>
            <select name="category" class="form-control">
                <option value="Action" <?php if($row['category']=='Action') echo 'selected'; ?>>Action</option>
                <option value="Drama" <?php if($row['category']=='Drama') echo 'selected'; ?>>Drama</option>
            </select>
        </div>
        <div class="col-12 mt-3"><button name="update" class="btn btn-primary">Update Movie</button></div>
    </form>
</div>
</body>
</html>
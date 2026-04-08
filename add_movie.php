<?php 
include 'db_config.php'; 

// ফর্ম সাবমিট হলে ডাটাবেসে সেভ করার লজিক
if(isset($_POST['submit'])){
    // ইনপুট ফিল্ড থেকে ডাটা নেওয়া
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $thumb = mysqli_real_escape_string($conn, $_POST['thumbnail_url']);
    $video = mysqli_real_escape_string($conn, $_POST['video_url']);
    $trailer = mysqli_real_escape_string($conn, $_POST['trailer_url']);
    $casts = mysqli_real_escape_string($conn, $_POST['casts']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);

    // SQL Query (নিশ্চিত করুন আপনার ডাটাবেসে এই কলামগুলো আছে)
    $sql = "INSERT INTO movies (title, description, thumbnail_url, video_url, trailer_url, casts, category, rating) 
            VALUES ('$title', '$desc', '$thumb', '$video', '$trailer', '$casts', '$category', '$rating')";

    if($conn->query($sql)){
        echo "<script>alert('Movie Added Successfully!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Add New Movie - Movshell Admin</title>
    <style>
        body { background-color: #121212; color: white; }
        .card { background-color: #1e1e1e; border: none; color: white; }
        .form-control, .form-select { background-color: #252525; border: 1px solid #444; color: white; }
        .form-control:focus { background-color: #2d2d2d; color: white; border-color: #E50914; box-shadow: none; }
        label { font-weight: bold; margin-bottom: 5px; color: #aaa; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-danger text-center">
                    <h4 class="mb-0">Add New Movie / Series</h4>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Movie Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Enter Title" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Category</label>
                                <select name="category" class="form-select">
                                    <option value="Movie">Movie</option>
                                    <option value="Series">Series / TV Show</option>
                                    <option value="Action">Action</option>
                                    <option value="Horror">Horror</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Movie Storyline..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Thumbnail URL (Image Link)</label>
                                <input type="text" name="thumbnail_url" class="form-control" placeholder="https://..." required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Rating (e.g. 8.5)</label>
                                <input type="text" name="rating" class="form-control" placeholder="8.5">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Video URL (Main Movie Link)</label>
                            <input type="text" name="video_url" class="form-control" placeholder="Direct .mp4 link" required>
                        </div>

                        <div class="mb-3">
                            <label>Trailer URL (YouTube or Server Link)</label>
                            <input type="text" name="trailer_url" class="form-control" placeholder="Trailer link">
                        </div>

                        <div class="mb-3">
                            <label>Casts (Names separated by comma)</label>
                            <input type="text" name="casts" class="form-control" placeholder="Akshay Kumar, Pankaj Tripathi...">
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="submit" class="btn btn-danger btn-lg">Upload to Movshell</button>
                            <a href="index.php" class="btn btn-outline-secondary">Cancel & Go Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
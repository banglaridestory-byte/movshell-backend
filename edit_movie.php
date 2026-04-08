<?php 
include 'db_config.php'; 

// URL থেকে মুভির আইডি নেওয়া
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// মুভির বর্তমান তথ্য নিরাপদভাবে তুলে আনা
$stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(!$row){
    die("Movie not found!");
}

// আপডেট করার লজিক
if(isset($_POST['update'])){
    $t = $_POST['t']; 
    $d = $_POST['d']; 
    $tu = $_POST['tu']; 
    $vu = $_POST['vu']; 
    $tr = $_POST['tr']; 
    $c = $_POST['c']; 
    $cat = $_POST['cat'];

    // Prepared Statement ব্যবহার করা হয়েছে যাতে ডেসক্রিপশনে কোনো কোট (') থাকলে এরর না দেয়
    $update_query = "UPDATE movies SET title=?, description=?, thumbnail_url=?, video_url=?, trailer_url=?, casts=?, category=? WHERE id=?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("sssssssi", $t, $d, $tu, $vu, $tr, $c, $cat, $id);

    if($update_stmt->execute()){
        echo "<script>alert('Successfully Updated!'); window.location='index.php';</script>";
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
    <title>Edit Movie - Movshell Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0b0b0b;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .edit-container {
            max-width: 800px;
            margin: 50px auto;
            background: #181818;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border-top: 5px solid #E50914;
        }
        .form-control, .form-select {
            background-color: #2a2a2a;
            border: 1px solid #333;
            color: #fff;
            padding: 12px;
            border-radius: 8px;
        }
        .form-control:focus {
            background-color: #333;
            color: #fff;
            border-color: #E50914;
            box-shadow: none;
        }
        label {
            color: #aaa;
            font-size: 14px;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .btn-update {
            background-color: #E50914;
            border: none;
            padding: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .btn-update:hover {
            background-color: #b20710;
            transform: translateY(-2px);
        }
        .page-title {
            color: #E50914;
            font-weight: bold;
            margin-bottom: 25px;
            text-align: center;
        }
        .back-link {
            text-decoration: none;
            color: #aaa;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 20px;
        }
        .back-link:hover { color: #fff; }
    </style>
</head>
<body>

<div class="container">
    <div class="edit-container">
        <a href="index.php" class="back-link">← Back to Dashboard</a>
        <h2 class="page-title">Edit Movie Details</h2>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label>Movie Title</label>
                    <input type="text" name="t" value="<?php echo htmlspecialchars($row['title']); ?>" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Category</label>
                    <select name="cat" class="form-select">
                        <option value="Movie" <?php if($row['category']=='Movie') echo 'selected'; ?>>Movie</option>
                        <option value="Series" <?php if($row['category']=='Series') echo 'selected'; ?>>Series</option>
                        <option value="Action" <?php if($row['category']=='Action') echo 'selected'; ?>>Action</option>
                        <option value="Horror" <?php if($row['category']=='Horror') echo 'selected'; ?>>Horror</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="d" class="form-control" rows="5"><?php echo htmlspecialchars($row['description']); ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Thumbnail URL</label>
                    <input type="text" name="tu" value="<?php echo htmlspecialchars($row['thumbnail_url']); ?>" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Video URL (MP4)</label>
                    <input type="text" name="vu" value="<?php echo htmlspecialchars($row['video_url']); ?>" class="form-control">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Trailer URL</label>
                    <input type="text" name="tr" value="<?php echo htmlspecialchars($row['trailer_url']); ?>" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Casts</label>
                    <input type="text" name="c" value="<?php echo htmlspecialchars($row['casts']); ?>" class="form-control">
                </div>
            </div>

            <div class="d-grid mt-4">
                <button name="update" class="btn btn-danger btn-update">Update Information</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
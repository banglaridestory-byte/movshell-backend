<?php include 'db_config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Movshell Admin</title>
</head>
<body class="bg-dark text-white">
<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h2>Movshell Movie List</h2>
        <a href="add_movie.php" class="btn btn-success">Add New Movie</a>
    </div>
    <table class="table table-dark table-hover">
        <thead><tr><th>ID</th><th>Thumb</th><th>Title</th><th>Category</th><th>Action</th></tr></thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM movies ORDER BY id DESC");
            while($row = $res->fetch_assoc()){
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td><img src='{$row['thumbnail_url']}' width='60'></td>
                    <td>{$row['title']}</td>
                    <td>{$row['category']}</td>
                    <td>
                        <a href='edit_movie.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='?del={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php if(isset($_GET['del'])){ $id=$_GET['del']; $conn->query("DELETE FROM movies WHERE id=$id"); header("Location: index.php"); } ?>
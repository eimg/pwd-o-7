<?php
    include("vendor/autoload.php");

    use Helpers\Auth;

    $user = Auth::check();
?> 
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 600px">
        <h1 class="h3 my-4">Profile</h1>

        <?php if($user->photo): ?>
            <img src="actions/photos/<?= $user->photo ?>" width="300" class="img-thumbnail">
        <?php endif ?>

        <form action="actions/upload.php" class="my-3 input-group" method="post" enctype="multipart/form-data">
            <input type="file" name="photo" class="form-control">
            <button class="btn btn-secondary">Upload</button>
        </form>

        <ul class="list-group mt-4 mb-3">
            <li class="list-group-item">Name: <?= $user->name ?></li>
            <li class="list-group-item">Email: <?= $user->email ?></li>
            <li class="list-group-item">Phone: <?= $user->phone ?></li>
            <li class="list-group-item">Address: <?= $user->address ?></li>
        </ul>

        <a href="actions/logout.php" class="text-danger">Logout</a>
    </div>
</body>
</html>
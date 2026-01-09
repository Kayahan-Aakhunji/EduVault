<!DOCTYPE html>
<html>

<head>
    <title>New Announcement</title>
</head>

<body>
    <h1>{{ $announcement->title }}</h1>
    <p>Posted by: {{ $announcement->teacher->name }}</p>
    <hr>
    <p>{{ $announcement->message }}</p>
    <hr>
    <p>Login to your dashboard to view more details.</p>
</body>

</html>
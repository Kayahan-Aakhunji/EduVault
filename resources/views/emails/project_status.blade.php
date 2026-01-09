<!DOCTYPE html>
<html>

<head>
    <title>Project Status Update</title>
</head>

<body>
    <h1>Properties Status Update</h1>
    <p>Hello {{ $project->user->name }},</p>
    <p>Your project <strong>{{ $project->title }}</strong> has been {{ $status }}.</p>

    @if($status === 'Approved')
        <p>Congratulations! You can now proceed with your tasks.</p>
    @else
        <p>Please contact your teacher for feedback and resubmission details.</p>
    @endif

    <p>Regards,<br>Project Management System</p>
</body>

</html>
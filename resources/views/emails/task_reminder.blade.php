<!DOCTYPE html>
<html>

<head>
    <title>Task Reminder</title>
</head>

<body>
    <h1>Task Overdue Alert</h1>
    <p>The following task is overdue:</p>
    <p><strong>Title:</strong> {{ $task->title }}</p>
    <p><strong>Due Date:</strong> {{ $task->due_date }}</p>
    <p><strong>Priority:</strong> {{ ucfirst($task->priority) }}</p>

    <p>Please update the status or contact your teacher.</p>
</body>

</html>
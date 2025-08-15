<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusher Test</title>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        Pusher.logToConsole = true;

        var pusher = new Pusher('41a0df8eccb73813c2e7', {
            cluster: 'ap2',
            useTLS: true
        });

        var channel = pusher.subscribe('group-message-edited');
        channel.bind('group-message-edited-event', function(data) {
            alert(JSON.stringify(data));
        });
    </script>
</head>
<body>
    <h1>Pusher Test</h1>
    <p>
        Try publishing an event to channel <code>my-channel</code>
        with event name <code>my-event</code>.
    </p>
</body>
</html>

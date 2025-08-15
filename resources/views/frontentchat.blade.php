<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusher Test</title>
    </head>
<body>
    <h1>Pusher Test</h1>
    <p>
        Try publishing an event to channel <code>my-channel</code>
        with event name <code>my-event</code>.
    </p>
    <form action="{{route('store')}}" method="POST">
@csrf
      <div>

        <input type="text" name="sender_id">
      </div>
      <br>
      <div>

        <input type="text" name="receiver_id">
      </div>
      <br>
      <div>

        <input type="text" name="message">
      </div>
      <br>
      <input type="submit" value="add chat">
    </form>
</body>
</html>
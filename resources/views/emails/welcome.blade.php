<!DOCTYPE html>
<html>
<head>
    <title>{{ $data['subject'] }}</title>
</head>
<body>
    <h2>Halo, {{ $data['name'] }}</h2>
    <p>{{ $data['body'] }}</p>
    <hr>
    <small>Email ini dikirim melalui sistem Laravel Mail.</small>
</body>
</html>

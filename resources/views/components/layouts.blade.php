<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 100px;
            background-color: #f0f0f0;
            color: #333;
        }
    </style>
</head>
<body>
    <a href = "/">Home</a> |
    <a href = "/about">About</a>
    <br><br>

    {{ $slot }}
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <div class="main">
    <form method="POST" action="/register">
    @csrf

    <input type="text" name="name" placeholder="Name">
<br>
<br>
    <input type="email" name="email" placeholder="Email">
<br>
<br>
    <input type="password" name="password" placeholder="Password">
<br>
<br>
    <button type="submit">Register</button>
</form>
</div>  
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard Siswa</title>
</head>
<body>
   <h1>halo siswa</h1>
   <form action="/logout" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
</body>
</html>
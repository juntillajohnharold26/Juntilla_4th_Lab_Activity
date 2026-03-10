<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <style>
        body {
            margin-top: 100px;
            background-color: peachpuff;
        }

        .form {
            text-align: "center";
            margin: 16px auto;
            border: 1px solid black;
            border-radius: 8px;
            padding: 10px;
            background-color: gray;
            width: 400px;
        }
    </style>
</head>

<body>
    <div class=form>
        <h1 style="text-align: center">Profile</h1>
        <form action="profile.php" method=post enctype="multipart/form-data">
            <label for="fullname">Enter your full name:</label>
            <input type="text" id="fullname" name="fullname" /><br><br>
            <label for="age">Your age:</label>
            <input type="number" id="age" name="age"><br><br>
            <label for="course">Enter your course:</label>
            <input type="text" id="course" name="course" /><br><br>
            <label for="email">Enter your email:</label>
            <input type="email" id="email" name="email" /><br><br>
            <label for="gender">Gender:</label><br>
            <input type="radio" id="male" name="gender" value="male" />
            <label for="male">Male</label>
            <input type="radio" id="female" name="gender" value="female" />
            <label for="female">Female</label><br><br>
            <label for="hobby">Hobbies</label><br>
            <input type="checkbox" id="play" name="hobby[]" value="Play">
            <label for="play">Play</label>
            <input type="checkbox" id="exercise" name="hobby[]" value="Exercise">
            <label for="exercise">Exercise</label>
            <input type="checkbox" id="eat" name="hobby[]" value="Eat">
            <label for="eat">Eat</label>
            <input type="checkbox" id="dance" name="hobby[]" value="Dance">
            <label for="dance">Dance</label>
            <input type="checkbox" id="sing" name="hobby[]" value="Sing">
            <label for="sing">Sing</label><br><br>
            <input type="textarea" id="bio" name="bio" placeholder="Your bio" /><br><br>
            <label for="file">Select files:</label><br>
            <input type="file" id="file" name="file" /><br><br>
            <input type="submit" id="submit" name="submit" value="Submit" />
    </div>
    </form>
</body>

</html>
<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="login.css">
    <title>Login Page</title>

    <style>
        body {
            background-color: lightblue;
            margin: 0;
            padding: 0;
        }

        /* Main Container */
        #body {
            width: 350px;
            margin: 100px auto;
            padding: 25px;
            background-color: white;
            border: 1px solid gray;
            border-radius: 10px;
            text-align: center;
        }

        /* Heading */
        h1 {
            color: #24576b;
            margin-bottom: 25px;
        }

        /* Labels */
        label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            font-weight: bold;
        }

        /* Input Fields */
        .username {
            width: 92%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid gray;
            border-radius: 5px;
        }

        /* Login Button */
        #enter {
            width: 100%;
            padding: 10px;
            background-color: #24576b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 15px;
        }

        #enter:hover {
            background-color: #173d4c;
        }

        /* Signup Link */
        a {
            color: #24576b;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>

</head>

<body>

    <div id="body">

        <h1>Login Page</h1>

        <form action="/loginSubmit" method="POST">

            <label for="uname">Username:</label>
            <input type="text" id="uname" class="username" name="uname"><br>

            <label for="password">Password:</label>
            <input type="password" id="password" class="username" name="password"><br>

            <input type="submit" id="enter" value="Login">
            Don't have an account?<a href="http://localhost:8080/signUp">Sign up</a>
        </form>

    </div>

</body>

</html>
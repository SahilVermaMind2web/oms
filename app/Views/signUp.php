<!DOCTYPE html>
<html>

<head>
    <title>Signup Page</title>

    <style>
        #body {
            background-color: lightblue;
            margin: 0;
            padding: 0;
        }

        #body div {
            width: 380px;
            margin: 50px auto;
            padding: 25px;
            background-color: white;
            border: 1px solid gray;
            border-radius: 10px;
            text-align: center;
        }

        h1 {
            color: #24576b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input {
            width: 92%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid gray;
            border-radius: 5px;
        }

        #button {
            width: 100%;
            padding: 10px;
            background-color: #24576b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        #button:hover {
            background-color: #173d4c;
        }

        h5 {
            color: #333;
            margin-top: 18px;
        }

        #a {
            color: #24576b;
            text-decoration: none;
            font-weight: bold;
            margin-left: 5px;
        }

        #a:hover {
            text-decoration: underline;
        }
    </style>

</head>

<body id="body">

    <div>
        <h1>Sign up Page</h1>

        <form action="/signUpSubmit" method="POST">

            <label for="name">First Name:</label>
            <input type="text" id="name" class="firstname" name="name"><br>

            <label for="lname">Last Name:</label>
            <input type="text" id="lname" class="lastname" name="lname"><br>

            <label for="email">E-Mail:</label>
            <input type="text" id="email" class="eMail" name="email"><br>

            <label for="uname">Username:</label>
            <input type="text" id="uname" class="username" name="uname"><br>

            <label for="password">Password:</label>
            <input type="password" id="password" class="private" name="password"><br>

            <input id="button" type="submit" value="Sign Up">
            <h5> Already have an account!<a href="http://localhost:8080/login" id="a">Login</a></h5>

        </form>
    </div>

</body>

</html>
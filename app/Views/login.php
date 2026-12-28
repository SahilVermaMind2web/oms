<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="login.css">
    <title>Login Page</title>

    <link rel="stylesheet" href="<?= base_url('css/login.css') ?>">

    <script src="<?= base_url('validations.js') ?>"></script>
</head>

<body>

    <div id="body">

        <h1>Login Page</h1>

        <form onsubmit='return login()' action="/loginSubmit" method="POST">

            <label for="uname">Username:</label>
            <input type="text" id="uname" class="username" name="uname" required><br>
            <span style="font-size:10px" class="unameerror"></span>

            <label for="password">Password:</label>
            <input type="password" id="password" class="username" name="password" required><br>
            <span style="font-size:10px" class="passworderror"></span>

            <input type="submit" id="enter" value="Login">
            Don't have an account?<a href="signUp">Sign up</a>
        </form>

    </div>

</body>

</html>
<!DOCTYPE html>
<html>

<head>
    <title>Login Page</title>

    <link rel="stylesheet" href="<?= base_url('css/login.css') ?>">
    <script src="<?= base_url('validations.js') ?>"></script>
</head>

<body>

    <div id="body">

        <h1>Login Page</h1>

        <form onsubmit="return login()" action="<?= base_url('loginSubmit') ?>" method="POST">

            <?= csrf_field() ?>

            <label for="uname">Username:</label>
            <input type="text" id="uname" class="username" name="uname" required>

            <br>
            <span class="unameerror"></span>

            <br>

            <label for="password">Password:</label>
            <input type="password" id="password" class="username" name="password" required>

            <br>
            <span class="passworderror"></span>

            <br>

            <input type="submit" id="enter" value="Login">

            Don't have an account?
            <a href="<?= base_url('signUp') ?>">Sign up</a>

        </form>

    </div>

</body>

</html>
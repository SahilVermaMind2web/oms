<!DOCTYPE html>
<html>

<head>
    <title>Signup Page</title>

    <link rel="stylesheet" href="<?= base_url('css/signUp.css') ?>">

    <script src="<?= base_url('validations.js') ?>"></script>

</head>

<body id="body">

    <div>
        <h1>Sign up Page</h1>

        <form onsubmit="return signup()" action="/signUpSubmit" method="POST">

            <label for="name">First Name:</label>
            <input type="text" id="name" class="firstname" name="name" placeholder="Enter your First Name" required>
            <span style="font-size:10px" class="fnameerror"></span>

            <label for="lname">Last Name:</label>
            <input type="text" id="lname" class="lastname" name="lname" placeholder="Enter your Last Name" required>
            <span style="font-size:10px" class="lnameerror"></span>

            <label for="email">E-Mail:</label>
            <input type="email" id="email" class="eMail" name="email" placeholder="Enter your E-mail Name" required>
            <span style="font-size:10px" class="mailerror"></span>

            <label for="uname">Username:</label>
            <input type="text" id="uname" class="username" name="uname" placeholder="Enter your User Name" required>
            <span style="font-size:10px" class="unameerror"></span>

            <label for="password">Password:</label>
            <input type="password" id="password" class="private" name="password" placeholder="Enter your Password" required>
            <span style="font-size:10px" class="passworderror"></span>

            <label for="cpassword">Confirm Password:</label>
            <input type="password" id="cpassword" class="cprivate" name="cpassword" placeholder="Enter your Password again" required>
            <span style="font-size:10px" class="cpassworderror"></span>

            <label for="role">Select Role:</label>
            <select id="role" name="role" onchange="checkRole()">
                <option value="" disabled selected>Select Role</option>
                <option value="1">Admin</option>
                <option value="2">Client</option>
            </select>

            <span style="font-size:10px; color:red;" class="adminerror"></span>

            <br>
            <input id="button" type="submit" value="Sign Up">

            <h5>Already have an account!
                <a href="login" id="a">Login</a>
            </h5>

        </form>
    </div>
</body>

</html>
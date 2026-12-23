<!DOCTYPE html>
<html>

<head>
    <title>Signup Page</title>

    <style>
        #body {
            background-color: #eaf4f8;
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

        select {
            width: 99%;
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

        span {
            color: red;
        }
    </style>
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
                <a href="http://localhost:8080/login" id="a">Login</a>
            </h5>

        </form>
    </div>
</body>

</html>
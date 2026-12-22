
function signup() {

    let firstname = document.getElementById('name').value.trim();
    let lastname = document.getElementById('lname').value.trim();
    let email = document.getElementById('email').value.trim();
    let username = document.getElementById('uname').value.trim();
    let password = document.getElementById('password').value.trim();
    let cpassword = document.getElementById('cpassword').value.trim();
    let role = document.getElementById('role').value.trim();

    let fnameError = document.querySelector('.fnameerror');
    let lnameError = document.querySelector('.lnameerror');
    let mailError = document.querySelector('.mailerror');
    let unameError = document.querySelector('.unameerror');
    let passwordError = document.querySelector('.passworderror');
    let cPasswordError = document.querySelector('.cpassworderror');
    let roleError = document.querySelector('.adminerror');

    const nameRegex = /^[a-zA-Z]+$/;
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    let isValid = true;

    // First Name Validation
    if (firstname === "" || !nameRegex.test(firstname)) {
        fnameError.innerHTML = "Please enter valid first name";
        isValid = false;
    } else {
        fnameError.innerHTML = "";
    }

    // Last Name Validation
    if (lastname === "" || !nameRegex.test(lastname)) {
        lnameError.innerHTML = "Please enter valid last name";
        isValid = false;
    } else {
        lnameError.innerHTML = "";
    }

    // Email Validation
    if (email === "" || !emailRegex.test(email)) {
        mailError.innerHTML = "Please enter valid email";
        isValid = false;
    } else {
        mailError.innerHTML = "";
    }

    // Username Validation
    if (username === "") {
        unameError.innerHTML = "Please enter username";
        isValid = false;
    } else {
        unameError.innerHTML = "";
    }

    // Password Validation
    if (password === "") {
        passwordError.innerHTML = "Please enter password";
        isValid = false;
    } else {
        passwordError.innerHTML = "";
    }

    // Confirm Password Validation
    if (cpassword === "") {
        cPasswordError.innerHTML = "Please confirm your password";
        isValid = false;
    } else if (password !== cpassword) {
        cPasswordError.innerHTML = "Password and Confirm Password do not match";
        isValid = false;
    } else {
        cPasswordError.innerHTML = "";
    }

    // Role Validation
    if (role === "") {
        roleError.innerHTML = "Please select role";
        isValid = false;
    } else {
        roleError.innerHTML = "";
    }

    return isValid;
}


function signup() {

    let firstname = document.getElementById('name').value.trim();
    let lastname = document.getElementById('lname').value.trim();
    let email = document.getElementById('email').value.trim();
    let username = document.getElementById('uname').value.trim();
    let password = document.getElementById('password').value.trim();
    let cpassword = document.getElementById('cpassword').value.trim();

    let fnameError = document.querySelector('.fnameerror');
    let lnameError = document.querySelector('.lnameerror');
    let mailError = document.querySelector('.mailerror');
    let unameError = document.querySelector('.unameerror');
    let passwordError = document.querySelector('.passworderror');
    let cPasswordError = document.querySelector('.cpassworderror');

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


    return isValid;
}



function checkRole() {

    let role = document.getElementById('role').value;

    let roleerror = document.querySelector('.adminerror');

    if (role == '1') {

        roleerror.innerHTML = "Admin already exists! You cannot select Admin.";

        document.getElementById('role').value = '2';
    }
    else {
        roleerror.innerHTML = "";
    }
}


function login() {

    let name = document.getElementById('uname').value.trim();
    let password = document.getElementById('password').value;

    let unameError = document.querySelector('.unameerror');
    let passwordError = document.querySelector('.passworderror');

    let isValid = true;

    // Username validation
    if (name === "") {
        unameError.innerHTML = "Please enter username";
        isValid = false;
    } else {
        unameError.innerHTML = "";
    }

    // Password validation
    if (password === "") {
        passwordError.innerHTML = "Please enter password";
        isValid = false;
    } else {
        passwordError.innerHTML = "";
    }

    return isValid;
}
function addProductModal() {
    document.getElementById('addProductModal').style.display = 'block';
}

function closeProductModal() {
    document.getElementById('addProductModal').style.display = 'none';
}
function editProductModal(id) {
    document.getElementById('editProductModal').style.display = 'block';

    document.getElementById('edit_id').value = id;
}

function closeEditProductModal() {
    document.getElementById('editProductModal').style.display = 'none';
}
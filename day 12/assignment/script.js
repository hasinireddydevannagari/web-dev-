function validateLogin(){

    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    if(email === ""){
        document.getElementById("message").innerHTML =
        "Please enter your email";
    }

    else if(password === ""){
        document.getElementById("message").innerHTML =
        "Please enter your password";
    }

    else if(email === "admin@gmail.com" &&
            password === "123456"){
        document.getElementById("message").innerHTML =
        "Login Successful!";
    }

    else{
        document.getElementById("message").innerHTML =
        "Invalid Email or Password";
    }
}
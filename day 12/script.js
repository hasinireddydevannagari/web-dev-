function validateForm(){

    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    if(name === ""){
        document.getElementById("message").innerHTML =
        "Please enter your name";
    }

    else if(email === ""){
        document.getElementById("message").innerHTML =
        "Please enter your email";
    }

    else if(password.length < 6){
        document.getElementById("message").innerHTML =
        "Password must be at least 6 characters";
    }

    else{
        document.getElementById("message").innerHTML =
        "Registration Successful!";
    }
}
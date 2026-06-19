function checkEligibility(){

    let age = Number(document.getElementById("age").value);

    if(age >= 18){
        document.getElementById("result").innerHTML =
        "✅ You are eligible to vote.";
    }
    else{
        document.getElementById("result").innerHTML =
        "❌ You are not eligible to vote.";
    }

}
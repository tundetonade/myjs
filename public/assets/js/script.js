
//change content with button
function change() {
    document.getElementById("change_div").innerHTML= "Good morning, I wish you a very pleasant day. Hope you have set your plans for the day?";
}
function change2() {
    document.getElementById("change_div").innerHTML= "Good afternoon. Hope your day is going on well?  Hope you are rounding up with your daily tasks?";
}
function change3() {
    document.getElementById("change_div").innerHTML= "Good evening. It is time to account for how you spent your day. Hope you enjoy your day?";
}
//DISPLAY OR HIDE CONTENT
function toggleHidden() {
    let div = document.getElementById('hidden_div');
    if (div.style.display === 'none') {
        div.style.display = 'block';
        div.innerHTML = new Date().toString();
    } else {
        div.style.display = 'none';
    }
}
// ALERT MESSAGE WHEN PAGE IS LOADED
function reloaded() {
    window.alert("WELCOME TO TUNDE OGUNTONADE'S PAGE. ");
 window.alert('I have programmed my app to greet you first whenever you visit');
} 

//CHANGE ATTRIBUTE
function change_attr() {
   let attr = document.getElementById("change_attribute");
   attr.style.backgroundColor="black";
   attr.style.color="white";
   attr.style.fontSize="25px";
}
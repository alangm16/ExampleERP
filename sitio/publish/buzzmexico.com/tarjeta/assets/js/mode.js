const logo = document.getElementById("logo-head");
const logo2 = document.getElementById("logo-responsive");
const btnSwitch = document.getElementById("switch");
btnSwitch.addEventListener("click", () => {
    document.body.classList.toggle("dark");
    btnSwitch.classList.toggle("active-switch");
    if (document.body.classList.contains("dark")) {
        localStorage.setItem("dark-mode", "true");
        logo.src = "../tarjeta/assets/img/logo-buzz-sm-2.png";
        logo2.src="../tarjeta/assets/img/LogoNegro-2.png";
                    
        } else {
            localStorage.setItem("dark-mode", "false");
            logo.src = "../tarjeta/assets/img/logo-buzz-sm.png";
            logo2.src="../tarjeta/assets/img/LogoNegro.png";
       
            }
});

if (localStorage.getItem("dark-mode") == "true") {
    document.body.classList.add("dark");
    btnSwitch.classList.add("active-switch");
    logo.src = "../tarjeta/assets/img/logo-buzz-sm-2.png";
    logo2.src="../tarjeta/assets/img/LogoNegro.png";
    
} 
else {
    document.body.classList.remove("dark");
    btnSwitch.classList.remove("active-switch");
    logo.src = "../tarjeta/assets/img/logo-buzz-sm.png";
    logo2.src="../tarjeta/assets/img/LogoNegro.png";

}
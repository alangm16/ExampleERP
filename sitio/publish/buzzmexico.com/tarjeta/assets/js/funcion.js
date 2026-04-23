var variab;
var menu;
function declare() {
  variab = document.querySelector(".menus_resp");
  menu = document.querySelector(".menu");
}
const main = document.querySelector("main");
declare();

function events() {
  menu.addEventListener("click", () => {
    variab.classList.toggle("active");
  });
}

events();
let men = document.querySelector("#menu-btn");
let userBnt = document.querySelector("#user-btn");

men.addEventListener("click", function () {
  let nav = document.querySelector(".navbar");
  nav.classList.toggle("active");
});

userBnt.addEventListener("click", function () {
  let userBox = document.querySelector(".user-box");
  userBox.classList.toggle("active");
});

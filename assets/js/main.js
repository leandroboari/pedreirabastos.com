// Mobile Menu
const navbar = document.querySelector(".navbar")
document.querySelector(".mobile-menu-button").addEventListener("click", (event) => {
	if(navbar.classList.contains("open-menu")) navbar.classList.remove("open-menu")
	else navbar.classList.add("open-menu")
})
document.querySelectorAll(".menu a").forEach(item => {
	item.addEventListener("click", () => {
		navbar.classList.remove("open-menu")
	})
})

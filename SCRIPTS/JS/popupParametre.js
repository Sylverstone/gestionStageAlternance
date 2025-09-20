const MDP = document.getElementById("MDP");
const openMDP = document.getElementById("openMDP");
const closeMDP = document.querySelector(".close-MDP");

openMDP.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("clic");
    MDP.style.display = "flex";
});

closeMDP.addEventListener("click", () => {
    MDP.style.display = "none";
});

window.addEventListener("click", (e) => {
    if (e.target === MDP) {
        MDP.style.display = "none";
    }
});  



const Email = document.getElementById("Email");
const openEmail = document.getElementById("openEmail");
const closeEmail = document.querySelector(".close-Email");

openEmail.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("clic");
    Email.style.display = "flex";
});

closeEmail.addEventListener("click", () => {
    Email.style.display = "none";
});

window.addEventListener("click", (e) => {
    if (e.target === Email) {
        Email.style.display = "none";
    }
});  
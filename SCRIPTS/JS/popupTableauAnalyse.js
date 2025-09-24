const BUT2 = document.getElementById("BUT2");
const BUT3 = document.getElementById("BUT3");
const openBUT2 = document.getElementById("openBUT2");

openBUT2.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("clic");
    BUT2.style.display = "flex";
    BUT3.style.display = "none";
});


window.addEventListener("click", (e) => {
    if (e.target === BUT2) {
        BUT2.style.display = "none";
    }
});  



const openBUT3 = document.getElementById("openBUT3");

openBUT3.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("clic");
    BUT3.style.display = "flex";
    BUT2.style.display = "none";
});


window.addEventListener("click", (e) => {
    if (e.target === BUT3) {
        BUT3.style.display = "none";
    }
});  















const ProfBUT2 = document.getElementById("ProfBUT2");
const PromoBUT2 = document.getElementById("PromoBUT2");
const StageBUT2 = document.getElementById("StageBUT2");
const openProfBUT2 = document.getElementById("openProfBUT2");

openProfBUT2.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("clic");
    ProfBUT2.style.display = "flex";
    PromoBUT2.style.display = "none";
    StageBUT2.style.display = "none";
    StageBUT3.style.display = "none";
    PromoBUT3.style.display = "none";
    ProfBUT3.style.display = "none";
});


window.addEventListener("click", (e) => {
    if (e.target === ProfBUT2) {
        ProfBUT2.style.display = "none";
    }
});  




const openPromoBUT2 = document.getElementById("openPromoBUT2");

openPromoBUT2.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("clic");
    PromoBUT2.style.display = "flex";
    StageBUT2.style.display = "none";
    ProfBUT2.style.display = "none";
    StageBUT3.style.display = "none";
    PromoBUT3.style.display = "none";
    ProfBUT3.style.display = "none";
});


window.addEventListener("click", (e) => {
    if (e.target === PromoBUT2) {
        PromoBUT2.style.display = "none";
    }
});  




const openStageBUT2 = document.getElementById("openStageBUT2");

openStageBUT2.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("clic");
    StageBUT2.style.display = "flex";
    ProfBUT2.style.display = "none";
    PromoBUT2.style.display = "none";
    StageBUT3.style.display = "none";
    PromoBUT3.style.display = "none";
    ProfBUT3.style.display = "none";
});


window.addEventListener("click", (e) => {
    if (e.target === StageBUT2) {
        StageBUT2.style.display = "none";
    }
});  















const ProfBUT3 = document.getElementById("ProfBUT3");
const StageBUT3 = document.getElementById("StageBUT3");
const PromoBUT3 = document.getElementById("PromoBUT3");
const openProfBUT3 = document.getElementById("openProfBUT3");

openProfBUT3.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("clic");
    ProfBUT3.style.display = "flex";
    StageBUT3.style.display = "none";
    PromoBUT3.style.display = "none";
    PromoBUT2.style.display = "none";
    StageBUT2.style.display = "none";
    ProfBUT2.style.display = "none";
});


window.addEventListener("click", (e) => {
    if (e.target === ProfBUT3) {
        ProfBUT3.style.display = "none";
    }
});  




const openPromoBUT3 = document.getElementById("openPromoBUT3");

openPromoBUT3.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("clic");
    PromoBUT3.style.display = "flex";
    StageBUT3.style.display = "none";
    ProfBUT3.style.display = "none";
    PromoBUT2.style.display = "none";
    StageBUT2.style.display = "none";
    ProfBUT2.style.display = "none";
});


window.addEventListener("click", (e) => {
    if (e.target === PromoBUT3) {
        PromoBUT3.style.display = "none";
    }
});  




const openStageBUT3 = document.getElementById("openStageBUT3");

openStageBUT3.addEventListener("click", (e) => {
    e.preventDefault();
    console.log("clic");
    StageBUT3.style.display = "flex";
    PromoBUT3.style.display = "none";
    ProfBUT3.style.display = "none";
    PromoBUT2.style.display = "none";
    StageBUT2.style.display = "none";
    ProfBUT2.style.display = "none";
});

window.addEventListener("click", (e) => {
    if (e.target === StageBUT3) {
        StageBUT3.style.display = "none";
    }
});  
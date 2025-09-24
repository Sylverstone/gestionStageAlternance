(() => {
    const formContainer = document.querySelector("#form");
    if(!(formContainer instanceof HTMLElement))
        return;

    const img = document.querySelector("thead img");
    if(!(img instanceof HTMLImageElement))
        return;

    const filterform = document.querySelector("form");
    if(!(filterform instanceof HTMLFormElement))
        return;

    img.onclick = () => {
        formContainer.style.display = "grid";
    }

    window.addEventListener("click", (e) => {
        if(e.target === formContainer)
            formContainer.style.display = "none";
    })

})();
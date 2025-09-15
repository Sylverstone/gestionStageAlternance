/** 
 * @param {HTMLButtonElement} button
*/
function toggleButton(button)
{
    const img = button.querySelector("img");
    if(!(img instanceof HTMLImageElement))
        return;

    const passwordInput = document.querySelector("#password");
    if(!(passwordInput instanceof HTMLInputElement))
        return;

    if(img.getAttribute("src") === "VIEWS/Images/closedEye.png")
    {
        passwordInput.type = "text";

        //Set les attribut de l'img
        img.setAttribute("src","VIEWS/Images/openEye.png");
        img.setAttribute("alt","Oeil ouvert");
        img.setAttribute("id","openEye");
    }
    else
    {
        passwordInput.type = "password";
        img.setAttribute("src","VIEWS/Images/closedEye.png");
        img.setAttribute("alt","Oeil fermé");
        img.setAttribute("id","closedEye");
    }
}
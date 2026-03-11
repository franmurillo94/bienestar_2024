"use strict"
console.log("hola");
let arrows = document.querySelectorAll(".servicios_arrow");

arrows.forEach(arrow => {
    arrow.addEventListener('click', ()=>{
        
        arrow.classList.toggle("clicked_arrow");
        let items = arrow.closest("li").querySelectorAll("p");
        items.forEach(item => {
            item.classList.toggle("clicked_p");
        })
    })
})

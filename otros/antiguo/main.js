"use strict"

let hero_slider = document.getElementById('hero_slider');
let slider_btns = document.querySelectorAll('input[name="slider"]');

slider_btns.forEach(btn => {
    btn.addEventListener('click',()=>{change_slider(btn.value);});
});

let timer = setTimeout(()=>change_slider("medicina_familiar"),3000);

function change_slider(value){
    change_slider_btn(value);
    switch(value){
        case "medicina_laboral": {hero_slider.style.left = '0';} break;
        case "medicina_familiar": {hero_slider.style.left = '-100%';} break;
        case "psicologia": {hero_slider.style.left = '-200%';} break;
        case "nutricion": {hero_slider.style.left = '-300%';} break;
        default: console.log("hello!");
    }
    let next;
    switch(value){
        case "medicina_laboral": {next = "medicina_familiar"} break;
        case "medicina_familiar": {next = "psicologia"} break;
        case "psicologia": {next = "nutricion"} break;
        case "nutricion": {next = "medicina_laboral"} break;
        default: console.log("hello!");
    }
    clearTimeout(timer);
    timer = setTimeout(()=>change_slider(next),3000);
}

function change_slider_btn(value){
    for (let i = 0; i < slider_btns.length; i++) {
            if(slider_btns[i].value===value){
                slider_btns[i].checked = true;
            }
        
    }
}
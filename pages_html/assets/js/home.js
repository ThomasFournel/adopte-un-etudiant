const create = document.getElementById('create')
const connect = document.getElementById('connect')
const inscription = document.getElementById('inscription')
const connexion = document.getElementById('connexion')
const go = document.getElementById('go')
const forms = document.getElementById('forms')
const return__connexion = document.getElementById('return__connexion')
const new__mdp = document.getElementById('new__mdp')
const mdp = document.getElementById('mdp')


let decalage = connexion.parentElement.clientWidth - connexion.offsetWidth + 2;

create.addEventListener('click', function(){
    inscription.classList.remove("hidden")
    connexion.classList.add("hidden")
    if (window.matchMedia("(min-width: 700px)").matches){
        inscription.animate([
            {transform : 'translateX(0px)'},
            {transform: `translateX(${decalage}px)` }
        ], {
            duration: 1000,
            fill: 'forwards',
            iterations: 1
        })
    }
})

connect.addEventListener('click', function(){
    inscription.classList.add("hidden")
    connexion.classList.remove("hidden")
    if (window.matchMedia("(min-width: 700px)").matches){
        connexion.animate([
            {transform: `translateX(${decalage}px)` },
            {transform : 'translateX(0px)'},
        ], {
            duration: 1000,
            fill: 'forwards',
            iterations: 1
        })
    }
})

new__mdp.addEventListener('click', function(){
    mdp.classList.remove("hidden")
    connexion.classList.add("hidden")
    if (window.matchMedia("(min-width: 700px)").matches){
        mdp.animate([
            {transform : 'translateX(0px)'},
            {transform: `translateX(${decalage}px)` }
        ], {
            duration: 1000,
            fill: 'forwards',
            iterations: 1
        })
    }
})

return__connexion.addEventListener('click', function(){
    mdp.classList.add("hidden")
    connexion.classList.remove("hidden")
    if (window.matchMedia("(min-width: 700px)").matches){
        connexion.animate([
            {transform: `translateX(${decalage}px)` },
            {transform : 'translateX(0px)'},
        ], {
            duration: 1000,
            fill: 'forwards',
            iterations: 1
        })
    }
})
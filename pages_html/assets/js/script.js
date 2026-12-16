const navBurger = document.getElementById('navBurger')
const nav = document.getElementById('nav')

navBurger.addEventListener('click', function(){
    if (navBurger.name == 'menu-outline'){
        navBurger.name = 'close-outline'
        nav.removeAttribute('hidden')
    }
    else{
        navBurger.name = 'menu-outline'
        nav.setAttribute('hidden', false)
    }
})
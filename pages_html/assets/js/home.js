const create = document.getElementById('create')
const connect = document.getElementById('connect')
const inscription = document.getElementById('inscription')
const connexion = document.getElementById('connexion')
const go = document.getElementById('go')

create.addEventListener('click', function(){
    inscription.classList.remove("hidden")
    connexion.classList.add("hidden")
})

connect.addEventListener('click', function(){
    inscription.classList.add("hidden")
    connexion.classList.remove("hidden")
})

go.addEventListener('click', function(){
    document.location.href = 'swipPage.html'
})
var menuitem = document.querySelectorAll('.item-menu')

function selectlink(){
    menuitem.forEach((item)=>
        item.classList.remove('ativo')
    )
    this.classList.add('ativo')
}


menuitem.forEach((item)=>
    item.addEventListener('click',selectlink)
)

var btnexp = document.querySelector('#btn-exp')
var menuside = document.querySelector('.menu-lateral')

btnexp.addEventListener('click', function(){
    menuside.classList.toggle('expandir')
})
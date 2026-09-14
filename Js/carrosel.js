
document.getElementById('radio1').checked = true
let cont = 1
setInterval(() => {
    proximadiv()
}, 5000)

function proximadiv(){
    cont ++

    if (cont > 3) {
        cont =1
    }

    document.getElementById('radio'+cont).checked = true

}

function mudarSlide(direcao) {
    cont += direcao

    if (cont > 3) cont = 1
    if (cont < 1) cont = 3

    document.getElementById('radio' + cont).checked = true
}
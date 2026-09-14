let campoCPF = document.querySelector(".CPF");

if (campoCPF) {
    campoCPF.addEventListener("keypress", formatarcpf);
}

function formatarcpf() {
    let tamanhoCampocpf = campoCPF.value.length;

    if (tamanhoCampocpf == 3 || tamanhoCampocpf == 7){
        campoCPF.value += ".";
    }
    if (tamanhoCampocpf == 11){
        campoCPF.value += "-";
    }
}

let CampoCEP = document.querySelector(".CEP");

if (CampoCEP) {
    CampoCEP.addEventListener("keypress", formatarcep);
}
function formatarcep(){
    let tamanhoCampocep = CampoCEP.value.length;

    if (tamanhoCampocep == 5){
        CampoCEP.value += "-";
    }
}

const CampoEmail = document.querySelector("#emailInput");
const resultmessage = document.querySelector("#resultMessage");
const emailForm= document.querySelector("#emailForm");

if (emailForm) {
    emailForm.addEventListener("submit", function (event) {
        event.preventDefault();

        const email = CampoEmail.value;
        const isValid = validateEmail(email);

        if (isValid) {
            resultmessage.textContent = "E-mail válido!";
            resultmessage.style.color = "green";
            emailForm.submit();
        } else {
            resultmessage.textContent = "E-mail inválido!";
            resultmessage.style.color = "red";
        }
    });
}

const validateEmail = (email) => {
    const regex = /^[^\s]+@[^\s]+\.[^\s]+$/
    return regex.test(email);
}
const header = document.querySelector("header");

 window.addEventListener("DOMContentLoaded", () => {

    header.style.transform = "translateY(0%)";
    let scroll_agora = window.scrollY

    if (scroll_agora > 250) {
        header.style.backgroundColor = "#000653";
    }else{
        header.style.backgroundColor = "#ffffff00"
    }
});

let scroll_cima = 0; 

window.addEventListener("scroll", () => {
    let scroll_agora = window.scrollY

    if (scroll_agora > 250) {
        header.style.backgroundColor = "#060c63";
    }else{
        header.style.backgroundColor = "#ffffff00"
    }

    if (scroll_agora > scroll_cima && scroll_agora > 100) {
    header.style.transform = "translateY(-100%)";
  } else {
    header.style.transform = "translateY(0)";
  }

  
  scroll_cima = scroll_agora <= 0 ? 0 : scroll_agora;

    
});


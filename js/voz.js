document.addEventListener("DOMContentLoaded", function(){

const btnMic = document.getElementById("btnMic");
const tituloInput = document.getElementById("taskTitle");
const descripcionInput = document.getElementById("taskDescription");
const fechaInput = document.getElementById("taskDate");
const prioridadInput = document.getElementById("taskPriority");

const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

if(!btnMic) return;

const recognition = new SpeechRecognition();
recognition.lang = "es-ES";

btnMic.addEventListener("click", function(){
recognition.start();
});

recognition.onresult = function(event){

let texto = event.results[0][0].transcript.toLowerCase();


// DESCRIPCIÓN
if(texto.includes("descripción")){

let partes = texto.split("descripción");

tituloInput.value = partes[0].trim();
descripcionInput.value = partes[1].trim();

}else{

tituloInput.value = texto;

}


// PRIORIDAD
if(texto.includes("alta")){
prioridadInput.value = "alta";
}

if(texto.includes("media")){
prioridadInput.value = "media";
}

if(texto.includes("baja")){
prioridadInput.value = "baja";
}


// FECHA

let hoy = new Date();

if(texto.includes("mañana")){

hoy.setDate(hoy.getDate() + 1);

}

let fecha = hoy.toISOString().split("T")[0];

if(texto.includes("mañana")){
fechaInput.value = fecha;
}

};

});
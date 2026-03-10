const modal = document.getElementById("transactionModal");

function openModal(){
modal.style.display="flex";
}

function closeModal(){
modal.style.display="none";
}

/* close if click outside */

window.onclick=function(e){
if(e.target===modal){
modal.style.display="none";
}
};

/* ESC key close */

document.addEventListener("keydown",function(e){

if(e.key==="Escape"){
modal.style.display="none";
}

});

function confirmDeleteWallet(){
return confirm("Are you sure you want to delete this wallet? All transactions inside it will also be removed.");
}


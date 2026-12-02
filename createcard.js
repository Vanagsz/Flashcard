function openForm() {
  document.getElementById("myForm").style.display = "block";
}

function closeForm() {
  document.getElementById("myForm").style.display = "none";
}
function generateCards(){
    if(x>=1 && x<=50){
    x = document.getElementById('amount').value;
    x = Number(x);
    }
    else{
        return;
    }
}
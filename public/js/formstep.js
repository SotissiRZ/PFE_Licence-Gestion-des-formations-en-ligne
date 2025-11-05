
const pages=document.querySelectorAll('.page');
const steps =document.querySelectorAll('.steps');
const nextBtn = document.querySelectorAll(".next");
const prevBtn = document.querySelectorAll(".prev");
const submitBtn = document.querySelector(".submit");
const bullets = document.querySelectorAll(".step .bullet");
const form = document.querySelector("form");
const nbPages=pages.length;



function isValid(e) { 
   let validinput=true ;
   const inputs=e.parentElement.parentElement.querySelectorAll('input');
  inputs.forEach((input)=>{
    if(!input.checkValidity()){
      validinput=false;
      input.classList.add('invalid');
    }
    else{
      input.classList.remove('invalid');
    }
  });
  return validinput;
}


nextBtn.forEach((button, index) => {
  button.addEventListener("click", function(e) {
    e.preventDefault();
    currentPage =index + 1;
    //console.log(index);
    if(isValid(this)){
      var transformValue = `TranslateX(${currentPage * (-100 / nbPages)}%)`;
      form.style.transform = transformValue;
      bullets[index].classList.add('active');
    }

  });
  
});

prevBtn.forEach((button, index) => {
  button.addEventListener("click", function(e) {
    e.preventDefault();
    currentPage =index + 1; 
     console.log(index);
    var transformValue = `TranslateX(${(currentPage - 1)*(-100 / nbPages)}%)`;
    form.style.transform = transformValue;
    bullets[currentPage - 1].classList.remove("active");
   
  });
});



submitBtn.addEventListener("click", function(e) {
  //e.preventDefault();
  if(isValid(this)){
    bullets[nbPages -1].classList.add('active'); 
   /* setTimeout(()=> {
    alert("Ajout du cours effectué avec succès !");
    location.reload();
  }, 1000);*/
}
});



    
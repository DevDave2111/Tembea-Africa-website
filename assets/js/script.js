/* ========================= */
/* HERO SLIDER */
/* ========================= */

const slides = document.querySelectorAll('.slide');

const dots = document.querySelectorAll('.dot');

let current = 0;


/* SHOW SLIDE */

function showSlide(index){

  slides.forEach(slide => {
    slide.classList.remove('active');
  });

  dots.forEach(dot => {
    dot.classList.remove('active');
  });

  slides[index].classList.add('active');

  dots[index].classList.add('active');

  current = index;
}


/* NEXT SLIDE */

function nextSlide(){

  current = (current + 1) % slides.length;

  showSlide(current);
}


/* AUTO SLIDE */

if(slides.length > 0){

  setInterval(nextSlide, 5000);

}


/* DOT CONTROLS */

dots.forEach((dot, index)=>{

  dot.addEventListener('click', ()=>{

    showSlide(index);

  });

});


/* ========================= */
/* PASSWORD STRENGTH CHECKER */
/* ========================= */

const password = document.getElementById("password");

const strengthMessage = document.getElementById("strengthMessage");


if(password){

  password.addEventListener("keyup", ()=>{

    const value = password.value;

    let strength = "Weak";

    let color = "red";


    /* STRONG */

    if(
      value.length >= 8 &&
      /[A-Z]/.test(value) &&
      /[0-9]/.test(value) &&
      /[!@#$%^&*]/.test(value)
    ){

      strength = "Strong";

      color = "#14b8a6";

    }

    /* MEDIUM */

    else if(value.length >= 6){

      strength = "Medium";

      color = "orange";
    }


    /* DISPLAY MESSAGE */

    strengthMessage.textContent =
    "Password Strength: " + strength;

    strengthMessage.style.color = color;

  });

}
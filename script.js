// var typed = new Typed(".typing",{
//     strings:["","Front-End Developer","Web Designer","Web Developer","Graphic Designer","C/C++ Programmer"],
//     typeSpeed:90,
//     BackSpeed:90,
//     loop:true
// })

const skills_array = [
    "Web Designer",
"Graphic Designer",    
   "C/C++ Programmer",
   "Python Programmer",
    "Full Stack Developer",
]

const writeTypingWordEffect = (text, word_ind, text_index)=>{
    
    if (text.length > text_index){
        const box = document.getElementById("box");
        box.innerHTML += text.charAt(text_index);
        setTimeout(() => {
            writeTypingWordEffect(text, word_ind, text_index + 1)
        }, 100);
    }

    else{
        clearFunc(text, text_index, word_ind);
    }
}


const clearFunc = (text, text_index, word_ind)=>{
    if (text_index >= 0){
        const box = document.getElementById('box');
        box.innerHTML = text.substring(0, text_index);
        setTimeout(() => {
            clearFunc(text, text_index - 1,word_ind);
        }, 50);
    }
    else{
        setTimeout(() => {
            if (skills_array.length == word_ind + 1){
                writeTypingWordEffect(skills_array[0], 0, 0);
            }
            else{
                writeTypingWordEffect(skills_array[word_ind + 1], word_ind + 1, 0);
            }
        }, 100);
    }
}
writeTypingWordEffect(skills_array[0], 0, 0);

//---------------------------------

const menuIcon = document.getElementById('menu-icon');
const navbar = document.querySelector('.navbar');

menuIcon.addEventListener('click', () => {
    navbar.classList.toggle('active');
});

// --------------------------------------------------------------------------------------------------------------------------------------------------------------------

$(document).ready(function(){

    $(".heading, .home-about-text h4").waypoint(function(){
        $(".heading, .home-about-text h4").addClass(
            "animate__animated animate__bounceIn"
        )
    }, {offset: "70%"})
    $(".about-box").waypoint(function(){
        $(".about-box").addClass(
            "animate__animated animate__zoomIn"
        )
    }, {offset: "100%"})
    $(".service-container").waypoint(function(){
        $(".service-container").addClass(
            "animate__animated animate__zoomIn"
        )
    }, {offset: "100%"})
    $(".box-1").waypoint(function(){
        $(".box-1").addClass(
            "animate__animated animate__zoomIn"
        )
    }, {offset: "100%"})
    $(".box-2").waypoint(function(){
        $(".box-2").addClass(
            "animate__animated animate__zoomIn"
        )
    }, {offset: "100%"})
    // $(".section-title").waypoint(function(){
    //     $(".section-title").addClass(
    //         "animate__animated animate__bounceIn"
    //     )
    // }, {offset: "50%"})
    $(".heading, .home-about-text h4").waypoint(function(){
        $(".heading, .home-about-text h4").addClass(
            "animate__animated animate__bounceIn"
        )
    }, {offset: "70%"})
    // $(".work-item").waypoint(function(){
    //     $(".work-item").addClass(
    //         "animate__animated animate__bounceIn"
    //     )
    // }, {offset: "30%"})




})






const arr = [
  {
image : "../image/website -img1.jpeg",
title : "Codesmasher",
desc : "This is a website about coding make with HTML, CSS, and JavaScript and bootstrap in which you can find tutorials, articles, and resources.",
skills : "html,css,Bootstrap,Php with database.",
live : "http://codesmasher.wuaze.com",
git : "https://github.com/sagarsarna/codesmasher",
},
  {
image : "../image/portfolio2.jpeg",
title : "Startup",
desc : "This is a SEO website make with HTML,CSS,Bootstrap and cakephp in which you can rank your website on google with our SEO techniques.",
skills : "html,css,js,bootstrap,jquery,cakephp",
live : "https://sagarsarna.github.io/Startup/",
git : "https://github.com/sagarsarna/startup",
},
  {
image : "../image/photo2.jpeg",
title : "The Ultimate Quiz",
desc : "This is a Quiz game  make with C language in which you can play quiz in different categories.like C/C++ and DSA, python. ",
skills : "C language",
live : "c project  quiz game.exe",
git : "https://github.com/sagarsarna/The-Ultimate-Quiz",
},
  {
image : "../image/portfoio1.jpeg",
title : "Klinik",
desc : "This is a hopital website make with HTML,CSS,Bootstrap in which you can book your appointment with experience doctor in different field online. who try to solve your problem with best way.",
skills : "html,css,js ,bootstrap, Use of Weather API",
live : "https://sagarsarna.github.io/Klinik/",
git : "https://github.com/sagarsarna/Klinik",
},
  {
image : "../image/image5.jpeg",
title : "Traveler",
desc : "This is a tour and travel website make with HTML,CSS,Bootstrap in which you can search for places to visit and book your tour.",
skills : "js,html,css,bootstrap,jquery.",
live : "https://sagarsarna.github.io/Traveler/",
git : "https://github.com/sagarsarna/Traveler",
},
  {
image : "../image/image4.jpeg",
title : "Goodfoods",
desc : "This is a food website make with HTML,CSS,Bootstrap in which user can see many food item of different state and order also. It is fresh and delicious in taste. ",
skills : "html,css,bootstrap",
live : "https://sagarsarna.github.io/Goodfoodz/",
git : "https://github.com/sagarsarna/goodfoodz",
},
]

let index = 0;
const handleCoursel = (i)=>{
  document.getElementById("heading").innerText = arr[i].title;
  document.getElementById("c-img").src = arr[i].image;
  document.getElementById("live").href = arr[i].live;
  document.getElementById("github").href = arr[i].git;
  document.getElementById("num").innerText =  `0${index + 1}`;

  document.getElementById("p-desc").innerText = arr[i].desc;
  document.getElementById("tech").innerText = arr[i].skills;


}


const handlePrev = ()=>{
  if (index <= 0){
    return;
  }
  index--;
  handleCoursel(index);
}


const handleNext = ()=>{
  if (index >= arr.length - 1){
    return;
  }
  index++;
  handleCoursel(index);

}




$(document).ready(function(){
  var mixer = mixitup('.root');
});

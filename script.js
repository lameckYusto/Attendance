var images = [
"Kampala-International-University-in-Tanzania-KIUT.jpeg",
"Health_Science_&_Allied_Science_Building.jpg"
];

var slide1 = document.createElement("div");
slide1.className = "bg-slide";

var slide2 = document.createElement("div");
slide2.className = "bg-slide";

document.body.appendChild(slide1);
document.body.appendChild(slide2);

slide1.style.backgroundImage = "url('" + images[0] + "')";
slide1.style.opacity = 1;
slide2.style.opacity = 0;

var current = slide1;
var next = slide2;
var n = 0;

setInterval(function(){

n = (n + 1) % images.length;

next.style.backgroundImage = "url('" + images[n] + "')";
next.style.opacity = 1;
current.style.opacity = 0;

var temp = current;
current = next;
next = temp;

}, 5000);

function confirmDelete(){
return confirm("Delete this record?");
}

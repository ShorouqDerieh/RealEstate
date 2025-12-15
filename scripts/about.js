const counters = document.querySelectorAll(".counters span");
const container = document.querySelector(".counters");
let started=false;
window.onscroll=function (){
    if(window.scrollY+600>=container.offsetTop){
        if(!started){
        counters.forEach((num)=>startcount(num));
    }
        started=true;
    }
}
function startcount(el){
    let goal=el.dataset.count;

    let count=setInterval(()=>{
        el.textContent++;
        if(el.textContent===goal){
            clearInterval(count);
        }
    },2000/goal);
}
function menu(){
    let vari=document.getElementById('icon').name;
    if(vari==='close-outline'){
       document.getElementById('icon').name='menu-outline'
    }
    else{
       document.getElementById('icon').name='close-outline';
    }
}

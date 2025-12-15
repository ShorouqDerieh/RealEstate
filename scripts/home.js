function sh(){
    let item=document.getElementById('search');
    let col=window.getComputedStyle(item).backgroundColor;
    if(col==='rgb(249, 110, 42)'){
        item.style.borderColor='#FBF8EF';
        item.style.backgroundColor='transparent';
    }
    else{
        item.style.borderColor='rgba(0,0,0,0)';
        item.style.backgroundColor='#F96E2A'
    }
}
function appear(){
    event.preventDefault();
    let show=document.getElementsByClassName('selgroup');
    if(show.item(0).style.display==='none') {
        show.item(0).style.display = 'flex';
        if(!window.matchMedia('(max-width: 768px)').matches){
            show.item(0).style.flexDirection='row';
            show.item(0).style.justifyContent='center';
        }
        else{
            show.item(0).style.flexDirection='column';
            show.item(0).style.justifyContent='flex-start';
        }
    }
    else{
        show.item(0).style.display = 'none';
    }
}
function pictu(){
    document.getElementsByClassName('client')[0].style.backgroundColor='#F96E2A';
    document.getElementsByClassName('client')[0].style.transitionDuration='0s';
}

function client(but){
    if(but===document.getElementsByClassName('client')[0]){
    but.style.backgroundColor='#F96E2A';
        document.getElementsByClassName('client')[1].style.backgroundColor='#808080';
        document.getElementsByClassName('client')[2].style.backgroundColor='#808080';
    }
    else if(but===document.getElementsByClassName('client')[1]){
        but.style.backgroundColor='#F96E2A';
        document.getElementsByClassName('client')[2].style.backgroundColor='#808080';
        document.getElementsByClassName('client')[0].style.backgroundColor='#808080';
    }
    else if(but===document.getElementsByClassName('client')[2]){
        but.style.backgroundColor='#F96E2A';
        document.getElementsByClassName('client')[0].style.backgroundColor='#808080';
        document.getElementsByClassName('client')[1].style.backgroundColor='#808080';
    }
}
let images=['images/img1.jpg','images/back3.jpg','images/home.jpg'];
let sentences=["Find your dream home today<br> where comfort meets style,<br>and every address becomes a<br> story worth living!",
"Making your home buying<br> experience seamless and<br> stress-free","Your journey to a new home <br>starts here let us guide you<br> every step of the way"];
let back=document.querySelector('.back');
let sentence=document.querySelector('.sentence');
let current=0;
function changebt(){
    back.style.background=`linear-gradient(rgba(249, 110, 42, 0.5), rgba(249, 110, 42, 0.5)), url(${images[current]}) no-repeat center center`;
    back.style.backgroundSize='cover';
    sentence.innerHTML=`<q>${sentences[current]}</q>`;
    sentence.style.opacity='1';
    current=(current+1)%images.length;
}
setInterval(changebt,3000);
changebt();



window.onscroll = function(){

    const btn =
        document.getElementById('topBtn');

    if(document.documentElement.scrollTop > 100){

        btn.style.display="block";

    } else {

        btn.style.display="none";

    }
};

document.getElementById('topBtn')
.addEventListener('click', function(){

    window.scrollTo({
        top:0,
        behavior:'smooth'
    });

});
// Floating Particles
const canvas = document.getElementById("particles");
const ctx = canvas.getContext("2d");
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;
const particles = [];
for(let i=0;i<100;i++){
    particles.push({x:Math.random()*canvas.width,y:Math.random()*canvas.height,r:Math.random()*3+1,dx:(Math.random()-0.5)*1.5,dy:(Math.random()-0.5)*1.5});
}
function animateParticles(){
    ctx.clearRect(0,0,canvas.width,canvas.height);
    particles.forEach(p=>{
        ctx.beginPath();
        ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
        ctx.fillStyle="rgba(0,255,204,0.7)";
        ctx.fill();
        p.x+=p.dx; p.y+=p.dy;
        if(p.x<0||p.x>canvas.width)p.dx*=-1;
        if(p.y<0||p.y>canvas.height)p.dy*=-1;
    });
    requestAnimationFrame(animateParticles);
}
animateParticles();

// Animated Counters
document.querySelectorAll('.count').forEach(el=>{
    let count = +el.getAttribute('data-count');
    let current = 0;
    let increment = count/100;
    let interval = setInterval(()=>{
        current += increment;
        if(current>=count){el.innerText=count; clearInterval(interval);}
        else el.innerText=Math.floor(current);
    },15);
});

// Chart.js Analytics
const ctxUsers = document.getElementById('usersChart').getContext('2d');
const usersChart = new Chart(ctxUsers,{
    type:'line',
    data:{
        labels:['Jan','Feb','Mar','Apr','May','Jun'],
        datasets:[{label:'Users',data:[12,19,10,15,25,20],borderColor:'#00ffcc',backgroundColor:'rgba(0,255,204,0.2)',tension:0.3}]
    },
    options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
});

const ctxProducts = document.getElementById('productsChart').getContext('2d');
const productsChart = new Chart(ctxProducts,{
    type:'doughnut',
    data:{
        labels:['Electronics','Clothes','Books','Other'],
        datasets:[{data:[12,19,7,5],backgroundColor:['#667eea','#764ba2','#f7797d','#ffcc70'] }]
    },
    options:{responsive:true,plugins:{legend:{position:'bottom'}}}
});
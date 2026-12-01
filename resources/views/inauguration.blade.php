
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">

<title>Grand Inauguration — {{ $siteName }}</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ==========================================
   GLOBAL
========================================== */

*,
*::before,
*::after{
    box-sizing:border-box;
    margin:0;
    padding:0;
}

:root{
    --gold:#f5d477;
    --gold-light:#fff1bd;
    --gold-dark:#a87820;
}

html,body{
    width:100%;
    min-height:100%;
    overflow-x:hidden;
}

body{
    min-height:100vh;
    background:#10031d;
    color:#fff;
    font-family:'Inter',sans-serif;
}

/* ==========================================
   BACKGROUND IMAGE
========================================== */

.ambient{
    position:fixed;
    inset:0;
    z-index:0;
    pointer-events:none;

    background:
        linear-gradient(
            rgba(8,0,18,.12),
            rgba(8,0,18,.12)
        ),
        url("{{ asset('inauguration-bg.png') }}");

    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
}

/* ==========================================
   STARS
========================================== */

#stars{
    position:fixed;
    inset:0;
    z-index:1;
    pointer-events:none;
    overflow:hidden;
}

.star{
    position:absolute;
    border-radius:50%;
    background:#fff4d0;
    box-shadow:0 0 6px rgba(255,220,140,.7);
    animation:twinkle var(--duration) ease-in-out infinite;
}

@keyframes twinkle{
    0%,100%{
        opacity:.15;
        transform:scale(.8);
    }
    50%{
        opacity:.9;
        transform:scale(1.5);
    }
}

/* ==========================================
   MAIN PAGE
========================================== */

.page{
    position:relative;
    z-index:2;

    min-height:100vh;
    width:100%;

    display:flex;
    flex-direction:column;
    align-items:center;

    padding:22px 3vw 25px;
}

/* ==========================================
   HEADER
========================================== */

.header{
    width:100%;
    text-align:center;
    margin-bottom:15px;
}

.eyebrow{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:16px;

    color:var(--gold);
    font-size:clamp(11px,1vw,17px);
    font-weight:700;
    letter-spacing:.35em;
    text-transform:uppercase;

    margin-bottom:10px;
}

.eyebrow:before,
.eyebrow:after{
    content:'';
    width:65px;
    height:1px;
    background:linear-gradient(
        90deg,
        transparent,
        var(--gold)
    );
}

.eyebrow:after{
    transform:rotate(180deg);
}

.site-title{
    font-family:'Cinzel',serif;
    font-weight:900;

    font-size:clamp(27px,3.5vw,58px);
    line-height:1.15;
    letter-spacing:.035em;

    background:linear-gradient(
        90deg,
        #c58c30,
        #fff3c2,
        #e7b94d,
        #fff4d0,
        #c58c30
    );

    background-size:200% auto;

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    background-clip:text;

    animation:goldShine 5s linear infinite;
}

@keyframes goldShine{
    to{
        background-position:200% center;
    }
}

.subtitle{
    margin-top:8px;

    font-size:clamp(10px,1vw,15px);
    letter-spacing:.24em;
    text-transform:uppercase;

    color:rgba(255,233,190,.85);
}

/* ==========================================
   INAUGURATION POSTER
========================================== */

.poster-stage{
    position:relative;

    width:100%;
    max-width:1900px;

    height:clamp(350px,67vh,1050px);

    margin:12px auto 18px;
    padding:5px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:15px;

    background:linear-gradient(
        135deg,
        #a76c1d,
        #ffe6a0,
        #956018,
        #f5d27b,
        #a76c1d
    );

    box-shadow:
        0 0 25px rgba(244,190,75,.3),
        0 0 60px rgba(244,190,75,.15);

    overflow:hidden;
}

.poster-inner{
    position:relative;

    width:100%;
    height:100%;

    overflow:hidden;
    border-radius:11px;

    background:#10051d;
}

/* Blurred image fills empty sides */

.poster-backdrop{
    position:absolute;
    inset:-30px;

    background-position:center;
    background-size:cover;

    filter:blur(25px) brightness(.48);
    transform:scale(1.15);
}

/* Original image - never crop guest details */

.poster-image{
    position:relative;
    z-index:2;

    display:block;

    width:100%;
    height:100%;

    object-fit:contain;
    object-position:center;
}

/* No image fallback */

.no-poster{
    height:100%;

    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;

    gap:20px;
    color:var(--gold);
}

.no-poster i{
    font-size:clamp(50px,7vw,100px);
}

.no-poster p{
    font-size:clamp(14px,2vw,24px);
}

/* ==========================================
   MESSAGE
========================================== */

.message{
    width:100%;
    max-width:950px;

    text-align:center;
    padding:0 15px;
}

.message p{
    color:rgba(255,255,255,.9);

    font-size:clamp(12px,1.25vw,19px);
    line-height:1.8;

    text-shadow:0 2px 8px #10031d;
}

.values{
    margin-top:10px;

    color:var(--gold-light);

    font-family:'Cinzel',serif;
    font-size:clamp(11px,1.2vw,17px);

    letter-spacing:.2em;
    text-shadow:0 2px 8px #10031d;
}

/* ==========================================
   UNLOCK BUTTON
========================================== */

.unlock-area{
    text-align:center;
    margin-top:20px;
}

.unlock-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:14px;

    padding:16px 55px;
    min-width:290px;

    border-radius:60px;
    border:2px solid #ffe6a0;

    background:linear-gradient(
        135deg,
        #78350f,
        #b7791f,
        #d69e32
    );

    color:#fff;

    font-size:clamp(14px,1.4vw,21px);
    font-weight:800;
    letter-spacing:.09em;

    cursor:pointer;

    box-shadow:0 0 25px rgba(245,190,70,.4);

    transition:all .3s;
    animation:buttonPulse 2s infinite;
}

.unlock-btn:hover{
    transform:translateY(-3px) scale(1.04);
    box-shadow:0 0 40px rgba(255,204,90,.7);
}

.unlock-btn:disabled{
    opacity:.7;
    cursor:wait;
    animation:none;
}

@keyframes buttonPulse{
    0%,100%{
        box-shadow:0 0 15px rgba(245,190,70,.25);
    }
    50%{
        box-shadow:0 0 35px rgba(245,190,70,.65);
    }
}

.admin-label{
    color:rgba(255,255,255,.65);

    font-size:10px;
    margin-top:10px;

    letter-spacing:.18em;
    text-transform:uppercase;
}

/* ==========================================
   FOOTER
========================================== */

.footer{
    margin-top:auto;
    padding-top:20px;

    color:rgba(255,255,255,.65);

    font-size:10px;
    letter-spacing:.15em;
    text-align:center;
}

/* ==========================================
   CELEBRATION OVERLAY
   BOTTOM POSITION - DOES NOT COVER POSTER
========================================== */

.celebrate{
    display:none;

    position:fixed;
    inset:0;
    z-index:100;

    align-items:flex-end;
    justify-content:center;

    padding:20px 20px 25px;

    background:transparent;
    backdrop-filter:none;

    pointer-events:none;
}

.celebrate.show{
    display:flex;
}

/* Bottom celebration card */

.celebrate-card{
    position:relative;
    z-index:3;

    width:min(900px,95vw);

    padding:15px 28px;

    border-radius:20px;

    border:1.5px solid rgba(255,220,130,.85);

    background:rgba(25,5,47,.96);

    box-shadow:
        0 0 25px rgba(255,193,75,.25),
        0 5px 35px rgba(0,0,0,.4);

    display:grid;

    grid-template-columns:70px 1fr 150px;

    align-items:center;
    gap:20px;

    animation:bottomSlide .6s ease-out;
}

@keyframes bottomSlide{
    from{
        opacity:0;
        transform:translateY(80px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* Success icon */

.success-icon{
    width:65px;
    height:65px;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    margin:0;

    color:#fff;
    font-size:27px;

    background:linear-gradient(
        135deg,
        #16a34a,
        #4ade80
    );

    box-shadow:0 0 25px rgba(74,222,128,.4);

    animation:successPop .7s .2s both;
}

@keyframes successPop{
    from{
        transform:scale(0);
    }
    to{
        transform:scale(1);
    }
}

/* Success message */

.celebrate-info{
    text-align:left;
    min-width:0;
}

.celebrate-title{
    font-family:'Cinzel',serif;
    font-weight:900;

    font-size:clamp(17px,2vw,27px);

    color:#ffe7a1;
    margin-bottom:6px;
}

.celebrate-message{
    color:rgba(255,255,255,.85);

    font-size:13px;
    line-height:1.6;

    margin:0;
}

/* Countdown section */

.countdown-section{
    text-align:center;

    border-left:1px solid rgba(255,215,120,.3);

    padding-left:18px;
}

.countdown-label{
    color:#f5d477;

    font-size:9px;
    letter-spacing:.12em;
    font-weight:700;

    margin-bottom:2px;
}

.countdown{
    font-family:'Cinzel',serif;

    font-size:55px;
    font-weight:900;
    line-height:1.1;

    color:#ffe7a1;

    text-shadow:0 0 20px rgba(255,200,80,.6);
}

.countdown-unit{
    color:rgba(255,255,255,.6);

    font-size:9px;
    letter-spacing:.15em;
}

/* Progress bar */

.progress{
    height:4px;
    width:100%;
    max-width:120px;

    background:rgba(255,255,255,.15);

    border-radius:20px;
    overflow:hidden;

    margin:7px auto 0;
}

.progress-fill{
    width:100%;
    height:100%;

    background:linear-gradient(
        90deg,
        #d69e32,
        #ffe6a0
    );

    transition:width 1s linear;
}

/* ==========================================
   CONFETTI
========================================== */

#confetti{
    position:fixed;
    inset:0;

    z-index:101;
    pointer-events:none;

    display:none;
}

/* ==========================================
   LARGE AUDITORIUM SCREEN
========================================== */

@media(min-width:1600px){

    .page{
        padding-left:4vw;
        padding-right:4vw;
    }

    .poster-stage{
        height:72vh;
    }

    .celebrate-card{
        width:950px;
        padding:18px 35px;
    }

    .countdown{
        font-size:65px;
    }

}

/* ==========================================
   TABLET / MOBILE
========================================== */

@media(max-width:600px){

    .page{
        padding:18px 12px;
    }

    .poster-stage{
        height:58vh;
        min-height:300px;
        margin-top:15px;
    }

    .unlock-btn{
        padding:15px 28px;
        min-width:240px;
    }

    .celebrate{
        padding:12px;
    }

    .celebrate-card{
        grid-template-columns:48px 1fr 75px;
        gap:10px;
        padding:12px;
    }

    .success-icon{
        width:45px;
        height:45px;
        font-size:20px;
    }

    .celebrate-title{
        font-size:14px;
    }

    .celebrate-message{
        font-size:10px;
    }

    .countdown{
        font-size:35px;
    }

    .countdown-section{
        padding-left:8px;
    }

    .countdown-label{
        font-size:7px;
    }

    .countdown-unit{
        font-size:7px;
    }

}

@media(prefers-reduced-motion:reduce){

    *,
    *::before,
    *::after{
        animation-duration:.01ms!important;
        animation-iteration-count:1!important;
    }

}

</style>
</head>

<body>

@php
    $lockImageUrl = $lockImage
        ? (str_starts_with($lockImage, 'http')
            ? $lockImage
            : asset('storage/'.$lockImage))
        : null;
@endphp


<!-- ======================================
     BACKGROUND
====================================== -->

<div class="ambient"></div>

<div id="stars"></div>


<!-- ======================================
     MAIN PAGE
====================================== -->

<main class="page">

    <!-- Header -->

    <header class="header">

        <div class="eyebrow">

            <i class="fas fa-star"></i>

            Grand Inauguration

            <i class="fas fa-star"></i>

        </div>

        <h1 class="site-title">
            {{ $siteName }}
        </h1>

        <p class="subtitle">
            Charitable Trust &nbsp;·&nbsp; Kolhapur
        </p>

    </header>


    <!-- Inauguration Poster -->

    <section class="poster-stage">

        <div class="poster-inner">

            @if($lockImageUrl)

                <!-- Blurred background -->

                <div
                    class="poster-backdrop"
                    style="background-image:url('{{ $lockImageUrl }}')">
                </div>


                <!-- Original full image -->

                <img
                    src="{{ $lockImageUrl }}"
                    alt="Grand Inauguration - {{ $siteName }}"
                    class="poster-image"
                    fetchpriority="high"
                >

            @else

                <div class="no-poster">

                    <i class="fas fa-landmark"></i>

                    <p>Inauguration Details Coming Soon</p>

                </div>

            @endif

        </div>

    </section>


    <!-- Message -->

    <section class="message">

        <p>
            A new journey of service, compassion and progress begins.
            We are delighted to welcome you to this special occasion.
            Thank you for being part of this memorable celebration.
        </p>

        <div class="values">
            ✦ &nbsp; Seva &nbsp; · &nbsp; Compassion &nbsp; · &nbsp; Progress &nbsp; ✦
        </div>

    </section>


    <!-- Unlock Button -->

    <section class="unlock-area">

        <button
            type="button"
            class="unlock-btn"
            id="unlock-btn"
            onclick="doUnlock()">

            <i class="fas fa-unlock-alt"></i>

            UNLOCK WEBSITE

        </button>

        <p class="admin-label">
            Authorized inauguration access
        </p>

    </section>


    <!-- Footer -->

    <footer class="footer">

        A NEW BEGINNING · A NEW JOURNEY · A COMMITMENT TO SERVICE

    </footer>

</main>


<!-- ======================================
     REAL HUMAN APPLAUSE AUDIO
====================================== -->

<audio
    id="applause-audio"
    src="{{ asset('applause.mp3') }}"
    preload="auto"
    loop
    playsinline>
</audio>


<!-- ======================================
     CONFETTI CANVAS
====================================== -->

<canvas id="confetti"></canvas>


<!-- ======================================
     BOTTOM CELEBRATION PANEL
====================================== -->

<div class="celebrate" id="celebrate-overlay">

    <div class="celebrate-card">

        <!-- Success icon -->

        <div class="success-icon">

            <i class="fas fa-check"></i>

        </div>


        <!-- Success message -->

        <div class="celebrate-info">

            <h2 class="celebrate-title">
                The Website Is Now Live!
            </h2>

            <p class="celebrate-message">

                <strong>{{ $siteName }}</strong>

                has been successfully inaugurated and unlocked.

                <br>

                Let the journey begin!

            </p>

        </div>


        <!-- Countdown -->

        <div class="countdown-section">

            <div class="countdown-label">
                REDIRECTING IN
            </div>

            <div class="countdown" id="countdown">
                10
            </div>

            <div class="countdown-unit">
                SECONDS
            </div>

            <div class="progress">

                <div
                    class="progress-fill"
                    id="progress-fill">
                </div>

            </div>

        </div>

    </div>

</div>


<script>

/* ==========================================
   BACKGROUND STARS
========================================== */

(function(){

    const layer = document.getElementById('stars');

    for(let i=0; i<100; i++){

        const star = document.createElement('div');

        star.className = 'star';

        const size = Math.random()*2.5+1;

        star.style.cssText = `
            width:${size}px;
            height:${size}px;
            top:${Math.random()*100}%;
            left:${Math.random()*100}%;
            --duration:${Math.random()*4+2}s;
        `;

        layer.appendChild(star);

    }

})();


/* ==========================================
   AUDIO - LOCAL HUMAN APPLAUSE
========================================== */

const applauseAudio =
    document.getElementById('applause-audio');

function prepareApplause(){

    applauseAudio.volume = 0.85;

    // Prepare audio playback on user interaction.

    applauseAudio.muted = true;

    const playPromise = applauseAudio.play();

    if(playPromise){

        playPromise.catch(function(error){

            console.warn(
                'Applause preparation failed:',
                error
            );

        });

    }

}


function startApplause(){

    applauseAudio.muted = false;

    applauseAudio.volume = 0.85;

    if(applauseAudio.paused){

        applauseAudio.play().catch(function(error){

            console.warn(
                'Unable to play applause:',
                error
            );

        });

    }

}


function stopApplause(){

    applauseAudio.pause();

    applauseAudio.currentTime = 0;

    applauseAudio.muted = true;

}


/* ==========================================
   UNLOCK WEBSITE
========================================== */

let unlocking = false;

function doUnlock(){

    if(unlocking) return;

    unlocking = true;

    const btn =
        document.getElementById('unlock-btn');

    btn.disabled = true;

    btn.innerHTML = `
        <i class="fas fa-spinner fa-spin"></i>
        UNLOCKING WEBSITE...
    `;


    // Prepare applause from guest interaction.

    prepareApplause();


    fetch('{{ route('site.unlock') }}',{

        method:'POST',

        headers:{

            'X-CSRF-TOKEN':'{{ csrf_token() }}',

            'Accept':'application/json',

            'Content-Type':'application/json'

        }

    })

    .then(function(response){

        if(!response.ok){

            throw new Error('Unlock request failed');

        }

        return response.json();

    })

    .then(function(data){

        if(data.ok){

            // Play real human applause.

            startApplause();


            // Start celebration.

            showCelebration(
                data.redirect || '{{ route('home') }}'
            );

        }else{

            throw new Error(
                data.message || 'Unable to unlock'
            );

        }

    })

    .catch(function(error){

        console.error(error);

        stopApplause();

        unlocking = false;

        btn.disabled = false;

        btn.innerHTML = `
            <i class="fas fa-unlock-alt"></i>
            UNLOCK WEBSITE
        `;

        alert(
            'Unable to unlock the website. Please try again.'
        );

    });

}


/* ==========================================
   CELEBRATION + 10 SECOND COUNTDOWN
========================================== */

function showCelebration(redirectUrl){

    const overlay =
        document.getElementById('celebrate-overlay');

    overlay.classList.add('show');


    // Start confetti.

    startConfetti();


    let remaining = 10;

    const number =
        document.getElementById('countdown');

    const progress =
        document.getElementById('progress-fill');


    number.textContent = remaining;

    progress.style.width = '100%';


    const interval = setInterval(function(){

        remaining--;

        number.textContent = remaining;

        progress.style.width =
            (remaining/10*100)+'%';


        if(remaining <= 0){

            clearInterval(interval);

            number.textContent = '0';

            progress.style.width = '0%';


            // Stop human applause at zero.

            stopApplause();


            // Brief final display before redirect.

            setTimeout(function(){

                window.location.href = redirectUrl;

            },600);

        }

    },1000);

}


/* ==========================================
   CONFETTI ANIMATION
========================================== */

function startConfetti(){

    const canvas =
        document.getElementById('confetti');

    canvas.style.display = 'block';

    const ctx = canvas.getContext('2d');


    function resize(){

        const dpr = window.devicePixelRatio || 1;

        canvas.width = window.innerWidth*dpr;

        canvas.height = window.innerHeight*dpr;

        canvas.style.width = window.innerWidth+'px';

        canvas.style.height = window.innerHeight+'px';

        ctx.setTransform(dpr,0,0,dpr,0,0);

    }

    resize();


    const colors = [

        '#fbbf24',
        '#22c55e',
        '#60a5fa',
        '#f472b6',
        '#a78bfa',
        '#fb923c',
        '#ffffff'

    ];


    const pieces = [];

    for(let i=0; i<180; i++){

        pieces.push({

            x:Math.random()*window.innerWidth,

            y:Math.random()*window.innerHeight-window.innerHeight,

            w:Math.random()*10+5,

            h:Math.random()*7+3,

            color:colors[
                Math.floor(Math.random()*colors.length)
            ],

            rotation:Math.random()*360,

            vx:(Math.random()-.5)*3,

            vy:Math.random()*5+2,

            vr:Math.random()*6-3

        });

    }


    let startTime = null;


    function draw(timestamp){

        if(!startTime){

            startTime = timestamp;

        }

        const elapsed = timestamp-startTime;


        ctx.clearRect(
            0,
            0,
            window.innerWidth,
            window.innerHeight
        );


        pieces.forEach(function(p){

            p.x += p.vx;

            p.y += p.vy;

            p.rotation += p.vr;


            if(p.y > window.innerHeight+20){

                p.y = -20;

                p.x = Math.random()*window.innerWidth;

            }


            ctx.save();

            ctx.translate(p.x,p.y);

            ctx.rotate(p.rotation*Math.PI/180);

            ctx.fillStyle = p.color;

            ctx.fillRect(
                -p.w/2,
                -p.h/2,
                p.w,
                p.h
            );

            ctx.restore();

        });


        if(elapsed < 10000){

            requestAnimationFrame(draw);

        }else{

            ctx.clearRect(
                0,
                0,
                window.innerWidth,
                window.innerHeight
            );

            canvas.style.display = 'none';

        }

    }


    requestAnimationFrame(draw);

}

</script>

</body>
</html>

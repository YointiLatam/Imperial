@extends('layouts.admin')

@section('titulo', 'Inicio')

@push('scripts')
<script>
const slides=[...document.querySelectorAll('.admin-slide')],dots=[...document.querySelectorAll('[data-slide]')],motion=matchMedia('(prefers-reduced-motion: reduce)'),slider=document.querySelector('.admin-slider');
let currentSlide=0,slideTimer,slideRequest=0;
function restartProgress(){clearTimeout(slideTimer);slider.classList.toggle('slider-auto',!motion.matches);dots.forEach(dot=>dot.classList.remove('is-timing'));if(document.hidden||motion.matches)return;void slider.offsetWidth;dots[currentSlide].classList.add('is-timing');slideTimer=setTimeout(()=>showSlide((currentSlide+1)%slides.length),6000);}
async function showSlide(index){clearTimeout(slideTimer);const request=++slideRequest;try{await slides[index].decode();}catch{restartProgress();return;}if(request!==slideRequest)return;slides[currentSlide].classList.remove('is-active');currentSlide=index;slides[index].classList.add('is-active');dots.forEach((dot,i)=>dot.setAttribute('aria-pressed',String(i===index)));restartProgress();}
dots.forEach((dot,i)=>dot.addEventListener('click',()=>showSlide(i)));document.addEventListener('visibilitychange',restartProgress);motion.addEventListener('change',restartProgress);restartProgress();
</script>
@endpush

@section('contenido')
<main class="admin-main">
<section class="admin-welcome admin-slider" aria-labelledby="admin-title">
<img class="admin-slide is-active" src="/images/admin-welcome-official.jpg" width="1672" height="941" alt="Equipo junto a un camión europeo Volvo en un centro logístico" fetchpriority="high">
<img class="admin-slide" src="/images/admin-slide-scania-official.jpg" alt="Equipo Imperial junto a un camión Scania" width="1672" height="941" decoding="async">
<img class="admin-slide" src="/images/admin-slide-mercedes-official.jpg" alt="Equipo Imperial junto a un Mercedes-Benz Actros" width="1672" height="941" decoding="async">
<img class="admin-slide" src="/images/admin-slide-volvo-official.jpg" alt="Equipo Imperial junto a un Volvo FMX" width="1672" height="941" decoding="async">
<div class="admin-slider-controls">
<div class="admin-slide-dots" aria-label="Seleccionar imagen">
<button type="button" aria-label="Mostrar imagen 1" aria-pressed="true" data-slide="0">
</button>
<button type="button" aria-label="Mostrar imagen 2" aria-pressed="false" data-slide="1">
</button>
<button type="button" aria-label="Mostrar imagen 3" aria-pressed="false" data-slide="2">
</button>
<button type="button" aria-label="Mostrar imagen 4" aria-pressed="false" data-slide="3">
</button>
</div>
</div>
<div class="admin-welcome-copy">
<p class="eyebrow">
<span>
</span> IMPERIAL · ADMINISTRACIÓN</p>
<h1 id="admin-title">Bienvenido a Imperial</h1>
<p>El respaldo que mueve tu flota</p>
</div>
</section>
</main>
@endsection

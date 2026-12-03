@extends('layouts.admin')

@section('titulo', 'Mi perfil')

@push('scripts')
<script>const form=document.querySelector('#profile-form');let saved=new FormData(form);form.addEventListener('submit',event=>{event.preventDefault();if(!validateProfile()){return;}saved=new FormData(form);document.querySelector('#profile-password').value='';document.querySelector('#profile-display-name').textContent=saved.get('names').trim()||'';document.querySelector('.profile-initials').textContent=(saved.get('names').trim().charAt(0)+(saved.get('surnames').trim().charAt(0)||'')).toUpperCase();const status=document.querySelector('#profile-status');status.hidden=false;status.textContent='Vista previa actualizada. Los datos todavía no se guardan en el servidor.';});form.addEventListener('reset',event=>{event.preventDefault();for(const [key,value]of saved){form.elements.namedItem(key).value=value;}document.querySelector('#profile-status').hidden=true;clearProfileValidation();document.querySelector('#profile-password').value='';});document.querySelector('#profile-password-toggle').addEventListener('click',()=>{const input=document.querySelector('#profile-password'),button=document.querySelector('#profile-password-toggle'),show=input.type==='password';input.type=show?'text':'password';button.setAttribute('aria-pressed',String(show));button.setAttribute('aria-label',show?'Ocultar contraseña':'Mostrar contraseña');});</script>
<script>
const profileValidatedNames=['names','surnames','dni','email'];
for(const name of profileValidatedNames){const input=form.elements.namedItem(name);const hint=document.createElement('span');hint.className='profile-field-hint';hint.id='profile-'+name+'-hint';hint.hidden=true;hint.setAttribute('aria-live','polite');input.setAttribute('aria-describedby',hint.id);input.closest('label').classList.add('profile-validated-field');input.after(hint);input.required=true;if(name==='names'||name==='surnames')input.minLength=3;for(const type of ['input','blur'])input.addEventListener(type,()=>validateProfileField(name));}
function validateProfileField(name){const input=form.elements.namedItem(name);if(name==='dni')input.value=input.value.replace(/\D/g,'').slice(0,8);const value=input.value.trim();let message='';if((name==='names'||name==='surnames')&&[...value].length<3)message='Escribe al menos 3 caracteres.';else if(name==='dni'&&!/^[0-9]{8}$/.test(value))message='El DNI debe tener 8 dígitos.';else if(name==='email'&&(!value||input.validity.typeMismatch||!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)))message='Ingresa un correo válido, por ejemplo nombre@correo.com.';const hint=document.getElementById('profile-'+name+'-hint');hint.hidden=!message;hint.textContent=message;input.setCustomValidity(message);input.setAttribute('aria-invalid',String(Boolean(message)));return !message;}
function validateProfile(){const valid=profileValidatedNames.map(validateProfileField).every(Boolean);if(!valid)form.querySelector('[aria-invalid="true"]').focus();return valid;}
function clearProfileValidation(){for(const name of profileValidatedNames){const input=form.elements.namedItem(name);input.setCustomValidity('');input.removeAttribute('aria-invalid');document.getElementById('profile-'+name+'-hint').hidden=true;}}
form.addEventListener('invalid',event=>{if(profileValidatedNames.includes(event.target.name)){event.preventDefault();validateProfileField(event.target.name);}},true);
</script>
@endpush

@section('contenido')
<main class="profile-main">
<p class="profile-breadcrumb">
<a href="/admin">Inicio</a> / Mi perfil</p>
<h1>Mi perfil</h1>
<div class="profile-layout">
<aside class="profile-identity">
<div class="profile-initials" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->nombres, 0, 1).mb_substr(auth()->user()->apellidos, 0, 1)) }}</div>
<h2 id="profile-display-name">{{ auth()->user()->nombre_completo }}</h2>
<span class="profile-role">{{ auth()->user()->role->label() }}</span>
<div class="profile-identity-caption">
<strong>Cuenta de Imperial</strong>
<p>Tu espacio de trabajo</p>
</div>
</aside>
<form id="profile-form" class="profile-form">
<h2>Información personal</h2>
<div class="profile-fields">
<label class="" for="profile-names">Nombres<input id="profile-names" name="names" type="text" value="{{ auth()->user()->nombres }}" placeholder="Tus nombres" autocomplete="given-name" required maxlength="80">
</label>
<label class="" for="profile-surnames">Apellidos<input id="profile-surnames" name="surnames" type="text" value="{{ auth()->user()->apellidos }}" placeholder="Tus apellidos" autocomplete="family-name" maxlength="100">
</label>
<label class="" for="profile-dni">DNI<input id="profile-dni" name="dni" type="text" value="{{ auth()->user()->dni }}" placeholder="Número de documento" autocomplete="off" inputmode="numeric" pattern="[0-9]{8}" maxlength="8">
</label>
<label class="" for="profile-phone">Teléfono<input id="profile-phone" name="phone" type="tel" value="{{ auth()->user()->telefono }}" placeholder="+51" autocomplete="tel" >
</label>
<label for="profile-email">Correo electrónico<input id="profile-email" name="email" type="email" value="{{ auth()->user()->email }}" placeholder="correo@ejemplo.com" autocomplete="email" >
</label>
<label class="profile-password-field" for="profile-password">Contraseña<div class="profile-password-input">
<input id="profile-password" type="password" placeholder="Nueva contraseña" autocomplete="new-password">
<button type="button" id="profile-password-toggle" aria-label="Mostrar contraseña" aria-pressed="false">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
<circle cx="12" cy="12" r="3"/>
</svg>
</button>
</div>
</label>
<label class="profile-full">Tipo de usuario<input value="{{ auth()->user()->role->label() }}" readonly aria-readonly="true">
</label>
</div>
<div class="profile-actions">
<button class="profile-secondary" type="reset">Cancelar</button>
<button class="profile-save" type="submit">Guardar cambios</button>
</div>
<p id="profile-status" role="status" hidden>
</p>
</form>
</div>
</main>
@endsection

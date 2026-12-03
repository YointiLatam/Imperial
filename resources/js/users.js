const people = [['Carlos','Mendoza Torres'],['Lucía','Valdivia Ramos'],['José','Cárdenas Paredes'],['Andrea','Salazar Vásquez'],['Martín','Quispe Huamán'],['Valeria','Rojas Medina'],['Diego','Paredes Sotelo'],['Ana','Torres Ruiz'],['Luis','García Pérez'],['Rosa','Flores Díaz'],['Pedro','Vargas Soto'],['María','Castro León'],['Jorge','Ramos Vera'],['Elena','Medina Cruz'],['Mario','Pérez Ríos']];
let users=people.map(([names,surnames],i)=>({id:i+1,names,surnames,dni:String(70000001+i),email:`usuario${i+1}@example.com`,phone:`900000${String(i+1).padStart(3,'0')}`,role:'Trabajador',date:'28/11/2026'}));
let page=1,editing=null,deleting=null,nextId=users.length+1;
const size=7,body=document.querySelector('#users-body'),modal=document.querySelector('#user-dialog'),form=document.querySelector('#user-form'),deleteModal=document.querySelector('#delete-user-dialog');
const pencil='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5 4 4M4 20l5-1L21 7a2.8 2.8 0 0 0-4-4L5 15Z"/></svg>';
const trash='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/></svg>';
function render(){const pages=Math.max(1,Math.ceil(users.length/size));page=Math.min(page,pages);body.replaceChildren();users.slice((page-1)*size,page*size).forEach((user,index)=>{const row=document.createElement('tr');for(const value of [String((page-1)*size+index+1).padStart(2,'0'),user.date,user.names,user.surnames,user.dni,user.email,user.phone]){const cell=document.createElement('td');cell.textContent=value;row.append(cell)}const cell=document.createElement('td');cell.className='user-actions';for(const [action,label,icon]of [['edit','Editar',pencil],['delete','Eliminar',trash]]){const button=document.createElement('button');button.type='button';button.className=`user-action user-action-${action}`;button.dataset.action=action;button.dataset.id=user.id;button.setAttribute('aria-label',`${label} a ${user.names} ${user.surnames}`);button.title=label;button.innerHTML=icon;cell.append(button)}row.append(cell);body.append(row)});document.querySelector('#users-count').textContent=users.length?`Mostrando ${(page-1)*size+1}–${Math.min(page*size,users.length)} de ${users.length} usuarios`:'No hay usuarios registrados';const nav=document.querySelector('#users-pagination');nav.replaceChildren();for(const [label,target,accessible]of [['‹',page-1,'Página anterior'],...Array.from({length:pages},(_,i)=>[String(i+1),i+1,`Página ${i+1}`]),['›',page+1,'Página siguiente']]){const button=document.createElement('button');button.type='button';button.textContent=label;button.setAttribute('aria-label',accessible);button.disabled=target<1||target>pages;if(target===page&&label!=='‹'&&label!=='›')button.setAttribute('aria-current','page');button.addEventListener('click',()=>{page=target;render()});nav.append(button)}}
function notice(message){const el=document.querySelector('#users-status');el.hidden=false;el.textContent=message+' · Cambio de demostración; no se ha guardado en el servidor.'}

// Inline validation is shared by registration and editing.
const validatedFields = ['names', 'surnames', 'dni', 'email'];
for (const name of validatedFields) {
    const input = form.elements.namedItem(name);
    const hint = document.createElement('span');
    hint.id = 'user-' + name + '-hint';
    hint.className = 'user-field-hint';
    hint.hidden = true;
    hint.setAttribute('aria-live', 'polite');
    input.setAttribute('aria-describedby', hint.id);
    input.after(hint);
    if (name === 'names' || name === 'surnames') input.minLength = 3;
    for (const eventName of ['input', 'blur']) input.addEventListener(eventName, () => validateUserField(name));
}
function validateUserField(name) {
    const input = form.elements.namedItem(name);
    if (name === 'dni') input.value = input.value.replace(/\D/g, '').slice(0, 8);
    const value = input.value.trim();
    let message = '';
    if (name === 'names' || name === 'surnames') {
        if ([...value].length < 3) message = 'Escribe al menos 3 caracteres.';
    } else if (name === 'dni' && !/^[0-9]{8}$/.test(value)) message = 'El DNI debe tener 8 dígitos.';
    else if (name === 'email' && (!value || input.validity.typeMismatch || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value))) message = 'Ingresa un correo válido, por ejemplo nombre@correo.com.';
    const hint = document.getElementById('user-' + name + '-hint');
    hint.textContent = message;
    hint.hidden = !message;
    input.setCustomValidity(message);
    input.setAttribute('aria-invalid', String(Boolean(message)));
    return !message;
}
function clearUserValidation() {
    for (const name of validatedFields) {
        const input = form.elements.namedItem(name);
        input.setCustomValidity('');
        input.removeAttribute('aria-invalid');
        const hint = document.getElementById('user-' + name + '-hint');
        hint.hidden = true;
        hint.textContent = '';
    }
}
form.addEventListener('invalid', event => {
    if (validatedFields.includes(event.target.name)) {
        event.preventDefault();
        validateUserField(event.target.name);
    }
}, true);

function open(user=null){editing=user?.id??null;form.reset();clearUserValidation();document.querySelector('#user-form-error').hidden=true;document.querySelector('#user-dialog-title').textContent=user?'Editar usuario':'Registrar usuario';if(user)for(const key of ['names','surnames','dni','phone','email','role'])form.elements.namedItem(key).value=user[key];form.elements.password.required=!user;form.elements.password.placeholder=user?'Dejar vacía para conservarla':'Mínimo 8 caracteres';form.elements.password.type='password';document.querySelector('#user-password-toggle').setAttribute('aria-pressed','false');document.querySelector('#user-password-toggle').setAttribute('aria-label','Mostrar contraseña');modal.showModal();}
document.querySelector('#register-user').addEventListener('click',()=>open());document.querySelector('.user-dialog-close').addEventListener('click',()=>modal.close());document.querySelector('.user-cancel').addEventListener('click',()=>modal.close());
body.addEventListener('click',event=>{const button=event.target.closest('[data-action]');if(!button)return;const user=users.find(x=>x.id===Number(button.dataset.id));if(button.dataset.action==='edit')open(user);else{deleting=user.id;document.querySelector('#delete-user-message').textContent=`¿Eliminar a ${user.names} ${user.surnames} de esta lista?`;deleteModal.showModal()}});
form.addEventListener('submit',event=>{event.preventDefault();const valid=validatedFields.map(validateUserField).every(Boolean);if(!valid){form.querySelector('[aria-invalid="true"]').focus();return;}const values=Object.fromEntries(new FormData(form));for(const key of ['names','surnames','dni','phone','email'])values[key]=values[key].trim();if(!values.names||!values.surnames||users.some(x=>x.id!==editing&&(x.dni===values.dni||x.email.toLowerCase()===values.email.toLowerCase()))){const error=document.querySelector('#user-form-error');error.hidden=false;error.textContent='Revisa los nombres. El DNI y el correo deben ser únicos.';return;}delete values.password;if(editing){users=users.map(x=>x.id===editing?{...x,...values}:x);notice('Usuario actualizado')}else{users.push({...values,id:nextId++,date:new Intl.DateTimeFormat('es-PE').format(new Date())});page=Math.ceil(users.length/size);notice('Usuario registrado')}form.reset();modal.close();render()});
modal.addEventListener('close',()=>{form.elements.password.value=''});
document.querySelector('#user-password-toggle').addEventListener('click',event=>{const button=event.currentTarget,show=form.elements.password.type==='password';form.elements.password.type=show?'text':'password';button.setAttribute('aria-pressed',String(show));button.setAttribute('aria-label',show?'Ocultar contraseña':'Mostrar contraseña')});
document.querySelector('#delete-user-cancel').addEventListener('click',()=>deleteModal.close());document.querySelector('#delete-user-confirm').addEventListener('click',()=>{users=users.filter(x=>x.id!==deleting);deleteModal.close();render();notice('Usuario eliminado')});
render();

// Close only the dialog whose backdrop was clicked.
document.querySelectorAll('dialog').forEach(dialog => {
    dialog.addEventListener('click', event => {
        if (event.target !== dialog) return;
        const bounds = dialog.getBoundingClientRect();
        if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
    });
});

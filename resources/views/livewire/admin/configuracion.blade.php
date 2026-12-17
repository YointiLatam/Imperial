<div class="users-wrapper">
    <main class="profile-main">
        <p class="profile-breadcrumb"><a href="{{ route('admin.inicio') }}">Inicio</a> / Configuración</p>
        <h1>Configuración</h1>
        <p class="profile-subtitle">Datos de la empresa, contacto y redes que se muestran en el sitio. Un campo vacío no se muestra.</p>

        <form class="profile-form settings-form" wire:submit="guardar" novalidate>
            <div class="settings-grupos">
            <section class="settings-grupo settings-empresa">
            <h2>Empresa</h2>
            <div class="profile-fields">
                <label class="profile-validated-field">Razón social
                    <input wire:model="razon_social" name="razon_social" type="text" maxlength="150" autocomplete="off" placeholder="Imperial Parts Import S.A.C." @error('razon_social') aria-invalid="true" @enderror>
                    @error('razon_social') <span class="profile-field-hint">{{ $message }}</span> @enderror
                </label>
                <label class="profile-validated-field">RUC
                    <input wire:model="ruc" name="ruc" type="text" maxlength="11" inputmode="numeric" autocomplete="off" placeholder="20123456789" @error('ruc') aria-invalid="true" @enderror>
                    @error('ruc') <span class="profile-field-hint">{{ $message }}</span> @enderror
                </label>
            </div>
            </section>

            <section class="settings-grupo settings-contacto">
            <h2>Contacto</h2>
            <div class="profile-fields">
                <label class="profile-validated-field">WhatsApp 1
                    <input wire:model="whatsapp" name="whatsapp" type="tel" maxlength="30" inputmode="tel" autocomplete="off" placeholder="+51 987 654 321" @error('whatsapp') aria-invalid="true" @enderror>
                    @error('whatsapp') <span class="profile-field-hint">{{ $message }}</span> @enderror
                </label>
                <label class="profile-validated-field">WhatsApp 2 <small>(opcional)</small>
                    <input wire:model="whatsapp_2" name="whatsapp_2" type="tel" maxlength="30" inputmode="tel" autocomplete="off" placeholder="+51 987 654 321" @error('whatsapp_2') aria-invalid="true" @enderror>
                    @error('whatsapp_2') <span class="profile-field-hint">{{ $message }}</span> @enderror
                </label>
                <label class="profile-validated-field">Teléfono
                    <input wire:model="telefono" name="telefono" type="tel" maxlength="30" inputmode="tel" autocomplete="off" placeholder="+51 1 234 5678" @error('telefono') aria-invalid="true" @enderror>
                    @error('telefono') <span class="profile-field-hint">{{ $message }}</span> @enderror
                </label>
                <label class="profile-validated-field">Correo
                    <input wire:model="correo" name="correo" type="email" maxlength="255" autocomplete="off" placeholder="contacto@imperialpartsimport.com" @error('correo') aria-invalid="true" @enderror>
                    @error('correo') <span class="profile-field-hint">{{ $message }}</span> @enderror
                </label>
                <label class="profile-validated-field">Dirección
                    <input wire:model="direccion" name="direccion" type="text" maxlength="255" autocomplete="off" placeholder="Av. ..., Lima" @error('direccion') aria-invalid="true" @enderror>
                    @error('direccion') <span class="profile-field-hint">{{ $message }}</span> @enderror
                </label>
            </div>
            </section>

            <section class="settings-grupo settings-redes">
            <h2>Redes sociales</h2>
            <div class="profile-fields">
                <label class="profile-validated-field">Facebook
                    <input wire:model="facebook" name="facebook" type="url" maxlength="255" autocomplete="off" placeholder="https://facebook.com/..." @error('facebook') aria-invalid="true" @enderror>
                    @error('facebook') <span class="profile-field-hint">{{ $message }}</span> @enderror
                </label>
                <label class="profile-validated-field">TikTok
                    <input wire:model="tiktok" name="tiktok" type="url" maxlength="255" autocomplete="off" placeholder="https://tiktok.com/@..." @error('tiktok') aria-invalid="true" @enderror>
                    @error('tiktok') <span class="profile-field-hint">{{ $message }}</span> @enderror
                </label>
                <label class="profile-validated-field">Instagram
                    <input wire:model="instagram" name="instagram" type="url" maxlength="255" autocomplete="off" placeholder="https://instagram.com/..." @error('instagram') aria-invalid="true" @enderror>
                    @error('instagram') <span class="profile-field-hint">{{ $message }}</span> @enderror
                </label>
            </div>
            </section>
            </div>

            <div class="profile-actions">
                <button class="profile-secondary" type="button" wire:click="cancelar">Cancelar</button>
                <button class="profile-save" type="submit" wire:loading.attr="disabled" wire:target="guardar">Guardar cambios</button>
            </div>
            @if ($guardado)
                <p id="profile-status" role="status">Cambios guardados. Ya se ven en el sitio.</p>
            @endif
        </form>
    </main>
</div>

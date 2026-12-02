<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\Sistema;
use App\Support\SiteSettings;
use Database\Seeders\SettingSeeder;
use Database\Seeders\SistemaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_there_are_twelve_sistemas_including_embrague(): void
    {
        $this->seed(SistemaSeeder::class);

        $this->assertSame(12, Sistema::count());
        $this->assertTrue(Sistema::where('nombre', 'Embrague')->exists());
    }

    public function test_seeder_creates_every_key_and_does_not_overwrite(): void
    {
        $this->seed(SettingSeeder::class);

        $this->assertEqualsCanonicalizing(Setting::CLAVES, Setting::pluck('clave')->all());

        Setting::where('clave', 'telefono')->sole()->update(['valor' => '111']);
        $this->seed(SettingSeeder::class);

        $this->assertSame('111', app(SiteSettings::class)->get('telefono'));
        $this->assertSame(count(Setting::CLAVES), Setting::count());
    }

    public function test_empty_or_unknown_settings_return_null(): void
    {
        $this->seed(SettingSeeder::class);
        Setting::where('clave', 'tiktok')->sole()->update(['valor' => '']);
        $settings = app(SiteSettings::class);

        $this->assertNull($settings->get('whatsapp'));
        $this->assertNull($settings->get('tiktok'));
        $this->assertNull($settings->get('no-existe'));
    }

    public function test_reads_are_cached_and_cache_is_cleared_on_save(): void
    {
        $this->seed(SettingSeeder::class);
        $settings = app(SiteSettings::class);
        $settings->get('correo');

        DB::enableQueryLog();
        $settings->get('correo');
        $settings->get('direccion');
        $this->assertCount(0, DB::getQueryLog());

        Setting::where('clave', 'correo')->sole()->update(['valor' => 'nuevo@imperial.test']);

        $this->assertSame('nuevo@imperial.test', $settings->get('correo'));
    }

    public function test_settings_can_be_read_from_a_view(): void
    {
        $this->seed(SettingSeeder::class);

        $html = Blade::render(
            "@inject('settings', \\App\\Support\\SiteSettings::class)\n{{ \$settings->get('direccion') }}|{{ \$settings->get('facebook') }}",
        );

        $this->assertSame('Lima, Perú|', trim($html));
    }
}

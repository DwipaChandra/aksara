<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private User $inactiveUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Budi Penulis',
            'username' => 'budipenulis',
            'email' => 'budi@aksara.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $this->inactiveUser = User::create([
            'name' => 'Akun Dinonaktifkan',
            'username' => 'nonaktif',
            'email' => 'nonaktif@aksara.id',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'is_active' => false,
        ]);
    }

    public function test_guest_cannot_access_main_page_directly(): void
    {
        // Pengunjung tanpa login tidak boleh langsung ke halaman utama
        $response = $this->get('/beranda');
        $response->assertRedirect(route('login'));

        $this->get('/home')->assertRedirect(route('home'));
        $this->get('/feed')->assertRedirect(route('home'));
        $this->get('/my-books')->assertRedirect(route('login'));
        $this->get('/account')->assertRedirect(route('login'));
    }

    public function test_landing_page_remains_accessible_for_guests(): void
    {
        // Landing page tetap terbuka untuk publik
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Temukan Buku');
        $response->assertSee('yang Bermanfaat');
        $response->assertSee(route('login'));
        $response->assertSee(route('register'));
    }

    public function test_login_page_renders_dedicated_page_without_main_app_sidebar(): void
    {
        // Halaman masuk baru tidak merender sidebar halaman utama
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Akun');
        $response->assertSee('Daftar Akun');
        $response->assertDontSee('id="desktopSidebar"', false);
        $response->assertDontSee('Cari judul buku atau nama penulis...');
    }

    public function test_register_page_renders_dedicated_page_with_register_tab(): void
    {
        // Halaman pendaftaran baru aktif pada tab pendaftaran
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Buat Akun Baru');
        $response->assertSee('id="formRegister"', false);
        $response->assertDontSee('id="desktopSidebar"', false);
    }

    public function test_realtime_username_check_endpoint(): void
    {
        // Cek username yang sudah ada di database
        $taken = $this->getJson(route('auth.check-username', ['username' => 'budipenulis']));
        $taken->assertStatus(200);
        $taken->assertJson([
            'available' => false,
            'status' => 'taken',
        ]);

        // Cek username baru yang tersedia
        $available = $this->getJson(route('auth.check-username', ['username' => 'penulis_baru_123']));
        $available->assertStatus(200);
        $available->assertJson([
            'available' => true,
            'status' => 'available',
        ]);

        // Cek username terlalu pendek (< 3 karakter)
        $invalid = $this->getJson(route('auth.check-username', ['username' => 'ab']));
        $invalid->assertStatus(200);
        $invalid->assertJson([
            'available' => false,
            'status' => 'invalid',
        ]);
    }

    public function test_realtime_email_check_endpoint(): void
    {
        // Cek email yang sudah terdaftar di database
        $taken = $this->getJson(route('auth.check-email', ['email' => 'budi@aksara.id']));
        $taken->assertStatus(200);
        $taken->assertJson([
            'available' => false,
            'status' => 'taken',
        ]);

        // Cek email baru yang belum terdaftar
        $available = $this->getJson(route('auth.check-email', ['email' => 'penulisbaru@aksara.id']));
        $available->assertStatus(200);
        $available->assertJson([
            'available' => true,
            'status' => 'available',
        ]);

        // Cek format email tidak valid
        $invalid = $this->getJson(route('auth.check-email', ['email' => 'bukan-email']));
        $invalid->assertStatus(200);
        $invalid->assertJson([
            'available' => false,
            'status' => 'invalid',
        ]);
    }

    public function test_realtime_ajax_registration_persists_to_database_and_authenticates(): void
    {
        $response = $this->postJson(route('register'), [
            'name' => 'Sutan Takdir',
            'username' => 'sutan_takdir',
            'email' => 'sutan@aksara.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'redirect' => route('home'),
        ]);

        // Memastikan langsung masuk ke database
        $this->assertDatabaseHas('users', [
            'username' => 'sutan_takdir',
            'email' => 'sutan@aksara.id',
            'role' => 'user',
            'is_active' => true,
        ]);

        // Memastikan pengguna terautentikasi dalam sesi
        $this->assertAuthenticated();
    }

    public function test_realtime_ajax_login_succeeds_with_correct_credentials(): void
    {
        // Login via username
        $response = $this->postJson(route('login'), [
            'login' => 'budipenulis',
            'password' => 'password123',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'redirect' => route('home'),
        ]);
        $this->assertAuthenticatedAs($this->user);

        // Logout
        $this->post(route('logout'));

        // Login via email
        $emailResponse = $this->postJson(route('login'), [
            'login' => 'budi@aksara.id',
            'password' => 'password123',
        ]);

        $emailResponse->assertStatus(200);
        $emailResponse->assertJson([
            'success' => true,
            'redirect' => route('home'),
        ]);
        $this->assertAuthenticatedAs($this->user);
    }

    public function test_realtime_ajax_login_fails_with_invalid_credentials(): void
    {
        $response = $this->postJson(route('login'), [
            'login' => 'budipenulis',
            'password' => 'salah_password',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
        ]);
        $this->assertGuest();
    }

    public function test_inactive_user_is_blocked_on_ajax_login(): void
    {
        $response = $this->postJson(route('login'), [
            'login' => 'nonaktif',
            'password' => 'password123',
        ]);

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
        ]);
        $this->assertGuest();
    }

    public function test_user_can_access_main_page_only_after_authenticated(): void
    {
        // Belum login -> tidak bisa akses
        $this->get('/beranda')->assertRedirect(route('login'));

        // Setelah login -> bisa akses halaman utama
        $this->actingAs($this->user);
        $response = $this->get('/beranda');
        $response->assertStatus(200);
        $response->assertSee('Rilisan Terbaru Komunitas');
        $response->assertSee('Semua Kategori');
    }

    public function test_authenticated_user_accessing_auth_or_landing_is_redirected(): void
    {
        $this->actingAs($this->user);

        // Setelah login, jika buka login atau landing, diarahkan ke beranda
        $this->get(route('login'))->assertRedirect(route('home'));
        $this->get(route('register'))->assertRedirect(route('home'));
        $this->get(route('landing'))->assertRedirect(route('home'));
    }
}

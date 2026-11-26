<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AksaraPlatformTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $author;

    private User $reader;

    private Category $category;

    private Book $officialBook;

    private Chapter $officialChapter;

    private Book $communityBook;

    private Chapter $communityChapter;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup base data
        $this->admin = User::create([
            'name' => 'Redaksi Aksara',
            'username' => 'admin',
            'email' => 'admin@aksara.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->author = User::create([
            'name' => 'Ahmad Penulis',
            'username' => 'ahmad',
            'email' => 'ahmad@aksara.id',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $this->reader = User::create([
            'name' => 'Budi Pembaca',
            'username' => 'budi',
            'email' => 'budi@aksara.id',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'name' => 'Teknologi',
            'slug' => 'teknologi',
        ]);

        $this->officialBook = Book::create([
            'book_code' => 'ADM-001',
            'user_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'title' => 'Buku Resmi Redaksi',
            'slug' => 'buku-resmi-redaksi',
            'synopsis' => 'Sinopsis buku resmi',
            'status' => 'published',
            'views_count' => 10,
        ]);

        $this->officialChapter = Chapter::create([
            'book_id' => $this->officialBook->id,
            'chapter_number' => 1,
            'title' => 'Bab Pembuka Resmi',
            'content' => 'Konten bab resmi yang sangat informatif dan mendalam.',
            'status' => 'published',
        ]);

        $this->communityBook = Book::create([
            'book_code' => 'BK-001',
            'user_id' => $this->author->id,
            'category_id' => $this->category->id,
            'title' => 'Karya Komunitas Mandiri',
            'slug' => 'karya-komunitas-mandiri',
            'synopsis' => 'Sinopsis karya komunitas',
            'status' => 'published',
            'views_count' => 5,
        ]);

        $this->communityChapter = Chapter::create([
            'book_id' => $this->communityBook->id,
            'chapter_number' => 1,
            'title' => 'Bab Pembuka Komunitas',
            'content' => 'Paragraf pertama karya fiksi mandiri yang menarik.',
            'status' => 'published',
        ]);
    }

    public function test_guest_can_access_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Temukan Buku', false);
        $response->assertSee('yang Bermanfaat', false);
        $response->assertSee('Masuk Gratis!');
        $response->assertSee('book-psychology-of-money.jpg');
        $response->assertSee('4.9');
        $response->assertSee('Rak buku 3D');
        $response->assertSee($this->officialBook->title);
        $response->assertSee('<section id="home"', false);
        $response->assertSee('id="landing-books-data"', false);
        $response->assertSee('id="rotating-bookshelf"', false);
        $response->assertSee('id="wall-of-love"', false);
        $response->assertSee('id="faq"', false);
        $response->assertSee('id="cta"', false);
        $response->assertSee('id="footer"', false);
        $this->assertSame(1, substr_count($response->getContent(), '<body '));
    }

    public function test_authenticated_user_accessing_root_is_redirected_to_home(): void
    {
        $this->actingAs($this->reader);

        $response = $this->get('/');
        $response->assertRedirect(route('home'));
    }

    public function test_guest_accessing_protected_pages_is_redirected_to_login(): void
    {
        $this->get(route('home'))->assertRedirect(route('login'));
        $this->get(route('search'))->assertRedirect(route('login'));
        $this->get(route('books.show', $this->officialBook->slug))->assertRedirect(route('login'));
        $this->get(route('reader.show', ['book' => $this->communityBook->slug, 'chapter_number' => 1]))->assertRedirect(route('login'));
        $this->get(route('author.profile', $this->author->username))->assertRedirect(route('login'));
    }

    public function test_home_page_displays_official_and_community_sections(): void
    {
        $this->actingAs($this->reader);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Pilihan Resmi Redaksi');
        $response->assertSee('Rilisan Terbaru Komunitas');
        $response->assertSee($this->officialBook->title);
        $response->assertSee($this->communityBook->title);
    }

    public function test_user_can_register_and_is_redirected(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Pengguna Baru',
            'username' => 'pengguna_baru',
            'email' => 'baru@aksara.id',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', [
            'username' => 'pengguna_baru',
            'email' => 'baru@aksara.id',
            'role' => 'user',
            'is_active' => true,
        ]);
    }

    public function test_login_redirects_user_to_home_and_admin_to_dashboard(): void
    {
        // User login
        $userResponse = $this->post(route('login'), [
            'login' => 'ahmad',
            'password' => 'password',
        ]);
        $userResponse->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($this->author);

        // Logout
        $this->post(route('logout'));

        // Admin login
        $adminResponse = $this->post(route('login'), [
            'login' => 'admin@aksara.id',
            'password' => 'password',
        ]);
        $adminResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $this->author->update(['is_active' => false]);

        $response = $this->post(route('login'), [
            'login' => 'ahmad',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_reader_view_increments_views_and_records_history(): void
    {
        $this->actingAs($this->reader);

        $initialViews = $this->communityBook->views_count;

        $response = $this->get(route('reader.show', [
            'book' => $this->communityBook->slug,
            'chapter_number' => 1,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Bab Pembuka Komunitas');

        // Views count incremented
        $this->assertEquals($initialViews + 1, $this->communityBook->fresh()->views_count);

        // Reading history recorded
        $this->assertDatabaseHas('reading_histories', [
            'user_id' => $this->reader->id,
            'book_id' => $this->communityBook->id,
            'last_chapter_id' => $this->communityChapter->id,
        ]);
    }

    public function test_reader_can_post_and_delete_comment(): void
    {
        $this->actingAs($this->reader);

        // Post comment
        $response = $this->post(route('chapters.comment.store', $this->communityChapter->id), [
            'body' => 'Tulisan yang sangat menginspirasi!',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('comments', [
            'chapter_id' => $this->communityChapter->id,
            'user_id' => $this->reader->id,
            'body' => 'Tulisan yang sangat menginspirasi!',
        ]);

        $comment = Comment::where('user_id', $this->reader->id)->first();

        // Delete comment
        $delResponse = $this->delete(route('comments.destroy', $comment->id));
        $delResponse->assertRedirect();
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_user_can_follow_and_cannot_self_follow(): void
    {
        $this->actingAs($this->reader);

        // Follow author
        $this->post(route('author.follow', $this->author->username));
        $this->assertTrue($this->reader->isFollowing($this->author));

        // Unfollow
        $this->post(route('author.follow', $this->author->username));
        $this->assertFalse($this->reader->isFollowing($this->author));

        // Self-follow protection (PRD 6.3)
        $selfResponse = $this->post(route('author.follow', $this->reader->username));
        $selfResponse->assertSessionHas('error');
        $this->assertFalse($this->reader->isFollowing($this->reader));
    }

    public function test_following_feed_displays_chapters_from_followed_authors(): void
    {
        $this->actingAs($this->reader);
        $this->reader->following()->attach($this->author->id, ['created_at' => now()]);

        $response = $this->get(route('following'));

        $response->assertStatus(200);
        $response->assertSee('Bab Pembuka Komunitas');
        $response->assertSee($this->author->name);
    }

    public function test_bookmark_and_library(): void
    {
        $this->actingAs($this->reader);

        // Add bookmark
        $this->post(route('books.bookmark', $this->communityBook->slug));
        $this->assertTrue($this->communityBook->isBookmarkedBy($this->reader));

        // View library
        $response = $this->get(route('library'));
        $response->assertStatus(200);
        $response->assertSee($this->communityBook->title);

        // Remove bookmark
        $this->post(route('books.bookmark', $this->communityBook->slug));
        $this->assertFalse($this->communityBook->isBookmarkedBy($this->reader));
    }

    public function test_author_studio_crud_and_ownership_protection(): void
    {
        $this->actingAs($this->author);

        // Author can view studio
        $response = $this->get(route('studio.index'));
        $response->assertStatus(200);
        $response->assertSee($this->communityBook->title);

        // Author can create book
        $createResponse = $this->post(route('studio.store'), [
            'title' => 'Buku Kedua Saya',
            'category_id' => $this->category->id,
            'synopsis' => 'Sinopsis buku kedua',
            'status' => 'published',
        ]);
        $createResponse->assertRedirect();
        $this->assertDatabaseHas('books', ['title' => 'Buku Kedua Saya']);

        $newBook = Book::where('title', 'Buku Kedua Saya')->first();

        // Ownership check: reader cannot edit author's book (PRD 6.1 -> 403 Forbidden)
        $this->actingAs($this->reader);
        $unauthorizedEdit = $this->get(route('studio.edit', $newBook->slug));
        $unauthorizedEdit->assertStatus(403);

        $unauthorizedUpdate = $this->put(route('studio.update', $newBook->slug), [
            'title' => 'Judul Dibajak',
            'category_id' => $this->category->id,
            'synopsis' => 'Sinopsis dibajak',
            'status' => 'draft',
        ]);
        $unauthorizedUpdate->assertStatus(403);
    }

    public function test_author_can_set_book_cover_from_public_image_url(): void
    {
        Storage::fake('public');
        Http::preventStrayRequests();
        Http::fake([
            'https://93.184.216.34/cover.png' => Http::response(
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M/wHwAF/gJ/7pQxAAAAAElFTkSuQmCC'),
                200,
                ['Content-Type' => 'image/png'],
            ),
        ]);
        $this->actingAs($this->author);

        $response = $this->put(route('studio.update', $this->communityBook->slug), [
            'title' => $this->communityBook->title,
            'category_id' => $this->category->id,
            'synopsis' => $this->communityBook->synopsis,
            'cover_url' => 'https://93.184.216.34/cover.png',
            'status' => 'draft',
        ]);

        $response->assertRedirect(route('studio.index'));
        $coverPath = $this->communityBook->fresh()->cover_path;
        $this->assertNotNull($coverPath);
        Storage::disk('public')->assertExists($coverPath);
    }

    public function test_admin_control_panel_access_and_moderation(): void
    {
        // Non-admin cannot access admin panel
        $this->actingAs($this->reader);
        $forbiddenResponse = $this->get(route('admin.dashboard'));
        $forbiddenResponse->assertStatus(403);

        // Admin can access dashboard
        $this->actingAs($this->admin);
        $dashboardResponse = $this->get(route('admin.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Dashboard Statistik');
        $dashboardResponse->assertSee('Pengunjung Hari Ini');

        // Admin can suspend community book
        $suspendResponse = $this->post(route('admin.books-community.suspend', $this->communityBook->slug), [
            'suspend_reason' => 'Konten melanggar ketentuan komunitas',
        ]);
        $suspendResponse->assertRedirect();
        $this->assertEquals('suspended', $this->communityBook->fresh()->status);
        $this->assertEquals('Konten melanggar ketentuan komunitas', $this->communityBook->fresh()->suspend_reason);

        // Suspended book cannot be published by author (PRD 4.2 F-04)
        $this->actingAs($this->author);
        $republishResponse = $this->put(route('studio.update', $this->communityBook->slug), [
            'title' => $this->communityBook->title,
            'category_id' => $this->category->id,
            'synopsis' => $this->communityBook->synopsis,
            'status' => 'published',
        ]);
        $republishResponse->assertSessionHas('error');
        $this->assertEquals('suspended', $this->communityBook->fresh()->status);

        // Admin restores book
        $this->actingAs($this->admin);
        $restoreResponse = $this->post(route('admin.books-community.restore', $this->communityBook->slug));
        $restoreResponse->assertRedirect();
        $this->assertEquals('published', $this->communityBook->fresh()->status);
        $this->assertNull($this->communityBook->fresh()->suspend_reason);
    }

    public function test_admin_category_and_user_management(): void
    {
        $this->actingAs($this->admin);

        // Create Category
        $catResponse = $this->post(route('admin.categories.store'), [
            'name' => 'Filsafat Kuno',
        ]);
        $catResponse->assertRedirect();
        $this->assertDatabaseHas('categories', ['name' => 'Filsafat Kuno']);

        // Toggle User Status
        $toggleStatus = $this->post(route('admin.users.toggle-status', $this->author->id));
        $toggleStatus->assertRedirect();
        $this->assertFalse($this->author->fresh()->is_active);

        // Toggle User Role
        $toggleRole = $this->post(route('admin.users.toggle-role', $this->author->id));
        $toggleRole->assertRedirect();
        $this->assertEquals('admin', $this->author->fresh()->role);
    }

    public function test_collapsible_sidebar_elements_rendered(): void
    {
        // 1. Check Studio & App layout sidebar
        $this->actingAs($this->author);
        $response = $this->get(route('studio.index'));
        $response->assertStatus(200);
        $response->assertSee('id="desktopSidebar"', false);
        $response->assertSee('desktop-sidebar-toggle', false);
        $response->assertSee('sidebar-tooltip', false);
        $response->assertSee('sidebar-collapsed-show', false);
        $response->assertSee('id="mainContentArea"', false);

        // 2. Check Admin layout sidebar
        $this->actingAs($this->admin);
        $adminResponse = $this->get(route('admin.dashboard'));
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('id="desktopSidebar"', false);
        $adminResponse->assertSee('desktop-sidebar-toggle', false);
        $adminResponse->assertSee('sidebar-tooltip', false);
        $adminResponse->assertSee('sidebar-collapsed-show', false);
        $adminResponse->assertSee('id="mainContentArea"', false);
    }
}

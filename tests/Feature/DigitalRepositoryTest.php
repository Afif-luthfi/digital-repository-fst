<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Document;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DigitalRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_is_public_and_language_switcher_works(): void
    {
        $this->get('/')->assertOk()->assertSee('Digital Repository FST', false);
        $this->get(route('locale.set', 'en'))->assertRedirect();
        $this->get('/')->assertOk();
    }

    public function test_register_login_logout(): void
    {
        $this->get('/register')->assertOk();
        $this->post('/register', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('my-documents.index'));

        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post('/login', ['email' => 'budi@example.com', 'password' => 'password123'])
            ->assertRedirect(route('my-documents.index'));
        $this->assertAuthenticated();
    }

    public function test_duplicate_email_rejected(): void
    {
        User::factory()->create(['email' => 'dup@example.com']);
        $this->post('/register', [
            'name' => 'X', 'email' => 'dup@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');
    }

    public function test_password_is_hashed(): void
    {
        $this->post('/register', [
            'name' => 'X', 'email' => 'x@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ]);
        $user = User::where('email', 'x@example.com')->firstOrFail();
        $this->assertNotSame('password123', $user->password);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_upload_valid_pdf_creates_document(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->seedCatalog();

        $pdf = UploadedFile::fake()->createWithContent('makalah.pdf', "%PDF-1.4\n%fake body", 'application/pdf');

        $this->post(route('my-documents.store'), [
            'title' => 'Penelitian Uji',
            'author' => 'Penulis',
            'publication_year' => 2024,
            'abstract' => 'Abstrak uji.',
            'category_id' => Category::first()->id,
            'study_program_id' => StudyProgram::first()->id,
            'keywords' => 'a, b',
            'pdf' => $pdf,
        ])->assertRedirect();

        $doc = Document::firstOrFail();
        $this->assertSame(1, Document::count());
        $this->assertSame($user->id, (int) $doc->user_id);
        $this->assertStringEndsWith('.pdf', $doc->file_path);
        $this->assertSame('makalah.pdf', $doc->original_filename);
        Storage::disk('local')->assertExists($doc->file_path);
    }

    public function test_non_pdf_rejected(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create());
        $this->seedCatalog();

        $this->post(route('my-documents.store'), [
            'title' => 'Jahat', 'author' => 'X', 'publication_year' => 2024, 'abstract' => 'a',
            'category_id' => Category::first()->id, 'study_program_id' => StudyProgram::first()->id,
            'pdf' => UploadedFile::fake()->create('evil.exe', 10, 'application/x-msdownload'),
        ])->assertSessionHasErrors('pdf');

        $this->assertSame(0, Document::count());
    }

    public function test_fake_pdf_magic_bytes_rejected(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create());
        $this->seedCatalog();

        $this->post(route('my-documents.store'), [
            'title' => 'Palsu', 'author' => 'X', 'publication_year' => 2024, 'abstract' => 'a',
            'category_id' => Category::first()->id, 'study_program_id' => StudyProgram::first()->id,
            'pdf' => UploadedFile::fake()->createWithContent('fake.pdf', 'not really a pdf', 'application/pdf'),
        ])->assertSessionHasErrors('pdf');

        $this->assertSame(0, Document::count());
    }

    public function test_search_filter_and_pagination_query_string(): void
    {
        $this->seedCatalog();
        $this->makeDocument(['title' => 'Jaringan Komputer', 'author' => 'Andi', 'publication_year' => 2020]);
        $this->makeDocument(['title' => 'Aljabar Linear', 'author' => 'Siti', 'publication_year' => 2021]);

        $this->get('/?q=jaringan')->assertOk()->assertSee('Jaringan Komputer')->assertDontSee('Aljabar Linear');
        $this->get('/?q=JARINGAN')->assertSee('Jaringan Komputer'); // case-insensitive
        $this->get('/?author_x=1&q=andi')->assertSee('Jaringan Komputer'); // partial match
        $this->get('/?year=2021')->assertSee('Aljabar Linear')->assertDontSee('Jaringan Komputer');
        $this->get('/?q=tidakada')->assertOk()->assertDontSee('Jaringan Komputer');
    }

    public function test_owner_and_admin_can_edit_others_cannot(): void
    {
        $this->seedCatalog();
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $doc = $this->makeDocument(['user_id' => $owner->id]);

        $this->actingAs($other)->get(route('my-documents.edit', $doc))->assertForbidden();
        $this->actingAs($other)->delete(route('my-documents.destroy', $doc))->assertForbidden();
        $this->actingAs($owner)->get(route('my-documents.edit', $doc))->assertOk();
        $this->actingAs($admin)->get(route('my-documents.edit', $doc))->assertOk();
    }

    public function test_delete_removes_physical_pdf(): void
    {
        Storage::fake('local');
        $this->seedCatalog();
        $owner = User::factory()->create();
        $path = 'pdfs/20240101_test.pdf';
        Storage::disk('local')->put($path, "%PDF-1.4\nx");
        $doc = $this->makeDocument(['user_id' => $owner->id, 'file_path' => $path]);

        $this->actingAs($owner)->delete(route('my-documents.destroy', $doc))->assertRedirect();

        $this->assertSame(0, Document::count());
        Storage::disk('local')->assertMissing($path);
    }

    public function test_admin_routes_require_admin(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.users'))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_download_increments_count_and_bookmark_toggles(): void
    {
        Storage::fake('local');
        $this->seedCatalog();
        $user = User::factory()->create();
        $path = 'pdfs/d.pdf';
        Storage::disk('local')->put($path, "%PDF-1.4\nx");
        $doc = $this->makeDocument(['file_path' => $path]);

        $this->actingAs($user)->get(route('documents.download', $doc))->assertOk();
        $this->assertSame(1, $doc->fresh()->download_count);

        $this->actingAs($user)->post(route('bookmarks.toggle', $doc))->assertRedirect();
        $this->assertDatabaseHas('bookmarks', ['user_id' => $user->id, 'document_id' => $doc->id]);
        $this->actingAs($user)->post(route('bookmarks.toggle', $doc))->assertRedirect();
        $this->assertDatabaseMissing('bookmarks', ['user_id' => $user->id, 'document_id' => $doc->id]);
    }

    public function test_review_rating_upsert_and_access_history(): void
    {
        $this->seedCatalog();
        $user = User::factory()->create();
        $doc = $this->makeDocument();

        $this->actingAs($user)->post(route('reviews.store', $doc), ['rating' => 5, 'comment' => '<script>x</script>'])->assertRedirect();
        $this->actingAs($user)->post(route('reviews.store', $doc), ['rating' => 3])->assertRedirect();

        $this->assertSame(1, $doc->reviews()->count());
        $this->assertSame(3, $doc->reviews()->first()->rating);

        $this->actingAs($user)->get(route('documents.show', $doc))->assertOk();
        $this->assertDatabaseHas('access_histories', ['user_id' => $user->id, 'document_id' => $doc->id]);
    }

    private function seedCatalog(): void
    {
        Category::insert([
            ['slug' => 'jurnal', 'name_id' => 'Jurnal', 'name_en' => 'Journal'],
        ]);
        StudyProgram::insert([
            ['code' => 'TEKIN', 'name_id' => 'Teknik Informatika', 'name_en' => 'Informatics', 'created_at' => now()],
        ]);
    }

    private function makeDocument(array $attrs = []): Document
    {
        return Document::create(array_merge([
            'user_id' => null,
            'category_id' => Category::first()->id,
            'study_program_id' => StudyProgram::first()->id,
            'title' => 'Dokumen Uji',
            'author' => 'Penulis',
            'publication_year' => 2024,
            'abstract' => 'Abstrak',
            'keywords' => null,
            'file_path' => 'pdfs/x.pdf',
            'file_size' => 10,
            'original_filename' => 'x.pdf',
        ], $attrs));
    }
}

<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Tests\TestCase;

class CategoryShowcaseTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
    }

    public function test_university_category_pills_and_books_catalog_render(): void
    {
        $user = User::where('role', 'member')->first() ?? User::first();

        $techCat = Category::where('slug', 'technology')->first();
        $this->assertNotNull($techCat);

        $response = $this->actingAs($user)
            ->withSession(['locale' => 'km'])
            ->get(route('books.index', ['category_id' => $techCat->id]));

        $response->assertStatus(200);

        // Verify Category Navigation Pills
        $response->assertSee('ទាំងអស់');
        $response->assertSee('បច្ចេកវិទ្យា និងវិទ្យាសាស្ត្រកុំព្យូទ័រ');
        $response->assertSee('ពាណិជ្ជកម្ម និងការគ្រប់គ្រង');
        $response->assertSee('ភាសាបរទេស និងទំនាក់ទំនង');

        // Verify Sort & Filter controls
        $response->assertSee('ថ្មីៗ');
        $response->assertSee('តម្រង');

        // Verify University CS / Software Engineering book
        $response->assertSee('Clean Code');
    }

    public function test_slideover_filter_drawer_contains_five_fields_and_actions(): void
    {
        $user = User::where('role', 'member')->first() ?? User::first();

        $response = $this->actingAs($user)
            ->withSession(['locale' => 'km'])
            ->get(route('books.index'));

        $response->assertStatus(200);

        // Filter Drawer Title & Subtitle
        $response->assertSee('តម្រង');
        $response->assertSee('រួមបញ្ចូលគ្នាដើម្បីបង្រួមលទ្ធផល');

        // The 5 Filter Fields
        $response->assertSee('ប្រភេទ');
        $response->assertSee('ប្រភេទរង');
        $response->assertSee('កម្រិតអប់រំ');
        $response->assertSee('មុខវិជ្ជា');
        $response->assertSee('ឆ្នាំសិក្សា');

        // Action Buttons
        $response->assertSee('សម្អាតតម្រង');
        $response->assertSee('អនុវត្ត');

        // Filtering by Education Level and Subject
        $filterResponse = $this->actingAs($user)->get(route('books.index', [
            'education_level' => 'បរិញ្ញាបត្រ',
            'subject' => 'Software Engineering',
        ]));
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Software Engineering');
    }

    public function test_book_bundles_page_renders_university_collections(): void
    {
        $user = User::where('role', 'member')->first() ?? User::first();

        // Check index page link to bundles
        $indexResponse = $this->actingAs($user)
            ->withSession(['locale' => 'km'])
            ->get(route('books.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee(route('books.bundles'));
        $indexResponse->assertSee('បណ្តុំសៀវភៅ');

        // Check bundles page
        $response = $this->actingAs($user)
            ->withSession(['locale' => 'km'])
            ->get(route('books.bundles'));
        $response->assertStatus(200);

        $response->assertSee('បណ្ណាល័យ');
        $response->assertSee('បណ្តុំសៀវភៅ');
        $response->assertSee('សៀវភៅដែលបានរៀបជាក្រុមតាមមហាវិទ្យាល័យ និងតាមជំនាញសិក្សា ដើម្បីងាយស្រួលស្វែងរក។');
        $response->assertSee('ត្រឡប់ទៅបណ្ណាល័យ');
        $response->assertSee(route('books.bundles.show', 'software-engineering'));
        $response->assertSee(route('books.bundles.show', 'business-startup'));
    }

    public function test_software_engineering_bundle_show_page_and_legacy_alias(): void
    {
        $user = User::where('role', 'member')->first() ?? User::first();

        $response = $this->actingAs($user)
            ->withSession(['locale' => 'km'])
            ->get(route('books.bundles.show', 'software-engineering'));
        $response->assertStatus(200);
        $response->assertSee('បណ្ណាល័យ');
        $response->assertSee('បណ្តុំសៀវភៅ');
        $response->assertSee('ត្រឡប់ទៅបណ្តុំសៀវភៅ');
        $response->assertSee('Clean Code');

        // Legacy alias still resolves cleanly instead of 404
        $aliasResponse = $this->actingAs($user)->get(route('books.bundles.show', 'teacher-training'));
        $aliasResponse->assertStatus(200);
        $aliasResponse->assertSee('Clean Code');
    }
}

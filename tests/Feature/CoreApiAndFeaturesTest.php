<?php

namespace Tests\Feature;

use App\Mail\PasswordResetCodeMail;
use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CoreApiAndFeaturesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->artisan('db:seed');
    }

    public function test_system_only_seeds_two_official_roles(): void
    {
        $roles = User::select('role')->distinct()->pluck('role')->all();
        $this->assertNotContains('manager', $roles);
        $this->assertContains('admin', $roles);
        $this->assertContains('member', $roles);
    }

    public function test_unauthenticated_request_is_redirected_and_not_auto_logged_in_as_admin(): void
    {
        $this->get(route('settings.users.create')); // GET not supported, test admin route
        $response = $this->get(route('members.index'));
        $response->assertRedirect(route('login'));
        $this->assertGuest();

        $jsonResponse = $this->getJson(route('members.index'));
        $jsonResponse->assertStatus(401);
    }

    public function test_out_of_stock_book_reservation_tells_user_pdf_is_still_available(): void
    {
        $member = User::where('role', 'member')->first();
        $book = Book::create([
            'title' => 'Out of Stock Test Book',
            'author' => 'Test Author',
            'total_copies' => 2,
            'available_copies' => 0,
            'location_shelf' => 'Shelf T-01',
            'pdf_file' => '/uploads/pdfs/sample.pdf',
            'allow_pdf_download' => true,
        ]);

        // Web AJAX reserve returns informative 422 message
        $webRes = $this->actingAs($member)->postJson(route('books.reserve', $book));
        $webRes->assertStatus(422)
            ->assertJson(['success' => false]);
        $this->assertStringContainsString('PDF', $webRes->json('message'));

        // Mobile API reserve returns matching 422 message
        $apiRes = $this->withHeaders([
            'X-User-Id' => (string) $member->id,
            'Accept' => 'application/json',
        ])->post('/api/books/' . $book->id . '/reserve');
        $apiRes->assertStatus(422)
            ->assertJson(['success' => false]);
        $this->assertStringContainsString('PDF', $apiRes->json('message'));
    }

    public function test_pdf_download_tracking_endpoint_respects_allow_pdf_download_flag(): void
    {
        $book = Book::create([
            'title' => 'Downloadable PDF Book',
            'author' => 'Test Author',
            'total_copies' => 3,
            'available_copies' => 3,
            'location_shelf' => 'Shelf T-02',
            'pdf_file' => 'https://example.com/test.pdf',
            'allow_pdf_download' => true,
            'downloads_count' => 0,
        ]);

        $res = $this->postJson('/api/books/' . $book->id . '/download');
        $res->assertStatus(200)
            ->assertJson(['success' => true, 'downloads_count' => 1]);

        $lockedBook = Book::create([
            'title' => 'Locked PDF Book',
            'author' => 'Test Author',
            'total_copies' => 3,
            'available_copies' => 3,
            'location_shelf' => 'Shelf T-03',
            'pdf_file' => 'https://example.com/locked.pdf',
            'allow_pdf_download' => false,
        ]);

        $lockedRes = $this->postJson('/api/books/' . $lockedBook->id . '/download');
        $lockedRes->assertStatus(403)
            ->assertJson(['success' => false]);
    }

    public function test_forgot_password_sends_six_digit_otp_and_resets_password(): void
    {
        Mail::fake();

        $user = User::where('role', 'member')->first();
        $capturedOtp = null;

        // Request OTP via API
        $forgotRes = $this->postJson('/api/forgot-password', [
            'email' => $user->email,
        ]);
        $forgotRes->assertStatus(200)
            ->assertJson(['success' => true]);

        Mail::assertSent(PasswordResetCodeMail::class, function (PasswordResetCodeMail $mail) use ($user, &$capturedOtp) {
            $capturedOtp = $mail->otpCode;
            return $mail->hasTo($user->email) && preg_match('/^\d{6}$/', $mail->otpCode) === 1;
        });

        $this->assertNotNull($capturedOtp);
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);

        // Reset password using captured 6-digit OTP
        $resetRes = $this->postJson('/api/reset-password', [
            'email' => $user->email,
            'otp' => $capturedOtp,
            'password' => 'NewSecurePass123',
            'password_confirmation' => 'NewSecurePass123',
        ]);
        $resetRes->assertStatus(200)
            ->assertJson(['success' => true]);

        $user->refresh();
        $this->assertTrue(Hash::check('NewSecurePass123', $user->password));
        $this->assertNull(DB::table('password_reset_tokens')->where('email', $user->email)->first());
    }

    public function test_mobile_api_catalog_and_user_endpoints_return_expected_payloads(): void
    {
        $member = User::where('role', 'member')->first();
        $headers = [
            'X-User-Id' => (string) $member->id,
            'Accept' => 'application/json',
        ];

        $this->getJson('/api/books', $headers)->assertStatus(200);
        $this->getJson('/api/books/search?query=Clean', $headers)->assertStatus(200);
        $this->getJson('/api/books/recommended?year=auto', $headers)
            ->assertStatus(200)
            ->assertJsonStructure(['title', 'books']);
        $this->getJson('/api/user/dashboard', $headers)->assertStatus(200);
        $this->getJson('/api/user/loans', $headers)->assertStatus(200);
        $this->getJson('/api/user/reservations', $headers)->assertStatus(200);
        $this->getJson('/api/user/saved-books', $headers)->assertStatus(200);
        $this->getJson('/api/notifications', $headers)->assertStatus(200);
    }
}

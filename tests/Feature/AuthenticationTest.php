<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_user_and_sends_a_verification_email(): void
    {
        Notification::fake();

        $response = $this->post(route('register.store'), [
            'name' => 'Taylor Reader',
            'email' => 'taylor@example.com',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ]);

        $user = User::where('email', 'taylor@example.com')->firstOrFail();

        $response->assertRedirect(route('verification.notice'));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'email' => 'taylor@example.com',
            'email_verified_at' => null,
        ]);
        $this->assertTrue(Hash::check('correct-horse-battery', $user->password));
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_authentication_pages_render(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('password.request'))->assertOk();
        $this->get(route('password.reset', [
            'token' => 'sample-token',
            'email' => 'reader@example.com',
        ]))->assertOk();

        $this->actingAs(User::factory()->unverified()->create())
            ->get(route('verification.notice'))
            ->assertOk();
    }

    public function test_login_rejects_invalid_credentials_and_accepts_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'reader@example.com',
            'password' => 'correct-horse-battery',
        ]);

        $this->from(route('login'))
            ->post(route('login.authenticate'), [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login.authenticate'), [
            'email' => $user->email,
            'password' => 'correct-horse-battery',
        ])->assertRedirect(route('book'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_login_redirects_to_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'password' => '123123',
        ]);

        $this->post(route('login.authenticate'), [
            'email' => 'admin',
            'password' => '123123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_verification_redirects_to_home_and_dashboard_is_admin_only(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));

        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('verification.notice'));

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->id,
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        $this->get($verificationUrl)
            ->assertRedirect(route('book'))
            ->assertSessionHas('status', 'email-verified');

        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        $this->actingAs($user->fresh())
            ->get(route('dashboard'))
            ->assertForbidden();

        $admin = User::factory()->admin()->create();

        \Illuminate\Support\Facades\Schema::create('categorytbl', function ($table) {
            $table->id('cateid');
            $table->string('catetitle')->nullable();
        });
        \Illuminate\Support\Facades\Schema::create('producttbl', function ($table) {
            $table->id('proid');
            $table->string('proname')->nullable();
            $table->string('author')->nullable();
            $table->string('isbn')->nullable();
            $table->unsignedBigInteger('cateid')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('qty')->default(0);
            $table->string('img1')->nullable();
        });

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk();
    }

    public function test_password_reset_email_can_be_used_to_change_the_password(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token): bool {
            $token = $notification->token;

            return true;
        });

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-correct-horse',
            'password_confirmation' => 'new-correct-horse',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('new-correct-horse', $user->fresh()->password));
    }
}

<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SecurityAndStorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('categorytbl')) {
            Schema::create('categorytbl', function (Blueprint $table) {
                $table->id('cateid');
                $table->unsignedBigInteger('userid')->nullable();
                $table->string('catetitle');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('producttbl')) {
            Schema::create('producttbl', function (Blueprint $table) {
                $table->id('proid');
                $table->unsignedBigInteger('cateid')->nullable();
                $table->string('proname');
                $table->string('author')->nullable();
                $table->string('isbn')->nullable();
                $table->text('description')->nullable();
                $table->integer('qty')->default(0);
                $table->decimal('price', 10, 2)->default(0);
                $table->string('img1')->nullable();
                $table->string('img2')->nullable();
                $table->string('img3')->nullable();
                $table->string('img4')->nullable();
                $table->timestamps();
            });
        }
    }

    public function test_security_headers_are_present_on_responses(): void
    {
        foreach ([route('book'), route('login')] as $url) {
            $response = $this->get($url);
            $response->assertOk()
                ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
                ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        }
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'buyer@example.com',
            'password' => 'valid-password-123',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from(route('login'))
                ->post(route('login.authenticate'), [
                    'email' => $user->email,
                    'password' => 'wrong-password',
                ])
                ->assertRedirect(route('login'))
                ->assertSessionHasErrors('email');
        }

        $this->from(route('login'))
            ->post(route('login.authenticate'), [
                'email' => $user->email,
                'password' => 'valid-password-123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString(
            'Too many login attempts',
            session('errors')->first('email')
        );
        $this->assertGuest();
    }

    public function test_api_permissions_protect_mutations_and_user_data(): void
    {
        $category = Category::create(['catetitle' => 'Fiction']);
        $product = Product::create([
            'cateid' => $category->cateid,
            'proname' => 'Clean Code',
            'author' => 'Robert Martin',
            'qty' => 5,
            'price' => 29.99,
        ]);

        // Public read-only catalog endpoint works
        $this->getJson('/api/category')
            ->assertOk()
            ->assertJsonPath('success', true);

        // Guests cannot mutate or inspect user data
        $this->postJson('/api/category', ['catetitle' => 'Hacked'])->assertUnauthorized();
        $this->deleteJson('/api/product/'.$product->proid)->assertUnauthorized();
        $this->getJson('/api/users')->assertUnauthorized();
        $this->getJson('/api/categories/by-user')->assertUnauthorized();

        // Verified non-admin users are forbidden
        $customer = User::factory()->create();
        $this->actingAs($customer)
            ->postJson('/api/category', ['catetitle' => 'Hacked'])
            ->assertForbidden();
        $this->actingAs($customer)
            ->deleteJson('/api/product/'.$product->proid)
            ->assertForbidden();
        $this->actingAs($customer)
            ->getJson('/api/users')
            ->assertForbidden();
        $this->actingAs($customer)
            ->getJson('/api/categories/by-user')
            ->assertForbidden();

        // Verified admin users are allowed
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->postJson('/api/category', ['catetitle' => 'Science'])
            ->assertCreated()
            ->assertJsonPath('success', true);

        $this->actingAs($admin)
            ->getJson('/api/users')
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_storefront_navbar_search_filter_and_cart_lifecycle(): void
    {
        $fiction = Category::create(['catetitle' => 'Fiction']);
        $tech = Category::create(['catetitle' => 'Technology']);

        $bookA = Product::create([
            'cateid' => $fiction->cateid,
            'proname' => 'Dune',
            'author' => 'Frank Herbert',
            'isbn' => '9780441172719',
            'qty' => 10,
            'price' => 18.50,
        ]);
        $bookB = Product::create([
            'cateid' => $tech->cateid,
            'proname' => 'Laravel Up & Running',
            'author' => 'Matt Stauffer',
            'qty' => 3,
            'price' => 35.00,
        ]);

        $response = $this->get(route('book'));
        $response->assertOk()
            ->assertSee('Dune')
            ->assertSee('Laravel Up & Running')
            ->assertDontSee('furniture store')
            ->assertDontSee('index-1.html')
            ->assertDontSee('blog.html')
            ->assertDontSee('Flow Slim Armchair');

        // Search filter
        $this->get(route('book', ['q' => 'Frank Herbert']))
            ->assertOk()
            ->assertSee('Dune')
            ->assertDontSee('Laravel Up & Running');

        // Category filter
        $this->get(route('book', ['category' => $tech->cateid]))
            ->assertOk()
            ->assertSee('Laravel Up & Running')
            ->assertDontSee('Dune');

        // Cart add -> remove -> clear
        $this->postJson(route('book.cart.add', $bookA), ['quantity' => 2])
            ->assertOk()
            ->assertJsonPath('count', 2)
            ->assertJsonPath('total', 37);

        $this->postJson(route('book.cart.add', $bookB), ['quantity' => 1])
            ->assertOk()
            ->assertJsonPath('count', 3);

        $this->deleteJson(route('book.cart.remove', $bookA))
            ->assertOk()
            ->assertJsonPath('count', 1);

        $this->deleteJson(route('book.cart.clear'))
            ->assertOk()
            ->assertJsonPath('count', 0);
    }

    public function test_admin_products_search_filters_inventory(): void
    {
        $category = Category::create(['catetitle' => 'Programming']);
        Product::create([
            'cateid' => $category->cateid,
            'proname' => 'Domain Driven Design',
            'author' => 'Eric Evans',
            'qty' => 4,
            'price' => 45.00,
        ]);
        Product::create([
            'cateid' => $category->cateid,
            'proname' => 'Gardening Basics',
            'author' => 'Jane Doe',
            'qty' => 12,
            'price' => 14.00,
        ]);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('products', ['q' => 'Evans']))
            ->assertOk()
            ->assertSee('Domain Driven Design')
            ->assertDontSee('Gardening Basics');
    }

    public function test_admin_can_filter_products_and_adjust_stock_quickly(): void
    {
        $fiction = Category::create(['catetitle' => 'Fiction']);
        $history = Category::create(['catetitle' => 'History']);

        $lowBook = Product::create([
            'cateid' => $fiction->cateid,
            'proname' => 'Sapiens',
            'qty' => 2,
            'price' => 22.00,
        ]);
        $stockedBook = Product::create([
            'cateid' => $history->cateid,
            'proname' => 'World History',
            'qty' => 15,
            'price' => 30.00,
        ]);

        // Non-admin cannot adjust stock
        $customer = User::factory()->create();
        $this->actingAs($customer)
            ->patch(route('product.stock.update', $lowBook), ['delta' => 5])
            ->assertForbidden();

        // Admin filters by low stock and category
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->get(route('products', ['stock' => 'low']))
            ->assertOk()
            ->assertSee('Sapiens')
            ->assertDontSee('World History');

        $this->actingAs($admin)
            ->get(route('products', ['category' => $history->cateid]))
            ->assertOk()
            ->assertViewHas('products', fn ($paginator) => $paginator->pluck('proname')->all() === ['World History']);

        // Quick +5 restock
        $this->actingAs($admin)
            ->from(route('dashboard'))
            ->patch(route('product.stock.update', $lowBook), ['delta' => 5])
            ->assertRedirect(route('dashboard'));
        $this->assertSame(7, $lowBook->fresh()->qty);

        // Exact qty update
        $this->actingAs($admin)
            ->from(route('products'))
            ->patch(route('product.stock.update', $stockedBook), ['qty' => 0])
            ->assertRedirect(route('products'));
        $this->assertSame(0, $stockedBook->fresh()->qty);
    }
}

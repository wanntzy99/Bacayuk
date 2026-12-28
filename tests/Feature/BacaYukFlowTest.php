<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Promo;
use App\Models\Publisher;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BacaYukFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_search_and_filters_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Laskar Pelangi')
            ->assertSee('Filosofi Teras');

        $this->get('/books?q=Laravel')
            ->assertStatus(200)
            ->assertSee('Mastering Laravel & MySQL')
            ->assertDontSee('Laskar Pelangi');

        $this->get('/books?category=teknologi-pemrograman')
            ->assertStatus(200)
            ->assertSee('Clean Code Edisi Bahasa Indonesia');

        $this->get('/books?publisher=bentang-pustaka')
            ->assertStatus(200)
            ->assertSee('Laskar Pelangi')
            ->assertDontSee('Bumi Manusia');

        $this->get('/books/filosofi-teras')
            ->assertStatus(200)
            ->assertSee('Henry Manampiring')
            ->assertSee('Ulasan Pembaca');
    }

    public function test_role_based_authentication_and_admin_protection(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Register creates customer role
        $res = $this->post('/register', [
            'name' => 'Pembeli Baru',
            'email' => 'baru@bacayuk.local',
            'phone' => '08123456789',
            'address' => 'Jl. Merdeka No. 10',
            'city' => 'Surabaya',
            'postal_code' => '60111',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);
        $res->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', [
            'email' => 'baru@bacayuk.local',
            'role' => User::ROLE_CUSTOMER,
        ]);

        // Customer cannot access admin dashboard
        $this->get('/admin')->assertStatus(403);

        // Logout & login as Admin
        $this->post('/logout')->assertRedirect(route('home'));

        $this->post('/login', [
            'email' => 'admin@bacayuk.local',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Ringkasan Toko BacaYuk');
    }

    public function test_end_to_end_purchase_payment_verification_tracking_and_review(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $customer = User::where('email', 'pembeli@bacayuk.local')->firstOrFail();
        $admin = User::where('email', 'admin@bacayuk.local')->firstOrFail();
        $book = Book::where('slug', 'bumi-manusia')->firstOrFail();
        $initialStock = $book->stock;

        // 1. Customer adds book to cart
        $this->actingAs($customer)
            ->post(route('cart.add', $book), ['quantity' => 2])
            ->assertRedirect();

        $this->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee('Bumi Manusia');

        // 2. Promo validation endpoint
        $this->postJson(route('checkout.validate-promo'), ['code' => 'BACAYUK10'])
            ->assertStatus(200)
            ->assertJson(['valid' => true, 'promo_code' => 'BACAYUK10']);

        // 3. Checkout creates order & decrements stock
        $checkoutRes = $this->post(route('checkout.store'), [
            'recipient_name' => 'Budi Santoso',
            'recipient_phone' => '081234567890',
            'shipping_address' => 'Jl. Melati No. 18',
            'shipping_city' => 'Jakarta Selatan',
            'shipping_postal_code' => '12160',
            'shipping_zone' => 'Jabodetabek',
            'shipping_courier' => 'JNE Reguler',
            'bank_name' => 'BCA',
            'promo_code' => 'BACAYUK10',
        ]);

        $order = Order::latest('id')->firstOrFail();
        $checkoutRes->assertRedirect(route('orders.show', $order->order_number));
        $this->assertEquals(Order::STATUS_PENDING_PAYMENT, $order->status);
        $this->assertEquals($initialStock - 2, $book->fresh()->stock);
        $this->assertGreaterThan(0, $order->discount_amount);

        // 4. Customer submits manual payment confirmation with proof upload
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $proof = UploadedFile::fake()->createWithContent('bukti-transfer.png', $pngBytes);
        $this->post(route('orders.confirm-payment', $order->order_number), [
            'sender_bank' => 'BCA',
            'sender_account_name' => 'Budi Santoso',
            'payment_proof' => $proof,
        ])->assertRedirect();

        $order->refresh();
        $this->assertEquals(Order::STATUS_AWAITING_VERIFICATION, $order->status);
        Storage::disk('public')->assertExists($order->payment_proof);

        // 5. Admin verifies payment -> processing
        $this->actingAs($admin)
            ->post(route('admin.orders.verify-payment', $order->order_number))
            ->assertRedirect();
        $this->assertEquals(Order::STATUS_PROCESSING, $order->fresh()->status);

        // 6. Admin cannot set shipped without tracking number
        $this->patch(route('admin.orders.update-status', $order->order_number), [
            'status' => Order::STATUS_SHIPPED,
            'tracking_number' => '',
        ])->assertSessionHas('error');

        // 7. Admin sets shipped with tracking number
        $this->patch(route('admin.orders.update-status', $order->order_number), [
            'status' => Order::STATUS_SHIPPED,
            'tracking_number' => 'JNE-TEST-998877',
        ])->assertRedirect();

        $order->refresh();
        $this->assertEquals(Order::STATUS_SHIPPED, $order->status);
        $this->assertEquals('JNE-TEST-998877', $order->tracking_number);

        // 8. Public tracking finds the order by tracking number
        $this->get(route('orders.track', ['code' => 'JNE-TEST-998877']))
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('JNE-TEST-998877');

        // 9. Customer marks order received -> completed & writes review
        $this->actingAs($customer)
            ->post(route('orders.mark-received', $order->order_number))
            ->assertRedirect();
        $this->assertEquals(Order::STATUS_COMPLETED, $order->fresh()->status);

        $this->post(route('reviews.store', $book), [
            'rating' => 5,
            'comment' => 'Karya sastra klasik yang wajib dibaca, pengiriman cepat.',
        ])->assertRedirect();

        $this->get(route('books.show', $book->slug))
            ->assertStatus(200)
            ->assertSee('Karya sastra klasik yang wajib dibaca');
    }

    public function test_admin_crud_and_order_cancellation_restores_stock(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@bacayuk.local')->firstOrFail();
        $category = Category::firstOrFail();
        $publisher = Publisher::firstOrFail();

        $this->actingAs($admin);

        // Create Category, Publisher, Promo, Book with uploaded cover
        $this->post(route('admin.categories.store'), ['name' => 'Komik Lokal', 'description' => 'Cergam'])
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['slug' => 'komik-lokal']);

        $this->post(route('admin.publishers.store'), ['name' => 'Penerbit Indie', 'city' => 'Malang'])
            ->assertRedirect(route('admin.publishers.index'));
        $this->assertDatabaseHas('publishers', ['slug' => 'penerbit-indie']);

        $this->post(route('admin.promos.store'), [
            'code' => 'MERDEKA20',
            'name' => 'Promo Merdeka',
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'min_purchase' => 50000,
            'is_active' => '1',
        ])->assertRedirect(route('admin.promos.index'));
        $this->assertDatabaseHas('promos', ['code' => 'MERDEKA20']);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $cover = UploadedFile::fake()->createWithContent('sampul.png', $pngBytes);
        $this->post(route('admin.books.store'), [
            'category_id' => $category->id,
            'publisher_id' => $publisher->id,
            'title' => 'Buku Uji Coba Lokal',
            'author' => 'Penulis Uji',
            'price' => 75000,
            'stock' => 15,
            'weight_grams' => 300,
            'description' => 'Deskripsi buku uji coba lengkap.',
            'cover_image' => $cover,
            'is_active' => '1',
        ])->assertRedirect(route('admin.books.index'));

        $createdBook = Book::where('slug', 'buku-uji-coba-lokal')->firstOrFail();
        Storage::disk('public')->assertExists($createdBook->cover_image);

        // Cancel existing awaiting order and confirm stock is restored
        $awaitingOrder = Order::where('status', Order::STATUS_AWAITING_VERIFICATION)->with('items')->firstOrFail();
        $itemBook = Book::findOrFail($awaitingOrder->items->first()->book_id);
        $stockBeforeCancel = $itemBook->stock;

        $this->patch(route('admin.orders.update-status', $awaitingOrder->order_number), [
            'status' => Order::STATUS_CANCELLED,
            'admin_notes' => 'Pembayaran dibatalkan atas permintaan pembeli.',
        ])->assertRedirect();

        $this->assertEquals(Order::STATUS_CANCELLED, $awaitingOrder->fresh()->status);
        $this->assertEquals($stockBeforeCancel + $awaitingOrder->items->first()->quantity, $itemBook->fresh()->stock);
    }

    public function test_port_8000_serves_only_customer_and_uses_customer_cookie(): void
    {
        $this->seed(DatabaseSeeder::class);

        $customerUrl = 'http://127.0.0.1:8000';

        // Storefront works and sets bacayuk_customer_session cookie
        $res = $this->get($customerUrl . '/');
        $res->assertStatus(200)
            ->assertSee('Laskar Pelangi')
            ->assertCookie('bacayuk_customer_session');

        // Admin routes are blocked (404) on port 8000 for guests and customers
        $this->get($customerUrl . '/admin')->assertStatus(404);
        $this->get($customerUrl . '/admin/books')->assertStatus(404);
        $this->get($customerUrl . '/admin/login')->assertStatus(404);

        // Admin account cannot log in via port 8000
        $this->post($customerUrl . '/login', [
            'email' => 'admin@bacayuk.local',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Customer logs in on port 8000 and still cannot reach /admin
        $this->post($customerUrl . '/login', [
            'email' => 'pembeli@bacayuk.local',
            'password' => 'password',
        ])->assertRedirect($customerUrl);

        $this->assertAuthenticated();
        $this->get($customerUrl . '/admin')->assertStatus(404);
        $this->get($customerUrl . '/orders')->assertStatus(200);
    }

    public function test_port_8001_serves_only_admin_and_uses_admin_cookie(): void
    {
        $this->seed(DatabaseSeeder::class);

        $adminUrl = 'http://127.0.0.1:8001';

        // Root on port 8001 redirects to /login and sets bacayuk_admin_session cookie
        $this->get($adminUrl . '/')
            ->assertRedirect($adminUrl . '/login')
            ->assertCookie('bacayuk_admin_session');

        $this->get($adminUrl . '/login')
            ->assertStatus(200)
            ->assertSee('BacaYuk Admin Panel')
            ->assertCookie('bacayuk_admin_session');

        // Customer routes are blocked (404) on port 8001
        $this->get($adminUrl . '/books')->assertStatus(404);
        $this->get($adminUrl . '/cart')->assertStatus(404);
        $this->get($adminUrl . '/checkout')->assertStatus(404);
        $this->get($adminUrl . '/orders')->assertStatus(404);
        $this->get($adminUrl . '/track')->assertStatus(404);
        $this->get($adminUrl . '/register')->assertStatus(404);
        $this->get($adminUrl . '/profile')->assertStatus(404);

        // Customer account cannot log in via port 8001
        $this->post($adminUrl . '/login', [
            'email' => 'pembeli@bacayuk.local',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Admin logs in on port 8001, reaches dashboard, and root redirects to /admin
        $this->post($adminUrl . '/login', [
            'email' => 'admin@bacayuk.local',
            'password' => 'password',
        ])->assertRedirect($adminUrl . '/admin');

        $this->get($adminUrl . '/')
            ->assertRedirect($adminUrl . '/admin');
        $this->get($adminUrl . '/admin')
            ->assertStatus(200)
            ->assertSee('Ringkasan Toko BacaYuk');

        // Logout on port 8001 redirects back to Admin login
        $this->post($adminUrl . '/logout')
            ->assertRedirect($adminUrl . '/login');
    }
}

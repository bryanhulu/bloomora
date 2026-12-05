<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BloomoraTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_show_the_flower_catalog(): void
    {
        $category = Category::create(['name' => 'Rose']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Velvet Rose',
            'description' => 'Mawar merah segar.',
            'price' => 195000,
            'image_url' => 'https://images.unsplash.com/example',
        ]);

        $this->get(route('home'))->assertOk()->assertSee('Velvet Rose');
        $this->get(route('catalog'))->assertOk()->assertSee('Velvet Rose');
        $this->get(route('products.show', $product))->assertOk()->assertSee('Pesan melalui WhatsApp');
    }

    public function test_homepage_category_filter_only_shows_matching_flowers(): void
    {
        $rose = Category::create(['name' => 'Rose']);
        $tulip = Category::create(['name' => 'Tulip']);
        Product::create([
            'category_id' => $rose->id,
            'name' => 'Red Rose',
            'description' => 'Mawar merah segar.',
            'price' => 100000,
        ]);
        Product::create([
            'category_id' => $tulip->id,
            'name' => 'Pink Tulip',
            'description' => 'Tulip merah muda.',
            'price' => 200000,
        ]);

        $this->get(route('home', ['category' => $rose->id, 'sort' => 'price_asc']))
            ->assertOk()
            ->assertSee('Red Rose')
            ->assertDontSee('Pink Tulip');
    }

    public function test_customer_can_checkout_multiple_products_and_admin_can_complete_the_order(): void
    {
        $category = Category::create(['name' => 'Bouquet']);
        $rose = Product::create([
            'category_id' => $category->id,
            'name' => 'Velvet Rose',
            'description' => 'Mawar merah segar.',
            'price' => 195000,
        ]);
        $tulip = Product::create([
            'category_id' => $category->id,
            'name' => 'Morning Tulips',
            'description' => 'Tulip warna-warni.',
            'price' => 320000,
        ]);

        $this->post(route('cart.items.store', $rose), ['quantity' => 2])
            ->assertRedirect(route('cart.index'));
        $this->post(route('cart.items.store', $tulip), ['quantity' => 1])
            ->assertRedirect(route('cart.index'));
        $this->get(route('checkout.create'))->assertOk()->assertSee('Informasi penerima');

        $this->post(route('checkout.store'), [
            'customer_name' => 'Ayu',
            'phone' => '081234567890',
            'delivery_address' => 'Jl. Melati No. 10, Bandung',
            'notes' => 'Kirim sore hari.',
        ])->assertRedirect();

        $order = Order::with('items')->firstOrFail();
        $this->assertSame(710000.0, (float) $order->total);
        $this->assertCount(2, $order->items);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $rose->id,
            'product_name' => 'Velvet Rose',
            'unit_price' => 195000,
            'quantity' => 2,
            'subtotal' => 390000,
        ]);
        $this->get(route('orders.show', $order->order_number))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Pesananmu');

        $admin = Admin::create([
            'name' => 'Bloomora Admin',
            'email' => 'admin@example.test',
            'password' => 'secret-password',
        ]);
        $this->actingAs($admin)
            ->patch(route('admin.orders.update', $order), ['status' => 'completed'])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'completed']);
        $this->get(route('admin.orders.index'))->assertOk()->assertSee($order->order_number);
        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee('Jl. Melati No. 10, Bandung');
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Rp 710.000');
    }

    public function test_checkout_requires_a_non_empty_cart_and_valid_customer_details(): void
    {
        $this->get(route('checkout.create'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');
        $this->post(route('checkout.store'), [
            'customer_name' => 'Ayu',
            'phone' => '081234567890',
            'delivery_address' => 'Jl. Melati No. 10',
        ])->assertRedirect(route('cart.index'));

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_admin_routes_require_login_and_admin_can_sign_in(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();

        $admin = Admin::create([
            'name' => 'Bloomora Admin',
            'email' => 'admin@example.test',
            'password' => 'secret-password',
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Saldo bersih');
    }

    public function test_admin_can_create_a_product_and_record_sales_and_expenses(): void
    {
        $admin = Admin::create([
            'name' => 'Bloomora Admin',
            'email' => 'admin@example.test',
            'password' => 'secret-password',
        ]);
        $category = Category::create(['name' => 'Tulip']);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Morning Tulips',
            'description' => 'Tulip warna-warni.',
            'price' => 320000,
            'image_url' => 'https://images.unsplash.com/tulip',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Morning Tulips')->firstOrFail();
        $this->post(route('admin.transactions.store'), [
            'customer_name' => 'Ayu',
            'product_id' => $product->id,
            'quantity' => 2,
            'transaction_date' => '2026-11-25',
        ])->assertRedirect(route('admin.transactions.index'));
        $this->post(route('admin.expenses.store'), [
            'description' => 'Pita buket',
            'amount' => 50000,
            'expense_date' => '2026-11-25',
        ])->assertRedirect(route('admin.expenses.index'));

        $this->assertDatabaseHas('transactions', ['customer_name' => 'Ayu', 'total_price' => 640000]);
        $this->assertDatabaseHas('expenses', ['description' => 'Pita buket', 'amount' => 50000]);
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Rp 640.000')
            ->assertSee('Rp 50.000')
            ->assertSee('Rp 590.000');
    }

    public function test_products_with_sales_cannot_be_deleted(): void
    {
        $admin = Admin::create([
            'name' => 'Bloomora Admin',
            'email' => 'admin@example.test',
            'password' => 'secret-password',
        ]);
        $category = Category::create(['name' => 'Lily']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Lily Whisper',
            'description' => 'Lili putih.',
            'price' => 245000,
        ]);
        Transaction::create([
            'customer_name' => 'Nia',
            'product_id' => $product->id,
            'quantity' => 1,
            'total_price' => 245000,
            'transaction_date' => '2026-11-25',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }
}

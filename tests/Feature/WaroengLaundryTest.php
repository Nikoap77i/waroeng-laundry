<?php

use App\Models\Faq;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\LaundryService;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\PickupDelivery;
use App\Models\Promotion;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    $this->admin = User::where('email', config('waroeng.admin.email'))->firstOrFail();
});

test('all public pages including queue render successfully', function () {
    $this->get(route('home'))->assertOk();
    $this->get(route('about'))->assertOk();
    $this->get(route('services.index'))->assertOk();
    $this->get(route('queue.index'))->assertOk();
    $this->get(route('galleries.index'))->assertOk();
    $this->get(route('promotions.index'))->assertOk();
    $this->get(route('testimonials.index'))->assertOk();
    $this->get(route('faq.index'))->assertOk();
    $this->get(route('cart.index'))->assertOk();
});

test('weight rounding and pricing formulas match PRD Section 3', function () {
    $lipat = LaundryService::where('name', 'Cuci Kering Lipat')->firstOrFail();
    $setrika = LaundryService::where('name', 'Cuci Kering Setrika')->firstOrFail();

    expect($lipat->calculateBilledWeight(2.1))->toBe(3)
        ->and($lipat->calculateBilledWeight(3.4))->toBe(3)
        ->and($lipat->calculateBilledWeight(3.5))->toBe(4)
        ->and($lipat->calculatePrice(3.4))->toBe(20000.0)
        ->and($lipat->calculatePrice(3.5))->toBe(23000.0)
        ->and($lipat->calculatePrice(8.0))->toBe(35000.0);

    expect($setrika->calculatePrice(2.0))->toBe(30000.0)
        ->and($setrika->calculatePrice(4.0))->toBe(37500.0)
        ->and($setrika->calculatePrice(5.0))->toBe(45000.0)
        ->and($setrika->calculatePrice(6.0))->toBe(45000.0)
        ->and($setrika->calculatePrice(7.0))->toBe(52500.0)
        ->and($setrika->calculatePrice(8.0))->toBe(60000.0);

    // Reject Lipat > 8 kg
    $this->post(route('cart.store'), [
        'laundry_service_id' => $lipat->id,
        'quantity' => 8.5,
    ])->assertSessionHasErrors('quantity');
});

test('setrika below 3 kg shows suggestion message in cart and addon cannot be ordered alone', function () {
    $setrika = LaundryService::where('name', 'Cuci Kering Setrika')->firstOrFail();
    $deterjen = LaundryService::where('name', 'Deterjen')->firstOrFail();

    // Add-on alone cannot proceed to checkout
    $this->post(route('cart.store'), [
        'laundry_service_id' => $deterjen->id,
        'quantity' => 1,
    ])->assertRedirect(route('cart.index'));

    $this->get(route('checkout.index'))->assertRedirect(route('cart.index'));

    // Add Setrika < 3 kg
    $this->post(route('cart.store'), [
        'laundry_service_id' => $setrika->id,
        'quantity' => 2.5,
    ])->assertRedirect(route('cart.index'));

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSee('Berat di bawah 3 kg tetap dikenakan harga 3 kg');
});

test('checkout validates estimation checkbox, opening hours, self service arrival, and lidah kulon time slots', function () {
    Carbon::setTestNow(Carbon::parse('2026-12-28 08:00:00', 'Asia/Jakarta')); // Monday

    $mesinCuci = LaundryService::where('name', 'Mesin Cuci')->firstOrFail();
    $this->post(route('cart.store'), [
        'laundry_service_id' => $mesinCuci->id,
        'quantity' => 1,
    ]);

    // Missing agree_estimation and arrival_time
    $this->post(route('checkout.store'), [
        'customer_name' => 'Andi',
        'phone' => '08123456789',
        'address' => 'Lidah Kulon 10',
        'area' => 'lidah_kulon',
    ])->assertSessionHasErrors(['agree_estimation', 'arrival_time']);

    // Self service cannot use pickup
    $this->post(route('checkout.store'), [
        'customer_name' => 'Andi',
        'phone' => '08123456789',
        'address' => 'Lidah Kulon 10',
        'area' => 'lidah_kulon',
        'service_type' => 'pickup',
        'agree_estimation' => '1',
    ])->assertSessionHasErrors('service_type');

    // Monday 22:15 rejected (closes 22:00)
    $this->post(route('checkout.store'), [
        'customer_name' => 'Andi',
        'phone' => '08123456789',
        'address' => 'Lidah Kulon 10',
        'area' => 'lidah_kulon',
        'arrival_date' => '2026-12-28',
        'arrival_time' => '22:15',
        'agree_estimation' => '1',
    ])->assertSessionHasErrors('arrival_time');

    // Friday 22:15 accepted (closes 22:30)
    $this->post(route('checkout.store'), [
        'customer_name' => 'Andi',
        'phone' => '08123456789',
        'address' => 'Lidah Kulon 10',
        'area' => 'lidah_kulon',
        'arrival_date' => '2027-01-01', // Friday
        'arrival_time' => '22:15',
        'agree_estimation' => '1',
    ])->assertRedirect(route('home'))
        ->assertSessionHas('order_success');

    $order = Order::where('customer_name', 'Andi')->firstOrFail();
    expect($order->arrival_at->format('H:i'))->toBe('22:15')
        ->and($order->arrival_deadline->format('H:i'))->toBe('22:20');

    Carbon::setTestNow();
});

test('checkout with promo, pickup_delivery time slots, queue privacy, and admin filters work', function () {
    Carbon::setTestNow(Carbon::parse('2026-12-28 08:00:00', 'Asia/Jakarta')); // Monday

    $lipat = LaundryService::where('name', 'Cuci Kering Lipat')->firstOrFail();
    $promo = Promotion::active()->where('discount', 15000)->firstOrFail();

    $this->post(route('cart.store'), [
        'laundry_service_id' => $lipat->id,
        'quantity' => 3.5, // billed 4 kg -> Rp 23.000
    ]);

    // Select promo explicitly
    $this->post(route('cart.promo'), ['promotion_id' => $promo->id]);

    // Outside Lidah Kulon pickup rejected
    $this->post(route('checkout.store'), [
        'customer_name' => 'Citra',
        'phone' => '08123456789',
        'address' => 'Darmo',
        'area' => 'other',
        'service_type' => 'pickup',
        'agree_estimation' => '1',
    ])->assertSessionHasErrors('service_type');

    // Valid pickup_delivery in Lidah Kulon
    $this->post(route('checkout.store'), [
        'customer_name' => 'Budi Lidah Kulon',
        'phone' => '08123456789',
        'address' => 'Lidah Kulon 214',
        'area' => 'lidah_kulon',
        'service_type' => 'pickup_delivery',
        'pickup_address' => 'Lidah Kulon 214',
        'pickup_date' => '2026-12-28',
        'pickup_slot' => 'siang',
        'delivery_address' => 'Lidah Kulon 214',
        'delivery_date' => '2026-12-28',
        'delivery_slot' => 'malam',
        'agree_estimation' => '1',
    ])->assertRedirect(route('home'));

    $order = Order::where('customer_name', 'Budi Lidah Kulon')->firstOrFail();
    expect((float) $order->subtotal_price)->toBe(23000.0)
        ->and((float) $order->discount_amount)->toBe(15000.0)
        ->and((float) $order->total_price)->toBe(8000.0)
        ->and($order->orderDetails->first()->billed_weight)->toBe(4)
        ->and($order->pickupDelivery->pickup_slot)->toBe('siang')
        ->and($order->pickupDelivery->delivery_slot)->toBe('malam');

    // Confirm order -> appears on /queue WITHOUT customer name/phone/address
    $this->actingAs($this->admin)
        ->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_CONFIRMED]);

    $this->get(route('queue.index'))
        ->assertOk()
        ->assertSee($order->order_code)
        ->assertSee('Menunggu')
        ->assertDontSee('Budi Lidah Kulon')
        ->assertDontSee('628123456789');

    // Admin filter by delivery_category + pickup_date + pickup_slot + status
    $this->actingAs($this->admin)
        ->get(route('admin.orders.index', [
            'delivery_category' => 'pickup_delivery',
            'pickup_date' => '2026-12-28',
            'pickup_slot' => 'siang',
            'status' => Order::STATUS_CONFIRMED,
        ]))
        ->assertOk()
        ->assertSee($order->order_code);

    Carbon::setTestNow();
});

test('admin routes require authentication and admin can mark expired manually', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

    $nonAdmin = User::factory()->create(['is_admin' => false]);
    $this->actingAs($nonAdmin)->get(route('admin.dashboard'))->assertForbidden();

    $order = Order::create([
        'order_code' => 'WL-TEST-0001',
        'customer_name' => 'Rina',
        'phone' => '62811111111',
        'address' => 'Lidah Kulon 1',
        'subtotal_price' => 10000,
        'discount_amount' => 0,
        'total_price' => 10000,
        'status' => Order::STATUS_PENDING,
        'arrival_at' => Carbon::parse('2026-12-28 10:00:00'),
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.orders.show', $order))
        ->assertOk()
        ->assertSee('10:05');

    $this->actingAs($this->admin)
        ->patch(route('admin.orders.expired', $order))
        ->assertSessionHas('success');

    expect($order->fresh()->status)->toBe(Order::STATUS_EXPIRED);
});

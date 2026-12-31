<?php

namespace Tests\Feature;

use App\Enums\CustomerType;
use App\Models\Customer;
use App\Models\Reward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LuckyDrawSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_entry_page_loads_successfully(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('MỞ LÌ XÌ MAY MẮN');
    }

    public function test_vietnamese_phone_validation_is_strictly_enforced(): void
    {
        $invalidPhones = [
            '1234567890',  // does not start with 0
            '091234567',   // only 9 digits
            '09123456789', // 11 digits
            '0112345678',  // invalid VN prefix
            '09123abcde',  // non-digits
        ];

        foreach ($invalidPhones as $phone) {
            $response = $this->post(route('customer.enter'), [
                'full_name' => 'Nguyen Van A',
                'phone' => $phone,
                'address' => '123 Le Loi, TP.HCM',
                'customer_type' => CustomerType::New->value,
            ]);

            $response->assertSessionHasErrors('phone');
        }

        $this->assertDatabaseCount('customers', 0);
    }

    public function test_customer_can_register_and_duplicate_phone_keeps_original_info(): void
    {
        $response = $this->post(route('customer.enter'), [
            'full_name' => 'Nguyen Van A',
            'phone' => '0912 345 678',
            'address' => '123 Le Loi, Quan 1',
            'customer_type' => CustomerType::New->value,
        ]);

        $response->assertRedirect(route('lucky-draw.show'));

        $this->assertDatabaseHas('customers', [
            'full_name' => 'Nguyen Van A',
            'phone' => '0912345678',
            'address' => '123 Le Loi, Quan 1',
            'customer_type' => CustomerType::New->value,
        ]);

        $secondResponse = $this->post(route('customer.enter'), [
            'full_name' => 'Ten Khac',
            'phone' => '0912345678',
            'address' => 'Dia Chi Khac',
            'customer_type' => CustomerType::Renewal->value,
        ]);

        $secondResponse->assertRedirect(route('lucky-draw.show'));
        $this->assertDatabaseCount('customers', 1);
        $this->assertDatabaseHas('customers', [
            'phone' => '0912345678',
            'full_name' => 'Nguyen Van A',
            'address' => '123 Le Loi, Quan 1',
            'customer_type' => CustomerType::New->value,
        ]);
    }

    public function test_customer_can_only_open_one_envelope_and_out_of_stock_rewards_are_skipped(): void
    {
        Reward::query()->create([
            'name' => 'Giải Hết Hàng',
            'description' => 'Đã hết',
            'probability' => 90,
            'quantity' => 1,
            'awarded_count' => 1,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $availableReward = Reward::query()->create([
            'name' => 'Voucher 200K',
            'description' => 'Giảm 200.000đ',
            'probability' => 10,
            'quantity' => 5,
            'awarded_count' => 0,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $this->post(route('customer.enter'), [
            'full_name' => 'Tran Thi B',
            'phone' => '0987654321',
            'address' => '456 Nguyen Trai',
            'customer_type' => CustomerType::Renewal->value,
        ]);

        $firstOpen = $this->postJson(route('lucky-draw.open'), [
            'envelope_index' => 5,
        ]);

        $firstOpen->assertOk();
        $firstOpen->assertJsonPath('already_opened', false);
        $firstOpen->assertJsonPath('reward.name', 'Voucher 200K');
        $firstOpen->assertJsonPath('reward.envelope_index', 5);

        $availableReward->refresh();
        $this->assertSame(1, $availableReward->awarded_count);

        $secondOpen = $this->postJson(route('lucky-draw.open'), [
            'envelope_index' => 2,
        ]);

        $secondOpen->assertStatus(409);
        $secondOpen->assertJsonPath('already_opened', true);
        $secondOpen->assertJsonPath('reward.name', 'Voucher 200K');
        $secondOpen->assertJsonPath('reward.envelope_index', 5);

        $availableReward->refresh();
        $this->assertSame(1, $availableReward->awarded_count);

        $mainPage = $this->get(route('lucky-draw.show'));
        $mainPage->assertOk();
        $mainPage->assertSee('Voucher 200K');
    }

    public function test_admin_panel_is_restricted_to_configured_admin_phone(): void
    {
        config()->set('lucky_draw.admin_phone', '0900000000');

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.access'));
        $this->get(route('admin.rewards.index'))->assertRedirect(route('admin.access'));
        $this->get(route('admin.customers.index'))->assertRedirect(route('admin.access'));

        $this->post(route('admin.verify'), ['phone' => '0911111111'])
            ->assertSessionHasErrors('phone');

        $this->post(route('customer.enter'), ['phone' => '0900000000'])
            ->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.rewards.index'))->assertOk();
        $this->get(route('admin.customers.index'))->assertOk();
    }

    public function test_admin_can_manage_rewards_and_mark_customer_reward_claimed(): void
    {
        config()->set('lucky_draw.admin_phone', '0900000000');
        $this->post(route('admin.verify'), ['phone' => '0900000000']);

        $this->post(route('admin.rewards.store'), [
            'name' => 'Tặng 1 Tuần Tập',
            'description' => 'Miễn phí 7 ngày',
            'probability' => 25.5,
            'quantity' => 10,
            'is_active' => '1',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.rewards.index'));

        $reward = Reward::query()->firstOrFail();
        $this->assertSame('Tặng 1 Tuần Tập', $reward->name);

        $customer = Customer::query()->create([
            'full_name' => 'Le Van C',
            'phone' => '0933333333',
            'address' => '789 Hai Ba Trung',
            'customer_type' => CustomerType::New->value,
            'reward_id' => $reward->id,
            'reward_name_snapshot' => $reward->name,
            'envelope_index' => 3,
            'claim_code' => 'MG-ABC123',
            'opened_at' => now(),
            'is_claimed' => false,
        ]);

        $this->patch(route('admin.customers.toggle-claim', $customer))
            ->assertRedirect();

        $customer->refresh();
        $this->assertTrue($customer->is_claimed);
        $this->assertNotNull($customer->claimed_at);

        $exportResponse = $this->get(route('admin.customers.export'));
        $exportResponse->assertOk();
        $exportResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}

<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureIsAdmin;
use App\Http\Middleware\TwoFactorVerify;
use App\Mail\UpgradeStatus;
use App\Models\Admin;
use App\Models\UpgradePackage;
use App\Models\UpgradeRequest;
use App\Models\User;
use App\Models\Wdmethod;
use App\Services\UpgradeService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Jetstream\Http\Middleware\AuthenticateSession;
use Tests\TestCase;

class AccountUpgradeFlowTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        // Switching users within a single test trips the session-password guard.
        $this->withoutMiddleware(AuthenticateSession::class);

        Storage::fake('public');
        Mail::fake();
    }

    private function makeUser(): User
    {
        return User::create([
            'name'              => 'Upgrade Buyer',
            'email'             => 'upgrade.buyer.' . uniqid() . '@example.com',
            'username'          => 'upgbuyer' . uniqid(),
            'password'          => bcrypt('secret123'),
            'email_verified_at' => now(),
            'status'            => 'active',
        ]);
    }

    private function makeAdmin(): Admin
    {
        return Admin::firstOrFail();
    }

    private function makePackage(array $overrides = []): UpgradePackage
    {
        return UpgradePackage::create(array_merge([
            'name'        => 'Platinum ' . uniqid(),
            'description' => 'Higher limits and priority support.',
            'price'       => 250.00,
            'currency'    => 'USD',
            'is_active'   => true,
            'sort_order'  => 1,
        ], $overrides));
    }

    private function makeMethod(): Wdmethod
    {
        return Wdmethod::where('status', 'enabled')
            ->where(function ($query) {
                $query->where('type', 'deposit')->orWhere('type', 'both');
            })
            ->firstOrFail();
    }

    public function test_admin_can_create_update_toggle_and_delete_an_unused_package()
    {
        $admin = $this->makeAdmin();

        $this->withoutMiddleware([EnsureIsAdmin::class, TwoFactorVerify::class]);
        $this->actingAs($admin, 'admin');

        $this->post(route('admin.upgrade-packages.store'), [
            'name'        => 'Gold Test',
            'description' => 'Gold level',
            'price'       => 99.50,
            'currency'    => 'USD',
            'sort_order'  => 2,
            'is_active'   => 1,
        ])->assertRedirect(route('admin.upgrade-packages.index'));

        $package = UpgradePackage::where('name', 'Gold Test')->firstOrFail();
        $this->assertSame('99.50', $package->price);
        $this->assertTrue($package->is_active);

        $this->post(route('admin.upgrade-packages.update', $package->id), [
            'name'        => 'Gold Test Updated',
            'description' => 'Updated description',
            'price'       => 120,
            'currency'    => 'USD',
            'sort_order'  => 3,
        ])->assertRedirect(route('admin.upgrade-packages.index'));

        $package->refresh();
        $this->assertSame('Gold Test Updated', $package->name);
        $this->assertFalse($package->is_active);
        $this->assertSame('120.00', $package->price);

        $this->post(route('admin.upgrade-packages.toggle', $package->id))->assertRedirect();
        $this->assertTrue($package->fresh()->is_active);

        $this->get(route('admin.upgrade-packages.index'))->assertOk()->assertSee('Account Upgrade Packages');
        $this->get(route('admin.upgrade-packages.create'))->assertOk();
        $this->get(route('admin.upgrade-packages.edit', $package->id))->assertOk();

        $this->delete(route('admin.upgrade-packages.destroy', $package->id))
            ->assertRedirect(route('admin.upgrade-packages.index'));
        $this->assertNull(UpgradePackage::find($package->id));
    }

    public function test_user_purchase_uses_server_price_and_only_creates_a_pending_request()
    {
        $user = $this->makeUser();
        $package = $this->makePackage(['price' => 500.00]);
        $method = $this->makeMethod();

        $response = $this->actingAs($user)->post(route('user.upgrade.store', $package->id), [
            'payment_method_id'     => $method->id,
            'transaction_reference' => 'UPG-REF-' . uniqid(),
            'proof'                 => UploadedFile::fake()->image('proof.jpg'),
            'amount'                => 1, // tampering attempt
        ]);

        $request = UpgradeRequest::where('user_id', $user->id)->firstOrFail();

        $response->assertRedirect(route('user.upgrade.history'));
        $this->assertSame(UpgradeRequest::STATUS_PENDING, $request->status);
        $this->assertSame('500.00', $request->amount);
        $this->assertSame($package->name, $request->package_name);
        $this->assertNotNull($request->proof);
        $this->assertNull($user->fresh()->account_level);
        $this->assertNull($user->fresh()->account_level_id);
        Storage::disk('public')->assertExists($request->proof);
    }

    public function test_duplicate_pending_request_for_the_same_package_is_blocked()
    {
        $user = $this->makeUser();
        $package = $this->makePackage();
        $method = $this->makeMethod();

        $payload = [
            'payment_method_id'     => $method->id,
            'transaction_reference' => 'UPG-FIRST-' . uniqid(),
            'proof'                 => UploadedFile::fake()->image('proof.jpg'),
        ];

        $this->actingAs($user)->post(route('user.upgrade.store', $package->id), $payload)
            ->assertRedirect(route('user.upgrade.history'));

        $second = [
            'payment_method_id'     => $method->id,
            'transaction_reference' => 'UPG-SECOND-' . uniqid(),
            'proof'                 => UploadedFile::fake()->image('proof2.jpg'),
        ];

        $this->actingAs($user)->post(route('user.upgrade.store', $package->id), $second)
            ->assertSessionHasErrors('package');

        $this->assertSame(1, UpgradeRequest::where('user_id', $user->id)->count());
    }

    public function test_duplicate_transaction_reference_is_rejected()
    {
        $user = $this->makeUser();
        $other = $this->makeUser();
        $package = $this->makePackage();
        $method = $this->makeMethod();
        $service = app(UpgradeService::class);

        // Another buyer already submitted this reference.
        $service->createRequest($other, $package, $method, 'UNIQUE-REF-1', 'uploads/upgrade-proofs/a.jpg');

        $this->actingAs($user)->post(route('user.upgrade.store', $package->id), [
            'payment_method_id'     => $method->id,
            'transaction_reference' => 'UNIQUE-REF-1',
            'proof'                 => UploadedFile::fake()->image('proof.jpg'),
        ])->assertSessionHasErrors('transaction_reference');
    }

    public function test_inactive_package_cannot_be_purchased()
    {
        $user = $this->makeUser();
        $package = $this->makePackage(['is_active' => false]);
        $method = $this->makeMethod();

        $this->actingAs($user)->get(route('user.upgrade.purchase', $package->id))
            ->assertRedirect(route('user.upgrade.index'));

        $this->actingAs($user)->post(route('user.upgrade.store', $package->id), [
            'payment_method_id'     => $method->id,
            'transaction_reference' => 'INACTIVE-' . uniqid(),
            'proof'                 => UploadedFile::fake()->image('proof.jpg'),
        ])->assertSessionHasErrors('package');

        $this->assertSame(0, UpgradeRequest::where('user_id', $user->id)->count());
    }

    public function test_admin_approval_changes_level_and_cannot_be_repeated()
    {
        $user = $this->makeUser();
        $package = $this->makePackage(['name' => 'Diamond Level']);
        $method = $this->makeMethod();
        $admin = $this->makeAdmin();

        $request = app(UpgradeService::class)->createRequest(
            $user,
            $package,
            $method,
            'APPROVE-' . uniqid(),
            'uploads/upgrade-proofs/proof.jpg'
        );

        $this->withoutMiddleware([EnsureIsAdmin::class, TwoFactorVerify::class]);
        $this->actingAs($admin, 'admin');

        $this->post(route('admin.upgrade-requests.approve', $request->id))
            ->assertRedirect(route('admin.upgrade-requests.show', $request->id));

        $request->refresh();
        $this->assertSame(UpgradeRequest::STATUS_APPROVED, $request->status);
        $this->assertSame($admin->id, $request->approved_by);
        $this->assertNotNull($request->approved_at);

        $user->refresh();
        $this->assertSame($package->id, $user->account_level_id);
        $this->assertSame('Diamond Level', $user->account_level);

        $levelBefore = $user->account_level;
        $this->post(route('admin.upgrade-requests.approve', $request->id))
            ->assertSessionHasErrors('upgrade');

        $this->assertSame(UpgradeRequest::STATUS_APPROVED, $request->fresh()->status);
        $this->assertSame($levelBefore, $user->fresh()->account_level);
    }

    public function test_a_user_cannot_approve_their_own_upgrade_request()
    {
        $user = $this->makeUser();
        $package = $this->makePackage();
        $method = $this->makeMethod();
        $admin = $this->makeAdmin();

        $request = app(UpgradeService::class)->createRequest($user, $package, $method, 'SELF-' . uniqid(), null);

        $this->withoutMiddleware([EnsureIsAdmin::class, TwoFactorVerify::class]);
        $this->actingAs($admin, 'admin');
        $this->actingAs($user, 'web'); // web guard — the buyer

        $this->post(route('admin.upgrade-requests.approve', $request->id))
            ->assertSessionHasErrors('upgrade');

        $this->assertSame(UpgradeRequest::STATUS_PENDING, $request->fresh()->status);
        $this->assertNull($user->fresh()->account_level);
    }

    public function test_rejection_keeps_level_and_records_reason()
    {
        $user = $this->makeUser();
        $package = $this->makePackage();
        $method = $this->makeMethod();
        $admin = $this->makeAdmin();

        $request = app(UpgradeService::class)->createRequest($user, $package, $method, 'REJECT-' . uniqid(), null);

        $this->withoutMiddleware([EnsureIsAdmin::class, TwoFactorVerify::class]);
        $this->actingAs($admin, 'admin');

        $this->post(route('admin.upgrade-requests.reject', $request->id), [
            'rejection_reason' => 'Payment could not be verified',
        ])->assertRedirect(route('admin.upgrade-requests.show', $request->id));

        $request->refresh();
        $this->assertSame(UpgradeRequest::STATUS_REJECTED, $request->status);
        $this->assertSame('Payment could not be verified', $request->rejection_reason);
        $this->assertSame($admin->id, $request->rejected_by);
        $this->assertNull($user->fresh()->account_level);
    }

    public function test_users_cannot_view_another_users_proof()
    {
        $owner = $this->makeUser();
        $intruder = $this->makeUser();
        $package = $this->makePackage();
        $method = $this->makeMethod();

        Storage::disk('public')->put('uploads/upgrade-proofs/private.jpg', 'fake-image');

        $request = app(UpgradeService::class)->createRequest(
            $owner,
            $package,
            $method,
            'PRIVATE-' . uniqid(),
            'uploads/upgrade-proofs/private.jpg'
        );

        $this->actingAs($intruder)->get(route('user.upgrade.proof', $request->id))->assertForbidden();
        $this->actingAs($owner)->get(route('user.upgrade.proof', $request->id))->assertOk();
    }

    public function test_admin_pages_render_and_guest_admin_access_is_blocked()
    {
        $user = $this->makeUser();
        $package = $this->makePackage();
        $method = $this->makeMethod();
        $admin = $this->makeAdmin();

        $request = app(UpgradeService::class)->createRequest($user, $package, $method, 'ADMINVIEW-' . uniqid(), null);

        $this->get(route('admin.upgrade-requests.index'))->assertRedirect(route('validate_admin'));

        $this->withoutMiddleware([EnsureIsAdmin::class, TwoFactorVerify::class]);
        $this->actingAs($admin, 'admin');

        $this->get(route('admin.upgrade-requests.index'))->assertOk()->assertSee('Account Upgrade Requests');
        $this->get(route('admin.upgrade-requests.show', $request->id))->assertOk()->assertSee($package->name);
    }

    public function test_user_pages_render_and_existing_deposit_page_still_works()
    {
        $user = $this->makeUser();
        $package = $this->makePackage();

        $this->actingAs($user)->get(route('user.upgrade.index'))->assertOk()->assertSee('Upgrade Account');
        $this->actingAs($user)->get(route('user.upgrade.history'))->assertOk()->assertSee('Upgrade History');
        $this->actingAs($user)->get(route('user.upgrade.purchase', $package->id))->assertOk();

        // Existing deposit page must keep working after the upgrade changes.
        $this->actingAs($user)->get(route('deposits'))->assertOk();
    }
}

<?php

namespace Tests\Feature;

use App\Models\ReferralCode;
use App\Models\Referral;
use App\Models\Team;
use App\Models\User;
use App\Services\ReferralService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferralRegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a referral code can be generated for a user
     */
    public function test_referral_code_is_generated_when_user_created(): void
    {
        $team = Team::factory()->create();
        $user = User::factory()->create();
        $user->teams()->attach($team);

        // Manually generate a referral code (as would happen on signup)
        $service = new ReferralService();
        $code = $service->generateReferralCode($user, $team);

        $this->assertDatabaseHas('referral_codes', [
            'user_id' => $user->id,
            'team_id' => $team->id,
            'code' => $code->code,
        ]);
    }

    /**
     * Test that referral code validation works correctly
     */
    public function test_referral_code_validation(): void
    {
        $referrer = User::factory()->create();
        $team = Team::factory()->create();
        $referrer->teams()->attach($team);

        // Generate referral code
        $code = ReferralCode::create([
            'user_id' => $referrer->id,
            'team_id' => $team->id,
            'code' => 'TEST123456',
        ]);

        // Code should be valid
        $this->assertTrue($code->isValid());

        // Expired code should be invalid
        $expiredCode = ReferralCode::create([
            'user_id' => $referrer->id,
            'team_id' => $team->id,
            'code' => 'EXPIRED123',
            'expires_at' => now()->subDay(),
        ]);

        $this->assertFalse($expiredCode->isValid());
    }

    /**
     * Test that a referral is recorded when new user registers with valid code
     */
    public function test_referral_is_recorded_with_valid_code(): void
    {
        $referrer = User::factory()->create();
        $referred = User::factory()->create();
        $team = Team::factory()->create();

        $referrer->teams()->attach($team);
        $referred->teams()->attach($team);

        // Generate referral code
        $code = ReferralCode::create([
            'user_id' => $referrer->id,
            'team_id' => $team->id,
            'code' => 'TEST123456',
        ]);

        // Register referral
        $service = new ReferralService();
        $result = $service->validateAndRegisterReferral($referred, 'TEST123456', $team);

        $this->assertTrue($result);
        $this->assertDatabaseHas('referrals', [
            'referrer_id' => $referrer->id,
            'referred_user_id' => $referred->id,
            'team_id' => $team->id,
        ]);
    }

    /**
     * Test that invalid referral code returns false
     */
    public function test_invalid_referral_code_returns_false(): void
    {
        $referred = User::factory()->create();
        $team = Team::factory()->create();
        $referred->teams()->attach($team);

        $service = new ReferralService();
        $result = $service->validateAndRegisterReferral($referred, 'INVALID123', $team);

        $this->assertFalse($result);
    }

    /**
     * Test that user can view their referral code on loyalty page
     */
    public function test_user_can_view_their_referral_code(): void
    {
        $user = User::factory()->create();
        $team = Team::factory()->create();
        $user->teams()->attach($team);

        // Generate referral code
        $service = new ReferralService();
        $code = $service->generateReferralCode($user, $team);

        // User should have a referral code
        $userCode = ReferralCode::where('user_id', $user->id)
            ->where('team_id', $team->id)
            ->first();

        $this->assertNotNull($userCode);
        $this->assertEquals($code->code, $userCode->code);
    }

    /**
     * Test that user who was referred can see referrer info
     */
    public function test_user_can_see_referrer_information(): void
    {
        $referrer = User::factory()->create(['phone' => '1234567890']);
        $referred = User::factory()->create();
        $team = Team::factory()->create();

        $referrer->teams()->attach($team);
        $referred->teams()->attach($team);

        // Create referral relationship
        Referral::create([
            'referrer_id' => $referrer->id,
            'referred_user_id' => $referred->id,
            'team_id' => $team->id,
        ]);

        // Check that referred user can find their referrer
        $referralInfo = Referral::where('referred_user_id', $referred->id)
            ->where('team_id', $team->id)
            ->with('referrer')
            ->first();

        $this->assertNotNull($referralInfo);
        $this->assertEquals($referrer->id, $referralInfo->referrer->id);
        $this->assertEquals('1234567890', $referralInfo->referrer->phone);
    }

    /**
     * Test that referral code contains phone information
     */
    public function test_referral_code_stores_phone_information(): void
    {
        $user = User::factory()->create(['phone' => '9876543210']);
        $team = Team::factory()->create();
        $user->teams()->attach($team);

        // Generate referral code
        $code = ReferralCode::create([
            'user_id' => $user->id,
            'team_id' => $team->id,
            'code' => 'PHONE123456',
            'phone' => $user->phone,
        ]);

        $this->assertEquals('9876543210', $code->phone);
    }
}

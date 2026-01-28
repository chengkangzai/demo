<?php

namespace App\Services;

use App\Models\ReferralCode;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Str;

class ReferralService
{
    public function generateReferralCode(User $user, Team $team): ReferralCode
    {
        $code = Str::random(12);

        return ReferralCode::create([
            'user_id' => $user->id,
            'team_id' => $team->id,
            'code' => $code,
            'phone' => $user->phone ?? null,
        ]);
    }

    public function validateAndRegisterReferral(User $referredUser, string $code, Team $team): bool
    {
        $referralCode = ReferralCode::where('code', $code)
            ->where('team_id', $team->id)
            ->first();

        if (!$referralCode || !$referralCode->isValid()) {
            return false;
        }

        \App\Models\Referral::create([
            'referrer_id' => $referralCode->user_id,
            'referred_user_id' => $referredUser->id,
            'team_id' => $team->id,
        ]);

        return true;
    }

    public function getReferralCodeUrl(ReferralCode $code): string
    {
        return route('register.with-referral', ['code' => $code->code]);
    }
}

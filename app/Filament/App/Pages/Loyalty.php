<?php

namespace App\Filament\App\Pages;

use App\Models\ReferralCode;
use App\Models\Referral;
use App\Services\ReferralService;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class Loyalty extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static string $view = 'filament.app.pages.loyalty';

    public ?ReferralCode $referralCode = null;

    public ?Referral $referralInfo = null;

    public function mount(): void
    {
        $user = Auth::user();
        $team = filament()->getTenant();

        // Get or create referral code
        $this->referralCode = ReferralCode::where('user_id', $user->id)
            ->where('team_id', $team->id)
            ->first();

        if (!$this->referralCode) {
            $service = new ReferralService();
            $this->referralCode = $service->generateReferralCode($user, $team);
        }

        // Check if user was referred
        $this->referralInfo = Referral::where('referred_user_id', $user->id)
            ->where('team_id', $team->id)
            ->with('referrer')
            ->first();
    }

    public function generateQRCode(): void
    {
        if (!$this->referralCode) {
            Notification::make()
                ->title('Error')
                ->body('Referral code not found.')
                ->danger()
                ->send();

            return;
        }

        Notification::make()
            ->title('Success')
            ->body('QR code displayed below.')
            ->success()
            ->send();
    }
}

<?php

namespace App\Filament\Pages\Auth;

use App\Models\ReferralCode;
use App\Services\ReferralService;
use Filament\Forms\Form;
use Filament\Pages\Auth\Register as BaseRegister;
use Filament\Forms\Components\TextInput;
use Filament\Http\Responses\Auth\Contracts\RegistrationResponse;
use Illuminate\Validation\Rules\Password;

class Register extends BaseRegister
{
    protected static string $view = 'filament.pages.auth.register';

    public ?string $referralCode = null;

    public function mount(): void
    {
        parent::mount();

        $this->referralCode = request()->query('code');

        if ($this->referralCode) {
            $code = ReferralCode::where('code', $this->referralCode)->first();
            if ($code && !$code->isValid()) {
                session()->flash('error', 'This referral code has expired.');
                $this->referralCode = null;
            }
        }
    }

    public function form(Form $form): Form
    {
        $baseForm = parent::form($form);

        // Get the existing schema
        $schema = $baseForm->getComponents();

        // Add referral code field if code is present
        if ($this->referralCode) {
            $schema[] = TextInput::make('referral_code')
                ->label('Referral Code')
                ->default($this->referralCode)
                ->disabled()
                ->hidden();
        }

        return $baseForm;
    }

    protected function getRedirectUrl(): string
    {
        return filament('app')->getUrl();
    }

    public function register(): ?RegistrationResponse
    {
        $result = parent::register();

        if ($result && $this->referralCode) {
            $referralCode = ReferralCode::where('code', $this->referralCode)->first();

            if ($referralCode && $referralCode->isValid()) {
                $service = new ReferralService();
                $service->validateAndRegisterReferral(
                    auth()->user(),
                    $this->referralCode,
                    $referralCode->team
                );
            }
        }

        return $result;
    }
}

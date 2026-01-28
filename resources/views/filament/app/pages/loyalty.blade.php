<x-filament-widgets::widgets
    class="fi-page-content-footer gap-y-8"
/>

<div class="space-y-8">
    <div class="fi-section-content-ctn rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-900">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">{{ __('Loyalty & Referral Program') }}</h2>

        <!-- Referral Code Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Your Referral Code') }}</h3>
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600">
                    <div class="text-center">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">{{ __('Share this code with others:') }}</p>
                        <p class="text-3xl font-bold text-blue-600 dark:text-blue-400 font-mono tracking-widest">
                            {{ $this->referralCode?->code ?? 'N/A' }}
                        </p>
                        @if($this->referralCode)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-4">
                                {{ __('Phone: ') }} <strong>{{ $this->referralCode->phone ?? 'Not provided' }}</strong>
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- QR Code Section -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('QR Code') }}</h3>
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg flex items-center justify-center" style="min-height: 250px;">
                    @if($this->referralCode)
                        @php
                            $referralUrl = route('register.with-referral', ['code' => $this->referralCode->code]);
                            $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($referralUrl);
                        @endphp

                        <div class="text-center">
                            <img src="{{ $qrCodeUrl }}" alt="QR Code" class="inline-block">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-4">
                                {{ __('Scan to share your referral link') }}
                            </p>
                        </div>
                    @else
                        <p class="text-gray-500 dark:text-gray-400">{{ __('Unable to generate QR code') }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Referral Status Section -->
        @if($this->referralInfo)
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-300 mb-2">
                    {{ __('You were referred by:') }}
                </h3>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-blue-900 dark:text-blue-300">
                            {{ $this->referralInfo->referrer->name }}
                        </p>
                        <p class="text-sm text-blue-700 dark:text-blue-400">
                            {{ $this->referralInfo->referrer->email }}
                        </p>
                        @if($this->referralInfo->referrer->phone)
                            <p class="text-sm text-blue-700 dark:text-blue-400">
                                {{ __('Phone: ') }} {{ $this->referralInfo->referrer->phone }}
                            </p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-blue-600 dark:text-blue-400">
                            {{ __('Referred on ') }}{{ $this->referralInfo->created_at->format('M d, Y') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Share Instructions -->
        <div class="mt-8 bg-gray-50 dark:bg-gray-800 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('How to Share') }}</h3>
            <ol class="space-y-2 text-gray-700 dark:text-gray-300">
                <li class="flex items-start">
                    <span class="font-bold mr-3">1.</span>
                    <span>{{ __('Share your referral code with friends') }}</span>
                </li>
                <li class="flex items-start">
                    <span class="font-bold mr-3">2.</span>
                    <span>{{ __('Or let them scan the QR code above') }}</span>
                </li>
                <li class="flex items-start">
                    <span class="font-bold mr-3">3.</span>
                    <span>{{ __('When they register using your code, you will both receive benefits') }}</span>
                </li>
            </ol>
        </div>
    </div>
</div>

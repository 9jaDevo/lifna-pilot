@if (session('status'))
    <x-lifna::alert tone="success" :class="$class">{{ session('status') }}</x-lifna::alert>
@endif
@if (session('warning'))
    <x-lifna::alert tone="warning" :class="$class">
        {{ session('warning') }}
        @if (session('warning_link'))
            <a href="{{ session('warning_link')['url'] }}" class="font-medium text-accent-fg underline">{{ session('warning_link')['label'] }}</a>
        @endif
    </x-lifna::alert>
@endif
@if (auth()->user() && ! auth()->user()->hasVerifiedEmail())
    <x-lifna::alert tone="info" icon="lucide:mail" title="Confirm your email" :class="$class" data-verify-email>
        Open the link we sent to {{ auth()->user()->email }}. Until then you can look around, but not connect GitHub, Jira, GitLab, an AI key, hosting or logs.
        <x-slot:actions>
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <x-lifna::button size="sm" variant="secondary">Send the link again</x-lifna::button>
            </form>
        </x-slot:actions>
    </x-lifna::alert>
@endif
{{-- Stays on every page until an owner picks a plan. Back from checkout, the page says the payment is being confirmed instead. --}}
@if (($choosePlan ?? false) && request()->query('checkout') !== 'done')
    @php($onBilling = request()->routeIs('settings.billing'))
    <x-lifna::alert tone="info" icon="lucide:credit-card" title="Choose a plan" :class="$class" data-choose-plan>
        {{ $currentOrganisation->name }} hasn't chosen a plan yet. {{ $onBilling ? 'Stay on Starter for free, or choose the Team plan below.' : 'Stay on Starter for free, or move to the Team plan.' }}
        @unless ($onBilling)
            <x-slot:actions>
                <x-lifna::button :href="route('settings.billing')" size="sm" variant="secondary">See plans</x-lifna::button>
            </x-slot:actions>
        @endunless
    </x-lifna::alert>
@endif
@if (session('error') && session('plan_limit'))
    <x-plan-limit :message="session('error')" :organisation="$currentOrganisation" :class="$class" />
@elseif (session('error'))
    <x-lifna::alert tone="danger" :class="$class">{{ session('error') }}</x-lifna::alert>
@endif

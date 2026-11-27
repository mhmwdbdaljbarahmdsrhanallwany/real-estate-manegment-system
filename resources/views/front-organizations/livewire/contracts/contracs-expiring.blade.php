<div>
    {{-- قائمة العقود القريبة من الانتهاء --}}
    @livewire('front-organizations.shared.universal-form', [
        'entityKey' => 'contracts',
        'viewName' => 'generic-grid',
        'recordScope' => 'expiring',
    ])
</div>
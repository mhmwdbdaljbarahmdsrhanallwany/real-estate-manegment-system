<div>
    {{-- العقود النشطة --}}
    @livewire('front-organizations.shared.universal-form', [
        'entityKey' => 'contracts',
        'viewName' => 'generic-grid',
        'recordScope' => 'active',
    ])
</div>

@php
    $menuItems = config('sidebar.hospital');

    $permMap = [
        'Dashboard'     => 'hospital-dashboard',
        'Doctors'       => 'hospital-doctors',
        'Patients'      => 'hospital-patients',
        'Appointments'  => 'hospital-appointments',
        'Communication' => 'hospital-communication',
        'Billing'       => 'hospital-billing',
        'Pharmacies'    => 'hospital-pharmacies',
        'Labs'          => 'hospital-labs',
        'Reports'       => 'hospital-reports',
        'Settings'      => 'hospital-profile',
    ];

    $authUser     = auth()->user();
    $addedByType  = optional($authUser->addedBy)->type;
    $restricted   = $authUser->type === 'Hospital Nurse' || $authUser->type === 'Hospital User'|| $addedByType === 'Hospital';
@endphp

<x-sidebar.wrapper userType="hospital">
    @foreach ($menuItems as $key => $item)
        @php
            $text       = $item['text'] ?? null;
            $permission = $permMap[$text] ?? null;
            $show       = !$restricted || ($permission && $authUser->can($permission));
// dump($item['route'],Route::has($permMap[$text]))
        @endphp
        @if ($show)
             <x-sidebar.nav-item
                :route="$item['route']"
                :subItems="$item['submenu'] ?? []"
                :activePattern="$item['active_pattern']"
                :iconActive="$item['icon_active']"
                :iconInactive="$item['icon_inactive']"
                :text="$item['text']"
                :collapseId="'collapse-' . $key" />
        @endif
    @endforeach
</x-sidebar.wrapper>

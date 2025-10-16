@php
    $menuItems = config('sidebar.doctor');

    $permMap = [
        'Dashboard'     => 'doctor-dashboard',
        'Patients'      => 'doctor-patients',
        'Appointments'  => 'doctor-appointments',
        'Communication' => 'doctor-communication',
        'Billing'       => 'doctor-billing',
        'Pharmacies'    => 'doctor-pharmacies',
        'Labs'          => 'doctor-labs',
        'Reports'       => 'doctor-reports',
        'Settings'      => 'doctor-profile',
    ];

    $authUser     = auth()->user();
    $addedByType  = optional($authUser->addedBy)->type;
    $restricted   = $authUser->type === 'Doctor Nurse' || $authUser->type === 'Doctor User' || $addedByType === 'Doctor';
@endphp

<x-sidebar.wrapper userType="doctor">
    @foreach ($menuItems as $key => $item)
        @php
        // dd($item);
            $text       = $item['text'] ?? null;
            $permission = $permMap[$text] ?? null;
            $show       = !$restricted || ($permission && $authUser->can($permission));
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

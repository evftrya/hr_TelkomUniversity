@php
    $sidebars = [
                    [
                        ['Menu Blast Email', 'Menu'],
                        [
                            [
                                'Blast Baru',
                                route('blast-email.new'),
                                'fa-solid fa-paper-plane',
                            ],
                            [
                                'History Blast Email',
                                route('blast-email.list'),
                                'fa-solid fa-clock-rotate-left',
                            ],
                            [
                                'Send Account Information To New User',
                                route('send-information'),
                                'fa-solid fa-envelope-circle-check',
                            ],
                        ],
                    ],
                ];
@endphp
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

@foreach ($sidebars as $sidebar)
    @php
        // Cek apakah ada salah satu menu di dalam grup ini yang sedang aktif
        $isGroupActive = false;
        foreach ($sidebar[1] as $button) {
            if (request()->url() == $button[1]) {
                $isGroupActive = true;
                break;
            }
        }
    @endphp

    <x-sidebar-group :expanded="$isGroupActive ? 'true' : 'false'" title="{{ $sidebar[0][0] }}" hide="{{ $sidebar[0][1] }}" icon="fa-users">
        @foreach ($sidebar[1] as $button)
            @php
                $isActive = request()->url() == $button[1] ? 'active' : '';
            @endphp
            <x-sidebar-button :isactive="$isActive" href="{{ $button[1] }}" icon="{{ $button[2] }}"
                label="{{ $button[0] }}" />
        @endforeach
    </x-sidebar-group>
@endforeach

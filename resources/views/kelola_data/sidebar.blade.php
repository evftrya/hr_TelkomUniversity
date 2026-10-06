<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@foreach ($sidebars as $sidebar)
<<<<<<< HEAD
    <x-sidebar-group title="{{ $sidebar[0][0] }}" hide="{{ $sidebar[0][1] }}" icon="fa-users">
        @foreach ($sidebar[1] as $i => $button)
            @php
                $isActive = (request()->url() == $button[1]) ? 'active' : '';
            @endphp
            <x-sidebar-button :isactive="$isActive" href="{{ $button[1] }}" icon="{{ $button[2] }}"
                label="{{ $button[0] }}" />
=======
    @php
        $isGroupActive = collect($sidebar['menus'])->contains(function ($menu) {
            return request()->routeIs($menu['route']);
        });
    @endphp

    <x-sidebar-group
        :expanded="$isGroupActive"
        title="{!! $sidebar['title'] !!}"
        icon="{{ $sidebar['icon'] }}"
    >
        @foreach ($sidebar['menus'] as $menu)
            <x-sidebar-button
                :isactive="request()->routeIs($menu['route']) ? 'active' : ''"
                href="{{ $menu['url'] }}"
                icon="{{ $menu['icon'] }}"
                label="{{ $menu['label'] }}"
            />
>>>>>>> 2a0fb4d68bec001f6006d5d9d457a631778c7791
        @endforeach
    </x-sidebar-group>
@endforeach

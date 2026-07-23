@php
    $sideBarLinks = json_decode($sidenav);
@endphp

<div class="sidebar bg--dark">
    <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="{{ route('admin.dashboard') }}" class="sidebar__main-logo">
                <img src="{{ siteLogo('dark') }}" alt="image">
            </a>
        </div>
        <div class="sidebar__menu-wrapper">
            <ul class="sidebar__menu">
                @foreach($sideBarLinks as $key => $data)
                    @if (!empty($data->header))
                        <li class="sidebar__menu-header">{{ __($data->header) }}</li>
                    @endif

                    @if (!empty($data->submenu))
                        <li class="sidebar-menu-item sidebar-dropdown">
                            <a href="javascript:void(0)" class="{{ menuActive($data->menu_active ?? '', 3) }}">
                                <i class="menu-icon {{ $data->icon ?? '' }}"></i>
                                <span class="menu-title">{{ __($data->title ?? '') }}</span>
                                @foreach($data->counters ?? [] as $counter)
                                    @if (!empty($$counter) && $$counter > 0)
                                        <span class="menu-badge menu-badge-level-one bg--warning ms-auto">
                                            <i class="fas fa-exclamation"></i>
                                        </span>
                                        @break
                                    @endif
                                @endforeach
                            </a>
                            <div class="sidebar-submenu {{ menuActive($data->menu_active ?? '', 2) }}">
                                <ul>
                                    @foreach($data->submenu as $menu)
                                        @php
                                            $submenuParams = [];
                                            if (!empty($menu->params)) {
                                                foreach ($menu->params as $paramVal) {
                                                    foreach ((array)$paramVal as $key => $value) {
                                                        $submenuParams[$key] = $value ?? auth()->id();
                                                    }
                                                }
                                            }
                                            $routeName = $menu->route_name ?? '';
                                            $canGenerate = Route::has($routeName);
                                        @endphp

                                        <li class="sidebar-menu-item {{ menuActive($menu->menu_active ?? '') }}">
                                            @if ($canGenerate)
                                                <a href="{{ route($routeName, $submenuParams) }}" class="nav-link">
                                            @else
                                                <a href="javascript:void(0);" class="nav-link disabled" title="Invalid route or parameters">
                                            @endif
                                                    <i class="menu-icon las la-dot-circle"></i>
                                                    <span class="menu-title">{{ __($menu->title ?? '') }}</span>
                                                    @php $counter = $menu->counter ?? null; @endphp
                                                    @if (!empty($counter) && isset($$counter))
                                                        <span class="menu-badge bg--info ms-auto">{{ $$counter }}</span>
                                                    @endif
                                                </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @else
                        @php
                            $mainParams = [];
                            if (!empty($data->params)) {
                                foreach ($data->params as $paramVal) {
                                    foreach ((array)$paramVal as $key => $value) {
                                        $mainParams[$key] = $value ?? auth()->id();
                                    }
                                }
                            }

                            $routeName = $data->route_name ?? '';
                            $canGenerate = Route::has($routeName) && (
                                !str_contains(Route::getRoutes()->getByName($routeName)?->uri ?? '', '{user_id}')
                                || isset($mainParams['user_id'])
                            );
                        @endphp

                        <li class="sidebar-menu-item {{ menuActive($data->menu_active ?? '') }}">
                            @if ($canGenerate)
                                <a href="{{ route($routeName, $mainParams) }}" class="nav-link">
                            @else
                                <a href="javascript:void(0);" class="nav-link disabled" title="Missing route parameter">
                            @endif
                                    <i class="menu-icon {{ $data->icon ?? '' }}"></i>
                                    <span class="menu-title">{{ __($data->title ?? '') }}</span>
                                    @php $counter = $data->counter ?? null; @endphp
                                    @if (!empty($counter) && isset($$counter))
                                        <span class="menu-badge bg--info ms-auto">{{ $$counter }}</span>
                                    @endif
                                </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>

        <div class="version-info text-center text-uppercase">
            <span class="text--primary">{{ __(systemDetails()['name']) }}</span>
            <span class="text--success">@lang('V'){{ systemDetails()['version'] }}</span>
        </div>
    </div>
</div>
<!-- sidebar end -->

@push('script')
    <script>
        if ($('li').hasClass('active')) {
            $('.sidebar__menu-wrapper').animate({
                scrollTop: $(".active").offset().top - 320
            }, 500);
        }
    </script>
@endpush

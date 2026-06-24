@foreach($menu as $submenu)

    @php
        $isVisible = false;

        if (isset($submenu->submenu) && is_array($submenu->submenu)) {
            foreach ($submenu->submenu as $child) {
                if (menuItemVisible($child)) {
                    $isVisible = true;
                    break;
                }
            }
        } else {
            $isVisible = menuItemVisible($submenu);
        }
    @endphp

    @if($isVisible)

        @if(isset($submenu->type) && $submenu->type == 'list' && isset($submenu->submenu))
            <ul class="menu-content">
                <li class="nav-item">
                    <a href="#">
                        @if(isset($submenu->icon))
                            <i class="bx {{ $submenu->icon }}"></i>
                        @endif
                        <span class="menu-item">{{ __('lang.' . $submenu->name) }}</span>
                    </a>

                    @include('backend.layouts.component.sidebar-submenu', ['menu' => $submenu->submenu])
                </li>
            </ul>

        @elseif(isset($submenu->route) && Route::has($submenu->route))
            <ul class="menu-content">
                <li class="{{ request()->routeIs($submenu->route) ? 'active' : '' }}">
                    <a href="{{ route($submenu->route) }}">
                        @if(isset($submenu->icon))
                            <i class="bx {{ $submenu->icon }}"></i>
                        @endif
                        <span class="menu-item">{{ __('lang.' . $submenu->name) }}</span>
                    </a>
                </li>
            </ul>

        @elseif(isset($submenu->url))
            <ul class="menu-content">
                <li class="{{ request()->is(config('app.BACKEND_PATH') . '/' . $submenu->url . '*') ? 'active' : '' }}">
                    <a href="{{ url(config('app.BACKEND_PATH') . '/' . $submenu->url) }}">
                        @if(isset($submenu->icon))
                            <i class="bx {{ $submenu->icon }}"></i>
                        @endif
                        <span class="menu-item">{{ __('lang.' . $submenu->name) }}</span>
                    </a>
                </li>
            </ul>
        @endif

    @endif

@endforeach
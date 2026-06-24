{{-- vertical-menu --}}
<?php
    $permission = Request::route()->getName();
    $BACKEND_PATH = config('app.BACKEND_PATH');
    $LayoutType = $configData['mainLayoutType'];

    $v = 0;
    $homeRoute = 'adminHome';

    if (auth()->check()) {
        $roles = auth()->user()->getRoleNames()->toArray();

        if (in_array('admin', $roles)) {
            $homeRoute = 'adminHome';
        } elseif (in_array('dean', $roles)) {
            $homeRoute = 'dean.dashboard';
        } elseif (in_array('head_department', $roles)) {
            $homeRoute = 'head_department.dashboard';
        } elseif (in_array('supervisor', $roles)) {
            $homeRoute = 'supervisor.dashboard';
        } elseif (in_array('students', $roles)) {
            $homeRoute = 'student.dashboard';
        }
    }

    if (!function_exists('menuItemVisible')) {
    function menuItemVisible($item)
    {
        if (!auth()->check()) {
            return false;
        }

        if (isset($item->submenu) && is_array($item->submenu)) {
            foreach ($item->submenu as $subItem) {
                if (menuItemVisible($subItem)) {
                    return true;
                }
            }
            return false;
        }

        if (isset($item->permission) && !empty($item->permission)) {
            return auth()->user()->can($item->permission);
        }

        if (isset($item->route) && !empty($item->route)) {
            if ($item->route === 'adminHome') {
                return true;
            }

            return auth()->user()->can($item->route);
        }

        return false;
    }
}
?>

<div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item mr-auto">
                <a class="navbar-brand" href="{{ route($homeRoute) }}">
                    <div class="brand-logo">
                        <img src="{{ Helper::Settings('app_logo') }}" class="logo" alt="{{ setting('app_name') }}">
                    </div>
                </a>
            </li>

            <li class="nav-item nav-toggle">
                <a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse">
                    <i class="bx bx-x d-block d-xl-none font-medium-4 primary"></i>
                    <i class="toggle-icon bx bx-disc font-medium-4 d-none d-xl-block primary" data-ticon="bx-disc"></i>
                </a>
            </li>
        </ul>
    </div>

    <div class="shadow-bottom"></div>

    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" data-icon-style="{{ ($LayoutType == 'vertical-menu') ? 'lines' : '' }}">
            @php
                $dashboardRendered = false;
            @endphp

            @if(!empty($menuData[$v]) && isset($menuData[$v]))
                @foreach ($menuData[$v]->menu as $menu)

                    @if(isset($menu->navheader))
                        <li class="navigation-header">
                            <span>{{ __('lang.' . $menu->navheader) }}</span>
                        </li>
                    @else

                        {{-- عنصر رئيسي يحتوي submenu --}}
                        @if(isset($menu->type) && $menu->type == 'list' && isset($menu->submenu))
                            @if(menuItemVisible($menu))
                                <li class="nav-item">
                                    <a href="#">
                                        @if(isset($menu->icon))
                                            @if($configData['mainLayoutType'] == 'vertical-menu-boxicons')
                                                <i class="bx {{ $menu->icon }}"></i>
                                            @else
                                                <i class="menu-livicon" data-icon="{{ $menu->icon }}"></i>
                                            @endif
                                        @endif

                                        <span class="menu-title">{{ __('lang.' . $menu->name) }}</span>
                                    </a>

                                    @include('backend.layouts.component.sidebar-submenu', ['menu' => $menu->submenu])
                                </li>
                            @endif

                        {{-- عنصر يعتمد على route --}}
                        @elseif(isset($menu->route))
                            @php
                                $menuRoute = $menu->route;
                                $isDashboardItem = ($menuRoute === 'adminHome');

                                if ($isDashboardItem) {
                                    $menuRoute = $homeRoute;
                                }

                                $canSeeRoute = true;

                                if (!$isDashboardItem) {
                                    $canSeeRoute = auth()->check() && auth()->user()->can($menu->route);
                                }
                            @endphp

                            @if($isDashboardItem && $dashboardRendered)
                                @continue
                            @endif

                            @if($canSeeRoute && Route::has($menuRoute))
                                @php
                                    if ($isDashboardItem) {
                                        $dashboardRendered = true;
                                    }
                                @endphp

                                <li class="nav-item {{ request()->routeIs($menuRoute) ? 'active' : '' }}">
                                    <a href="{{ route($menuRoute) }}">
                                        @if(isset($menu->icon))
                                            @if($configData['mainLayoutType'] == 'vertical-menu-boxicons')
                                                <i class="bx {{ $menu->icon }}"></i>
                                            @else
                                                <i class="menu-livicon" data-icon="{{ $menu->icon }}"></i>
                                            @endif
                                        @endif

                                        <span class="menu-title">{{ __('lang.' . $menu->name) }}</span>
                                    </a>
                                </li>
                            @endif

                        {{-- عنصر fallback يعتمد على url فقط --}}
                        @elseif(isset($menu->url))
                            <li class="nav-item {{ request()->is($BACKEND_PATH . '/' . $menu->url . '*') ? 'active' : '' }}">
                                <a href="{{ url($BACKEND_PATH . '/' . $menu->url) }}">
                                    @if(isset($menu->icon))
                                        @if($configData['mainLayoutType'] == 'vertical-menu-boxicons')
                                            <i class="bx {{ $menu->icon }}"></i>
                                        @else
                                            <i class="menu-livicon" data-icon="{{ $menu->icon }}"></i>
                                        @endif
                                    @endif

                                    <span class="menu-title">{{ __('lang.' . $menu->name) }}</span>
                                </a>
                            </li>
                        @endif

                    @endif
                @endforeach
            @endif

          

        </ul>
    </div>
</div>
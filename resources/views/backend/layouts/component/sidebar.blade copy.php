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

            if (isset($item->route) && !empty($item->route)) {
                if ($item->route === 'adminHome') {
                    return true;
                }

                return auth()->user()->can($item->route);
            }

            if (isset($item->permission) && !empty($item->permission)) {
                return auth()->user()->can($item->permission);
            }

            if (isset($item->url) && !empty($item->url)) {
                return true;
            }

            return false;
        }
    }
?>
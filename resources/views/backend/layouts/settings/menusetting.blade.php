   <?php
 $prefix=env('BACKEND_PATH').'/';

   ?>
   <div class="collapsible">
<div class="card {{
             Request::is('settings/app/globals*') ||
             Request::is('settings/app/localisation*') ||
             Request::is('settings/app/social*') ||
             Request::is('settings/payment*') ||
             Request::is('settings/app/notifications*') ||
             Request::is('notificationTypes*') ||
             Request::is('settings/mail*') ||
             Request::is('settings/translation*') ||
             Request::is('settings/customFields*')
 ? 'open' : 'collapsed-card' }} open">
    <div class="card-header collapse-header">
        <h3 class="card-title pull-left">{{trans('lang.app_setting_globals')}}</h3>

        <div class="card-tools pull-right">
            <button type="button" role="button"  id="headingCollapse1" aria-controls="collapse1" class="btn btn-tool collapse show" aria-expanded="true" data-toggle="collapse" data-target="#collapse1" data-widget="collapse"><i class="fa {{
             Request::is('settings/app/globals*') ||
             Request::is('settings/app/localisation*') ||
             Request::is('settings/app/social*') ||
             Request::is('settings/payment*') ||
             Request::is('settings/app/notifications*') ||
             Request::is('notificationTypes*') ||
             Request::is('settings/mail*') ||
             Request::is('settings/translation*') ||
             Request::is('settings/customFields*')
             ? 'fa-minus' : 'fa-plus' }}"></i>
            </button>
        </div>
    </div>
   <div id="collapse1" role="tabpanel" aria-labelledby="headingCollapse1" class="collapse show">
    <div class="card-body p-0">
        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a href="{!! url($prefix.'settings/app/globals') !!}" class="nav-link {{  Request::is('settings/app/globals*') ? 'selected' : '' }}">
                    <i class="fa fa-cog"></i> {{trans('lang.app_setting_globals')}}
                </a>
            </li>

            <li class="nav-item">
                <a href="{!! url($prefix.'settings/app/localisation') !!}" class="nav-link {{  Request::is('settings/app/localisation*') ? 'selected' : '' }}">
                    <i class="fa fa-language"></i> {{trans('lang.app_setting_localisation')}}
                </a>
            </li>

            <li class="nav-item">
                <a href="{!! url($prefix.'settings/app/social') !!}" class="nav-link {{  Request::is('settings/app/social*') ? 'selected' : '' }}">
                    <i class="fa fa-globe"></i> {{trans('lang.app_setting_social')}}
                </a>
            </li>

        {{--     <li class="nav-item">
                <a href="{!! url($prefix.'settings/app/payment') !!}" class="nav-link {{  Request::is('settings/app/payment*') ? 'selected' : '' }}">
                    <i class="fa fa-credit-card"></i> {{trans('lang.app_setting_payment')}}
                </a>
            </li> --}}

           <li class="nav-item">
                <a href="{!! url($prefix.'settings/payment/payment') !!}" class="nav-link {{  Request::is($prefix.'settings/payment*') ? 'selected' : '' }}">
                    <i class="fa fa-credit-card"></i> {{trans('lang.app_setting_payment')}}
                </a>
            </li>

            @can('currencies.index')
                <li class="nav-item">
                    <a href="{!! route('currencies.index') !!}"
                       class="nav-link {{ Request::is('settings/currencies*') ? 'selected' : '' }}"><i
                                class="nav-icon fa fa-money-bill"></i> {{trans('lang.currency_plural')}}</a>
                </li>
            @endcan
            <li class="nav-item">
                <a href="{!! url($prefix.'settings/app/notifications') !!}" class="nav-link {{  Request::is('settings/app/notifications*') || Request::is('notificationTypes*') ? 'selected' : '' }}">
                    <i class="fa fa-bell"></i> {{trans('lang.app_setting_notifications')}}
                </a>
            </li>

            <li class="nav-item">
                <a href="{!! url($prefix.'settings/mail/smtp') !!}" class="nav-link {{ Request::is('settings/mail*') ? 'selected' : '' }}">
                    <i class="fa fa-envelope"></i> {{trans('lang.app_setting_mail')}}
                </a>
            </li>

          <li class="nav-item">
                <a href="{!! url($prefix.'settings/options/') !!}" class="nav-link {{ Request::is('settings/options*') ? 'selected' : '' }}">
                    <i class="fa fa-cog"></i> {{trans('lang.option_desc')}}
                </a>
            </li>

              {{--   <li class="nav-item">
                    <a data-group="settings" class="nav-link  {{ (Route::current()->uri() == 'admin/settings') ? 'active' : '' }}" href="{{ url('admin/settings') }}">
                        <i class="glyphicon glyphicon-cog">
                        </i>
                        <span>
                            General
                        </span>
                    </a>
                </li>
 --}}

{{--
                <li  class="nav-item">
                    <a  class="nav-link  {!! (request()->is('admin/settings/crypto-currencies-settings/BTC'.'*'))?'active':''  !!}" href="{{ url('admin/settings/crypto-currencies-settings/BTC') }}">
                        <i class="fa fa-btc">
                        </i>
                        <span>
                            CryptoCurrencies Settings
                        </span>
                    </a>
                </li> --}}



        {{--   <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is('admin/settings/social_links'.'*'))?'active':''  !!}" href="{{ url('admin/settings/social_links') }}">
                        <i class="fa fa-share-alt">
                        </i>
                        <span>
                            Social Links
                        </span>
                    </a>
                </li> --}}



             <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is($prefix.'settings/app/apicredentials'.'*'))?'active':''  !!}" href="{!! url($prefix.'settings/app/apicredentials') !!} ">
                        <i class="fa fa-key">
                        </i>
                        <span>
                            {{ trans('lang.apicredentials') }}
                        </span>
                    </a>
                </li>




{{--
           <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is('admin/settings/app-store-credentials'.'*'))?'active':''  !!}" href="{{ url('admin/settings/app-store-credentials') }}">
                        <i class="fa fa-key">
                        </i>
                        <span>
                            App Store Credentials
                        </span>
                    </a>
                </li>
 --}}



         {{--  <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is('admin/settings/email'.'*'))?'active':''  !!}" href="{{ url('admin/settings/email') }}">
                        <i class="fa fa-envelope">
                        </i>
                        <span>
                            Email Settings
                        </span>
                    </a>
                </li> --}}




 {{--         <li  class="nav-item {!! (request()->is('admin/settings/sms/twilio'.'*'))?'active':''  !!}">
                    <a href="{{ url('admin/settings/sms/twilio') }}">
                        <i class="glyphicon glyphicon-phone"></i>
                        <span>
                            SMS Settings
                        </span>
                    </a>
                </li> --}}

            {{-- Notification Settings --}}
 {{--    <li  class="nav-item ">
                <a class="nav-link {!! (request()->is('admin/settings/notification-types'.'*'))?'active':''  !!}" href="{{ url('admin/settings/notification-types') }}">
                    <i class="fa fa-bell">
                    </i>
                    <span>
                        Notification Settings
                    </span>
                </a>
            </li> --}}





         <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is('admin/settings/countries'.'*'))?'active':''  !!}" href="{{ url('admin/settings/countries') }}">
                        <i class="fa fa-flag">
                        </i>
                        <span>
                           {{trans('lang.country_plural')}}
                        </span>
                    </a>
                </li>



 {{--   <li  class="nav-item {!! (request()->is('admin/settings/crypto-currencies-settings/BTC'.'*'))?'active':''  !!}">
                    <a data-group="language" href="{{ url('admin/settings/language') }}">
                        <i class="fa fa-language">
                        </i>
                        <span>
                            Languages
                        </span>
                    </a>
                </li> --}}


         <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is('admin/settings/merchantGroups'.'*'))?'active':''  !!}" href="{{ url('admin/settings/merchantGroups') }}">
                        <i class="fa fa-user-secret"></i>
                        <span>
                            {!! trans('lang.merchant_group_plural') !!}
                        </span>
                    </a>
                </li>



{{--
           <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is('admin/settings/fees'.'*'))?'active':''  !!}" href="{{ url('admin/settings/fees') }}">
                        <i class="fa fa-calculator">
                        </i>
                        <span>
                            Fees
                        </span>
                    </a>
                </li> --}}


     {{--  <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is('admin/settings/backup'.'*'))?'active':''  !!}" href="{{ url('admin/settings/backup') }}">
                        <i class="fa fa-database">
                        </i>
                        <span>
                            Database Backup
                        </span>
                    </a>
                </li> --}}



{{--    <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is('admin/settings/crypto-currencies-settings/BTC'.'*'))?'active':''  !!}" data-group="metas" href="{{ url('admin/settings/metas') }}">
                        <i class="glyphicon glyphicon-info-sign">
                        </i>
                        <span>
                            Metas
                        </span>
                    </a>
                </li> --}}



      {{--   <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is('admin/settings/pages'.'*'))?'active':''  !!}" data-group="metas" href="{{ url('admin/settings/pages') }}">
                        <i class="fa fa-pagelines"></i>
                        <span>
                            Pages
                        </span>
                    </a>
                </li> --}}

{{-- <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is('admin/settings/enable-woocommerce'.'*'))?'active':''  !!}" data-group="preference" href="{{ url('admin/settings/enable-woocommerce') }}">
                        <i class="fa fa-shopping-cart"></i>
                        <span>
                            Enable WooCommerce
                        </span>
                    </a>
                </li> --}}



         <li  class="nav-item ">
                    <a class="nav-link {!! (request()->is('admin/settings/app/preference'.'*'))?'active':''  !!}" data-group="preference" href="{{ url('admin/settings/app/preference') }}">
                        <i class="fa fa-cogs">
                        </i>
                        <span>
                            Preferences
                        </span>
                    </a>
                </li>


        </ul>



    </div>
</div>
</div>
</div>

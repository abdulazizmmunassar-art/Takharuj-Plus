<div class="card {{
             Request::is('settings/app/globals*') ||
             Request::is('settings/app/localisation*') ||
             Request::is('settings/app/social*') ||
             Request::is('settings/app/payment*') ||
             Request::is('settings/app/notifications*') ||
             Request::is('notificationTypes*') ||
             Request::is('settings/mail*') ||
             Request::is('settings/translation*') ||
             Request::is('settings/customFields*')
 ? '' : 'collapsed-card' }}">
    <div class="card-header">
        <h3 class="card-title">{{trans('lang.app_setting_globals')}}</h3>

        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-widget="collapse"><i class="fa {{
             Request::is('settings/app/globals*') ||
             Request::is('settings/app/localisation*') ||
             Request::is('settings/app/social*') ||
             Request::is('settings/app/payment*') ||
             Request::is('settings/app/notifications*') ||
             Request::is('notificationTypes*') ||
             Request::is('settings/mail*') ||
             Request::is('settings/translation*') ||
             Request::is('settings/customFields*')
             ? 'fa-minus' : 'fa-plus' }}"></i>
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a href="{!! url('settings/app/globals') !!}" class="nav-link {{  Request::is('settings/app/globals*') ? 'selected' : '' }}">
                    <i class="fa fa-cog"></i> {{trans('lang.app_setting_globals')}}
                </a>
            </li>

            <li class="nav-item">
                <a href="{!! url('settings/app/localisation') !!}" class="nav-link {{  Request::is('settings/app/localisation*') ? 'selected' : '' }}">
                    <i class="fa fa-language"></i> {{trans('lang.app_setting_localisation')}}
                </a>
            </li>

            <li class="nav-item">
                <a href="{!! url('settings/app/social') !!}" class="nav-link {{  Request::is('settings/app/social*') ? 'selected' : '' }}">
                    <i class="fa fa-globe"></i> {{trans('lang.app_setting_social')}}
                </a>
            </li>

            <li class="nav-item">
                <a href="{!! url('settings/app/payment') !!}" class="nav-link {{  Request::is('settings/app/payment*') ? 'selected' : '' }}">
                    <i class="fa fa-credit-card"></i> {{trans('lang.app_setting_payment')}}
                </a>
            </li>

            <li class="nav-item">
                <a href="{!! url('settings/app/notifications') !!}" class="nav-link {{  Request::is('settings/app/notifications*') || Request::is('notificationTypes*') ? 'selected' : '' }}">
                    <i class="fa fa-bell"></i> {{trans('lang.app_setting_notifications')}}
                </a>
            </li>

            <li class="nav-item">
                <a href="{!! url('settings/mail/smtp') !!}" class="nav-link {{ Request::is('settings/mail*') ? 'selected' : '' }}">
                    <i class="fa fa-envelope"></i> {{trans('lang.app_setting_mail')}}
                </a>
            </li>

         {{--    <li class="nav-item">
                <a href="{!! url('settings/translation/ar') !!}" class="nav-link {{ Request::is('settings/translation*') ? 'selected' : '' }}">
                    <i class="fa fa-language"></i> {{trans('lang.app_setting_translation')}}
                </a>
            </li> --}}

            <li class="nav-item">
                <a href="{!! route('customFields.index') !!}" class="nav-link {{ Request::is('settings/customFields*') ? 'selected' : '' }}">
                    <i class="fa fa-list"></i> {{trans('lang.custom_field_plural')}}
                </a>
            </li>

        </ul>
    </div>
</div>



<div class="box box-info box_info">
    <div class="panel-body">
        <h4 class="all_settings">
            Manage Settings
        </h4>
        <ul class="nav navbar-pills nav-tabs nav-stacked no-margin" role="tablist">


                <li class="{{ (Route::current()->uri() == 'admin/settings') ? 'active' : '' }}">
                    <a data-group="settings" href="{{ url('admin/settings') }}">
                        <i class="glyphicon glyphicon-cog">
                        </i>
                        <span>
                            General
                        </span>
                    </a>
                </li>



                <li  class="treeview {!! (request()->is('admin/settings/crypto-currencies-settings/BTC'.'*'))?'active':''  !!}">
                    <a href="{{ url('admin/settings/crypto-currencies-settings/BTC') }}">
                        <i class="fa fa-btc">
                        </i>
                        <span>
                            CryptoCurrencies Settings
                        </span>
                    </a>
                </li>



          <li  class="treeview {!! (request()->is('admin/settings/social_links'.'*'))?'active':''  !!}">
                    <a href="{{ url('admin/settings/social_links') }}">
                        <i class="fa fa-share-alt">
                        </i>
                        <span>
                            Social Links
                        </span>
                    </a>
                </li>



             <li  class="treeview {!! (request()->is('admin/settings/api_informations'.'*'))?'active':''  !!}">
                    <a href="{{ url('admin/settings/api_informations') }}">
                        <i class="fa fa-key">
                        </i>
                        <span>
                            API Credentials
                        </span>
                    </a>
                </li>





           <li  class="treeview {!! (request()->is('admin/settings/app-store-credentials'.'*'))?'active':''  !!}">
                    <a href="{{ url('admin/settings/app-store-credentials') }}">
                        <i class="fa fa-key">
                        </i>
                        <span>
                            App Store Credentials
                        </span>
                    </a>
                </li>




          <li  class="treeview {!! (request()->is('admin/settings/email'.'*'))?'active':''  !!}">
                    <a href="{{ url('admin/settings/email') }}">
                        <i class="fa fa-envelope">
                        </i>
                        <span>
                            Email Settings
                        </span>
                    </a>
                </li>




 {{--         <li  class="treeview {!! (request()->is('admin/settings/sms/twilio'.'*'))?'active':''  !!}">
                    <a href="{{ url('admin/settings/sms/twilio') }}">
                        <i class="glyphicon glyphicon-phone"></i>
                        <span>
                            SMS Settings
                        </span>
                    </a>
                </li> --}}

            {{-- Notification Settings --}}
    <li  class="treeview {!! (request()->is('admin/settings/notification-types'.'*'))?'active':''  !!}">
                <a href="{{ url('admin/settings/notification-types') }}">
                    <i class="fa fa-bell">
                    </i>
                    <span>
                        Notification Settings
                    </span>
                </a>
            </li>





         <li  class="treeview {!! (request()->is('admin/settings/country'.'*'))?'active':''  !!}">
                    <a href="{{ url('admin/settings/country') }}">
                        <i class="fa fa-flag">
                        </i>
                        <span>
                            Countries
                        </span>
                    </a>
                </li>



 {{--   <li  class="treeview {!! (request()->is('admin/settings/crypto-currencies-settings/BTC'.'*'))?'active':''  !!}">
                    <a data-group="language" href="{{ url('admin/settings/language') }}">
                        <i class="fa fa-language">
                        </i>
                        <span>
                            Languages
                        </span>
                    </a>
                </li> --}}


         <li  class="treeview {!! (request()->is('admin/settings/merchant-group'.'*'))?'active':''  !!}">
                    <a href="{{ url('admin/settings/merchant-group') }}">
                        <i class="fa fa-user-secret"></i>
                        <span>
                            Merchant Packages
                        </span>
                    </a>
                </li>




           <li  class="treeview {!! (request()->is('admin/settings/fees'.'*'))?'active':''  !!}">
                    <a href="{{ url('admin/settings/fees') }}">
                        <i class="fa fa-calculator">
                        </i>
                        <span>
                            Fees
                        </span>
                    </a>
                </li>


      <li  class="treeview {!! (request()->is('admin/settings/backup'.'*'))?'active':''  !!}">
                    <a href="{{ url('admin/settings/backup') }}">
                        <i class="fa fa-database">
                        </i>
                        <span>
                            Database Backup
                        </span>
                    </a>
                </li>



   <li  class="treeview {!! (request()->is('admin/settings/crypto-currencies-settings/BTC'.'*'))?'active':''  !!}">
                    <a data-group="metas" href="{{ url('admin/settings/metas') }}">
                        <i class="glyphicon glyphicon-info-sign">
                        </i>
                        <span>
                            Metas
                        </span>
                    </a>
                </li>



        <li  class="treeview {!! (request()->is('admin/settings/pages'.'*'))?'active':''  !!}">
                    <a data-group="metas" href="{{ url('admin/settings/pages') }}">
                        <i class="fa fa-pagelines"></i>
                        <span>
                            Pages
                        </span>
                    </a>
                </li>

<li  class="treeview {!! (request()->is('admin/settings/enable-woocommerce'.'*'))?'active':''  !!}">
                    <a data-group="preference" href="{{ url('admin/settings/enable-woocommerce') }}">
                        <i class="fa fa-shopping-cart"></i>
                        <span>
                            Enable WooCommerce
                        </span>
                    </a>
                </li>



      <li  class="treeview {!! (request()->is('admin/settings/preference'.'*'))?'active':''  !!}">
                    <a data-group="preference" href="{{ url('admin/settings/preference') }}">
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

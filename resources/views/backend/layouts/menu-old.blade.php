<?php
 $icons="fa fa-home";
?>




              @can('stocks.index')
                  <li {{(request()->is('admin/stocks*')) ? 'class=active' : '' }}>
                          <a href="{{route('stocks.index') }}">
                           <i class="bx bxs-cog"></i>
                            <span class="menu-item">{{ __('lang.stock_plural')}}</span>
                     </a>
                   </li>
                  @endcan




          @can('stocks.search_filter')
              <li class="nav-item" class="{{ Request::is('stocks/Search_page') ? 'active' : '' }}">
                  <a
                      href="{{ url('stocks/Search_page') }}?keywords=">
                   <i class="nav-icon fa fa-search"></i>
                      <span>البحث</span>
                  </a>
              </li>
          @endcan
        @can('branches.index')
        <li class="nav-item">
          <a class="nav-link {{ Request::is('branches*') ? 'active' : '' }}" href="{!! route('branches.index') !!}">
               <i class="bx bxs-map"></i>
              <span class="menu-title" data-i18n="{{ trans('lang.branches_plural') }}">{{ trans('lang.branches_plural') }}</span>
           </a>
        </li>
        @endcan
@can('branchesContacts.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('branchesContacts*') ? 'active' : '' }}" href="{!! route('branchesContacts.index') !!}">

      <i class="fa fa-list"></i>
     <span class="menu-title" data-i18n="{{ trans('lang.branches_contacts_plural') }}">{{ trans('lang.branches_contacts_plural') }}</span>

  </a>
</li>
@endcan
@can('brands.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('admin/brands*') ? 'active' : '' }}" href="{!! route('brands.index') !!}">


      <i class="fa fa-list"></i>
     <span class="menu-title" data-i18n="{{ trans('lang.brand_plural') }}">{{ trans('lang.brand_plural') }}</span>

  </a>
</li>
@endcan
{{-- @can(['countries.index','areas.index','cities.index','streets.index']) --}}
@if(Gate::check('countries.index') || Gate::check('areas.index')|| Gate::check('cities.index')|| Gate::check('streets.index'))


     <li class="nav-item has-treeview {{ Request::is('admin/countries*') || Request::is('admin/areas*') || Request::is('cities*') || Request::is('streets*')? 'menu-open' : '' }}">
        <a href="#" class="nav-link {{ Request::is('admin/countries*') || Request::is('admin/areas*') || Request::is('cities*') || Request::is('streets*')? 'active' : '' }}">
                       <i class="menu-livicon" data-icon="list"></i>
                      <span class="menu-title">{{ __('lang.countries')}}</span>


        </a>
        <ul class="menu-content">

@can('countries.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('admin/countries*') ? 'active' : '' }}" href="{!! route('countries.index') !!}">
      <i class="fa fa-map-marker"></i>
     <span class="menu-title" data-i18n="{{ trans('lang.countries_plural') }}">{{ trans('lang.countries_plural') }}</span>

   </a>
</li>
@endcan
@can('areas.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('admin/areas*') ? 'active' : '' }}" href="{!! route('areas.index') !!}">
    <i class="fa fa-map-marker"></i>
     <span class="menu-title" data-i18n="{{ trans('lang.area_plural') }}">{{ trans('lang.area_plural') }}</span>

  </a>
</li>
@endcan
@can('cities.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('cities*') ? 'active' : '' }}" href="{!! route('cities.index') !!}">
      <i class="fa fa-map-marker"></i>
     <span class="menu-title" data-i18n="{{ trans('lang.city_plural') }}">{{ trans('lang.city_plural') }}</span>


  </a>
</li>
@endcan

@can('streets.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('streets*') ? 'active' : '' }}" href="{!! route('streets.index') !!}">

      <i class="fa fa-map-marker"></i>
     <span class="menu-title" data-i18n="{{ trans('lang.street_plural') }}">{{ trans('lang.street_plural') }}</span>


  </a>
</li>
@endcan

        </ul>
    </li>
{{-- @endcan --}}
@endif

@can('suppliers.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('suppliers*') ? 'active' : '' }}" href="{!! route('suppliers.index') !!}">

    <i class="bx bxs-user"></i>
     <span class="menu-title" data-i18n="{{ trans('lang.supplier_plural') }}">{{ trans('lang.supplier_plural') }}</span>


  </a>
</li>
@endcan

@can('supplierGroups.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('supplierGroups*') ? 'active' : '' }}" href="{!! route('supplierGroups.index') !!}">

      <i class="fa fa-list"></i>
     <span class="menu-title" data-i18n="{{ trans('lang.users_supplier_plural') }}">{{ trans('lang.supplier_group_plural') }}</span>


  </a>
</li>
@endcan
{{-- @can(['specialOffers.index' ])  --}}
@if(Gate::check('specialOffers.index') ||Gate::check('supplier_offers.index'))
<li class="navigation-header">{{ trans('lang.offer_management') }}  </li>
{{-- @can('specialOffers.index') --}}
    <li class="nav-item has-treeview {{ Request::is('specialOffers*') || Request::is('pagespecialOffers/supplier_offers') || Request::is('admin/specialOffers*')? 'menu-open' : '' }}">
        <a href="#" class="nav-link {{ Request::is('specialOffers*') || Request::is('admin/specialOffers*') || Request::is('admin/specialOffers*')? 'active' : '' }}">
                        <i class="menu-livicon" data-icon="list"></i>
                      <span class="menu-title">{{ __('lang.offers')}}</span>

        </a>
        <ul class="menu-content">

@can('specialOffers.index')
   <li class="nav-item">
  <a class="nav-link {{ Request::is('specialOffers*') ? 'active' : '' }}" href="{!! route('specialOffers.index') !!}">


     <i class="fa fa-archive"></i>
               <span class="menu-title" data-i18n="{{ trans('lang.special_offers_plural') }}">{{ trans('lang.special_offers_plural') }}</span>

  </a>
</li>
@endcan
@can('supplier_offers.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('pagespecialOffers/supplier_offers') ? 'active' : '' }}" href="{!! url('/pagespecialOffers/supplier_offers') !!}">

      <i class="fa fa-archive"></i>
               <span class="menu-title" data-i18n="{{ trans('lang.traders_offers') }}">{{ trans('lang.traders_offers') }}</span>
</a>

</li>
@endcan

        </ul>
    </li>
{{-- @endcan --}}
@endif

{{-- @endcan --}}
{{--  @can('languages.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('languages*') ? 'active' : '' }}" href="{!! route('languages.index') !!}">@if($icons)<i class="nav-icon fa fa-language"></i>@endif<p>{{trans('lang.languages_plural')}}</p></a>
</li>
@endcan --}}





@can('cards.index')
    <li class="nav-item has-treeview {{ Request::is('cards*') || Request::is('admin/d') ? 'menu-open' : '' }}">
        <a href="#" class="nav-link {{ Request::is('admin/orders*') || Request::is('admin/orderStatuses*') || Request::is('admin/deliveryAddresses*')? 'active' : '' }}">
                   <i class="menu-livicon" data-icon="list"></i>
                      <span class="menu-title">{{ __('lang.offers')}}</span>

        </a>
        <ul class="menu-content">
@can('cards.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('cards*') ? 'active' : '' }}" href="{!! route('cards.index') !!}">

      <i class="fa fa-send"></i>
     <span class="menu-title" data-i18n="{{ trans('lang.supplier_group_plural') }}">{{ trans('lang.cards_plural') }}</span>

 </a>
</li>
@endcan
@can('cards.index')
    <li class="nav-item">
        <a class="nav-link {{ Request::is('admin/purchaseorders') ? 'active' : '' }}" href="{!! route('purchaseorders.index') !!}">
     <i class="fa fa-server"></i>
     <span class="menu-title" data-i18n="{{ trans('lang.purchaseorders') }}">{{ trans('lang.purchaseorders') }}</span>
               </a>
    </li>
@endcan




        </ul>
    </li>
@endcan







@can('usersSuppliers.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('usersSuppliers*') ? 'active' : '' }}" href="{!! route('usersSuppliers.index') !!}">
  <i class="fa fa-send"></i>
     <span class="menu-title" data-i18n="{{ trans('lang.users_supplier_plural') }}">{{ trans('lang.users_supplier_plural') }}</span>
  </a>
</li>
@endcan

@can('cards.index')
    <li class="nav-item">
        {{-- <a class="nav-link {{ Request::is('admin/favorites*') ? 'active' : '' }}" href="{!! route('d.index') !!}">@if($icons)
                <i class="nav-icon fa fa-car"></i>@endif<p>{{ trans('lang.parts_catalog') }} </p></a> --}}
    </li>
@endcan

@can('cards.index')
    <li class="nav-item">
        {{-- <a class="nav-link {{ Request::is('admin/favorites*') ? 'active' : '' }}" href="{!! route('d.index') !!}">@if($icons)
                <i class="nav-icon fa fa-list"></i>@endif<p>{{ trans('lang.subscriptions') }}</p></a> --}}
    </li>
@endcan
@can('cards.index')
    <li class="nav-item">
        {{-- <a class="nav-link {{ Request::is('admin/favorites*') ? 'active' : '' }}" href="{!! route('d.index') !!}">@if($icons)
                <i class="nav-icon fa fa-list"></i>@endif<p>{{ trans('lang.connect_channel_b_stores') }}   </p></a> --}}
    </li>
@endcan



@can('groupPackages.index')
<li class="nav-item">
  <a class="nav-link {{ Request::is('groupPackages*') ? 'active' : '' }}" href="{!! route('groupPackages.index') !!}">@if($icons)<i class="nav-icon fa fa-file"></i>@endif<span>{{trans('lang.group_packages_plural')}}</span></a>
</li>
@endcan


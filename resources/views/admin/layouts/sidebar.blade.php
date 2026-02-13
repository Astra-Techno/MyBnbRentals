@php
    $routeMaster = ['admin.master.manage.main.aminity','admin.master.create.main.aminity','admin.master.edit.main.aminities','admin.master.manage.sub.aminity','admin.master.create.sub.aminity','admin.master.edit.sub.aminities'];
    $routeLocationCountry = ['admin.location.country','admin.location.country.create','admin.location.country.edit'];
    $routeLocationState = ['admin.location.state','admin.location.state.create','admin.location.state.edit'];
    $routeLocationRegion = ['admin.location.region','admin.location.region.create','admin.location.region.edit'];
    $routeLocationCity = ['admin.location.city','admin.location.city.create','admin.location.city.edit'];
    $routeLocationCities = ['admin.location.cities','admin.location.cities.create','admin.location.cities.edit'];
@endphp
<!--**********************************
            Sidebar start
        ***********************************-->
        <div class="nk-sidebar">           
            <div class="nk-nav-scroll">
                <ul class="metismenu" id="menu">
                   <li>
    <a href="{{ route('admin.dashboard') }}" aria-expanded="false">
        <i class="fas fa-gauge-high menu-icon"></i><span class="nav-text">Admin Dashboard</span>
    </a>
</li>

              <li @if(in_array(request()->route()->getName(),['admin.user.management'])) class="mega-menu mega-menu-sm active" @endif>
    <a href="{{ route('admin.user.management') }}" aria-expanded="false" @if(in_array(request()->route()->getName(),['admin.user.management'])) class="active" @endif>
        <i class="fas fa-users menu-icon"></i><span class="nav-text">User Manager</span>
    </a>
</li>

                    <li @if(in_array(request()->route()->getName(),['admin.manage.owner.billing.detail'])) class="mega-menu mega-menu-sm active" @endif>
    <a href="{{ route('admin.manage.owner.billing.detail') }}" aria-expanded="false" @if(in_array(request()->route()->getName(),['admin.manage.owner.billing.detail'])) class="active" @endif>
        <i class="fas fa-money-check-alt menu-icon"></i><span class="nav-text">Owner Billing Info</span>
    </a>
</li>
                    <li @if(in_array(request()->route()->getName(),array_merge($routeLocationCountry,$routeLocationState,$routeLocationRegion,$routeLocationCity,$routeLocationCities))) class="mega-menu mega-menu-sm active" @endif>
    <a class="has-arrow" href="javascript:void()" aria-expanded="false">
        <i class="fas fa-globe menu-icon"></i><span class="nav-text">Locations</span>
    </a>
    <ul aria-expanded="false">
        <li><a href="{{ route('admin.location.country') }}" @if(in_array(request()->route()->getName(),$routeLocationCountry)) class="active" @endif>Countries</a></li>
        <li><a href="{{ route('admin.location.state') }}" @if(in_array(request()->route()->getName(),$routeLocationState)) class="active" @endif>States</a></li>
        <li><a href="{{ route('admin.location.city') }}" @if(in_array(request()->route()->getName(),$routeLocationCity)) class="active" @endif>Cities</a></li>
    </ul>
</li>

                   <li @if(in_array(request()->route()->getName(),$routeMaster)) class="mega-menu mega-menu-sm active" @endif>
    <a class="has-arrow" href="javascript:void()" aria-expanded="false">
        <i class="fas fa-couch menu-icon"></i> <span class="nav-text">Amenities</span>
    </a>
    <ul aria-expanded="false">
        <li @if (in_array(request()->route()->getName(),['admin.master.manage.main.aminity','admin.master.create.main.aminity','admin.master.edit.main.aminities']))class="active"@endif>
            <a href="{{ route('admin.master.manage.main.aminity') }}">Main Amenities</a>
        </li>
        <li @if (in_array(request()->route()->getName(),['admin.master.manage.sub.aminity','admin.master.create.sub.aminity','admin.master.edit.sub.aminities']))class="active"@endif>
            <a href="{{ route('admin.master.manage.sub.aminity') }}">Sub Amenities</a>
        </li>
    </ul>
</li>

                    <li @if(in_array(request()->route()->getName(),['chat'])) class="mega-menu mega-menu-sm active" @endif>
                        <a href="{{ route('admin.chat') }}" aria-expanded="false" @if(in_array(request()->route()->getName(),['admin.chat'])) class="active" @endif>
                            <i class="icon-grid menu-icon"></i><span class="nav-text">Message</span>
                        </a>
                    </li>


                  <li @if(in_array(request()->route()->getName(),['admin.property.listing.index','admin.property.listing.create'])) class="mega-menu mega-menu-sm active" @endif>
    <a href="{{ route('admin.property.listing.index') }}" aria-expanded="false" @if(in_array(request()->route()->getName(),['admin.property.listing.index'])) class="active" @endif>
        <i class="fas fa-house menu-icon"></i><span class="nav-text">Listings</span>
    </a>
</li>


                 <li @if(in_array(request()->route()->getName(),['admin.owner.subscription'])) class="mega-menu mega-menu-sm active" @endif>
    <a href="{{ route('admin.owner.subscription') }}" aria-expanded="false" @if(in_array(request()->route()->getName(),['admin.owner.subscription'])) class="active" @endif>
        <i class="fas fa-credit-card menu-icon"></i><span class="nav-text">Subscriptions</span>
    </a>
</li>

               <li @if(in_array(request()->route()->getName(),['property.booking_details'])) class="mega-menu mega-menu-sm active" @endif>
    <a href="{{ route('admin.property.booking_details') }}" aria-expanded="false" @if(in_array(request()->route()->getName(),['property.booking_details'])) class="active" @endif>
        <i class="fas fa-calendar-alt menu-icon"></i><span class="nav-text">Reservations</span>
    </a>
</li>

                    <li @if(in_array(request()->route()->getName(),['admin.partner.listing.manage.payment','admin.partner.listing.manage.listing'])) class="mega-menu mega-menu-sm active" @endif>
    <a class="has-arrow" href="javascript:void()" aria-expanded="false">
        <i class="fas fa-handshake menu-icon"></i> <span class="nav-text">Partners</span>
    </a>
    <ul aria-expanded="false">
        <li @if (in_array(request()->route()->getName(),['admin.partner.listing.manage.payment']))class="active"@endif>
            <a href="{{ route('admin.partner.listing.manage.payment') }}">Manage Payment</a>
        </li>
        <li @if (in_array(request()->route()->getName(),['admin.partner.listing.manage.listing']))class="active"@endif>
            <a href="{{ route('admin.partner.listing.manage.listing') }}">Manage Listing</a>
        </li>
    </ul>
</li>

                   <li @if(in_array(request()->route()->getName(),['admin.cancel.booking.list'])) class="mega-menu mega-menu-sm active" @endif>
    <a href="{{ route('admin.cancel.booking.list') }}" aria-expanded="false" @if(in_array(request()->route()->getName(),['admin.cancel.booking.list'])) class="active" @endif>
        <i class="fas fa-calendar-times menu-icon"></i><span class="nav-text">Cancellations</span>
    </a>
</li>

                   <li @if(in_array(request()->route()->getName(),['owner.payment.reminder'])) class="mega-menu mega-menu-sm active" @endif>
    <a class="has-arrow" href="javascript:void()" aria-expanded="false">
        <i class="fas fa-paper-plane menu-icon"></i><span class="nav-text">Outbound Emails</span>
    </a>
    <ul aria-expanded="false">
        <li><a href="{{ route('admin.email.template.payment.reminder') }}" @if(in_array(request()->route()->getName(),['admin.email.templatepayment.reminder'])) class="active" @endif>Payment Reminder</a></li>
        <li><a href="{{ route('admin.email.template.cancellation.message') }}" @if(in_array(request()->route()->getName(),['admin.email.template.cancellation.message'])) class="active" @endif>Cancellation</a></li>
        <li><a href="{{ route('admin.email.template.welcome.message') }}" @if(in_array(request()->route()->getName(),['admin.email.template.store.welcome.message'])) class="active" @endif>Welcome Message</a></li>
        <li><a href="{{ route('admin.email.template.invite.to.leave.a.review') }}" @if(in_array(request()->route()->getName(),['admin.email.template.invite.to.leave.a.review'])) class="active" @endif>Invite To Leave A Review</a></li>
    </ul>
</li>

                     <li @if(in_array(request()->route()->getName(),['admin.tax.list'])) class="mega-menu mega-menu-sm active" @endif>
    <a href="{{ route('admin.tax.list') }}" aria-expanded="false" @if(in_array(request()->route()->getName(),['admin.tax.list'])) class="active" @endif>
        <i class="fas fa-file-invoice-dollar menu-icon"></i><span class="nav-text"> Taxes </span>
    </a>
</li>

                     <li @if(in_array(request()->route()->getName(),['admin.insurance.list'])) class="mega-menu mega-menu-sm active" @endif>
    <a href="{{ route('admin.insurance.list') }}" aria-expanded="false" @if(in_array(request()->route()->getName(),['admin.insurance.list'])) class="active" @endif>
        <i class="fas fa-file-contract menu-icon"></i><span class="nav-text"> Policies </span>
    </a>
</li>

                </ul>
            </div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->
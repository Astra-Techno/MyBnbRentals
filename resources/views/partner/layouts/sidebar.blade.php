{{-- @dd(Route::current()->getName()) --}}
<div class="db-sidebar bg-white">
    <nav class="navbar navbar-expand-xl navbar-light d-block px-0 header-sticky dashboard-nav py-0">
       <div class="sticky-area shadow-xs-1">
          <div class="d-flex w-100">
             
             <div class="logobg-color bg-secondary px-xl-2">
                <a class="navbar-brand" href="{{route('frontend.index')}}">
                   <img src="{{asset('traveller-assets/img/logo.png')}}" alt="">
                </a>               
             </div>
             <!-- Responsive Top section -->
             <div class="ml-auto d-flex align-items-center ">
                <div class="d-flex align-items-center d-xl-none">
                   <div class="dropdown px-3">
                      <a href="#" class="dropdown-toggle d-flex align-items-center text-heading" data-toggle="dropdown">
                        <div class="mr-4 w-48px">
                              @if (auth()->user()->image ==null)
                                  <img src="{{asset('owner-assets/img/agent-1.jpg')}}" alt="" srcset="">
                              @else
                                  <img src="{{ url('storage/profile_image/'.auth()->user()->image) }}" alt=" {{ Auth()->user()->name }}" class="rounded-circle">
                              @endif
                          </div>
                          <span class="fs-13 font-weight-500 d-none d-sm-inline ml-2">
                              {{ Auth()->user()->name }}
                          </span>
                      </a>
                      <div class="dropdown-menu dropdown-menu-right">
                         <a class="dropdown-item" href="{{route('edit.profile')}}">My Profile</a>
                         <a class="dropdown-item" href="{{route('owner.logout')}}">Logout</a>
                      </div>
                   </div>
                </div>
 
                <button class="navbar-toggler border-0 px-0" type="button" data-toggle="collapse" data-target="#primaryMenuSidebar" aria-controls="primaryMenuSidebar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
             </div>
          </div>
          <div class="collapse navbar-collapse bg-white" id="primaryMenuSidebar">
             <ul class="list-group list-group-flush w-100 customlisting">
                <li class="list-group-item pt-2 pb-2">
                   <ul class="list-group">
                     <li><a href="{{route('partner.dashboard')}}" @if(Route::current()->getName()=='partner.dashboard') class="active" @endif>Dashboard</a></li>
                   </ul>
                </li>
                <li id="headingTwo">
                  <button data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" href="">Partner Listing</button>
                  <div id="collapseTwo" class="collapse  @if(in_array(Route::current()->getName(),['partner.manage.payment','partner.manage.partner.listing','partner.create.partner.listing','partner.add.partner.listing.payment'])) show @endif" aria-labelledby="headingTwo" data-parent="#accordionExample">
                     <ul class="p-0">
                        {{-- <li><a href="{{ route('partner.manage.payment') }}" @if(in_array(Route::current()->getName(),['partner.manage.payment','partner.add.partner.listing.payment'])) class="active" @endif>Manage Payment</a></li>
                        <li><a href="{{ route('partner.manage.partner.listing') }}" @if(in_array(Route::current()->getName(),['partner.manage.partner.listing','partner.create.partner.listing'])) class="active" @endif>Manage Partner Listing</a></li> --}}
                     </ul>
                  </div>
                </li>
                  <li><a href="{{ route('partner.manage.payment') }}" @if(in_array(Route::current()->getName(),['partner.manage.payment','partner.add.partner.listing.payment'])) class="active" @endif>Manage Payment</a></li>
                  <li><a href="{{ route('partner.manage.partner.listing') }}" @if(in_array(Route::current()->getName(),['partner.manage.partner.listing','partner.create.partner.listing'])) class="active" @endif>Manage Partner Listing</a></li>
             </ul>
          </div>
       </div>
    </nav>
 </div>
 <div class="page-content">
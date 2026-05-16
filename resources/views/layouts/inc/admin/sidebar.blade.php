<aside id="layout-menu" class="layout-menu menu-vertical menu">
    <div class="app-brand demo">
      <a href="{{url('admin/dashboard')}}" class="app-brand-link">
        <span class="app-brand-logo demo">
        <span class="text-primary">
    <img width="32" height="32" 
         src="{{ !empty($hospital->logo) && file_exists(public_path('uploads/hospitals/' . $hospital->logo)) 
                 ? asset('uploads/hospitals/' . $hospital->logo) 
                 : asset('images/logo/logo.jpg') }}"
         alt="Hospital Logo">
</span>

        </span>
        <span class="app-brand-text demo menu-text fw-bold ms-3">{{ $hospital->name ?? 'Hospital' }}</span>
      </a>

      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
        <i class="icon-base ti menu-toggle-icon d-none d-xl-block"></i>
        <i class="icon-base ti tabler-x d-block d-xl-none"></i>
      </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
      <!-- Dashboards -->

      @if (Auth::check() && Auth::user()->role == 0)

        <li class="menu-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
            <a href="{{url('admin/dashboard')}}" class="menu-link">
              <i class="menu-icon icon-base ti tabler-smart-home"></i>
              <div data-i18n="Dashboards">Dashboards</div>
            </a>
          </li>

        <li class="menu-item {{ Request::is('admin/prescriptions/create-wa*') ? 'active' : '' }}">
            <a href="{{ url('admin/prescriptions/create-wa') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-report-medical"></i>
                <div data-i18n="Create Prescription">Create Prescription</div>
            </a>
        </li>


        <li class="menu-item {{ Request::is('admin/patients*') ? 'active' : '' }}">
            <a href="{{ url('admin/patients/index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-user-heart"></i>
                <div data-i18n="Patient Management">Patient Management</div>
            </a>
        </li>

        <!-- Appointments Management -->
        <li class="menu-item {{ Request::is('admin/appointments*') ? 'active' : '' }}">
            <a href="{{ url('admin/appointments/index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-calendar-event"></i>
                <div data-i18n="Appointments Management">Appointments Management</div>
            </a>
        </li>

        <li class="menu-item {{ Request::is('admin/medicine-categories*') ? 'active' : '' }}">
            <a href="{{ url('admin/medicine-categories/index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-first-aid-kit"></i> <!-- category icon for medicine categories -->
                <div data-i18n="Medicine Category Management">Medicine Category Management</div>
            </a>
        </li>

        <li class="menu-item {{ Request::is('admin/medicines*') ? 'active' : '' }}">
            <a href="{{ url('admin/medicines/index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-vaccine"></i> <!-- pills icon for medicines -->
                <div data-i18n="Medicine Management">Medicine Management</div>
            </a>
        </li>


        <li class="menu-item {{ Request::is('admin/users*') ? 'active' : '' }}">
            <a href="{{ url('admin/users/index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-users"></i>
                <div data-i18n="User Management">User Management</div>
            </a>
        </li>
<li class="menu-item {{ Request::is('admin/hospital') ? 'active' : '' }}">
    <a href="{{ route('admin.hospital.edit') }}" class="menu-link">
        <i class="menu-icon icon-base ti tabler-building-hospital"></i>
        <div data-i18n="Hospital Details">Hospital Details</div>
    </a>
</li>



        
      @else

      <li class="menu-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
            <a href="{{url('admin/dashboard')}}" class="menu-link">
              <i class="menu-icon icon-base ti tabler-smart-home"></i>
              <div data-i18n="Dashboards">Dashboards</div>
            </a>
          </li>

          <li class="menu-item {{ Request::is('admin/patients*') ? 'active' : '' }}">
            <a href="{{ url('admin/patients/index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-user-heart"></i>
                <div data-i18n="Patient Management">Patient Management</div>
            </a>
        </li>

        <!-- Appointments Management -->
        <li class="menu-item {{ Request::is('admin/appointments*') ? 'active' : '' }}">
            <a href="{{ url('admin/appointments/index') }}" class="menu-link">
                <i class="menu-icon icon-base ti tabler-calendar-event"></i>
                <div data-i18n="Appointments Management">Appointments Management</div>
            </a>
        </li>

      @endif



    </ul>
  </aside>

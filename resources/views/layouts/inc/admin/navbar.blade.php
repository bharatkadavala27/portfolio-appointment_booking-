<nav
class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
id="layout-navbar">
<div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
  <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
    <i class="icon-base ti tabler-menu-2 icon-md"></i>
  </a>
</div>

<div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
  <!-- Search -->
  <div class="navbar-nav align-items-center">
    <div class="nav-item navbar-search-wrapper px-md-0 px-2 mb-0">
      <a class="nav-item nav-link search-toggler d-flex align-items-center px-0" href="javascript:void(0);">
        <span class="d-inline-block text-body-secondary fw-normal" id="autocomplete"></span>
      </a>
    </div>
  </div>

  <!-- /Search -->

  <ul class="navbar-nav flex-row align-items-center ms-md-auto">

    @if (Auth::Check() && Auth::user()->role == 0)
    <li class="nav-item d-none d-md-flex align-items-center me-3">


        <a href="{{ url('admin/prescriptions/create-wa') }}" class="btn btn-sm btn-primary me-2">
            <i class="ti tabler-report-medical me-1"></i> Create Prescription
        </a>
        <a href="{{ url('admin/appointments/index?add_appointment=1') }}" class="btn btn-sm btn-success me-2">
            <i class="ti tabler-calendar-event me-1"></i> Add Appointment
        </a>
        <a href="{{ url('admin/patients/index?add_patient=1') }}" class="btn btn-sm btn-info me-2">
            <i class="ti tabler-user-heart me-1"></i> Add Patient
        </a>
        <a href="{{ url('admin/medicines/index?add_medicine=1') }}" class="btn btn-sm btn-warning me-2">
            <i class="ti tabler-vaccine me-1"></i> Add Medicine
        </a>
        <a href="{{ url('admin/medicine-categories/index?add_medicine-category=1') }}" class="btn btn-sm btn-dark">
            <i class="ti tabler-first-aid-kit me-1"></i> Add Category
        </a>
    </li>
    @else
    <li class="nav-item d-none d-md-flex align-items-center me-3">


        <a href="{{ url('admin/appointments/index?add_appointment=1') }}" class="btn btn-sm btn-success me-2">
            <i class="ti tabler-calendar-event me-1"></i> Add Appointment
        </a>
        <a href="{{ url('admin/patients/index?add_patient=1') }}" class="btn btn-sm btn-info me-2">
            <i class="ti tabler-user-heart me-1"></i> Add Patient
        </a>
        
    </li>
    @endif

    {{-- <li class="nav-item dropdown-language dropdown">
        <a
          class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
          href="javascript:void(0);"
          data-bs-toggle="dropdown">
          <i class="icon-base ti tabler-language icon-22px text-heading"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a class="dropdown-item" href="javascript:void(0);" data-language="en" data-text-direction="ltr">
              <span>English</span>
            </a>
          </li>
          <li>
            <a class="dropdown-item" href="javascript:void(0);" data-language="hi" data-text-direction="ltr">
              <span>Hindi</span>
            </a>
          </li>
          <li>
            <a class="dropdown-item" href="javascript:void(0);" data-language="gu" data-text-direction="ltr">
              <span>Gujrati</span>
            </a>
          </li>
          <li>
            <a class="dropdown-item" href="javascript:void(0);" data-language="fr" data-text-direction="ltr">
              <span>French</span>
            </a>
          </li>
          <li>
            <a class="dropdown-item" href="javascript:void(0);" data-language="ar" data-text-direction="rtl">
              <span>Arabic</span>
            </a>
          </li>
          <li>
            <a class="dropdown-item" href="javascript:void(0);" data-language="de" data-text-direction="ltr">
              <span>German</span>
            </a>
          </li>
        </ul>
    </li> --}}

    {{-- <style>
        #google_translate_element select {
            display: none; /* Hide default select */
        }
        #google_translate_element{
            display: none;
        }

        .custom-translate {
            position: relative;
            display: inline-block;
        }

        .custom-translate button {
            /* background: white; */
            border: none;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 5px;
            /* box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1); */
        }

        .custom-translate button::after {
            content: '▼';
            margin-left: 10px;
            font-size: 12px;
        }

        .translate-dropdown {
            display: none;
            position: absolute;
            /* background: white; */
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            padding: 10px;
            width: 120px;
            top: 100%;
            left: 0;
            z-index: 100;
        }

        .translate-dropdown div {
            padding: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .translate-dropdown div:hover {
            background: #ff9f43;
            border-radius: 5px;
        }

        .selected-lang {
            color: #6c5ce7;
            font-weight: bold;
        }

        /* Hide Google Translate footer */
        .goog-logo-link {
            display: none !important;
        }
        .skiptranslate .goog-te-gadget {
            display: none !important;
        }
    </style>
    <div class="custom-translate">
        <button id="translate-btn">🌐 Select Language</button>
        <div class="translate-dropdown">
            <div data-lang="en" class="selected-lang">English</div>
            <div data-lang="gu">Gujarati</div>
            <div data-lang="hi">Hindi</div>
        </div>
    </div> --}}
    <div id="google_translate_element"></div>


    <!--/ Language -->

    <!-- Style Switcher -->
    <li class="nav-item dropdown">
      <a
        class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
        id="nav-theme"
        href="javascript:void(0);"
        data-bs-toggle="dropdown">
        <i class="icon-base ti tabler-sun icon-22px theme-icon-active text-heading"></i>
        <span class="d-none ms-2" id="nav-theme-text">Toggle theme</span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="nav-theme-text">
        <li>
          <button
            type="button"
            class="dropdown-item align-items-center active"
            data-bs-theme-value="light"
            aria-pressed="false">
            <span><i class="icon-base ti tabler-sun icon-22px me-3" data-icon="sun"></i>Light</span>
          </button>
        </li>
        <li>
          <button
            type="button"
            class="dropdown-item align-items-center"
            data-bs-theme-value="dark"
            aria-pressed="true">
            <span
              ><i class="icon-base ti tabler-moon-stars icon-22px me-3" data-icon="moon-stars"></i
              >Dark</span
            >
          </button>
        </li>
        <li>
          <button
            type="button"
            class="dropdown-item align-items-center"
            data-bs-theme-value="system"
            aria-pressed="false">
            <span
              ><i
                class="icon-base ti tabler-device-desktop-analytics icon-22px me-3"
                data-icon="device-desktop-analytics"></i
              >System</span
            >
          </button>
        </li>
      </ul>
    </li>
    <!-- / Style Switcher-->



    <!-- User -->
    <li class="nav-item navbar-dropdown dropdown-user dropdown">
      <a
        class="nav-link dropdown-toggle hide-arrow p-0"
        href="javascript:void(0);"
        data-bs-toggle="dropdown">
        <div class="avatar avatar-online">
          <img src="{{asset(auth()->user()->profile_picture ?? 'images/uploads/pfp/default.png')}}" alt class="rounded-circle" />
        </div>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <li>
          <a class="dropdown-item mt-0" href="">
            <div class="d-flex align-items-center">
              <div class="flex-shrink-0 me-2">
                <div class="avatar avatar-online">
                  <img src="{{asset(auth()->user()->profile_picture ?? 'images/uploads/pfp/default.png')}}" alt class="rounded-circle" />
                </div>
              </div>
              <div class="flex-grow-1">
                <h6 class="mb-0">{{auth()->user()->name ?? 'Undefined'}}</h6>
                <small class="text-body-secondary">{{auth()->user()->name ?? 'Undefined'}}</small>
              </div>
            </div>
          </a>
        </li>
        <li>
          <div class="dropdown-divider my-1 mx-n2"></div>
        </li>
        <li>
            <div class="d-grid px-2 pt-2 pb-1">
                <form action="{{ url('admin/logout') }}" method="POST">
                  @csrf
                  <button type="submit" class="btn btn-sm btn-danger d-flex">
                    <small class="align-middle">Logout</small>
                    <i class="icon-base ti tabler-logout ms-2 icon-14px"></i>
                  </button>
                </form>
              </div>
        </li>
      </ul>
    </li>
  </ul>
</div>
</nav>



<script>



  $(document).ready(function(){
    $('#google_translate_element').bind('DOMNodeInserted', function(event) {
      $('.goog-te-menu-value span:first').html('LANGUAGE');
      $('.goog-te-menu-frame.skiptranslate').load(function(){
        setTimeout(function(){
          $('.goog-te-menu-frame.skiptranslate').contents().find('.goog-te-menu2-item-selected .text').html('LANGUAGE');
        }, 100);
      });
    });
  });
</script>

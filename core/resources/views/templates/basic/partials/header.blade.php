<div class="overlay"></div>
<!-- Preloader -->
<div id="preloader">
    <div id="loader"></div>
</div>

<style>
.dropdown:hover .dropdown-menu {
  display: block;
  margin-top: 5px; /* Maintain your existing style */
}
</style>


<!-- Header Section Starts Here -->
<header class="header">
    <div class="header-bottom">
        <div class="container">
            <div class="header-bottom-area">
                <div class="logo">
                    <a href="{{ route('home') }}">
                        <img src="{{ siteLogo('dark') }}" alt="logo">
                    </a>
                </div>
                <div class="header-trigger-wrapper d-flex d-lg-none align-items-center">
                    <div class="header-trigger d-block d-lg-none">
                        <span></span>
                    </div>
                    <div class="account-cart-wrapper">
                        <a class="account" href="{{ route('user.login') }}"><i class="las la-user"></i></a>
                    </div>
                </div>

                <ul class="menu">
                    <li><a href="{{ route('home') }}">@lang('Home')</a></li>
                    <!-- <li><a href="{{ route('products') }}">@lang('Product')</a></li> -->

                 
                    <li><a href="{{ route('blog') }}">@lang('Blog')</a></li>
                   @foreach ($pages as $k => $data)
                        <li><a href="{{ route('pages', [$data->slug]) }}">{{ __($data->name) }}</a></li>
                    @endforeach
                    <li><a href="{{ route('contact') }}">@lang('Contact')</a></li>
                   

                    <li>
                    @if (gs('multi_language'))
                        @php
                            $language = App\Models\Language::all();
                            $currentLang = session('lang') 
                                ? $language->where('code', session('lang'))->first() 
                                : $language->where('is_default', Status::YES)->first();
                        @endphp

                        <div class="custom--dropdown">
                            <div class="custom--dropdown__selected dropdown-list__item">
                                <div class="thumb">
                                    <img src="{{ getImage(getFilePath('language') . '/' . $currentLang->image, getFileSize('language')) }}" alt="image">
                                </div>
                                <span class="text"> {{ __($currentLang->name) }} </span>
                            </div>
                            <ul class="dropdown-list">
                                @foreach ($language as $item)
                                    <li class="dropdown-list__item" data-value="{{ $item->code }}">
                                        <a class="thumb" href="{{ route('lang', $item->code) }}">
                                            <img src="{{ getImage(getFilePath('language') . '/' . $item->image, getFileSize('language')) }}" alt="image">
                                            <span class="text"> {{ __($item->name) }} </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    </li>


  <li class="dropdown d-none d-lg-block" style="list-style: none; position: relative;">
    <a href="#" id="userMenu" style="text-decoration: none; cursor: pointer;">
        <i class="las la-user"></i>
    </a>
    <ul class="dropdown-menu dropdown-menu-end" style="margin-top: 5px;">
        @guest
            <!-- If user is not logged in -->
            <li><a class="dropdown-item" href="https://investoor.de/user/register">@lang('Registrieren')</a></li>
            <!-- <li><a class="dropdown-item" href="http://investoor.de/user/login">@lang('Mein Business')</a></li> -->
       <li><a class="dropdown-item" href="https://investoor.de/user/login">@lang('Mein Business')</a></li>
        @else
            <!-- If user is logged in -->
            <li>
              <a class="dropdown-item" href="https://investoor.de/user/dashboard">
                @lang('Trading')
                </a>
                <a class="dropdown-item" href="https://investoor.de/user/logout">
                @lang('Abmelden')
                </a>
              
            </li>
        @endguest
    </ul>
</li>





                </ul> <!-- Menu End -->
            </div>
        </div>
    </div>
</header>
<!-- Header Section Ends Here -->

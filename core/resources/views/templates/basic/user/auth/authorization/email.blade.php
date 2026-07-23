@extends($activeTemplate .'layouts.frontend')
@section('content')
<div class="container padding-top padding-bottom">
    <div class="d-flex justify-content-center">
        <div class="verification-code-wrapper">
            <div class="verification-area">
                <h5 class="pb-3 text-center border-bottom">@lang('E-Mail verifizieren')</h5>
                <form action="{{route('user.verify.email')}}" method="POST" class="submit-form">
                    @csrf
                    <p class="verification-text">@lang('Du hast eine E-Mail von İnvestoor mit einem Bestätigungscode erhalten. Öffne die E-Mail, um den Bestätigungscode abzurufen. :'):  {{ showEmailAddress(auth()->user()->email) }}</p>

                    @include($activeTemplate.'partials.verification_code')

                    <div class="mb-3">
                        <button type="submit" class="btn btn--base w-100">@lang('Submit')</button>
                    </div>

                    <div class="mb-3">
                        <p>
                            @lang('Falls du keinen code erhalten hast, '), <span class="countdown-wrapper">@lang('Falls du keinen code erhalten hast, ') <span id="countdown" class="fw-bold">--</span> @lang('Sekunden wieder')</span> <a href="{{route('user.send.verify.code', 'email')}}" class="try-again-link d-none"> @lang('Try again')</a>
                        </p>
                        <a href="{{ route('user.logout') }}">@lang('Logout')</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('script')
    <script>
        var distance =Number("{{@$user->ver_code_send_at->addMinutes(2)->timestamp-time()}}");
        var x = setInterval(function() {
            distance--;
            document.getElementById("countdown").innerHTML = distance;
            if (distance <= 0) {
                clearInterval(x);
                document.querySelector('.countdown-wrapper').classList.add('d-none');
                document.querySelector('.try-again-link').classList.remove('d-none');
            }
        }, 1000);
    </script>
@endpush

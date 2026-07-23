@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <div class="container padding-bottom padding-top">
        <div class="row justify-content-center">
            <div class="col-md-8 col-xl-6">
                <div class="card custom--card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('user.data.submit') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form--group">
                                        <label class="form--label">@lang('Username')</label>
                                        <input type="text" class="form-control form--control checkUser" name="username" value="{{ old('username') }}">
                                        <small class="text--danger usernameExist"></small>
                                      @if($errors->has('username'))
                                          <small class="text--danger">{{ $errors->first('username') }}</small>
                                      @elseif(Session::has('username_err'))
                                         <small class="text--danger">{{ Session::get('username_err') }}</small>
                                      @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form--group">
                                        <label class="form--label">@lang('Country')</label>
                                        <select name="country" class="form-control form--control select2">
                                            <option value="">@lang('Select Country')</option>
                                            @foreach ($countries as $key => $country)
                                                <option value="{{ $country->country }}">{{ __($country->country) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Removed Mobile Field Entirely --}}

                                <div class="form--group col-sm-6">
                                    <label class="form--label">@lang('Address')</label>
                                    <input type="text" class="form-control form--control" name="address" value="{{ old('address') }}">
                                </div>
                                <div class="form--group col-sm-6">
                                    <label class="form--label">@lang('State')</label>
                                    <input type="text" class="form-control form--control" name="state" value="{{ old('state') }}">
                                </div>
                                <div class="form--group col-sm-6">
                                    <label class="form--label">@lang('Zip Code')</label>
                                    <input type="text" class="form-control form--control" name="zip" value="{{ old('zip') }}">
                                </div>
                                <div class="form--group col-sm-6">
                                    <label class="form--label">@lang('City')</label>
                                    <input type="text" class="form-control form--control" name="city" value="{{ old('city') }}">
                                </div>
                            </div>
                            <button type="submit" class="btn btn--base w-100">
                                @lang('Submit')
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style-lib')
    <link rel="stylesheet" href="{{ asset('assets/global/css/select2.min.css') }}">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/global/js/select2.min.js') }}"></script>
@endpush

@push('script')
    <script>
        "use strict";
        (function($) {
            $('.select2').select2();

            // Only username validation needed now
            $('.checkUser').on('focusout', function(e) {
                var value = $(this).val();
                var name = $(this).attr('name');
                checkUser(value, name);
            });

            function checkUser(value, name) {
                var url = '{{ route('user.checkUser') }}';
                var token = '{{ csrf_token() }}';

                if (name == 'username') {
                    var data = {
                        username: value,
                        _token: token
                    };
                } else {
                    return; // no other validation
                }

                $.post(url, data, function(response) {
                    if (response.data != false) {
                        $(`.${response.type}Exist`).text(`${response.field} already exist`);
                    } else {
                        $(`.${response.type}Exist`).text('');
                    }
                });
            }
        })(jQuery);
    </script>
@endpush

@extends($activeTemplate . 'layouts.master')
@section('content')
<style>
  .file-input {
    display: none; /* Hide the real file input */
  }

  .custom-file-label {
    display: inline-block;
    background-color: #F11566;
    color: #fff; /* Text color */
    padding: 10px 20px;
    border: 1px solid #ccc;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
  }

  .custom-file-label:hover {
    background-color: #F11566;
    color: #fff; /* Change text color on hover if desired */
  }
</style>
    <div class="card custom--card">
        <div class="card-body">
            <form class="register" method="post" enctype="multipart/form-data">
                @csrf

                <div class="row">
<div class="form--group col-12">
    <label class="form--label" style="color:#0d6efd;">@lang('Profile Photo')</label><br>
 <label class="custom-file-label">Choose File
<input class="form-control file-input" name="image" type="file" accept=".png, .jpg, .jpeg" onchange="loadFile(event)" style="color: #0d6efd;">
    </label>

    <small class="text-muted mt-3" style="color:#0d6efd;">
        @lang('Supported Files:') <b>.png, .jpg, .jpeg</b> –
        @lang('Image will be resized into') <b>350x300</b> px
    </small>
</div>



                    <div class="form--group col-sm-6">
                        <label class="form--label">@lang('First Name')</label>
                        <input class="form-control form--control" name="firstname" type="text" value="{{ $user->firstname }}" required>
                    </div>
                    <div class="form--group col-sm-6">
                        <label class="form--label">@lang('Last Name')</label>
                        <input class="form-control form--control" name="lastname" type="text" value="{{ $user->lastname }}" required>
                    </div>

                    <div class="form--group col-sm-6">
                        <label class="form--label">@lang('E-mail Address')</label>
                        <input class="form-control form--control" value="{{ $user->email }}" readonly>
                    </div>
                    <div class="form--group col-sm-6">
                        <label class="form--label">@lang('Mobile Number')</label>
                        <input class="form-control form--control" value="{{ $user->mobile }}" readonly>
                    </div>

                    <div class="form--group col-sm-6">
                        <label class="form--label">@lang('Address')</label>
                        <input class="form-control form--control" name="address" type="text" value="{{ @$user->address }}">
                    </div>
                    <div class="form--group col-sm-6">
                        <label class="form--label">@lang('State')</label>
                        <input class="form-control form--control" name="state" type="text" value="{{ @$user->state }}">
                    </div>

                    <div class="form--group col-sm-4">
                        <label class="form--label">@lang('Zip Code')</label>
                        <input class="form-control form--control" name="zip" type="text" value="{{ @$user->zip }}">
                    </div>

                    <div class="form--group col-sm-4">
                        <label class="form--label">@lang('City')</label>
                        <input class="form-control form--control" name="city" type="text" value="{{ @$user->city }}">
                    </div>

                    <div class="form--group col-sm-4">
                        <label class="form--label">@lang('Country')</label>
                        <input class="form-control form--control" value="{{ @$user->country_name }}" disabled>
                    </div>

                    <div class="col-12">
                        <button class="btn btn--base w-100" type="submit">@lang('Submit')</button>
                    </div>

                </div>

            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        'use strict';

        var loadFile = function(event) {
            var output = document.getElementById('output');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src)
            }
        };
    </script>
@endpush

@push('style')
    <style>
        .profile-image {
            flex-shrink: 0;
        }

        .profile-image img {
            height: 100px;
            width: 100px;
            border-radius: 50%;
            border: 6px solid #00000010;
        }
    </style>
@endpush

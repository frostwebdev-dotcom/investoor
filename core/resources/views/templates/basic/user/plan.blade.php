@extends($activeTemplate . 'layouts.master')

@section('content')
    <div class="row">
        @foreach ($plans as $data)
            <div class="col-xl-4 col-md-4 mb-30 mb-4">
                <div class="card custom--card">
                    <div class="card-body">
                        <div class="pricing-table mb-4 text-center">
                            <h2 class="package-name text- mb-20"><strong>{{ __(strtoupper($data->name)) }}</strong></h2>
                            <span class="price text--dark font-weight-bold d-block">{{ __(showAmount($data->price)) }}</span>
                            <hr>
                            <ul class="package-features-list mt-30">
                                <li>
                                    <i class="las la-business-time __plan_info text--primary" data="bv"></i> <span>@lang('Monatliche gebühren'):
                                        {{ __(getAmount($data->bv)) }}</span>
                                </li>
                                <li>
                                    <i class="las la-comment-dollar __plan_info text--primary" data="ref_com"></i><span> @lang('Jährliche Auszahlung'):
                                        {{ gs('cur_sym') }}{{ __(getAmount($data->ref_com)) }}
                                    </span>
                                </li>
                                <li>
                                    <i class="las la-comments-dollar __plan_info text--primary" data="tree_com"></i>
                                    <span>@lang('İnvestment dauer Monate'):
                                        {{ gs('cur_sym') }}{{ __(getAmount($data->tree_com)) }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <div class="text-center">
                            @if (auth()->user()->plan_id != $data->id)
                                <a class="cmn--btn active __subscribe"
                                   data-id="{{ $data->id }}"
                                   data-price="{{ $data->price }}"
                                   href="javascript:void(0)"><span>@lang('Anlegen')</span></a>
                            @else
                                <a class="cmn--btn active"><span>@lang('Anlegen')</span></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('modal')
    <div class="modal fade" id="plan_info_modal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="plan_info_modal_title">@lang('Commission to tree info')</h5>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer text-right">
                    <div class="row">
                        <div class="col-lg-12">
                            <button class="btn btn--dark btn--sm" id="__modal_close" type="button">@lang('Close')</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="subscribe_modal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Confirm Purchase')?</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <h5>@lang('Are you sure to purchase this plan?')</h5>
                </div>
                <div class="modal-footer">
                    <form method="post" action="{{ route('user.plan.purchase') }}">
                        @csrf
                        <input class="form-control form--control d-none" id="plan_id" name="plan_id" type="hidden">
                        <button class="btn btn--base btn--sm" type="button" onclick="window.location.href='https://investoor.de/user/deposit/history'">
                            @lang('Einzahlungen')
                        </button>
                        <button class="btn btn--base btn--sm" type="submit">@lang('İnvestieren')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endpush

@push('script')
    <script>
        'use strict';
        (function ($) {
            $(document).on('click touchend', '.__plan_info', function (e) {
                e.preventDefault();
                e.stopPropagation();

                let html = "";
                let data = $(this).attr('data');
                let modal = $("#plan_info_modal");

                if (data == 'bv') {
                    html = `<h5><span class="text--danger">@lang('When someone from your below tree subscribe this plan, You will get this Business Volume which will be used for matching bonus').</span></h5>`;
                    modal.find('#plan_info_modal_title').html("@lang('Business Volume (BV) info')");
                } else if (data == 'ref_com') {
                    html = `<h5><span class="text--danger">@lang('When Your Direct-Referred/Sponsored User Subscribe in') <b>@lang('ANY PLAN')</b>, @lang('You will get this amount').</span><br><br><span class="text--success">@lang('This is the reason You should Choose a Plan With Bigger Referral Commission').</span></h5>`;
                    modal.find('#plan_info_modal_title').html("@lang('Referral Commission info')");
                } else if (data == 'tree_com') {
                    html = `<h5 class="text--danger">@lang('When someone from your below tree subscribe this plan, You will get this amount as Tree Commission').</h5>`;
                    modal.find('#plan_info_modal_title').html("@lang('Referral Commission info')");
                }

                modal.find('.modal-body').html(html);
                modal.modal('show');
            });

            $('#__modal_close').on('click', function () {
                $("#plan_info_modal").modal('hide');
            });

            $(document).on('click touchend', '.__subscribe', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const id = $(this).data('id');
                const price = parseFloat($(this).data('price'));
                const userBalance = {{ auth()->user()->balance ?? 0 }};

                if (userBalance >= price) {
                    $('#plan_id').val(id);
                    $('#subscribe_modal').modal('show');
                } else {
                    window.location.href = "https://investoor.de/user/deposit/";
                }
            });
        })(jQuery);
    </script>
@endpush
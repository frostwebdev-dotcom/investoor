@php
    $planeSectionContent = getContent('plan.content', true);
    $plans               = \App\Models\Plan::orderBy('price')->active()->get();
@endphp


<div class="modal fade" id="__modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="__modal_title">@lang('Commission to tree info')</h5>

            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer text-right ">
               <div class="row">
                   <div class="col-lg-12">
                    <button type="button" class="btn btn-dark" id="__modal_close">@lang('Close')</button>
                   </div>
               </div>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        'use strict';
        (function($){
            $('.__plan_info').on('click', function (e) {
                let html="";
               let data=$(this).attr('data');
               let modal=$("#__modal");
               if(data=='bv'){
                html=` <h5>   <span class="text--danger">@lang('When someone from your below tree subscribe this plan, You will get this Business Volume  which will be used for matching bonus').</span>
                </h5>`
                modal.find('#__modal_title').html("@lang('Business Volume (BV) info')")

               }
               if(data=='ref_com'){
                 html=`  <h5>  <span class=" text--danger">@lang('When Your Direct-Referred/Sponsored  User Subscribe in') <b> @lang('ANY PLAN') </b>, @lang('You will get this amount').</span>
                        <br>
                        <br>
                        <span class="text--success"> @lang('This is the reason You should Choose a Plan With Bigger Referral Commission').</span> </h5>`
                        modal.find('#__modal_title').html("@lang('Referral Commission info')")

               }
               if(data=='tree_com'){
                    html=` <h5 class=" text--danger">@lang('When someone from your below tree subscribe this plan, You will get this amount as Tree Commission'). </h5>`
                    modal.find('#__modal_title').html(html)
                }
              modal.find('.modal-body').html(html)
               $(modal).modal('show')
             });

            $('body').on('click', '#__modal_close',function (e) {
            $("#__modal").modal('hide');
            });
        })(jQuery)
    </script>
@endpush


<!-- Pricing Plan Section Starts Here -->
<section class="plan-section padding-bottom pos-rel">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="section-header text-center">
                    <span class="subtitle">{{__(@$planeSectionContent->data_values->heading)}}</span>
                    <h2 class="title">{{__(@$planeSectionContent->data_values->sub_heading)}}</h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center gy-5">

            @foreach (@$plans as $k=> $plan)
             <div class="col-xl-4 col-lg-6 col-md-6 col-sm-10">
                <div class="plan-item">
                    <span class="plan-serial">{{ $k+1 }}</span>
                    <div class="plan-bottom">
                        <div class="plan-header">
    <div class="plan-price">
        <sup>{{ gs('cur_sym') }}</sup>
        {{ fmod($plan->price, 1) == 0 ? number_format($plan->price, 0, '.', '.') : rtrim(rtrim(number_format($plan->price, 2, '.', '.'), '0'), '.') }}
    </div>
</div>
                        <div class="plan-body">
                            <p class="plan-name">{{ __(@$plan->name) }}</p>
                            <ul class="plan-info">
                                <li class="active"><i  class="las la-business-time __plan_info " data="bv"></i>@lang('Monatliche Gebühren:'){{ __(@$plan->bv) }}</li>
                                <li class="active"><i class="las la-comment-dollar __plan_info" data="ref_com"></i>@lang('Jährliche Auszahlung:'){{gs('cur_sym')}} {{getAmount($plan->ref_com)}}</li>
                                <li class="active"><i class="las la-comments-dollar __plan_info" data="tree_com"></i>@lang('Laufzeit Monate:')  {{getAmount($plan->tree_com)}}</li>
                            </ul>
                            <div class="text-center"><a href="http://investoor.de/user/register"  class="cmn--btn-2 btn--md active"><span>@lang('İnvestieren')</span></a></div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
<br>
            <div style="display:flex;align-items:center;gap:12px;background:#f0f4ff;padding:16px 20px;border-radius:12px;margin-bottom:14px;box-shadow:0 4px 8px rgba(0,0,0,0.05);">
                <img src="https://img.icons8.com/color/48/000000/safe.png" alt="Fixed Deposit Icon" style="width: 48px; height: 48px; margin-right: 10px;">
                <span style="font-size:17px;color:#333;">@lang('Fremdgeldkonten für Festanlage ab 50 Euro bis 20.000.000 Euro')</span>
            </div>

            <div style="display:flex;align-items:center;gap:12px;background:#f0f4ff;padding:16px 20px;border-radius:12px;box-shadow:0 4px 8px rgba(0,0,0,0.05);">
                <img src="https://img.icons8.com/color/48/000000/combo-chart.png" alt="Trading Icon" style="width: 48px; height: 48px; margin-right: 10px;">
                <span style="font-size:17px;color:#333;">@lang('Fremdgeldkonten für Trading ab 500 Euro bis 25.000.000 Euro')</span>
            </div>       
      <div style="display:flex;align-items:flex-start;gap:16px;background:#e9f5ec;padding:20px 24px;border-radius:14px;margin-bottom:20px;box-shadow:0 6px 12px rgba(0,0,0,0.05);">
    <img src="https://img.icons8.com/color/48/000000/combo-chart.png" alt="Investor Icon" style="width: 52px; height: 52px; flex-shrink: 0; margin-top: 4px;">

    <div style="color:#1e3d2f; font-size:17px; line-height:1.6;">
        <strong style="display:block; font-size:18px; margin-bottom:6px; color:#184e33;">
            @lang('Werden Sie Investor Partner')
        </strong>
        @lang('Mit İnvestoor bieten Sie Privatkunden und Unternehmen eine moderne und zuverlässige Investment an und profitieren als unser Partner von einer Lifetime-Provision in Höhe von <strong style="color:#2e7d32;">30 %</strong>.')
    </div>
</div>


        <!-- <div style="margin-bottom: 20px; display: flex; align-items: center;">
            <img src="https://img.icons8.com/color/48/000000/safe.png" alt="Fixed Deposit Icon" style="width: 48px; height: 48px; margin-right: 10px;">
            <div style="display: block; font-size: 24px; color: #2c3e50; font-weight: bold;">
                Third-party money accounts for fixed deposits from €50 to €20,000,000
            </div>
            </div>

            <div style="display: flex; align-items: center;">
            <img src="https://img.icons8.com/color/48/000000/combo-chart.png" alt="Trading Icon" style="width: 48px; height: 48px; margin-right: 10px;">
            <div style="display: block; font-size: 24px; color: #2c3e50; font-weight: bold;">
                Third-party money accounts for trading from €500 to €25,000,000
            </div>
        </div> -->


    </div>




</section>







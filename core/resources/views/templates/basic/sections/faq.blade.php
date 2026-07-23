@php
    $faqTitle = getContent('faq.content', true);
    $faqs = getContent('faq.element');
@endphp


<section class="faq-section padding-top padding-bottom">
    <div class="container">

    <div style="font-family: Arial, sans-serif; width: 100%; padding: 20px; background-color: #f9f9f9; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
    <!-- Title Section -->
    <div style="text-align: center; margin-bottom: 30px;">
        <img src="https://img.icons8.com/color/48/000000/money-bag.png" alt="@lang('Investment Icon')" style="width: 48px; height: 48px; vertical-align: middle; margin-right: 10px;">
        <h1 style="display: inline-block; font-size: 46px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Steigen Sie jetzt ins Investment ein')</h1>
    </div>

    <!-- Block 1: Account Creation -->
    <div style="background-color: #ffffff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); width: 100%; box-sizing: border-box;">
        <p style="font-size: 16px; color: #34495e; margin: 0 0 10px;">@lang('Fremdgeldkonto anlegen')</p>
        <p style="font-size: 16px; color: #34495e; margin: 0;">@lang('Live-Konto Gebühren zahlen und Investieren')</p>
    </div>

    <!-- Questions Section -->
    <div style="text-align: center; margin-bottom: 30px;">
        <img src="https://img.icons8.com/color/48/000000/question-mark.png" alt="@lang('Questions Icon')" style="width: 48px; height: 48px; vertical-align: middle; margin-right: 10px;">
        <h2 style="display: inline-block; font-size: 22px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Ein paar Fragen beantworten')</h2>
    </div>
    <div style="background-color: #ffffff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); width: 100%; box-sizing: border-box;">
        <p style="font-size: 16px; color: #34495e; margin: 0;">@lang('Erzählen Sie uns ein wenig von sich')</p>
    </div>

    <!-- Verification Section -->
    <div style="text-align: center; margin-bottom: 30px;">
        <img src="https://img.icons8.com/color/48/000000/checked-user-male.png" alt="@lang('Verification Icon')" style="width: 48px; height: 48px; vertical-align: middle; margin-right: 10px;">
        <h2 style="display: inline-block; font-size: 22px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Lassen Sie sich umgehend verifizieren')</h2>
    </div>
    <div style="background-color: #ffffff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); width: 100%; box-sizing: border-box;">
        <p style="font-size: 16px; color: #34495e; margin: 0 0 10px;">@lang('In der Regel können wir Ihre Identität sofort verifizieren')</p>
        <p style="font-size: 16px; color: #34495e; margin: 0;">@lang('Für Ihre Einzahlung akzeptieren wir Banküberweisungen')</p>
    </div>
</div>



        <div class="section-header" style="padding-top: 40px;">
            <h2 class="title">@lang(@$faqTitle->data_values->heading)</h2>
            <p>@lang(@$faqTitle->data_values->subheading)</p>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="faq-wrapper style-two">
                    @foreach($faqs as $key => $faql)
                        <div class="faq-item">
                            <div class="faq-title">
                                <h6 class="title">{{ __(@$faql->data_values->question) }}</h6>
                                <div class="right-icon"></div>
                            </div>
                            <div class="faq-content">
                                <p>{{ __(@$faql->data_values->answer) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


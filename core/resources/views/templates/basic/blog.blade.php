@extends($activeTemplate . 'layouts.frontend')
@section('content')
    <!-- Blog Section Starts Here -->
    <section class="blog-section padding-bottom padding-top">


    <div style="font-family: Arial, sans-serif; max-width: 1288px; margin: 0 auto; padding: 20px; background-color: #f9f9f9; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
  <!-- Title Section -->
  <div style="text-align: center; margin-bottom: 30px;">
    <img src="https://img.icons8.com/color/48/000000/money-bag.png" alt="Investment Icon" style="width: 48px; height: 48px; vertical-align: middle; margin-right: 10px;">
    <h2 style="display: inline-block; font-size: 40px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Steigen Sie jetzt ins Investment ein')</h2>
  </div>

  <!-- Block 1: Account Creation -->
  <div style="background-color: #ffffff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);">
    <p style="font-size: 16px; color: #34495e; margin: 0 0 10px;">@lang('Fremdgeldkonto anlegen')</p>
    <p style="font-size: 16px; color: #34495e; margin: 0;">@lang('Live-Konto Gebühren zahlen und Investieren')</p>
  </div>

  <!-- Questions Section -->
  <div style="text-align: center; margin-bottom: 30px;">
    <img src="https://img.icons8.com/color/48/000000/question-mark.png" alt="Questions Icon" style="width: 48px; height: 48px; vertical-align: middle; margin-right: 10px;">
    <h2 style="display: inline-block; font-size: 28px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Ein paar Fragen beantworten')</h2>
  </div>
  <div style="background-color: #ffffff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);">
    <p style="font-size: 16px; color: #34495e; margin: 0;">@lang('Erzählen Sie uns ein wenig von sich')</p>
  </div>

  <!-- Verification Section -->
  <div style="text-align: center; margin-bottom: 30px;">
    <img src="https://img.icons8.com/color/48/000000/checked-user-male.png" alt="Verification Icon" style="width: 48px; height: 48px; vertical-align: middle; margin-right: 10px;">
    <h2 style="display: inline-block; font-size: 28px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Lassen Sie sich umgehend verifizieren')</h2>
  </div>
  <div style="background-color: #ffffff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);">
    <p style="font-size: 16px; color: #34495e; margin: 0 0 10px;">@lang('In der Regel können wir Ihre Identität sofort verifizieren')</p>
    <p style="font-size: 16px; color: #34495e; margin: 0;">@lang('Für Ihre Einzahlung akzeptieren wir Banküberweisungen')</p>
  </div>

  <style>
    @media (min-width: 768px) {
      div[max-width="91%"] {
        max-width: 85%;
      }
    }
  </style>
</div>

        <div class="container">
            <div class="row justify-content-center gy-4">
                @foreach ($blogs as $blog)
                    <div class="col-lg-4 col-md-6 col-sm-10">
                        <div class="post-item h-100">
                            <div class="post-thumb"><img src="{{ frontendImage('blog', 'thumb_' . @$blog->data_values->image) }}" alt="blog">
                                <div class="meta-date">
                                    <span class="date">{{ showDateTime($blog->created_at, 'd M') }}</span>
                                    <span>{{ showDateTime($blog->created_at, 'Y') }}</span>
                                </div>
                            </div>
                            <div class="post-content">
                                <h4 class="title"><a href="{{ route('blog.details', $blog->slug) }}">{{ __($blog->data_values->title) }}</a></h4>
                                <!-- <p>@php echo shortDescription(strip_tags($blog->data_values->description),120) @endphp</p> -->
                                @php
                                  $translated = __($blog->data_values->description);
                                  $cleanText = shortDescription(strip_tags($translated));
                                @endphp
                                <p>{{ __($cleanText) }}</p>
                                <a class="read-more" href="{{ route('blog.details', $blog->slug) }}">@lang('Read More')</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($blogs->hasPages())
                <div class="pagination-wrapper">
                    {{ paginateLinks($blogs) }}
                </div>
            @endif
        </div>
        <div class="shape shape1">
            <img src="{{ asset($activeTemplateTrue . 'images/shape/blob1.png') }}" alt="shap">
        </div>



        <div style="font-family: Arial, sans-serif; max-width: 1288px; margin: 0 auto; padding: 20px; background-color: #f9f9f9; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
            <!-- Title Section -->
            <div style="text-align: center; margin-bottom: 30px; margin-top: 45px;">
                <img src="https://img.icons8.com/color/48/000000/graduation-cap.png" alt="Academy Icon" style="width: 48px; height: 48px; vertical-align: middle; margin-right: 10px;">
                <h2 style="display: inline-block; font-size: 28px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Erweitern Sie Ihre Trading-Kenntnisse mit der Investoor Academy')</h2>
            </div>

            <!-- Description Section -->
            <div style="background-color: #ffffff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); width: 100%; box-sizing: border-box;">
                <p style="font-size: 16px; color: #34495e; margin: 0;">@lang('Erfahren Sie, wie man handelt – oder erweitern Sie Ihr Wissen. Entdecken Sie Online-Kurse, Webinare und Seminare bei Investoor, einem weltweit führenden Unternehmen mit mehr als 12 Jahren Erfahrung am Finanzmarkt.')</p>
            </div>

            <!-- Resources Section -->
            <div style="text-align: center; margin-bottom: 30px;">
                <img src="https://img.icons8.com/color/48/000000/books.png" alt="Resources Icon" style="width: 48px; height: 48px; vertical-align: middle; margin-right: 10px;">
                <h2 style="display: inline-block; font-size: 28px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Was finden Sie in der Investoor Academy?')</h2>
            </div>
            <div style="background-color: #ffffff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); width: 100%; box-sizing: border-box;">
                <p style="font-size: 16px; color: #34495e; margin: 0;">@lang('Erhalten Sie eine breite Auswahl von Ressourcen, die Ihnen helfen, Ihre Trading-Skills zu verfeinern. Sie entscheiden, wann und wo Sie mit dem Lernen beginnen.')</p>
            </div>
        </div>               
    </section>
    <!-- Blog Section Ends Here -->

    @if ($sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include($activeTemplate . 'sections.' . $sec)
        @endforeach
    @endif
@endsection

@extends($activeTemplate . 'layouts.master')

@section('content')
    <div class="card custom--card">
        <div class="card-body">
            <form class="disableSubmission" action="{{ route('user.deposit.manual.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
               <div class="alert alert-primary">
    <p class="mb-0">
        <i class="las la-info-circle"></i>
        @lang('Bitte überweisen Sie den Betrag') <b>{{ showAmount($data['amount']) }}</b> 
        @lang('auf das angegebene Konto. Sobald die Zahlung bei uns eingeht bekommen Sie umgehend Zugang zu unseren Produkten.') 
        <b>{{ showAmount($data['final_amount'], currencyFormat: false) . ' ' . $data['method_currency'] }}</b> 
        @lang('für eine erfolgreiche Zahlung.')
    </p>
</div>


                <div class="mb-3">@php echo  $data->gateway->description @endphp</div>

                <x-viser-form identifier="id" identifierValue="{{ $gateway->form_id }}" />
                    
                <button class="btn btn--base w-100" type="submit">@lang('Pay Now')</button>

            </form>
        </div>
    </div>
@endsection

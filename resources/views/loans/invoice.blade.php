@include('partials.invoice-content', [
    'loan' => $loan,
    'backUrl' => route('loans.index'),
])

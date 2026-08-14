@include('partials.invoice-content', [
    'loan' => $loan,
    'backUrl' => route('admin.loans.index'),
    'showAdminActions' => true,
])

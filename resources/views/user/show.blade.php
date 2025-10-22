@extends('layouts.app')
@php
    $profile = asset('upload/profile');
@endphp
@section('page-title')
    {{ __('Customer Details') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">{{ __('Customer') }}</a></li>
    <li class="breadcrumb-item" aria-current="page"> {{ __('Show') }}</li>
@endsection
@push('script-page')
    <script>
        $(document).on('change', '.plan_change', function() {
            $('.plan_change_info').hide();
            var plan_id = $('.plan_change:checked').attr('id');
            $('.plan_change_info.' + plan_id).show();
            console.log($('.plan_change_info.' + plan_id));

        });
    </script>
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header pb-0">
                    <ul class="nav nav-tabs profile-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="profile-tab-1" data-bs-toggle="tab" href="#profile-1"
                                role="tab" aria-selected="true">
                                <i class="material-icons-two-tone">request_quote</i>
                                {{ __('Transactions History') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-2" data-bs-toggle="tab" href="#profile-2" role="tab"
                                aria-selected="true">
                                <i class="material-icons-two-tone me-2">description</i>
                                {{ __('Packages') }}
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="profile-1" role="tabpanel" aria-labelledby="profile-tab-1">
                            <div class="row">
                                <div class="col-lg-4 col-xxl-3">
                                    <div class="card border">
                                        <div class="card-header">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <img class="img-radius img-fluid wid-40"
                                                        src="{{ !empty($user->profile) ? $profile . '/' . $user->profile : $profile . '/avatar.png' }}"
                                                        alt="User image" />
                                                </div>
                                                <div class="flex-grow-1 mx-3">
                                                    <h5 class="mb-1">{{ $user->name }}</h5>
                                                    <h6 class="text-muted mb-0">{{ $user->email }}</h6>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="badge bg-primary rounded-pill text-base">
                                                        {{ $user->type }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body px-2 pb-0">
                                            <div class="list-group list-group-flush">
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">email</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0">{{ __('Email') }}</h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small>{{ $user->email }}</small>
                                                        </div>
                                                    </div>
                                                </a>
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">phonelink_ring</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0">{{ __('Phone') }}</h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small>{{ $user->phone_number }}</small>
                                                        </div>
                                                    </div>
                                                </a>
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">pin_drop</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0">{{ __('Package') }}</h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small>Care House User</small>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-xxl-9">
                                    <div class="card border">
                                        <div class="card-header">
                                            <h5>{{ __('Transactions History') }}</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="dt-responsive table-responsive">
                                                <table class="table table-hover advance-datatable">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('User') }}</th>
                                                            <th>{{ __('Date') }}</th>
                                                            <th>{{ __('Subscription') }}</th>
                                                            <th>{{ __('Amount') }}</th>
                                                            <th>{{ __('Payment Type') }}</th>
                                                            <th>{{ __('Payment Status') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($transactions as $transaction)
                                                            <tr>
                                                                <td>{{ !empty($transaction->users) ? $transaction->users->name : '' }}
                                                                </td>
                                                                <td>{{ dateFormat($transaction->created_at) }}</td>
                                                                <td>{{ !empty($transaction->subscriptions) ? $transaction->subscriptions->title : '-' }}
                                                                </td>
                                                                <td>{{ $settings['CURRENCY_SYMBOL'] . $transaction->amount }}
                                                                </td>
                                                                <td>{{ $transaction->payment_type }}</td>
                                                                <td>
                                                                    @if ($transaction->payment_status == 'Pending')
                                                                        <span
                                                                            class="d-inline badge text-bg-warning">{{ $transaction->payment_status }}</span>
                                                                    @elseif($transaction->payment_status == 'Success' || $transaction->payment_status == 'succeeded')
                                                                        <span
                                                                            class="d-inline badge text-bg-success">{{ $transaction->payment_status }}</span>
                                                                    @else
                                                                        <span
                                                                            class="d-inline badge text-bg-danger">{{ $transaction->payment_status }}</span>
                                                                    @endif


                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="profile-2" role="tabpanel" aria-labelledby="profile-tab-2">
                            <div class="row">
                                <div class="col-lg-4 col-xxl-3">
                                    <div class="card border">
                                        <div class="card-header">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <img class="img-radius img-fluid wid-40"
                                                        src="{{ !empty($user->profile) ? $profile . '/' . $user->profile : $profile . '/avatar.png' }}"
                                                        alt="User image" />
                                                </div>
                                                <div class="flex-grow-1 mx-3">
                                                    <h5 class="mb-1">{{ $user->name }}</h5>
                                                    <h6 class="text-muted mb-0">{{ $user->email }}</h6>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="badge bg-primary rounded-pill text-base">
                                                        {{ $user->type }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body px-2 pb-0">
                                            <div class="list-group list-group-flush">
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">email</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0">{{ __('Email') }}</h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small>{{ $user->email }}</small>
                                                        </div>
                                                    </div>
                                                </a>
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">phonelink_ring</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0">{{ __('Phone') }}</h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small>{{ $user->phone_number }}</small>
                                                        </div>
                                                    </div>
                                                </a>
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">pin_drop</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0">{{ __('Package') }}</h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small>Care House User</small>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-xxl-9">
                                    <div class="card border">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h5 class="mb-3">{{ __('Care House System') }}</h5>
                                                    <p class="text-muted">{{ __('This user has access to all care house features including document management, reminders, and collaboration tools.') }}</p>
                                                    <ul class="list-unstyled">
                                                        <li><i class="ti ti-check text-success me-2"></i>{{ __('Unlimited Document Storage') }}</li>
                                                        <li><i class="ti ti-check text-success me-2"></i>{{ __('Document History Enabled') }}</li>
                                                        <li><i class="ti ti-check text-success me-2"></i>{{ __('Activity Logging Enabled') }}</li>
                                                        <li><i class="ti ti-check text-success me-2"></i>{{ __('Full Collaboration Features') }}</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

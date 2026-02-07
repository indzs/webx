@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex flex-wrap justify-content-end gap-2 align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="mb-0">@lang('All Tenants')</h6>
                            <div class="icon-list">
                                <span class="icon-list-item">{{ $tenants->total() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <form action="">
                            <div class="input-group w-auto flex-fill">
                                <input type="search" name="search" class="form-control" placeholder="@lang('Search by name, domain')" value="{{ request()->search }}">
                                <button class="btn btn--primary" type="submit"><i class="fa fa-search"></i></button>
                            </div>
                        </form>
                        <a href="{{ route('admin.tenants.create') }}" class="btn btn-outline--primary h-45">
                            <i class="fas fa-plus"></i>@lang('Add New Tenant')
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive--md table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('Primary Domain')</th>
                                <th>@lang('Database')</th>
                                <th>@lang('Subscription')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Created')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tenants as $tenant)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $tenant->getSetting('name', 'Unnamed Tenant') }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $tenant->id }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php $primaryDomain = $tenant->domains->where('is_primary', true)->first(); @endphp
                                        @if($primaryDomain)
                                            <a href="{{ $primaryDomain->getUrl() }}" target="_blank" class="text--primary">
                                                {{ $primaryDomain->domain }}
                                                <i class="fas fa-external-link-alt ms-1"></i>
                                            </a>
                                            <br>
                                            <small class="badge badge--{{ $primaryDomain->type == 'subdomain' ? 'primary' : 'success' }}">
                                                {{ ucfirst($primaryDomain->type) }}
                                            </small>
                                        @else
                                            <span class="text-muted">@lang('No domain')</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-muted">@lang('Database'):</small><br>
                                            <span class="font-weight-bold">{{ $tenant->getDatabaseName() }}</span>
                                            <br>
                                            <small class="badge badge--{{ $tenant->getSetting('db_type', 'auto') == 'auto' ? 'primary' : ($tenant->getSetting('db_type') == 'custom' ? 'warning' : 'info') }}">
                                                {{ ucfirst($tenant->getSetting('db_type', 'auto')) }}
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        @php 
                                            $currentSubscription = $tenant->tenantSubscriptions()->active()->with('subscriptionPlan')->first();
                                        @endphp
                                        @if($currentSubscription)
                                            <div>
                                                <strong>{{ $currentSubscription->subscriptionPlan->name }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    ${{ $currentSubscription->subscriptionPlan->formatted_price }}/{{ $currentSubscription->subscriptionPlan->billing_cycle }}
                                                </small>
                                                <br>
                                                <small class="badge badge--{{ $currentSubscription->status_badge }}">
                                                    {{ ucfirst($currentSubscription->status) }}
                                                    @if($currentSubscription->isActive())
                                                        ({{ round($currentSubscription->daysRemaining()) }} days left)
                                                    @endif
                                                </small>
                                            </div>
                                        @else
                                            <span class="text-muted">@lang('No subscription')</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php $status = $tenant->getSetting('status', 'active'); @endphp
                                        <span class="badge badge--{{ $status == 'active' ? 'success' : ($status == 'suspended' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            {{ showDateTime($tenant->created_at, 'd M Y') }}<br>
                                            <small class="text-muted">{{ $tenant->created_at->diffForHumans() }}</small>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline--primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="las la-cog"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    @php
                                                        $tenantRaw = \Illuminate\Support\Facades\DB::table('tenants')
                                                            ->where('id', $tenant->id)
                                                            ->value('data');
                                                    
                                                        $tenantData = $tenantRaw ? json_decode($tenantRaw, true) : [];
                                                    
                                                        $tenantViewData = [
                                                            'id'     => $tenant->id,
                                                            'name'   => $tenantData['name'] ?? null,
                                                            'status' => $tenantData['status'] ?? null,
                                                            'domain' => optional($primaryDomain)->domain,
                                                            'database' => $tenantData['database_config'] ?? null,
                                                        ];
                                                    @endphp
                                                    
                                                    <a href="javascript:void(0)"
                                                       class="dropdown-item viewTenant"
                                                       data-tenant='@json($tenantViewData)'>
                                                        <i class="las la-eye me-1"></i>@lang('View')
                                                    </a>


                                                </li>
                                                <li>
                                                    <a href="{{ route('admin.tenants.edit', $tenant->id) }}" class="dropdown-item">
                                                        <i class="las la-edit me-1"></i>@lang('Edit')
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="javascript:void(0)"
                                                       class="dropdown-item text-danger confirmationBtn"
                                                       data-action="{{ route('admin.tenants.delete', $tenant->id) }}"
                                                       data-question="@lang('Are you sure you want to delete this tenant?')">
                                                        <i class="las la-trash me-1"></i>@lang('Delete')
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>

                                    
                                    
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($tenants->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($tenants) }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Add/Edit Modal --}}
<div id="cuModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form action="{{ route('admin.tenants.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Tenant Name') <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Primary Domain') <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="domain" placeholder="@lang('Enter subdomain or full domain')" required>
                            <div class="input-group-text">
                                <small>.{{ config('app.domain', 'example.com') }}</small>
                            </div>
                        </div>
                        <small class="text-muted">@lang('Enter subdomain (e.g., tenant1) or full custom domain (e.g., tenant.com)')</small>
                    </div>
                    <div class="form-group">
                        <label>@lang('Domain Type')</label>
                        <select class="form-control" name="domain_type">
                            <option value="subdomain">@lang('Subdomain')</option>
                            <option value="custom">@lang('Custom Domain')</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>@lang('Database Type')</label>
                        <select class="form-control" name="db_type" id="dbType">
                            <option value="auto">@lang('Auto Generate')</option>
                            <option value="custom">@lang('Custom Database')</option>
                            <option value="remote">@lang('Remote Database')</option>
                        </select>
                    </div>
                    
                    <div id="customDbFields" style="display: none;">
                        <div class="form-group">
                            <label>@lang('Database Name')</label>
                            <input type="text" class="form-control" name="custom_db_name">
                        </div>
                    </div>
                    
                    <div id="remoteDbFields" style="display: none;">
                        <div class="form-group">
                            <label>@lang('Database Host')</label>
                            <input type="text" class="form-control" name="remote_db_host">
                        </div>
                        <div class="form-group">
                            <label>@lang('Database Name')</label>
                            <input type="text" class="form-control" name="remote_db_name">
                        </div>
                        <div class="form-group">
                            <label>@lang('Database Username')</label>
                            <input type="text" class="form-control" name="remote_db_username">
                        </div>
                        <div class="form-group">
                            <label>@lang('Database Password')</label>
                            <input type="password" class="form-control" name="remote_db_password">
                        </div>
                        <div class="form-group">
                            <label>@lang('Database Port')</label>
                            <input type="number" class="form-control" name="remote_db_port" value="3306">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--primary h-45 w-100">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View Tenant Modal --}}
<div id="viewTenantModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Tenant Details')</h5>
                <button type="button" class="close" data-bs-dismiss="modal">
                    <i class="las la-times"></i>
                </button>
            </div>

            <div class="modal-body">
                <h6 class="mb-2">@lang('Basic Information')</h6>
                <table class="table table-sm table-bordered">
                    <tr>
                        <th>@lang('Tenant ID')</th>
                        <td id="vt-id"></td>
                    </tr>
                    <tr>
                        <th>@lang('Name')</th>
                        <td id="vt-name"></td>
                    </tr>
                    <tr>
                        <th>@lang('Status')</th>
                        <td id="vt-status"></td>
                    </tr>
                    <tr>
                        <th>@lang('Domain')</th>
                        <td id="vt-domain"></td>
                    </tr>
                </table>

                <h6 class="mt-4 mb-2">@lang('Database Information')</h6>
                <table class="table table-sm table-bordered">
                    <tr>
                        <th>@lang('Host')</th>
                        <td id="vt-db-host"></td>
                    </tr>
                    <tr>
                        <th>@lang('Port')</th>
                        <td id="vt-db-port"></td>
                    </tr>
                    <tr>
                        <th>@lang('Database')</th>
                        <td id="vt-db-name"></td>
                    </tr>
                    <tr>
                        <th>@lang('Username')</th>
                        <td id="vt-db-username"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>


{{-- Domain Management Modal --}}
<div id="domainModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Manage Domains')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div id="domainsList">
                    <!-- Domains will be loaded here -->
                </div>
                <hr>
                <form id="addDomainForm">
                    <h6>@lang('Add New Domain')</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Domain')</label>
                                <input type="text" class="form-control" name="domain" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>@lang('Type')</label>
                                <select class="form-control" name="type">
                                    <option value="subdomain">@lang('Subdomain')</option>
                                    <option value="custom">@lang('Custom')</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn--primary form-control">@lang('Add')</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<x-confirmation-modal />
@endsection

@push('script')
<script>
    (function ($) {
        "use strict";
        
        // Database type change handler
        $('#dbType').on('change', function() {
            const type = $(this).val();
            $('#customDbFields, #remoteDbFields').hide();
            if (type === 'custom') {
                $('#customDbFields').show();
            } else if (type === 'remote') {
                $('#remoteDbFields').show();
            }
        });
        
        $(document).on('click', '.viewTenant', function () {
            
            // console.log($('.viewTenant').first().attr('data-tenant'));

            let raw = $(this).attr('data-tenant');
            let data = {};
    
            try {
                data = raw ? JSON.parse(raw) : {};
            } catch (e) {
                console.error('Invalid tenant JSON', e);
                data = {};
            }
    
            const db = data.database || {};
    
            $('#vt-id').text(data.id || '-');
            $('#vt-name').text(data.name || '-');
            $('#vt-status').text(data.status || '-');
            $('#vt-domain').text(data.domain || '-');
    
            $('#vt-db-host').text(db.host || '-');
            $('#vt-db-port').text(db.port || '3306');
            $('#vt-db-name').text(db.database || '-');
            $('#vt-db-username').text(db.username || '-');
    
            $('#viewTenantModal').modal('show');
        });

        
        
    })(jQuery);
</script>

@endpush
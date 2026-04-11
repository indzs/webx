@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table--light style--two custom-data-table table">
                            <thead>
                                <tr>
                                    <th>@lang('Title')</th>
                                    <th>@lang('Icon')</th>
                                    <th>@lang('URL')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($navBars as $navBar)
                                    <tr>
                                        <td>{{ __($navBar->title) }}</td>
                                        <td><img class="table-image" src="{{ getImage(getFilePath('navbar_item') . '/' . @$navBar->icon, getFileSize('navbar_item')) }}" alt="screen"></td>

                                        <td>{{ $navBar->url }}</td>
                                        <td>@php echo $navBar->statusBadge @endphp</td>
                                        <td>

                                            @php
                                                $navBar->image_with_path = getImage(getFilePath('navbar_item') . '/' . $navBar->icon, getFileSize('navbar_item'));
                                            @endphp
                                            <div class="button--group">
                                                <button class="btn btn-sm btn-outline--primary editBtn cuModalBtn" data-resource="{{ $navBar }}" data-modal_title="@lang('Edit Navbar')">
                                                    <i class="la la-pencil"></i> @lang('Edit')
                                                </button>


                                                @if ($navBar->status == Status::DISABLE)
                                                    <button class="btn btn-sm btn-outline--success confirmationBtn ms-1" data-question="@lang('Are you sure to enable this navbar?')" data-action="{{ route('admin.navbar.status', $navBar->id) }}">
                                                        <i class="la la-eye"></i> @lang('Enable')
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline--danger confirmationBtn ms-1" data-question="@lang('Are you sure to disable this navbar?')" data-action="{{ route('admin.navbar.status', $navBar->id) }}">
                                                        <i class="la la-eye-slash"></i> @lang('Disable')
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                        <!-- table end -->
                    </div>
                </div>
                @if ($navBars->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($navBars) }}
                    </div>
                @endif
            </div><!-- card end -->
        </div>
    </div>

    {{-- Cu MODAL --}}
    <div class="modal fade" id="cuModal" role="dialog" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> @lang('Add New')</h5>
                    <button class="close" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.navbar.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label> @lang('Title')</label>
                            <input class="form-control" name="title" type="text" value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="addImagelebel">@lang('Icon')</label>
                            <x-image-uploader class="w-100" name="icon" type="navbar_item" :required=false />
                        </div>
                        <div class="form-group">
                            <label> @lang('Url')</label>
                            <input class="form-control" name="url" type="url" value="{{ old('url') }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary addBtn cuModalBtn" type="button" data-modal_title="@lang('Add Navbar')"><i class="las la-plus"></i>@lang('Add New')</button>
@endpush

@push('style')
    <style>
        .table-image {
            height: 50px;
            width: 50px;
        }
    </style>
@endpush

@push('script-lib')
    <script src="{{ asset('assets/admin/js/cu-modal.js') }}"></script>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            let defaultImage = `{{ getImage(getFilePath('navbar_item'), getFileSize('navbar_item')) }}`;

            $('.addBtn').on('click', function() {
                var modal = $('#cuModal');
                modal.find('.image-upload-preview').css('background-image', `url(${defaultImage})`);
                modal.find('.image-upload-input').attr('required', true);
                modal.find('.addImagelebel').addClass('required');

            });

            $('.editBtn').on('click', function() {
                var modal = $('#cuModal');
                modal.find('.image-upload-input').removeAttr('required', true);
                modal.find('.addImagelebel').removeClass('required');

            });


        })(jQuery);
    </script>
@endpush

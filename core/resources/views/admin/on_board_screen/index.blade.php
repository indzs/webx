@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two custom-data-table">
                            <thead>
                                <tr>
                                    <th>@lang('image')</th>
                                    <th>@lang('Heading')</th>
                                    <th>@lang('Description')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($onBoardScreens as $onBoardScreen)
                                    <tr>
                                        <td><img class="table-image"
                                                src="{{ getImage(getFilePath('onBoardScreen') . '/' . @$onBoardScreen->image, '?' . time()) }}"
                                                alt="@lang('screen')"></td>
                                        <td>{{ __($onBoardScreen->heading) }}</td>
                                        <td>{{ __($onBoardScreen->description) }}</td>
                                        <td>@php echo $onBoardScreen->statusBadge @endphp</td>
                                        <td>

                                            @php
                                                $onBoardScreen->image_with_path = getImage(
                                                    getFilePath('onBoardScreen') . '/' . $onBoardScreen->image,
                                                );
                                            @endphp
                                            <div class="button--group">
                                                <button class="btn btn-sm btn-outline--primary editBtn cuModalBtn" data-resource="{{ $onBoardScreen }}"
                                                    data-modal_title="@lang('Edit On Board Screen')">
                                                    <i class="la la-pencil"></i> @lang('Edit')
                                                </button>


                                                @if ($onBoardScreen->status == Status::DISABLE)
                                                    <button class="btn btn-sm btn-outline--success ms-1 confirmationBtn" data-question="@lang('Are you sure to enable this navbar?')"
                                                        data-action="{{ route('admin.on.board.status', $onBoardScreen->id) }}">
                                                        <i class="la la-eye"></i> @lang('Enable')
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline--danger ms-1 confirmationBtn" data-question="@lang('Are you sure to disable this navbar?')"
                                                        data-action="{{ route('admin.on.board.status', $onBoardScreen->id) }}">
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
                @if ($onBoardScreens->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($onBoardScreens) }}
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
                    <h5 class="modal-title"></h5>
                    <button class="close" data-bs-dismiss="modal" type="button" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.on.board.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">

                        <div class="form-group">
                            <label class="addImagelebel">@lang('Image')</label>
                            <x-image-uploader class="w-100" type="{{ gs('active_on_board_screen') ?? 'onBoardScreen' }}" :required=false />
                        </div>
                        <div class="form-group">
                            <label> @lang('Heading')</label>
                            <input class="form-control" name="heading" type="text" value="{{ old('heading') }}" required>
                        </div>

                        <div class="form-group">
                            <label> @lang('Description')</label>
                            <textarea class="form-control" name="description" type="text" value="{{ old('description') }}" rows="5" required></textarea>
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
    <button class="btn btn-sm btn-outline--primary addBtn cuModalBtn" type="button" data-modal_title="@lang('Add On Board Screen')"><i
            class="las la-plus"></i>@lang('Add New')</button>
@endpush

@push('script-lib')
    <script src="{{ asset('assets/admin/js/cu-modal.js') }}"></script>
@endpush

@push('style')
    <style>
        img.table-image {
            max-width: 80px;
            border-radius: 5px;
        }
    </style>
@endpush
@push('script')
    <script>
        (function($) {
            "use strict";

            let defaultImage =
                '{{ getImage(getFilePath(gs('active_on_board_screen') ?? 'onBoardScreen'), getFileSize(gs('active_on_board_screen') ?? 'onBoardScreen')) }}';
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

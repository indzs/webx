@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-md-12">
            <div class="card overflow-hidden">
                <div class="card-body">
                    <form action="{{ route('admin.setting.notification.push.send') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>@lang('Title')</label>
                            <input class="form-control" name="title" type="text">
                        </div>
                        <div class="form-group">
                            <label>@lang('Message')</label>
                            <textarea class="form-control" name="message" rows="5"></textarea>
                        </div>
                        <button class="btn btn--primary h-45 w-100" type="submit">@lang('Send')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection


@push('script')
    <script>
        (function($) {
            "use strict";
            $('.pushBtn').on('click', function(e) {
                let modal = $("#pushNotifyModal");
                modal.modal('show')
            });
        })(jQuery)
    </script>
@endpush

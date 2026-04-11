@extends('admin.layouts.app')

@section('panel')
    @php
        $loaders = glob(getFilePath('loader') . '/*', GLOB_MARK);
    @endphp
    <form action="" method="post">
        @csrf
        <div class="row gy-4">

            @foreach ($loaders as $loader)
                @php
                    $loader = basename($loader);
                    $nameWithoutExtension = pathinfo($loader, PATHINFO_FILENAME);
                @endphp
                <div class="col-xl-2 col-sm-4 col-md-3">
                    <div class="card checkbox-card h-100">
                        <div class="card-header  d-flex justify-content-between flex-wrap align-items-center">
                            <label class="card-title mb-0" for="{{ $nameWithoutExtension }}"> {{ keyToTitle($nameWithoutExtension) }} </label>
                            <input id="{{ $nameWithoutExtension }}" name="loader_name" type="radio" type="button" value="{{ $nameWithoutExtension }}"
                                @if (gs('active_loader') == TitleToKey($nameWithoutExtension)) checked @endif>
                        </div>
                        <div class="card-body">
                            <img class="img_size w-100" src="{{ getImage(getFilePath('loader') . '/' . $loader) }}" alt="@lang('Loader')">
                        </div>
                    </div>
                </div>
            @endforeach
            <button class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')</button>
        </div>
    </form>
@endsection

@push('style')
    <style>
        .img_size {

            aspect-ratio: 3/1;
            object-fit: contain;

        }
    </style>
@endpush
@push('script')
    <script>
        (function($) {
            "use strict";
            $('.checkbox-card').on('click', function() {
                $(this).find('[type="radio"]').prop('checked', true);
            });
        })(jQuery);
    </script>
@endpush
@push('style')
    <style>
        input[type="radio"] {
            width: 20px;
        }

        .checkbox-card {
            cursor: pointer;
        }
    </style>
@endpush

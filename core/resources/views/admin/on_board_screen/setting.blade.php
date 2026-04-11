@extends('admin.layouts.app')
@section('panel')
    @php
        $screens = [
            'firstscreen' => 'First Screen',
            'secondscreen' => 'Second Screen',
            'thirdscreen' => 'Third Screen',
            'fourthscreen' => 'Fourth Screen',
        ];
    @endphp
    <div class="row gy-4">
        @foreach ($screens as $key => $name)
            <div class="col-xl-3 col-lg-6 col-sm-6">
                <div class="card">
                    <div class="card-header bg--primary d-flex justify-content-between flex-wrap">
                        <h4 class="card-title text-white"> {{ __($name) }} </h4>
                        @if (gs('active_on_board_screen') == $key)
                            <button class="btn btn--info" name="name" type="submit" value="">
                                @lang('SELECTED')
                            </button>
                        @else
                            <form action="{{ route('admin.on.board.screens') }}" method="post">
                                @csrf
                                <button class="btn btn--success w-100" name="name" type="submit" value="{{ $key }}">
                                    @lang('SELECT')
                                </button>
                            </form>
                        @endif
                    </div>
                    <div class="card-body p-0">
                        <img class="w-100" src="{{ getImage(getFilePath('screenStyle') . '/' . $key . '.png') }}" alt="@lang('screen')">
                    </div>
                </div>
            </div>
        @endforeach

    </div>
@endsection

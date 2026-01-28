@extends('admin.layouts.app')
@section('panel')
    <div class="row mb-none-30">
        <div class="col-lg-12 col-md-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.ads.store') }}" method="POST">
                        @csrf
                        <div class="row">
                      
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group ">
                                    <label>@lang('Banner Ads Id')</label>
                                    <input class="form-control" name="banner_ads_id" type="text" value="{{ old('banner_ads_id') ?? @$adMob->banner_ads_id }}" required>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6">
                                <div class="form-group ">
                                    <label>@lang('Interstitial Unit Id')</label>
                                    <input class="form-control" name="interstitial_unit_id" type="text" value="{{ old('interstitial_unit_id') ?? @$adMob->interstitial_unit_id }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <button class="btn btn--primary w-100 h-45" type="submit">@lang('Submit')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

   
@endsection

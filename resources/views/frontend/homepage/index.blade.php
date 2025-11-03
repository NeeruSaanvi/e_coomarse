@extends('frontend.master')

@section('title')

@section('content')
    <div id="homepage-5">

            @foreach($sections as $section)

                @if($section->blade_name == "shop-store")
                    {{$section->blade_name}}
                    @if(sellerStatus())
                        @includeWhen($section->active,'frontend.widgets.section.'.$section->blade_name)
                    @endif
                @else
                {{$section->blade_name}}
                    @includeWhen($section->active,'frontend.widgets.section.'.$section->blade_name)
                @endif

            @endforeach

@if (getPromotions('popup')->count() > 0)
    {{-- popup widgets --}}
   @include('frontend.widgets.popup.popup')
@endif
    {{-- site-search widgets --}}
    @include('frontend.widgets.popup.site-search')
@stop

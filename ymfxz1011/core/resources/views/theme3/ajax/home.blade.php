

@php
    $sliding_banner = element('sliding_banner.element');
    $notice = content('notice.content');
    $yourLinks = content('links.content');
@endphp
{{-- <div id="sliderBody">
    <!-- Sliding Banner -->
    <div class="section wallet-card-section pt-1">
        <div id="owl-demo" class="owl-carousel owl-theme mt-2">
            @foreach ($sliding_banner as $slid)
                <div class="item">
                    <img class="rounded-10px" src="{{asset('asset/theme3/images/sliding_banner/'. $slid->data->image)}}" alt="">
                </div>
            @endforeach
        </div>
    </div>
    <!-- Sliding Banner -->
</div> --}}


<div id="sliderBody">
<div class="section wallet-card-section pt-1">
    <div id="sliderCarosel" class="carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner rounded-20px shadow-sm">

            @php $i=0; @endphp
            @forelse($sliding_banner as $item)
                @php
                    $actives = '';
                @endphp

                @if ($i == 0)
                    @php $actives = 'active';@endphp
                @endif
                @php $i=$i+1; @endphp

                <div class="carousel-item {{$actives}}">
                    <img class="d-block w-100" src="{{asset('asset/theme3/images/sliding_banner/'. $item->data->image)}}" alt="banner">
                </div>

            @empty
            @endforelse

        </div>
        
        </a>
    </div>
</div>
</div>

<div class="container">
    <!-- Scroling Notice -->
    <div class="container mb-3">
        <div class="card mt-2">
            <div class="card-body py-0">
                <div class="row align-items-center">
                    <div class="bg-scroll-light col-auto px-0" style="border-radius: 20px; margin-left: -8px;">
                       {{-- <img src="https://cdn-icons-png.flaticon.com/128/7261/7261282.png" width="30px" height="30px" alt="">--}}
                         <img src="{{asset('asset/images/icons-3d/mike.png')}}" width="30px" height="30px" alt=""> 
                    </div>
                    <div class="col px-0 pt-1">
                        <marquee behavior="scroll" direction="left">
                            {{@$notice->data->title}}
                        </marquee>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Icon Card -->
    <div class="row">
        <a href="{{route('user.usdt.index')}}" class="col-3 text-center">
            <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">
                <div class="card-body p-0">
                    <img src="{{asset('asset/images/icons-3d/wallet3.png')}}"height: "25px; width: "25px;"></ion-icon>
                </div>
            </div>
            <span class="small-font">Deposit</span>
        </a>
        <a href="{{route('user.withdraw')}}" class="col-3 text-center">
            <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">
                <div class="card-body p-0">
                    <img src="{{asset('asset/images/icons-3d/mobile-payment.png')}}"height: 40px; width: 40px;"></ion-icon>
                </div>
            </div>
            <span class="small-font">Withdraw</span>
        </a>
        <a href="{{route('user.team', 1)}}" class="col-3 text-center">
            <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">
                <div class="card-body p-0">
                    <img src="{{asset('asset/images/icons-3d/review.png')}}"height: 40px; width: 40px;"></ion-icon>
                </div>
            </div>
            <span class="small-font">Team</span>
        </a>
        <a href="{{@$yourLinks->data->telegram}}" class="col-3 text-center">
            <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">
                <div class="card-body p-0">
                    <img src="{{asset('asset/images/icons-3d/phone-call.png')}}"height: 40px; width: 40px;"></ion-icon>
                </div>
            </div>
            <span class="small-font">live chat</span>
        </a>
    </div>
    <script type="text/javascript" src="https://files.coinmarketcap.com/static/widget/coinPriceBlock.js"></script>
    <div style="margin-bottom: -25px; margin-top: 6px;" id="coinmarketcap-widget-coin-price-block" coins="1,1027,1958,1839,2,3890,5994,52" currency="USD" theme="dark" transparent="true" show-symbol-logo="true"></div>

    
</div>

{{-- @if ($sections->sections != null)
    @foreach ($sections->sections as $sections)
        @include(template().'sections.' . $sections)
    @endforeach
@endif --}}


<!-- mt-2 gaph -->
{{-- <div class="mt-2"></div>


<div class="modal fade" id="calculationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ __('Profit calculate') }}</h5>
                <button type="button" class="close btn btn-warning" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-light">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="profit">


            </div>
        </div>
    </div>
</div> --}}



@section("content")

    <!-- start section -->
    <section class="p-0 border-radius-6px ipad-top-space-margin position-relative mt-12 mb-4 sm-mt-26">
        <div class="container position-relative">
            <div class="row align-items-center">

                <div class="col-lg-12">

                    <div class="row">
                        <div class="col-lg-12 ps-35px pe-30px">
                            <h1 class="hf in-view">
                                @if($page->showing_name)
                                    {!! bbCodeTg($page->showing_name) !!}
                                @else
                                    {!! bbCodeTg($page->name) !!}
                                @endif
                            </h1>
                        </div>
                    </div>

                    <div class="row g-0 mt-6">

                        @foreach ($items as $item)
                            <div class="col-lg-3 col-m-6 align-self-center p-10px">
                                @if(strtolower($item->slug) == 'easycep')
                                    <div class="partner-logo is-exited">
                                        <span class="exited-ribbon">EXITED</span>
                                        <img src="{{ Voyager::image($item->image) }}" alt="{{ $item->name }} logo - Oleka Capital partner">
                                    </div>
                                @else
                                    <a href="{{ url("/") . "/" . $page->slug . "/" . $item->slug }}" class="partner-logo">
                                        <img src="{{ Voyager::image($item->image) }}" alt="{{ $item->name }} logo - Oleka Capital partner">
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>

                </div>


            </div>

        </div>
        <a name="home-team"></a>
    </section>
    <!-- end section -->

@endsection

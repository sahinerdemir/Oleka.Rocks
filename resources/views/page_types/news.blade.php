@section("content")
    <!-- start section -->
    <section class="p-0 border-radius-6px ipad-top-space-margin position-relative mt-12 mb-4 sm-mt-26">
        <div class="container position-relative">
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

            <div class="row align-items-center mt-6">

                <div class="col-lg-12">

                    @foreach($items as $item)
                        <div class="row pt-10px g-0">
                            <div class="col-lg-2 col-sm-12 align-self-center">
                                <span class="fs-16 sm-fs-14 fw-600 text-base-color">{{ \Carbon\Carbon::parse($item->created_at)->format('m/Y') }}</span>
                            </div>
                            <div class="col-lg-10 col-sm-12 align-self-center fs-16 sm-fs-14 fw-400 lh-24 hf pt-1 pb-1 in-view">
                                <a href="{{ url("/") . '/' . $page->slug . '/' . $item->slug }}" class="text-decoration-none">
                                    {!! bbCodeTg($item->home_content) !!}
                                </a>
                            </div>
                        </div>
                    @endforeach

                </div>


            </div>

        </div>
        <a name="home-team"></a>
    </section>
    <!-- end section -->

@endsection

@section("content")
    <!-- start section -->
    <section class="p-0 border-radius-6px ipad-top-space-margin position-relative mt-12 mb-8 sm-mt-26 profile-page">
        <div class="container position-relative">
            <div class="row ps-30px pe-30px">
                <div class="col-lg-3 profile-pic mb-30px">
                    <img src="{{ Voyager::image($item->image) }}" alt="{{ $item->name }} logo - Oleka Capital partner">
                </div>
                <div class="col-lg-1"></div>
                <div class="col-lg-8">
                    <div class="fs-16 sm-fs-14 mt-1">
                        <h2 class="mt-0 title-font fw-600">
                            Why we partnered with {{ $item->name }}
                        </h2>
                        <br><br>
                        {!! fixContentUrls($item->content) !!}
                    </div>
                </div>

                <div class="col-6 mt-40px pt-20px border-top border-color-dark-gray">
                    <a href="{{ $previousUrl }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
                </div>
                <div class="col-6 mt-40px pt-20px border-top border-color-dark-gray text-end">
                    <div class="a2a_kit a2a_kit_size_32 a2a_default_style d-flex flex-row align-items-center justify-content-end" data-a2a-title="{{ str_replace("*", " ", $item->name) }}">
                        <a class="a2a_button_linkedin"></a>
                        <a class="a2a_button_x"></a>
                        <a class="a2a_button_print"></a>
                    </div>

                    <script defer src="https://static.addtoany.com/menu/page.js"></script>
                </div>
            </div>

        </div>
    </section>
    <!-- end section -->


@endsection

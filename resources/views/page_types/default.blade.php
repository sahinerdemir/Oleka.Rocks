@section("content")
    <section class="p-0 border-radius-6px ipad-top-space-margin position-relative mt-12 mb-8 sm-mt-26">
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-12 ps-35px pe-30px">
                    <h1 class="hf">
                        @if($page->showing_name)
                            {!! bbCodeTg($page->showing_name) !!}
                        @else
                            {!! bbCodeTg($page->name) !!}
                        @endif
                    </h1>
                </div>
            </div>
            <div class="row mt-6">
                <div class="col-lg-4 col-sm-12 align-text-top text-lg-end text-sm-start title-font fs-20 lh-24 text-base-color pt-1">
                </div>
                <div class="col-lg-8 col-sm-12 border-left">
                    <div class="fs-16 sm-fs-14 mt-1 hf ps-25px pe-20px">
                        {!! fixContentUrls($page->content) !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->


@endsection

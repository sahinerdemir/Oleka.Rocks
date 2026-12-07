@section("content")
    <section class="p-0 border-radius-6px ipad-top-space-margin position-relative mt-12 mb-8 sm-mt-26">
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-12 ps-35px pe-30px">
                    <h1 class="hf">
                        {!! bbCodeTg($item->name) !!}
                    </h1>
                </div>
            </div>
            <div class="row mt-6">
                <div class="col-lg-4 col-sm-12 align-text-top text-lg-end text-sm-start title-font fs-20 lh-24 text-base-color pt-1">
                    <a href="{{ url("/") . '/' . $teamsPage->slug . '/' . $item->getEditor->slug }}" class="editor-name">
                        <img src="{{ Voyager::image($item->getEditor->image) }}" class="avatar" alt="{{ $item->getEditor->name }}">
                        {{ $item->getEditor->name }}
                    </a>
                </div>
                <div class="col-lg-8 col-sm-12 border-left">
                    <div class="fs-16 sm-fs-14 mt-1 hf ps-25px pe-20px">
                        <small class="thinking-date">{{ \Carbon\Carbon::parse($item->created_at)->format('d F Y') }}</small>
                        <br />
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

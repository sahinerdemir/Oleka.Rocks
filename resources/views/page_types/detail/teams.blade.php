@section("content")

    <section class="p-0 border-radius-6px ipad-top-space-margin position-relative mt-12 mb-8 sm-mt-26 profile-page">
        <div class="container position-relative">
            <div class="row ps-30px pe-30px">
                <div class="col-lg-3 profile-pic mb-30px">
                    <img src="{{ Voyager::image($item->image) }}" data-no-retina="" alt="{{ $item->name }} - Team Member | Oleka Capital">
                </div>
                <div class="col-lg-1"></div>
                <div class="col-lg-8">
                    <div class="fs-16 sm-fs-14 mt-1">
                        <h2 class="mt-0 title-font fw-600">
                            {{ $item->name }}
                        </h2>
                        @if($item->title)
                            <p>{{ $item->title }}</p>
                        @endif
                        @if($item->linkedin)
                            <a href="{{ $item->linkedin }}" target="_blank" class="linkedin"><i class="fa-brands fa-linkedin-in icon-small"></i> See on Linkedin</a>
                        @endif
                        <br><br>
                        {!! fixContentUrls($item->content) !!}
                    </div>
                </div>

                @if($item->notes AND count($item->notes) > 0)
                    <div class="col-lg-12">
                        <h4 class="ms-0 mt-30px">Notes</h4>

                        @foreach($item->notes as $note)
                            <div class="row pt-10px g-0">
                                <div class="col-lg-2 col-sm-12 align-self-center">
                                    <span class="fs-16 sm-fs-14 fw-600 text-base-color">{{ \Carbon\Carbon::parse($note->created_at)->format('m/Y') }}</span>
                                </div>
                                <a href="{{ url("/") . '/' . $thinkingsPage->slug . '/' . $note->id }}" class="col-lg-10 col-sm-12 align-self-center fs-16 sm-fs-14 fw-400 lh-24 hf pt-1 pb-1 in-view">
                                    {!! bbCodeTg($note->home_content) !!}
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($item->presentations AND count($item->presentations) > 0)
                    <div class="col-lg-12">
                        <h4 class="ms-0 mt-30px">Presentations</h4>

                        @foreach($item->presentations as $presentation)
                            <div class="row pt-10px g-0">
                                <div class="col-lg-2 col-sm-12 align-self-center">
                                    <span class="fs-16 sm-fs-14 fw-600 text-base-color">{{ \Carbon\Carbon::parse($presentation->created_at)->format('m/Y') }}</span>
                                </div>
                                <a href="{{ url("/") . '/' . $thinkingsPage->slug . '/' . $presentation->id }}" class="col-lg-10 col-sm-12 align-self-center fs-16 sm-fs-14 fw-400 lh-24 hf pt-1 pb-1 in-view">
                                    {!! bbCodeTg($presentation->home_content) !!}
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($item->talks AND count($item->talks) > 0)
                    <div class="col-lg-12">
                        <h4 class="ms-0 mt-30px">Talks</h4>

                        @foreach($item->talks as $talk)
                            <div class="row pt-10px g-0">
                                <div class="col-lg-2 col-sm-12 align-self-center">
                                    <span class="fs-16 sm-fs-14 fw-600 text-base-color">{{ \Carbon\Carbon::parse($talk->created_at)->format('m/Y') }}</span>
                                </div>
                                <a href="{{ url("/") . '/' . $thinkingsPage->slug . '/' . $talk->id }}" class="col-lg-10 col-sm-12 align-self-center fs-16 sm-fs-14 fw-400 lh-24 hf pt-1 pb-1 in-view">
                                    {!! bbCodeTg($talk->home_content) !!}
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif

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


@endsection

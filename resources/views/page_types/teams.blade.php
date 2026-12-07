@section("content")
    <section class="p-0 border-radius-6px ipad-top-space-margin position-relative mt-12 mb-8 sm-mt-26 profile-page" style="margin-top: inherit;">
        <div class="container position-relative">
            <div class="row align-items-center pt-20px">
                <div class="col-lg-12 mt-4">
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

                    <div class="row g-0 pt-6 pb-1">
                        @foreach($items as $team)
                            @php
                                $userUrl = url("/") . '/' . $page->slug . '/' . $team->slug;
                            @endphp
                            <div class="col-lg-6 mb-20px">
                                <div class="row">
                                    <div class="col-3 ps-2 pe-2 profile-pic">
                                        <a href="{{ $userUrl }}">
                                            <img src="{{ Voyager::image($team->image) }}" alt="{{ $team->name }} - Team Member | Oleka Capital">
                                        </a>
                                    </div>
                                    <div class="col-8 fs-16 sm-fs-14 lh-24 hf">
                                        @php
                                            $content = $team->home_content;
                                            $nameLink = '<a href="' . $userUrl . '"><b>' . $team->name . '</b></a>, ';
                                            if (strpos($content, '<p>') === 0) {
                                                $content = preg_replace('/<p>/', '<p>' . $nameLink, $content, 1);
                                            } else {
                                                $content = $nameLink . $content;
                                            }
                                            echo $content;
                                        @endphp
                                    </div>
                                    <div class="col-1"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>
    </section>

@endsection

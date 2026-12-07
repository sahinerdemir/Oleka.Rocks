@section("content")
    @php
        $finishText = "";
        switch ($category){
            case "notes":
                $finishText = "Read";
                break;
            default:
                $finishText = "Listen";
        }
    @endphp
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
           {{-- <div class="row align-items-center mt-6">
                <div class="col-12 fs-20">
                    <a href="{{ url("/") . '/' . $page->slug . '/' . "notes" }}" class="me-3 @if($category == "notes") fw-600 text-decoration-line-bottom text-base-color @endif">Notes</a>
                    <a href="{{ url("/") . '/' . $page->slug . '/' . "presentations" }}" class="me-3 @if($category == "presentations") fw-600 text-decoration-line-bottom text-base-color @endif">Presentations</a>
                    <a href="{{ url("/") . '/' . $page->slug . '/' . "talks" }}" class="me-3 @if($category == "talks") fw-600 text-decoration-line-bottom text-base-color @endif">Talks</a>
                </div>
            </div>--}}
        </div>
    </section>
    <!-- end section -->


    <!-- start section -->
    <section class="p-0 border-radius-6px ipad-top-space-margin position-relative mt-2 mb-8">
        <div class="container position-relative">
            <div class="row align-items-center">

                <div class="col-lg-12">

                    @foreach($items as $item)
                        <div class="row pt-10px g-0">
                            <div class="col-lg-2 col-sm-12 align-self-center">
                                <span class="fs-16 sm-fs-14 fw-600 text-base-color">{{ \Carbon\Carbon::parse($item->created_at)->format('m/Y') }}</span>
                            </div>
                            <div class="col-lg-10 col-sm-12 align-self-center fs-16 sm-fs-14 fw-400 lh-24 hf pt-1 pb-1 in-view">
                               <a href="{{ url("/") . '/' . $page->slug . '/' . $item->id }}" class="text-decoration-none"> {!! bbCodeTg($item->home_content) !!}</a>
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

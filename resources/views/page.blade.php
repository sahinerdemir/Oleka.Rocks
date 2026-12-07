@extends("_layout._layout")


@if(isset($secondSlug))
    @php
        // Generate dynamic SEO title
        $detailTitle = '';
        if (isset($item->name)) {
            // Strip BBCode/Markdown asterisks from the title
            $detailTitle = str_replace('*', '', $item->name) . ' | Oleka Capital';
        } else {
            $detailTitle = 'Oleka Capital';
        }

        // Generate dynamic SEO description
        $rawContent = $item->content ?? $item->home_content ?? '';
        $cleanDesc = trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('*', '', $rawContent))));
        $detailDesc = \Illuminate\Support\Str::limit($cleanDesc, 155, '...');
        if (empty($detailDesc)) {
            $detailDesc = 'We invest in high-growth scale-ups that are building a competitive advantage.';
        }

        // Generate dynamic SEO image
        $detailImage = '';
        if (isset($item->image) && $item->image) {
            $detailImage = Voyager::image($item->image);
        } elseif (isset($item->getEditor->image) && $item->getEditor->image) {
            $detailImage = Voyager::image($item->getEditor->image);
        } else {
            $detailImage = asset('/images/oleka/oleka-logo.png');
        }

        // Generate dynamic Schema Markup
        $schemaMarkup = '';
        if (isset($page_type->file_name)) {
            if ($page_type->file_name == 'teams') {
                $linkedinUrl = $item->linkedin ?? '';
                $jobTitle = $item->title ?? 'Team Member';
                $schemaData = [
                    '@context' => 'https://schema.org',
                    '@type' => 'Person',
                    'name' => str_replace('*', '', $item->name ?? ''),
                    'jobTitle' => $jobTitle,
                    'worksFor' => [
                        '@type' => 'Organization',
                        'name' => 'Oleka Capital',
                        'url' => 'https://www.oleka.rocks'
                    ],
                    'url' => url()->current()
                ];
                if ($linkedinUrl) {
                    $schemaData['sameAs'] = [$linkedinUrl];
                }
                $schemaMarkup = '<script type="application/ld+json">' . json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>';
            } elseif ($page_type->file_name == 'portfolio') {
                $schemaData = [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => str_replace('*', '', $item->name ?? ''),
                    'description' => $detailDesc,
                    'url' => url()->current(),
                    'parentOrganization' => [
                        '@type' => 'Organization',
                        'name' => 'Oleka Capital',
                        'url' => 'https://www.oleka.rocks'
                    ]
                ];
                $schemaMarkup = '<script type="application/ld+json">' . json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>';
            }
        }
    @endphp

    @section("title", $detailTitle)
    @section("desc", $detailDesc)
    @section("og_image", $detailImage)
    @section("schema_markup")
        {!! $schemaMarkup !!}
    @endsection

    @include("page_types.detail.".$page_type->file_name)
@else

    @if($page->meta_title != null AND $page->meta_title != "")
        @section("title",$page->meta_title)
    @endif
    @if($page->meta_desc != null AND $page->meta_desc != "")
        @section("desc",$page->meta_desc)
    @endif

    @include("page_types.$page_type->file_name")

@endif

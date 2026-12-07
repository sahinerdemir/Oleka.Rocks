@foreach($items as $item)
    <li class="nav-item {!! URL::to("/".$item->link()) == url()->current() ? 'active' : '' !!}">
        <a class="nav-link" target="{{ $item->target }}" href="{{ url("/") . $item->url }}" title="{{ $item->title }}">{{ $item->title }} {!! url($item->link()) == url()->current() ? '<span class="sr-only">(current)</span>' : '' !!}</a>
    </li>
@endforeach

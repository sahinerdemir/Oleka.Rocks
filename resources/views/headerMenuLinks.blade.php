<ul class="navbar-nav aboutus-list">
    @foreach($items as $item)
        @if(strtolower(trim($item->title)) == 'thinking' || str_contains(strtolower($item->url), 'thinking'))
            @continue
        @endif
        @if($item->children->count())
            <li class="nav-item dropdown dropdown-with-icon">
                <a title="{{ $item->title }}" class="nav-link" href="{{ url($item->url) }}">
                    {{ $item->title }}
                </a>
                <i class="fa-solid fa-angle-down dropdown-toggle" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false"></i>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">

                    @foreach($item->children as $subItem)
                        @if(strtolower(trim($subItem->title)) == 'thinking' || str_contains(strtolower($subItem->url), 'thinking'))
                            @continue
                        @endif
                        @if($subItem->title == 'divider')
                            <div class="dropdown-divider"></div>
                        @else
                            <li>
                                <a href="{{ url($subItem->url) }}" target="{{ $subItem->target }}" title="{{ $subItem->title }}">
                                    <div class="submenu-icon-content">
                                        <span>{{ $subItem->title }}</span>
                                    </div>
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </li>
        @else
            <li class="nav-item {!! URL::to("/".$item->link()) == url()->current() ? 'active' : '' !!}">
                <a class="nav-link" target="{{ $item->target }}" href="{{ url($item->url) }}" title="{{ $item->title }}">{{ $item->title }} {!! url($item->link()) == url()->current() ? '<span class="sr-only">(current)</span>' : '' !!}</a>
            </li>
        @endif
    @endforeach
</ul>

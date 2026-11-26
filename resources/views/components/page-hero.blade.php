@props([
    'title',
    'description' => null,
    'eyebrow' => null,
    'variant' => 'editorial',
    'compact' => false,
])

<section {{ $attributes->class(['page-hero', 'page-hero--compact' => $compact]) }} data-page-hero="{{ $variant }}">
    <svg class="page-hero__art page-hero__art--left" viewBox="0 0 240 220" fill="none" aria-hidden="true" focusable="false">
        <path class="page-hero__curve" d="M166 5C112 34 75 43 89 72c12 26 40 33 18 59-16 19-23 43-2 84" />
        <path class="page-hero__curve page-hero__curve--soft" d="M198 15c-39 28-56 44-42 64 15 21 24 39 7 58-19 20-19 43-4 67" />
        @switch($variant)
            @case('search')
                <circle class="page-hero__shape" cx="63" cy="93" r="26" />
                <path class="page-hero__shape" d="m82 112 24 24M28 157h57m-57 12h42" />
                @break
            @case('following')
                <circle class="page-hero__shape" cx="53" cy="82" r="12" />
                <circle class="page-hero__shape" cx="91" cy="115" r="9" />
                <circle class="page-hero__shape" cx="44" cy="145" r="7" />
                <path class="page-hero__shape" d="M62 91 84 108m-25 11-12 19" />
                @break
            @case('library')
                <path class="page-hero__shape" d="M29 148V71h17v77m7 0V57h18v91m8 0V78h16v70m8 0V64h18v84M24 155h100" />
                @break
            @case('account')
                <circle class="page-hero__shape" cx="70" cy="81" r="18" />
                <path class="page-hero__shape" d="M37 143c4-20 17-31 33-31s29 11 33 31M24 160h91" />
                @break
            @case('studio')
                <path class="page-hero__shape" d="m44 137 13-37 41-41 24 24-41 41-37 13Zm13-37 24 24m17-65 24 24M42 153h84" />
                @break
            @case('admin')
                <path class="page-hero__shape" d="M29 147h91M39 137V96h17v41m13 0V70h17v67m13 0V51h17v86" />
                <path class="page-hero__shape page-hero__curve--soft" d="m35 84 23-17 18 7 26-24" />
                @break
            @case('community')
                <circle class="page-hero__shape" cx="48" cy="81" r="13" />
                <circle class="page-hero__shape" cx="91" cy="95" r="10" />
                <path class="page-hero__shape" d="M23 143c3-20 12-31 25-31 14 0 23 11 26 31m2 0c2-17 8-26 16-26 11 0 17 9 19 26" />
                @break
            @case('official')
                <path class="page-hero__shape" d="M25 92c20-18 39-18 59 0 19-18 39-18 58 0v52c-19-18-39-18-58 0-20-18-39-18-59 0V92Zm58 0v52" />
                <circle class="page-hero__shape" cx="142" cy="137" r="14" />
                @break
            @case('categories')
                <path class="page-hero__shape" d="m31 78 20-13 21 13-21 13-20-13Zm0 22 20-13 21 13-21 13-20-13Zm0 22 20-13 21 13-21 13-20-13Zm58-40h35m-35 22h43m-43 22h31" />
                @break
            @case('users')
                <circle class="page-hero__shape" cx="53" cy="82" r="13" />
                <circle class="page-hero__shape" cx="98" cy="91" r="10" />
                <path class="page-hero__shape" d="M26 145c3-21 13-32 27-32s24 11 27 32m2 0c2-17 8-26 16-26 11 0 17 9 19 26" />
                @break
            @case('chapters')
                <path class="page-hero__shape" d="M42 52h64l21 21v91H42V52Zm64 0v23h21m-67 18h46m-46 15h46m-46 15h34" />
                @break
            @default
                <path class="page-hero__shape" d="M24 102c22-22 45-22 68 0 22-22 45-22 68 0v45c-23-22-46-22-68 0-23-22-46-22-68 0v-45Zm68 0v45" />
                <path class="page-hero__shape page-hero__curve--soft" d="M36 111c15-10 29-10 43 0m-43 10c15-10 29-10 43 0" />
        @endswitch
    </svg>

    <svg class="page-hero__art page-hero__art--right" viewBox="0 0 240 220" fill="none" aria-hidden="true" focusable="false">
        <path class="page-hero__curve" d="M77 4c54 28 91 39 77 68-12 26-40 33-18 59 16 19 23 43 2 84" />
        <path class="page-hero__curve page-hero__curve--soft" d="M45 15c39 28 56 44 42 64-15 21-24 39-7 58 19 20 19 43 4 67" />
        @switch($variant)
            @case('search')
                <path class="page-hero__shape" d="M136 72h69m-69 13h52m-52 13h61" />
                <circle class="page-hero__shape" cx="158" cy="137" r="24" />
                <path class="page-hero__shape" d="m175 154 19 19" />
                @break
            @case('following')
                <circle class="page-hero__shape" cx="174" cy="79" r="12" />
                <circle class="page-hero__shape" cx="137" cy="114" r="9" />
                <circle class="page-hero__shape" cx="185" cy="145" r="7" />
                <path class="page-hero__shape" d="m164 88-20 18m25 14 13 19" />
                @break
            @case('library')
                <path class="page-hero__shape" d="M116 148V78h18v70m8 0V57h17v91m8 0V70h18v78m-65 7h83" />
                @break
            @case('account')
                <circle class="page-hero__shape" cx="170" cy="80" r="18" />
                <path class="page-hero__shape" d="M136 143c4-20 17-31 34-31s30 11 34 31m-83 17h99" />
                @break
            @case('studio')
                <path class="page-hero__shape" d="m139 63 43 43-44 44-23-23 44-44m-22 22 23 23m-48 51h89" />
                @break
            @case('admin')
                <rect class="page-hero__shape" x="119" y="58" width="82" height="91" rx="5" />
                <path class="page-hero__shape" d="M134 77h51m-51 15h31m-31 39h13v-18h13v18h13V102h13v29" />
                @break
            @case('community')
                <path class="page-hero__shape" d="M120 77h72a9 9 0 0 1 9 9v34a9 9 0 0 1-9 9h-34l-19 15v-15h-19a9 9 0 0 1-9-9V86a9 9 0 0 1 9-9Z" />
                <path class="page-hero__shape" d="M134 94h51m-51 14h37" />
                @break
            @case('official')
                <path class="page-hero__shape" d="M117 70h74v83h-74zM131 87h45m-45 14h45m-45 14h32" />
                <circle class="page-hero__shape" cx="190" cy="149" r="16" />
                @break
            @case('categories')
                <path class="page-hero__shape" d="m126 72 35-18 35 18-35 19-35-19Zm0 34 35-18 35 18-35 19-35-19Zm0 34 35-18 35 18-35 19-35-19Z" />
                @break
            @case('users')
                <circle class="page-hero__shape" cx="157" cy="81" r="14" />
                <circle class="page-hero__shape" cx="194" cy="91" r="10" />
                <path class="page-hero__shape" d="M128 145c3-22 13-34 29-34s26 12 29 34m0 0c2-17 8-26 17-26 9 0 15 9 17 26" />
                @break
            @case('chapters')
                <path class="page-hero__shape" d="M125 54h59l18 18v87h-77V54Zm59 0v20h18m-61 17h42m-42 15h42m-42 15h31" />
                @break
            @default
                <circle class="page-hero__shape" cx="162" cy="77" r="6" />
                <circle class="page-hero__shape" cx="188" cy="112" r="4" />
                <circle class="page-hero__shape" cx="148" cy="140" r="3" />
                <path class="page-hero__shape page-hero__curve--soft" d="m162 83 24 25-38 29" />
        @endswitch
    </svg>

    <div class="page-hero__content">
        @if($eyebrow)
            <span class="page-hero__eyebrow">{{ $eyebrow }}</span>
        @endif

        <h1 class="page-hero__title">{{ $title }}</h1>

        @if($description)
            <p class="page-hero__description">{{ $description }}</p>
        @endif

        @if($slot->isNotEmpty())
            <div class="page-hero__extra">
                {{ $slot }}
            </div>
        @endif
    </div>
</section>

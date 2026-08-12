{{--
    Reusable wishlist heart button.
    Usage: @include('components.wishlist-button', ['model' => $venue, 'type' => 'venue'])
    Optional: 'style' => 'floating' (absolute top-right, for card thumbnails) or 'inline' (default)
--}}
@auth
@php
    $isWishlisted = $model->isWishlistedBy(auth()->id());
    $style = $style ?? 'inline';
    $top = $top ?? '12px';
    $right = $right ?? '12px';
@endphp
<form action="{{ route('wishlist.toggle') }}" method="POST"
      class="d-inline-block wishlist-form"
      @if($style === 'floating') style="position:absolute;top:{{ $top }};right:{{ $right }};z-index:2;" @endif>
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="id" value="{{ $model->id }}">
    <button type="submit"
            style="width:36px;height:36px;border-radius:50%;border:none;
                   background:{{ $isWishlisted ? '#e94560' : 'rgba(255,255,255,0.9)' }};
                   color:{{ $isWishlisted ? '#fff' : '#e94560' }};
                   display:flex;align-items:center;justify-content:center;
                   box-shadow:0 2px 8px rgba(0,0,0,0.15);cursor:pointer;transition:all 0.2s;"
            title="{{ $isWishlisted ? 'Remove from wishlist' : 'Add to wishlist' }}">
        <i class="bi bi-heart{{ $isWishlisted ? '-fill' : '' }}"></i>
    </button>
</form>
@endauth

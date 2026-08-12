{{--
    Reusable Reviews & Ratings section.
    Usage: @include('components.reviews-section', ['model' => $venue, 'type' => 'venue'])
--}}
@php
    $reviews = $model->reviews()->with('user')->latest()->get();
    $avg = $reviews->count() ? round($reviews->avg('rating'), 1) : 0;
    $total = $reviews->count();
    $breakdown = [];
    for ($i = 5; $i >= 1; $i--) {
        $count = $reviews->where('rating', $i)->count();
        $breakdown[$i] = $total > 0 ? round(($count / $total) * 100) : 0;
    }
    $myReview = auth()->check() ? $reviews->firstWhere('user_id', auth()->id()) : null;
@endphp

<div class="card border-0 shadow-sm mt-4" style="border-radius:20px;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h6 class="fw-bold mb-0" style="font-size:16px;">⭐ Reviews & Ratings</h6>
            @auth
            <button type="button" onclick="document.getElementById('reviewForm-{{ $type }}-{{ $model->id }}').classList.toggle('d-none')"
                    style="background:rgba(233,69,96,0.1);color:#e94560;border:1px solid rgba(233,69,96,0.3);
                           padding:8px 18px;border-radius:20px;font-size:13px;font-weight:700;cursor:pointer;">
                <i class="bi bi-pencil-square me-1"></i>{{ $myReview ? 'Edit Your Review' : 'Write a Review' }}
            </button>
            @endauth
        </div>

        {{-- Average rating summary --}}
        <div class="d-flex align-items-center gap-4 flex-wrap mb-4">
            <div class="text-center">
                <div style="font-size:42px;font-weight:900;color:#1a1a2e;line-height:1;">{{ $avg ?: '—' }}</div>
                <div style="color:#f5a623;font-size:14px;margin:5px 0;">
                    @for($i=1;$i<=5;$i++)
                        <i class="bi bi-star{{ $i <= round($avg) ? '-fill' : '' }}"></i>
                    @endfor
                </div>
                <div class="text-muted small">{{ $total }} {{ Str::plural('review', $total) }}</div>
            </div>
            <div class="flex-grow-1" style="min-width:200px;">
                @foreach($breakdown as $star => $percent)
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span style="font-size:12px;width:40px;">{{ $star }} ★</span>
                    <div style="flex:1;background:#f0f0f0;border-radius:10px;height:6px;overflow:hidden;">
                        <div style="width:{{ $percent }}%;height:100%;background:linear-gradient(135deg,#f5a623,#f97316);"></div>
                    </div>
                    <span style="font-size:11px;color:#999;width:35px;">{{ $percent }}%</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Review form --}}
        @auth
        <div id="reviewForm-{{ $type }}-{{ $model->id }}" class="{{ $myReview ? '' : 'd-none' }} mb-4 p-3"
             style="background:#f8f9fa;border-radius:14px;">
            <form action="{{ route('reviews.store') }}" method="POST">
                @csrf
                <input type="hidden" name="reviewable_type" value="{{ $type }}">
                <input type="hidden" name="reviewable_id" value="{{ $model->id }}">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Your Rating</label>
                    <div class="star-rating" style="font-size:24px;color:#ddd;">
                        @for($i=1;$i<=5;$i++)
                        <i class="bi bi-star-fill star-option" data-value="{{ $i }}"
                           style="cursor:pointer;color:{{ $myReview && $i <= $myReview->rating ? '#f5a623' : '#ddd' }};"></i>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="ratingInput-{{ $type }}-{{ $model->id }}"
                           value="{{ $myReview->rating ?? 5 }}" required>
                </div>
                <div class="mb-2">
                    <textarea name="comment" class="form-control" rows="2" placeholder="Share your experience..."
                              style="border-radius:10px;border:1px solid #eee;">{{ $myReview->comment ?? '' }}</textarea>
                </div>
                <button type="submit" style="background:#e94560;color:#fff;border:none;
                        padding:8px 20px;border-radius:20px;font-size:13px;font-weight:700;">
                    Submit Review
                </button>
            </form>
        </div>
        <script>
            (function() {
                const stars = document.querySelectorAll('#reviewForm-{{ $type }}-{{ $model->id }} .star-option');
                const input = document.getElementById('ratingInput-{{ $type }}-{{ $model->id }}');
                stars.forEach(function(star) {
                    star.addEventListener('click', function() {
                        const val = parseInt(this.dataset.value);
                        input.value = val;
                        stars.forEach(function(s) {
                            s.style.color = parseInt(s.dataset.value) <= val ? '#f5a623' : '#ddd';
                        });
                    });
                });
            })();
        </script>
        @endauth

        {{-- Reviews list --}}
        @forelse($reviews->take(10) as $review)
        <div class="d-flex gap-3 mb-3 pb-3" style="border-bottom:1px solid #f5f5f5;">
            <div style="width:38px;height:38px;background:linear-gradient(135deg,#e94560,#f97316);
                        border-radius:50%;display:flex;align-items:center;justify-content:center;
                        color:#fff;font-weight:700;font-size:14px;flex-shrink:0;">
                {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
                    <span class="fw-semibold" style="font-size:14px;">{{ $review->user->name ?? 'User' }}</span>
                    <span class="text-muted" style="font-size:11px;">{{ $review->created_at->diffForHumans() }}</span>
                </div>
                <div style="color:#f5a623;font-size:12px;margin:3px 0;">
                    @for($i=1;$i<=5;$i++)
                        <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                    @endfor
                </div>
                @if($review->comment)
                <p class="mb-0" style="font-size:13px;color:#555;">{{ $review->comment }}</p>
                @endif
            </div>
        </div>
        @empty
        <p class="text-muted text-center py-3 mb-0" style="font-size:14px;">No reviews yet. Be the first to review!</p>
        @endforelse
    </div>
</div>

{{--
    Reusable floating "Compare" bar.
    Usage: @include('partials.compare-bar', ['type' => 'venue', 'compareRoute' => route('venues.compare')])
    Requires each card to include components.compare-checkbox with the same $type.
--}}
<div id="compareBar-{{ $type }}" class="d-none"
     style="position:fixed;bottom:24px;left:50%;transform:translateX(-50%);
            background:#1a1a2e;color:#fff;padding:14px 26px;border-radius:50px;
            box-shadow:0 10px 30px rgba(0,0,0,0.35);z-index:1050;
            display:flex;align-items:center;gap:16px;">
    <span style="font-size:13px;">
        <span id="compareCount-{{ $type }}" style="font-weight:800;color:#e94560;">0</span> selected
        <span class="text-muted">(max 3)</span>
    </span>
    <button onclick="goToCompare('{{ $type }}')"
            style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;border:none;
                   padding:8px 20px;border-radius:20px;font-size:13px;font-weight:700;cursor:pointer;">
        Compare Now
    </button>
    <button onclick="clearCompare('{{ $type }}')"
            style="background:none;border:none;color:rgba(255,255,255,0.6);cursor:pointer;font-size:13px;">
        Clear
    </button>
</div>

<script>
    (function() {
        const TYPE = '{{ $type }}';
        const STORAGE_KEY = 'compareList_' + TYPE;
        const COMPARE_URL = '{{ $compareRoute }}';

        function getList() {
            try {
                return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
            } catch (e) {
                return [];
            }
        }

        function saveList(list) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
        }

        function refreshBar() {
            const list = getList();
            const bar = document.getElementById('compareBar-' + TYPE);
            const countEl = document.getElementById('compareCount-' + TYPE);
            if (!bar || !countEl) return;
            countEl.textContent = list.length;
            bar.classList.toggle('d-none', list.length === 0);

            // Sync checkboxes on this page with stored list
            document.querySelectorAll('.compare-checkbox-' + TYPE).forEach(function(cb) {
                cb.checked = list.some(item => String(item.id) === String(cb.dataset.id));
            });
        }

        window.toggleCompareItem = function(type, checkbox) {
            if (type !== TYPE) return;
            let list = getList();
            const id = checkbox.dataset.id;
            const name = checkbox.dataset.name;

            if (checkbox.checked) {
                if (list.length >= 3) {
                    alert('You can compare a maximum of 3 items at a time.');
                    checkbox.checked = false;
                    return;
                }
                list.push({ id: id, name: name });
            } else {
                list = list.filter(item => String(item.id) !== String(id));
            }
            saveList(list);
            refreshBar();
        };

        window.goToCompare = function(type) {
            if (type !== TYPE) return;
            const list = getList();
            if (list.length < 2) {
                alert('Select at least 2 items to compare.');
                return;
            }
            const ids = list.map(item => item.id).join(',');
            window.location.href = COMPARE_URL + '?ids=' + ids;
        };

        window.clearCompare = function(type) {
            if (type !== TYPE) return;
            saveList([]);
            refreshBar();
        };

        document.addEventListener('DOMContentLoaded', refreshBar);
        refreshBar();
    })();
</script>

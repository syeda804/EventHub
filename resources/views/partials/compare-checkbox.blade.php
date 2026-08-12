{{--
    Reusable "Add to Compare" checkbox.
    Usage: @include('partials.compare-checkbox', ['type' => 'venue', 'id' => $venue->id, 'name' => $venue->name])
--}}
<label class="d-flex align-items-center gap-1"
       style="font-size:11px;font-weight:600;color:#666;cursor:pointer;user-select:none;">
    <input type="checkbox"
           class="compare-checkbox-{{ $type }}"
           data-id="{{ $id }}"
           data-name="{{ addslashes($name) }}"
           onchange="toggleCompareItem('{{ $type }}', this)"
           style="cursor:pointer;">
    Compare
</label>

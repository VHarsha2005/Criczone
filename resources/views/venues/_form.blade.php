@php $venue = $venue ?? null; @endphp
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Venue Name *</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $venue->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">City</label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $venue->city ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Address</label>
        <input type="text" name="address" class="form-control" value="{{ old('address', $venue->address ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Ground Type *</label>
        <select name="ground_type" id="ground_type" class="form-select" required onchange="toggleBoxFields()">
            <option value="cricket_ground" @selected(old('ground_type', $venue->ground_type ?? '') == 'cricket_ground')>Cricket Ground</option>
            <option value="box_cricket" @selected(old('ground_type', $venue->ground_type ?? '') == 'box_cricket')>Box Cricket</option>
        </select>
    </div>
    <div class="col-md-6" id="capacityField">
        <label class="form-label">Capacity</label>
        <input type="number" name="capacity" class="form-control" min="0" value="{{ old('capacity', $venue->capacity ?? '') }}">
    </div>
</div>

<div id="boxFields" class="row g-3 mb-3 border rounded p-3 bg-light">
    <div class="col-12"><strong><i class="bi bi-box-seam"></i> Box Cricket Details</strong></div>
    <div class="col-md-6">
        <label class="form-label">Arena Name</label>
        <input type="text" name="arena_name" class="form-control" value="{{ old('arena_name', $venue->arena_name ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Indoor / Outdoor</label>
        <select name="indoor_outdoor" class="form-select">
            <option value="indoor" @selected(old('indoor_outdoor', $venue->indoor_outdoor ?? '') == 'indoor')>Indoor</option>
            <option value="outdoor" @selected(old('indoor_outdoor', $venue->indoor_outdoor ?? '') == 'outdoor')>Outdoor</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Turf Type</label>
        <input type="text" name="turf_type" class="form-control" value="{{ old('turf_type', $venue->turf_type ?? '') }}" placeholder="e.g. Artificial Turf">
    </div>
    <div class="col-md-6">
        <label class="form-label">Maximum Players</label>
        <input type="number" name="max_players" class="form-control" min="2" max="30" value="{{ old('max_players', $venue->max_players ?? '') }}">
    </div>
</div>

<script>
function toggleBoxFields() {
    const type = document.getElementById('ground_type').value;
    document.getElementById('boxFields').style.display = type === 'box_cricket' ? 'flex' : 'none';
}
document.addEventListener('DOMContentLoaded', toggleBoxFields);
</script>

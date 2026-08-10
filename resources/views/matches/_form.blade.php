@php $match = $match ?? null; @endphp
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label class="form-label">Tournament (optional)</label>
        <select name="tournament_id" class="form-select">
            <option value="">-- Standalone Match --</option>
            @foreach($tournaments as $t)
                <option value="{{ $t->id }}" @selected(old('tournament_id', $match->tournament_id ?? '') == $t->id)>{{ $t->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Round Name</label>
        <input type="text" name="round_name" class="form-control" placeholder="e.g. League, Semi Final" value="{{ old('round_name', $match->round_name ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Venue *</label>
        <select name="venue_id" class="form-select" required>
            @foreach($venues as $v)
                <option value="{{ $v->id }}" @selected(old('venue_id', $match->venue_id ?? '') == $v->id)>{{ $v->name }} ({{ $v->isBoxCricket() ? 'Box Cricket' : 'Ground' }})</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Team A *</label>
        <select name="team_a_id" class="form-select" required>
            @foreach($teams as $t)
                <option value="{{ $t->id }}" @selected(old('team_a_id', $match->team_a_id ?? '') == $t->id)>{{ $t->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Team B *</label>
        <select name="team_b_id" class="form-select" required>
            @foreach($teams as $t)
                <option value="{{ $t->id }}" @selected(old('team_b_id', $match->team_b_id ?? '') == $t->id)>{{ $t->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Match Date *</label>
        <input type="date" name="match_date" class="form-control" value="{{ old('match_date', isset($match) ? $match->match_date->format('Y-m-d') : '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Match Time *</label>
        <input type="time" name="match_time" class="form-control" value="{{ old('match_time', $match->match_time ?? '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Overs *</label>
        <select name="overs_select" id="overs_select" class="form-select" required onchange="toggleCustomOvers()">
            @foreach($overOptions as $opt)
                <option value="{{ $opt }}" @selected(old('overs_select', $match->overs ?? '') == $opt)>{{ $opt }} overs</option>
            @endforeach
            <option value="custom" @selected(old('overs_select', $match->is_custom_overs ?? false) == 'custom' || (isset($match) && $match->is_custom_overs))>Custom</option>
        </select>
        <input type="number" name="custom_overs" id="custom_overs_input" class="form-control mt-2" min="1" max="100"
               placeholder="Enter overs (1-100)" style="display:none"
               value="{{ old('custom_overs', (isset($match) && $match->is_custom_overs) ? $match->overs : '') }}">
    </div>
</div>

<div class="row g-3 mb-3 border rounded p-3 bg-light">
    <div class="col-12"><strong><i class="bi bi-cloud-sun"></i> Weather Conditions</strong></div>
    <div class="col-md-3">
        <label class="form-label">Condition</label>
        <select name="weather_condition" class="form-select">
            <option value="">-- Select --</option>
            @foreach(['sunny'=>'Sunny','cloudy'=>'Cloudy','rainy'=>'Rainy','thunderstorm'=>'Thunderstorm','windy'=>'Windy','foggy'=>'Foggy','partly_cloudy'=>'Partly Cloudy'] as $val=>$label)
                <option value="{{ $val }}" @selected(old('weather_condition', $match->weather_condition ?? '') == $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Temperature (°C)</label>
        <input type="number" step="0.1" name="temperature" class="form-control" value="{{ old('temperature', $match->temperature ?? '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Humidity (%)</label>
        <input type="number" name="humidity" class="form-control" min="0" max="100" value="{{ old('humidity', $match->humidity ?? '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Wind Speed (km/h)</label>
        <input type="number" step="0.1" name="wind_speed" class="form-control" value="{{ old('wind_speed', $match->wind_speed ?? '') }}">
    </div>
</div>

<script>
function toggleCustomOvers() {
    const select = document.getElementById('overs_select');
    document.getElementById('custom_overs_input').style.display = select.value === 'custom' ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', toggleCustomOvers);
</script>

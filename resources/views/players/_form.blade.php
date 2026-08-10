@php $player = $player ?? null; @endphp
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Full Name *</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $player->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Team</label>
        <select name="team_id" class="form-select">
            <option value="">-- Free Agent --</option>
            @foreach($teams as $team)
                <option value="{{ $team->id }}" @selected(old('team_id', $player->team_id ?? '') == $team->id)>{{ $team->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Age</label>
        <input type="number" name="age" class="form-control" min="10" max="60" value="{{ old('age', $player->age ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Jersey Number</label>
        <input type="number" name="jersey_number" class="form-control" min="0" max="999" value="{{ old('jersey_number', $player->jersey_number ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Player Photo</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
    </div>
    <div class="col-md-4">
        <label class="form-label">Role *</label>
        <select name="role" class="form-select" required>
            @foreach(['batsman'=>'Batsman','bowler'=>'Bowler','all_rounder'=>'All Rounder','wicket_keeper'=>'Wicket Keeper'] as $val=>$label)
                <option value="{{ $val }}" @selected(old('role', $player->role ?? '') == $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Batting Style</label>
        <select name="batting_style" class="form-select">
            <option value="">-- Select --</option>
            <option value="right_handed" @selected(old('batting_style', $player->batting_style ?? '') == 'right_handed')>Right Handed</option>
            <option value="left_handed" @selected(old('batting_style', $player->batting_style ?? '') == 'left_handed')>Left Handed</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Bowling Style</label>
        <select name="bowling_style" class="form-select">
            @php $bs = old('bowling_style', $player->bowling_style ?? 'none'); @endphp
            @foreach([
                'none'=>'None','right_arm_fast'=>'Right Arm Fast','right_arm_medium'=>'Right Arm Medium',
                'right_arm_off_spin'=>'Right Arm Off Spin','right_arm_leg_spin'=>'Right Arm Leg Spin',
                'left_arm_fast'=>'Left Arm Fast','left_arm_medium'=>'Left Arm Medium',
                'left_arm_orthodox'=>'Left Arm Orthodox','left_arm_chinaman'=>'Left Arm Chinaman',
            ] as $val=>$label)
                <option value="{{ $val }}" @selected($bs == $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>

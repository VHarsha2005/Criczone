@php $team = $team ?? null; @endphp
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Team Name *</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $team->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Short Name</label>
        <input type="text" name="short_name" class="form-control" maxlength="10" value="{{ old('short_name', $team->short_name ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Captain</label>
        <input type="text" name="captain" class="form-control" value="{{ old('captain', $team->captain ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Coach</label>
        <input type="text" name="coach" class="form-control" value="{{ old('coach', $team->coach ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Home Ground</label>
        <select name="home_ground_id" class="form-select">
            <option value="">-- Select Venue --</option>
            @foreach($venues as $venue)
                <option value="{{ $venue->id }}" @selected(old('home_ground_id', $team->home_ground_id ?? '') == $venue->id)>{{ $venue->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Team Logo</label>
        <input type="file" name="logo" class="form-control" accept="image/*">
    </div>
    <div class="col-md-6">
        <label class="form-label">Contact Email</label>
        <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $team->contact_email ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Contact Phone</label>
        <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $team->contact_phone ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $team->description ?? '') }}</textarea>
    </div>
</div>

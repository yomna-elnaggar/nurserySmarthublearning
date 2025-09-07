@foreach ($kids as $kid)
<div class="col-md-3 mb-3 custom-control custom-checkbox">
    <input type="checkbox" class="custom-control-input" name="kids[]" value="{{ $kid->id }}" id="customCheck{{$kid->id}}"
    {{ $group->kids->contains($kid->id) ? 'checked' : '' }}>
    <label class="custom-control-label" for="customCheck{{$kid->id}}">{{ $kid->name }}</label>
</div>
@endforeach

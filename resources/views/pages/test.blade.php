
<x-layouts.index>

<!-- Example single danger button -->
<div class="btn-group">
  <button type="button" class="btn theme-gradient-btn dropdown-toggle disable-focus" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 77px; padding: 8px 22px 8px 22px; border-radius: 70px;">
    Profile
  </button>
  <div class="dropdown-menu">
    <a class="dropdown-item" href="{{ route('on_boarding') }}">On Boarding</a>
    <div class="dropdown-divider"></div>
    <a class="dropdown-item " href="#">Logout</a>
  </div>
</div>

</x-layouts.index>
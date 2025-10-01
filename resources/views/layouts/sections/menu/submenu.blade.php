@php
use Illuminate\Support\Facades\Route;
@endphp

@php
$userRole = auth()->user()->role;
@endphp
@if ($userRole === 'admin')
<style>
  .submenu-active {
    background-color: rgba(245, 225, 127, 0.5) !important;
    /* Yellow with 50% opacity */
    transition: background 0.3s ease-in-out;
    width: 220px;
    border-radius: 10px;
    position: relative;
    margin: 0 auto;
    /* Centers the element horizontally */
  }

  /* Add a dot to the left of submenu text */
  .submenu-active a::before {
    content: "";
    width: 13px;
    /* Dot size */
    height: 13px;
    /* Dot size */
    background-color: #CD8E33;
    /* Inner dot color */
    border: 2px solid #FFFFFF;
    /* Outer border color */
    border-radius: 50%;
    /* Makes it circular */
    position: absolute;
    left: 0px;
    /* Keeps the dot on the left */
    top: 50%;
    transform: translateY(-50%);
  }
</style>
<ul class="menu-sub">
  @if (isset($menu))
  @foreach ($menu as $submenu)

  @php
  $userRole = auth()->user()->role; // Get logged-in user role
  @endphp
  {{-- active menu method --}}
  @php
  $activeClass = null;
  $active = 'active open';
  $currentRouteName = Route::currentRouteName();

  if ($currentRouteName === $submenu->slug) {
  $activeClass = 'active';
  }
  elseif (isset($submenu->submenu)) {
  if (gettype($submenu->slug) === 'array') {
  foreach($submenu->slug as $slug){
  if (str_contains($currentRouteName,$slug) and strpos($currentRouteName,$slug) === 0) {
  $activeClass = $active;
  }
  }
  }
  else{
  if (str_contains($currentRouteName,$submenu->slug) and strpos($currentRouteName,$submenu->slug) === 0) {
  $activeClass = $active;
  }
  }
  }
  @endphp

  <li class="menu-item {{$activeClass}} {{ $activeClass ? 'submenu-active' : '' }}">

    <a href="{{ isset($submenu->url) ? url($submenu->url) : 'javascript:void(0)' }}" class="{{ isset($submenu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}" @if (isset($submenu->target) and !empty($submenu->target)) target="_blank" @endif>
      @if (isset($submenu->icon))
      <!-- <i class="{{ $submenu->icon }}"></i> -->
      @endif
      <div class="text-muted">{{ isset($submenu->name) ? __($submenu->name) : '' }}</div>
      {{-- @isset($submenu->badge)
      <div class="badge rounded-pill bg-{{ $submenu->badge[0] }} text-uppercase ms-auto">{{ $submenu->badge[1] }}</div>
      @endisset --}}
    </a>

    {{-- submenu --}}
    @if (isset($submenu->submenu))
    @include('layouts.sections.menu.submenu',['menu' => $submenu->submenu])
    @endif
  </li>
  @endforeach
  @endif
</ul>

@else
<style>
  .submenu-active {
    background-color: rgba(245, 225, 127, 0.5) !important;
    /* Yellow with 50% opacity */
    transition: background 0.3s ease-in-out;
    width: 220px;
    border-radius: 10px;
    position: relative;
    margin: 0 auto;
    /* Centers the element horizontally */
  }

  /* Add a dot to the left of submenu text */
  .submenu-active a::before {
    content: "";
    width: 13px;
    /* Dot size */
    height: 13px;
    /* Dot size */
    background-color: #CD8E33;
    /* Inner dot color */
    border: 2px solid #FFFFFF;
    /* Outer border color */
    border-radius: 50%;
    /* Makes it circular */
    position: absolute;
    left: 0px;
    /* Keeps the dot on the left */
    top: 50%;
    transform: translateY(-50%);
  }
</style>
<ul class="menu-sub">
  @if (isset($menu))
  @foreach ($menu as $submenu)

  @php
  $userRole = auth()->user()->role; // Get logged-in user role
  @endphp
  {{-- active menu method --}}
  @php
  $activeClass = null;
  $active = 'active open';
  $currentRouteName = Route::currentRouteName();

  if ($currentRouteName === $submenu->slug) {
  $activeClass = 'active';
  }
  elseif (isset($submenu->submenu)) {
  if (gettype($submenu->slug) === 'array') {
  foreach($submenu->slug as $slug){
  if (str_contains($currentRouteName,$slug) and strpos($currentRouteName,$slug) === 0) {
  $activeClass = $active;
  }
  }
  }
  else{
  if (str_contains($currentRouteName,$submenu->slug) and strpos($currentRouteName,$submenu->slug) === 0) {
  $activeClass = $active;
  }
  }
  }
  @endphp

  <li class="menu-item {{$activeClass}} {{ $activeClass ? 'submenu-active' : '' }}">

    <a href="{{ isset($submenu->url) ? url($submenu->url) : 'javascript:void(0)' }}" class="{{ isset($submenu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}" @if (isset($submenu->target) and !empty($submenu->target)) target="_blank" @endif>
      @if (isset($submenu->icon))
      <!-- <i class="{{ $submenu->icon }}"></i> -->
      @endif
      <div class="text-muted">{{ isset($submenu->name) ? __($submenu->name) : '' }}</div>
      {{-- @isset($submenu->badge)
      <div class="badge rounded-pill bg-{{ $submenu->badge[0] }} text-uppercase ms-auto">{{ $submenu->badge[1] }}</div>
      @endisset --}}
    </a>

    {{-- submenu --}}
    @if (isset($submenu->submenu))
    @include('layouts.sections.menu.submenu',['menu' => $submenu->submenu])
    @endif
  </li>
  @endforeach
  @endif
</ul>
@endif
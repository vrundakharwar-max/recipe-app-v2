<div class="sidebar">

    <h3>Chef Panel</h3>

    <a href="/chef/dashboard">
        <i class="fa fa-home"></i>
        Dashboard
    </a>

    <a href="/chef/recipes">
        <i class="fa fa-utensils"></i>
        Recipes
    </a>

     <a href="/chef/recipes/create">
        Add Recipe
    </a>

    <a href="{{ route('chef.videos.index') }}"
       class="{{ request()->is('chef/videos*') ? 'active' : '' }}">
        <i class="fa fa-video"></i>
        Watch &amp; Cook Videos
    </a>

    <a href="{{ route('chef.videos.create') }}">
        <i class="fa fa-plus-circle"></i>
        Add Video
    </a>

    <a href="{{ route('chef.profile') }}">
        <i class="fa fa-user"></i>
        Profile
    </a>

</div>
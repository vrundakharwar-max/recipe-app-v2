<div class="sidebar">

    <h3>

        Recipe Vault

    </h3>

    <a href="/admin/dashboard"
       class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">

        <i class="fa fa-home"></i>

        Dashboard

    </a>

    <a href="/admin/users"
       class="{{ request()->is('admin/users') ? 'active' : '' }}">

        <i class="fa fa-users"></i>

        User Management

    </a>

    <a href="/admin/chefs"
       class="{{ request()->is('admin/chefs') ? 'active' : '' }}">

        <i class="fa fa-user-tie"></i>

        Chef Management

    </a>

    <a href="/admin/chef/recipes"
   class="{{ request()->is('admin/chef/recipes*') ? 'active' : '' }}">

        <i class="fa fa-utensils"></i>

        Recipe Management

    </a>    

    <a href="{{ route('admin.videos.index') }}"
       class="{{ request()->is('admin/videos*') ? 'active' : '' }}">

        <i class="fa fa-video"></i>

        Watch &amp; Cook Videos

    </a>

    <a href="/admin/categories"
       class="{{ request()->is('admin/categories') ? 'active' : '' }}">

        <i class="fa fa-list"></i>

        Categories

    </a>

    <li class="nav-item">
    <a href="{{ route('subscription-plans.index') }}" class="nav-link">
        <i class="fas fa-crown"></i>
        <span>Subscription Plans</span>
    </a>
</li>

    <a href="/admin/subscriptions"
       class="{{ request()->is('admin/subscriptions') ? 'active' : '' }}">

        <i class="fa fa-credit-card"></i>

        Subscriptions

    </a>

   <li>

    <a href="{{ route('admin.payments.index') }}">
        Payments
    </a>
    
</li>

<li>
    <a href="{{ route('coupons') }}">
        <i class="bi bi-ticket-perforated"></i>
        Coupons
    </a>
</li>
</div>
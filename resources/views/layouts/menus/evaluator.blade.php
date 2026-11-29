<li class="slide__category"><span class="category-name">Main</span></li>
@include('layouts.partials.menu-item', ['label' => 'Dashboard', 'route' => 'evaluator.dashboard', 'icon' => 'dashboard'])

<li class="slide__category"><span class="category-name">Evaluation</span></li>
@include('layouts.partials.menu-item', ['label' => 'Assigned Applications', 'route' => 'evaluator.applications.index', 'pattern' => 'evaluator.applications.*', 'icon' => 'document'])
@include('layouts.partials.menu-item', ['label' => 'Completed Evaluations', 'route' => 'evaluator.evaluations.index', 'pattern' => 'evaluator.evaluations.*', 'icon' => 'userCheck'])

<li class="slide__category"><span class="category-name">Monitoring</span></li>
@include('layouts.partials.menu-item', ['label' => 'Reports', 'route' => 'evaluator.reports.evaluations', 'pattern' => 'evaluator.reports.*', 'icon' => 'chart'])

<!-- <li class="slide__category"><span class="category-name">Account</span></li>
@include('layouts.partials.menu-item', ['label' => 'My Profile', 'route' => 'profile.edit', 'pattern' => 'profile.*', 'icon' => 'person'])
<li class="slide">
    <form method="POST" action="{{ route('logout') }}" class="m-0">
        @csrf
        <button type="submit" class="side-menu__item w-full text-start">
            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
            <span class="side-menu__label">Logout</span>
        </button>
    </form>
</li> -->

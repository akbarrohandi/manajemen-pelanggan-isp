<div class="top-navbar">

    <div></div>

    <div class="profile">

        <div class="profile-avatar">

            {{ auth()->check() ? strtoupper(substr(auth()->user()->nama,0,1)) : 'G' }}

        </div>

        <div class="profile-info">

            <div class="profile-name">
                {{ auth()->user()->nama ?? 'Guest' }}
            </div>

            <div class="profile-role">
                {{ auth()->user() ? ucfirst(auth()->user()->role) : '-' }}
            </div>

        </div>

    </div>

</div>
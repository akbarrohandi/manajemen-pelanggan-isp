<div class="top-navbar">

    <div></div>

    <div class="profile">

        <div class="profile-avatar">

            {{ strtoupper(substr(Auth::user()->nama,0,1)) }}

        </div>

        <div class="profile-info">

            <div class="profile-name">
                {{ Auth::user()->nama }}
            </div>

            <div class="profile-role">
                {{ ucfirst(Auth::user()->role) }}
            </div>

        </div>

    </div>

</div>
@php
    $user = \Illuminate\Support\Facades\Auth::user();
    // Image par défaut si aucun fichier uploadé
    $userImage = $user->image && file_exists(public_path('back_auth/assets/profile/' . $user->image))
        ? asset('back_auth/assets/profile/' . $user->image)
        : 'https://www.gravatar.com/avatar/00000000000000000000000000000000?d=mp&f=y'; // avatar par défaut
@endphp

<div class="header">
    <div class="header-left">
        <a href="{{ route('profile.edit') }}" class="logo">
            <img src="{{ $userImage }}" width="50" height="70" alt="logo" />
            <span class="logoclass">{{ $user->name }}</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="logo logo-small">
            <img src="{{ $userImage }}" alt="Logo" width="30" height="30" />
        </a>
    </div>

    <a href="javascript:void(0);" id="toggle_btn">
        <i class="fe fe-text-align-left"></i>
    </a>
    <a class="mobile_btn" id="mobile_btn">
        <i class="fas fa-bars"></i>
    </a>

    <ul class="nav user-menu">
        <li class="nav-item dropdown has-arrow">
            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                <span class="user-img">
                    <img class="rounded-circle" src="{{ $userImage }}" width="31" alt="{{ $user->name }}" />
                </span>
            </a>
            <div class="dropdown-menu">
                <div class="user-header">
                    <div class="avatar avatar-sm">
                        <img src="{{ $userImage }}" alt="User Image" class="avatar-img rounded-circle" />
                    </div>
                    <div class="user-text">
                        <h6>{{ $user->name }}</h6>
                        <p class="text-muted mb-0">Administrateur</p>
                    </div>
                </div>
                <a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a>
                <a class="dropdown-item" href="{{ route('setting.index') }}">Paramettre</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn dropdown-item">Deconnexion</button>
                </form>
            </div>
        </li>
    </ul>

    <div class="top-nav-search">
        <form>
            <input type="text" class="form-control" placeholder="Search here" />
            <button class="btn" type="submit">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
</div>

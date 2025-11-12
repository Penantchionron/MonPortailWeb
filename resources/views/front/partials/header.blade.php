<div class="container-fluid p-0">
     <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-1 py-lg-0 px-lg-3">
        <div class="collapse navbar-collapse justify-content-between px-0 px-lg-3"
            id="navbarCollapse">
            <div class="navbar-nav mr-auto py-0">
                <a href="{{ route('home') }}" class="nav-item nav-link active"></a>
                <div class="nav-item dropdown">
                    <a
                        href="#"
                        class="nav-link dropdown-toggle"
                        data-toggle="dropdown"
                    >Categorie d'Article</a
                    >
                    <div class="dropdown-menu rounded-0 m-0" style="  background: #10182B; ">
                        @foreach($global_category as $category)
                            <a href="{{ route('category.article', $category->slug) }}" class="dropdown-item">{{ $category->name }}</a>
                        @endforeach
                    </div>
                </div>
                 <a href="{{ route('front.contact') }}" class="nav-item nav-link">Formations</a>
                 <a href="{{ route('front.contact') }}" class="nav-item nav-link">Finance</a>
                 <a href="{{ route('front.contact') }}" class="nav-item nav-link">Santé</a>
                 <a href="{{ route('front.contact') }}" class="nav-item nav-link">Portfolio du créateur</a>
                <a href="{{ route('front.contact') }}" class="nav-item nav-link">Contact</a>
            </div>
            <div class="input-group ml-auto d-none d-lg-flex"
                style="width: 100%; max-width: 300px">
                <form action="{{ route('search') }}" method="POST" class="d-flex">
                    @csrf

                    <input
                        type="text"
                        name="search_key"
                        class="form-control border-0"
                        placeholder="Rechercher..."
                    />
                    <div class="input-group-append">
                        <button class="input-group-text bg-info text-dark border-0 px-3" type="submit">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </nav>
</div>

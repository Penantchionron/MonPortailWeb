<div class="col-lg-4">
    <!-- Social Follow debut -->
        <div class="mb-4 bg-white rounded-3 shadow-sm overflow-hidden">
            <div class="section-title mb-0 p-3 bg-light border-bottom">
                <h4 class="m-0 text-uppercase fw-bold text-primary">Suivez-nous</h4>
            </div>
            <div class="p-3">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none mb-2 rounded" style="background: #dc472e">
                    <i class="fab fa-youtube py-3 text-center" style="width: 65px; background: rgba(0, 0, 0, 0.2)"></i>
                    <span class="fw-medium ps-3">YouTube</span>
                </a>
                <a href="#" class="d-flex align-items-center text-white text-decoration-none mb-2 rounded" style="background: #39569e">
                    <i class="fab fa-facebook-f py-3 text-center" style="width: 65px; background: rgba(0, 0, 0, 0.2)"></i>
                    <span class="fw-medium ps-3">Facebook</span>
                </a>
                <a href="#" class="d-flex align-items-center text-white text-decoration-none mb-2 rounded" style="background: #52aaf4">
                    <i class="fab fa-twitter py-3 text-center" style="width: 65px; background: rgba(0, 0, 0, 0.2)"></i>
                    <span class="fw-medium ps-3">X</span>
                </a>
                <a href="#" class="d-flex align-items-center text-white text-decoration-none mb-2 rounded" style="background: #0185ae">
                    <i class="fab fa-linkedin-in py-3 text-center" style="width: 65px; background: rgba(0, 0, 0, 0.2)"></i>
                    <span class="fw-medium ps-3">LinkedIn</span>
                </a>
                <a href="#" class="d-flex align-items-center text-white text-decoration-none mb-2 rounded" style="background: #c8359d">
                    <i class="fab fa-instagram py-3 text-center" style="width: 65px; background: rgba(0, 0, 0, 0.2)"></i>
                    <span class="fw-medium ps-3">Instagram</span>
                </a>
            </div>
        </div>
    <!-- Social Follow fin -->

    <!-- Ads Start -->
    <!-- <div class="mb-3">
        <div class="section-title mb-0">
            <h4 class="m-0 text-uppercase font-weight-bold">
                Advertisement
            </h4>
        </div>
        <div class="bg-white text-center border border-top-0 p-3">
            <a href=""
            ><img class="img-fluid" src="img/news-800x500-2.jpg" alt=""
                /></a>
        </div>
    </div> -->
    <!-- Ads fin -->

<!-- Section Récents -->
<div class="mb-3">
    <div class="section-title mb-0 d-flex justify-content-between align-items-center">
        <h4 class="m-0 text-uppercase font-weight-bold">Récents</h4>
        <button class="fold-btn">Déplier</button>
    </div>

    <div class="bg-white border border-top-0 p-3 collapsible-content">
        @if(count($global_recent_articles))
            @foreach($global_recent_articles as $article)
                <div class="d-flex align-items-center bg-white mb-3" style="height: 110px">
                    <img class="img-fluid" width="110px" height="100%" src="{{ $article->imageUrl() }}" alt="" />
                    <div class="w-100 h-100 px-3 d-flex flex-column justify-content-center border border-left-0">
                        <div class="mb-2">
                            <a class="badge badge-info text-uppercase font-weight-semi-bold p-1 mr-2" href="{{ route('category.article', $article->category->slug) }}">
                                {{ $article->category->name }}
                            </a>
                            <a class="text-white" href="">
                                @php $time = $article->created_at @endphp
                                <small>{{ $time->isoFormat('LL') }}</small>
                            </a>
                        </div>
                        <a
                            class="h6 m-0 text-secondary text-uppercase font-weight-bold"
                            style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden"
                            href="{{ route('article.detail', $article->slug) }}"
                        >{{ $article->title }}</a>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

<!-- Section Tags -->
<div class="mb-3">
    <div class="section-title mb-0 d-flex justify-content-between align-items-center">
        <h4 class="m-0 text-uppercase font-weight-bold">Tags</h4>
        <button class="fold-btn">Déplier</button>
    </div>

    <div class="bg-white border border-top-0 p-3 collapsible-content">
        <div class="d-flex flex-wrap m-n1">
            @foreach($global_tags as $tag)
                <a href="#" class="btn btn-sm btn-outline-secondary m-1">{{ $tag->name }}</a>
            @endforeach
        </div>
    </div>
</div>

</div>

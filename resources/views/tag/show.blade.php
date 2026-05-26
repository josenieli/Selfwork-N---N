<x-layout>
    <div class="container-fluid">
        <div class="row">
            <h2>Articoli {{$tag->name}}</h2>
        </div>
        <div class="row justify-content-center">
            @forelse ($tag->articles as $article)
                <div class="col-12 col-md-3 d-flex justify-content-center">
                    <x-article-card :article="$article"></x-article-card>
                </div>
            @empty
                <div class="col-12 col-md-8">
                    <h4>
                        Non ci sono articoli in questa categoria
                    </h4>
                    <a href="{{route('article.create')}}">Crea l'articolo</a>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>
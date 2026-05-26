<x-layout>
    <div class="container-fluid text-white">
        <div class="row justify-content-center pt-5">
            <h2 class="display-4 text-center py-5">
                Guarda tutte le categorie
            </h2>

            @foreach ($tags as $tag)
                <div class="col-12 col-md-3 d-flex justify-content-center text-white">
                    <a href="{{ route('tag.show', ['tag' => $tag]) }}" class="h-100 w-100 text-decoration-none">
                        <div class="box mx-auto d-flex justify-content-center align-items-center text-white">
                            <h3 class="text-capitalize text-white">
                                {{ $tag->name }}
                            </h3>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>
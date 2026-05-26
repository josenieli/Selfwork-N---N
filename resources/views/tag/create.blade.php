<x-layout>
    <div class="container-fluid ">
        <div class="row align-items-center justify-content-center text-center">
            <h2> Inserisci una nuova categoria</h2>
            <div class="col-12 col-md-8 ">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('tag.submit') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="tag" class="form-label">Inserisci la categoria</label>
                        <input type="text" name="name" class="form-control" id="tag"
                            aria-describedby="emailHelp" value="{{ old('name') }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>

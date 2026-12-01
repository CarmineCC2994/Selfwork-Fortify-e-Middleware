<x-layout>
    <header>
        <div class="container-fluid header mangas">
            <div class="row h-100 justify-content-around align-items-center">
                <div class="col-6">
                    <h2 class="text-dark text-color text-center">Chi siamo</h2>
                    <p class="text-dark text-color">
                      Siamo una community di maker, progettisti e appassionati di stampa 3D. Questo spazio nasce con un obiettivo semplice: raccogliere, raccontare e condividere oggetti stampati in 3D, dai prototipi funzionali ai modelli decorativi, passando per filamenti, impostazioni di stampa e nuove idee da realizzare. Che tu sia alle prime armi con la stampante o un maker esperto, qui troverai sempre nuovi progetti e ispirazioni.
                    </p>
                </div>

                <div class="col-6">
                    <img src="/storage/media/charm.webp" alt="team stampa 3d" class="shadow rounded">
                </div>
            </div>
        </div>
    </header>

    <section>
        <div class="container userHeight">
            <div class="row h-100 justify-content-around align-items-center">
                @foreach ($users as $user)
                    <div class="col-12 col-md-4">
                        <div class="card" style="width: 18rem;">
                            <div class="card-body">
                                <h5 class="card-title">{{ $user['name'] }} {{ $user['surname'] }}</h5>
                                <h6 class="card-subtitle mb-2 text-body-secondary">{{ $user['role'] }}</h6>
                                <a href="{{ route('aboutUsDetail', ['name' => $user['name']]) }}" class="card-link">Leggi di più</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>
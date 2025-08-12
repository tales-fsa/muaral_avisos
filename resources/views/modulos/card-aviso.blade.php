<div class="card-aviso">
    <header>
        <h4> {{ $aviso->titulo }} </h4>
    </header>
    <main>
        {{-- @if($aviso->imagem) --}}
        <div class="img">
            <img src="{{ asset('storage/' . $aviso->imagem) }}"
                alt="Imagem de aviso"
                class="img-fluid rounded d-block mx-auto"
                style="max-height: 270px; width: 800px; object-fit: cover; margin-top: 0;"
            >   
        </div>
        {{-- @endif --}}
        <p class="descricao"> {{ $aviso->descricao }} </p>
    </main>
    <footer>
        <a class="btn btn-sm btn-link d-flex align-items-center gap-1 fs-7" href=" {{ $aviso->link }} ">Acessar Matéria</a>
        @if($is_admin)
            <a class="btn btn-sm btn-warning d-flex align-items-center gap-1 fs-7" href="{{ route('view.editar_aviso', $aviso->id) }}">
            <span class="material-symbols-outlined">open_in_new</span>Editar</a>
            <a class="btn btn-sm btn-danger d-flex align-items-center gap-1 fs-7" href="processos/avisos/exclusao/{{ $aviso->id }}">
            <span class="material-symbols-outlined">edit_square</span>Excluir</a>
        @endif
    </footer>
</div>

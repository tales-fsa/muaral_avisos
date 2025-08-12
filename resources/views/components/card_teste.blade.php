<div class="card" style="border: 1px solid #ccc; padding: 10px">
    <div class="card-body">
        <h5 class="card-title">{{  $title  }}</h5>
        <p class="card-text">{{  $slot }}</p>
    </div>
</div>

<div class="mb-3">
    <label class="form-label" for="titulo">{{ $Label_titulo_aviso }}</label>
    <input class="form-control" type="text" id="titulo" name="titulo" value="{{ $titulo_aviso || null }}">
</div>
